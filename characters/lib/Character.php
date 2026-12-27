<?php
declare(strict_types=1);

final class Character
{
  // 非表示の項目もDBに用意し、表示名と公開範囲はconfig.phpで設定します。
  public const SHORT_FREE_FIELDS = [
    'free_1', 'free_2', 'free_3', 'free_4', 'free_5',
    'free_6', 'free_7', 'free_8', 'free_9', 'free_10',
    'free_11', 'free_12', 'free_13', 'free_14', 'free_15',
    'free_16', 'free_17', 'free_18', 'free_19', 'free_20',
  ];
  public const LONG_FREE_FIELDS = ['free_21', 'free_22', 'free_23', 'free_24', 'free_25'];

  public static function isLongText(string $key): bool
  {
    return $key === 'detail' || in_array($key, self::LONG_FREE_FIELDS, true);
  }

  /** @return array<string, string> ダイスで使用する項目名と表示名 */
  public static function diceFields(): array
  {
    $labels = [];
    foreach (CHARACTER_DICE_FIELDS as $key => $enabled) {
      if ($enabled === true && in_array($key, self::SHORT_FREE_FIELDS, true) && isset(CHARACTER_FIELDS[$key])) {
        $labels[$key] = CHARACTER_FIELDS[$key][0];
      }
    }
    return $labels;
  }

  public static function fields(?array $user): array
  {
    if (Administrator::isAdmin($user)) {
      return CHARACTER_FIELDS;
    }
    return array_filter(CHARACTER_FIELDS, static fn($field, $key) =>
      $field[2] || in_array($key, ['full_name', 'color', 'background_color'], true), ARRAY_FILTER_USE_BOTH);
  }

  public static function load(CharacterRepository $repository, string $action, ?array $user): array
  {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!$id) {
      throw new DomainException('キャラクターIDが不正です。');
    }
    $character = $repository->find($id);
    if (!$character) {
      throw new DomainException($action === 'delete' ? 'キャラクターが存在しません。' : '名簿がありません。');
    }
    if ($action !== 'view' && (int) $character['user_id'] !== $user['id'] && !Administrator::isAdmin($user)) {
      throw new DomainException('この名簿を変更する権限がありません。');
    }
    return $character;
  }

  public static function showList(DatabaseInterface $database, Auth $auth, bool $personal): void
  {
    $user = $personal ? $auth->requireUser() : $auth->currentUser();
    $fields = self::fields($user);
    $admin = Administrator::isAdmin($user);
    $searchFields = $admin
      ? ['id' => [CHARACTER_ID_LABEL]] + $fields + ['user_id' => ['ユーザーID'], 'user_name' => ['ユーザー名']]
      : $fields;
    $page = min(1000000, max(1, (int) filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT)));
    $criteria = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      if ($personal) {
        http_response_code(405);
        return;
      }
      Csrf::verify('character_search');
      foreach (array_keys($searchFields) as $key) {
        $criteria[$key] = inputParam($key, SEARCH_KEY_LIMIT);
      }
      $_SESSION[Session::CHARACTER_SEARCH] = $criteria;
      $page = 1;
    } elseif (!$personal && isset($_GET['page'])) {
      $criteria = array_intersect_key($_SESSION[Session::CHARACTER_SEARCH] ?? [], $searchFields);
    } elseif (!$personal) {
      unset($_SESSION[Session::CHARACTER_SEARCH]);
    }
    $repository = new CharacterRepository($database);
    if ($personal) {
      $fields = array_intersect_key(self::fields(null), array_flip(['full_name', 'color', 'background_color', 'comment']));
    }
    [$characters, $pageCount, $total] = $repository->search($personal ? $user['id'] : null, $criteria, $page);
    $ownerNames = $admin ? $repository->ownerNames(array_column($characters, 'user_id')) : [];
    ListNavigation::remember('characters', $personal ? 'my_list' : 'list', $page);
    $title = $personal ? '名簿一覧' : '名簿';
    Template::page($title, 'characters/templates/list', compact(
      'title', 'personal', 'user', 'characters', 'fields', 'criteria', 'page', 'pageCount', 'total',
      'searchFields', 'ownerNames', 'admin'
    ));
  }

  public static function display(DatabaseInterface $database, Auth $auth, string $action): void
  {
    $title = ['signup' => '名簿登録', 'edit' => '名簿更新', 'delete' => '名簿削除', 'view' => '名簿参照'][$action];
    $user = $action === 'view' ? $auth->currentUser() : $auth->requireUser();
    $fields = self::fields($user);
    $repository = new CharacterRepository($database);
    $imageEnabled = CharacterImage::enabled($user);
    $errors = [];
    $success = '';
    try {
      $character = $action === 'signup' ? ['id' => 0, 'color' => '#000000', 'background_color' => '#ffffff']
        : self::load($repository, $action, $user);
      $id = (int) $character['id'];
      $tokenName = 'character_' . $action . '_' . $id;
      if ($action !== 'view' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        Csrf::verify($tokenName);
        if ($action === 'delete') {
          CharacterFileDeletion::execute(static function (callable $stage) use ($repository, $id, $character) {
            $stage([$character]);
            $repository->delete($id, (int) $character['user_id'], $character['image_file']);
          });
          $success = '削除しました。';
        } else {
          [$values, $errors] = CharacterValidator::read($fields, $character);
          $character = $values + $character;
          if (!$errors) {
            try {
              $newImage = CharacterImage::receive($user);
            } catch (DomainException $error) {
              $errors[] = $error->getMessage();
            }
          }
          if (!$errors) {
            $oldImage = $character['image_file'] ?? '';
            if ($newImage || ($imageEnabled && $action === 'edit' && ($_POST['delete_image'] ?? '') === '1')) {
              $values['image_file'] = $newImage ?? '';
            }
            try {
              if ($action === 'signup') {
                $id = $repository->insert($user['id'], $values);
                $success = '登録が完了しました。';
              } else {
                $repository->update($id, (int) $character['user_id'], $values, $oldImage);
                $success = '更新が完了しました。';
              }
            } catch (Throwable $error) {
              CharacterImage::remove($newImage ?? '');
              throw $error;
            }
            if (isset($values['image_file'])) {
              CharacterImage::remove($oldImage);
            }
          }
        }
        if ($success !== '') {
          unset($_SESSION[Session::CSRF_TOKENS][$tokenName]);
        }
      }
    } catch (DomainException $error) {
      http_response_code(400);
      Template::render('templates/pages/error', ['message' => $error->getMessage()]);
      return;
    }
    Template::page($title, 'characters/templates/view', compact(
      'action', 'title', 'user', 'character', 'fields', 'id', 'errors', 'success', 'tokenName', 'imageEnabled'
    ));
  }
}
