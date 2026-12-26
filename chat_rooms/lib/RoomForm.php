<?php
declare(strict_types=1);

final class RoomForm
{
  public static function display(DatabaseInterface $database, Auth $auth, string $action): void
  {
    $auth->requireAdmin();
    $post = $_SERVER['REQUEST_METHOD'] === 'POST';
    if (!$post && $_SERVER['REQUEST_METHOD'] !== 'GET') {
      header('Allow: GET, POST');
      http_response_code(405);
      exit;
    }
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $room = null;
    if ($action !== 'signup') {
      $room = $id ? (new RoomsRepository($database))->find($id) : null;
      if (!$room || ($action === 'edit' && $room['state'] !== 'active')) {
        http_response_code(404);
        Template::render('templates/pages/error', ['message' => '管理一覧から開き直してください。']);
        return;
      }
    }
    $title = ['signup' => 'チャットルーム作成', 'edit' => 'チャットルーム編集', 'delete' => 'チャットルーム削除'][$action];
    $values = $room ?? ['room_directory' => '', 'published' => 0, 'display_order' => 0];
    $tokenName = 'room_' . $action . '_' . hash('sha256', serialize($room));
    $errors = [];
    $success = '';
    if ($post) {
      Csrf::verify($tokenName);
      $manager = new RoomManager($database);
      try {
        if ($action === 'delete') {
          $manager->delete($room);
          $success = '削除しました。';
        } else {
          $values = ['room_directory' => inputParam('room_directory', 21), 'published' => inputParam('published', 2),
            'display_order' => inputParam('display_order', 6)];
          if ($action === 'signup' && $values['display_order'] === '') {
            $values['display_order'] = '0';
          }
          $errors = self::validate($values);
          if (!$errors && $action === 'signup') {
            $manager->create($values);
            $success = '登録が完了しました。';
          } elseif (!$errors) {
            $manager->edit($room, $values);
            $success = '更新が完了しました。';
          }
        }
        if ($success !== '') {
          unset($_SESSION[Session::CSRF_TOKENS][$tokenName]);
        }
      } catch (DomainException | InstallationException $error) {
        $errors[] = $error->getMessage();
      } catch (RuntimeException $error) {
        error_log(date('c') . ' room ' . $action . ' ' . get_class($error) . ' ' . $error->getLine() . PHP_EOL,
          3, APP_ROOT . '/system_log/errors.log');
        $errors[] = $action === 'delete' ? '削除に失敗しました。管理一覧から再度削除してください。'
          : 'ルームを保存できませんでした。DBと保存先の権限をご確認ください。';
      }
    }
    Template::page($title, 'chat_rooms/templates/room_form',
      compact('action', 'title', 'values', 'errors', 'success', 'tokenName'));
  }

  private static function validate(array $values): array
  {
    $errors = [];
    $directory = $values['room_directory'];
    if ($directory === '') {
      $errors[] = 'ルーム識別子 を入力してください。';
    } elseif (strcasecmp($directory, 'default') === 0) {
      $errors[] = 'default は使用できません。';
    } elseif (strlen($directory) > 20 || !RoomDirectory::isValid($directory)) {
      $errors[] = 'ルーム識別子は半角英数字とアンダースコアのみで20文字以内にしてください。';
    }
    if ($values['display_order'] === '') {
      $errors[] = '表示順序を入力してください。';
    } elseif (!ctype_digit($values['display_order']) || strlen($values['display_order']) > 5) {
      $errors[] = '表示順序は半角数字のみで5桁以内にしてください。';
    }
    if (!in_array($values['published'], ['0', '1'], true)) {
      $errors[] = '一覧への掲載を選択してください。';
    }
    return $errors;
  }
}
