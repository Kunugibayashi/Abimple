<?php
declare(strict_types=1);

final class Letter
{
  public static function isEnabled(): bool
  {
    return in_array(SITE_LETTER_OPEN, [1, 2], true);
  }

  public static function display(DatabaseInterface $database, Auth $auth, string $action): void
  {
    $canPost = in_array($action, ['send', 'inbox_delete', 'outbox_delete'], true);
    $allowed = $canPost ? ['GET', 'POST'] : ['GET'];
    if (!in_array($_SERVER['REQUEST_METHOD'], $allowed, true)) {
      header('Allow: ' . implode(', ', $allowed));
      http_response_code(405);
      return;
    }
    $isPublic = str_starts_with($action, 'public_');
    if (!self::isEnabled()) {
      self::error('私書は使用できません。', 403);
      return;
    }
    if ($isPublic && SITE_LETTER_OPEN !== 1) {
      self::error('公開私書は設定されていません。私書は個別のみ許可されています。', 403);
      return;
    }
    $user = $isPublic ? $auth->currentUser() : $auth->requireUser();
    $repository = new LetterRepository($database);
    if ($action === 'send') {
      self::send($repository, new CharacterRepository($database), $user);
    } elseif ($action === 'my_news' || $action === 'public_news') {
      $letters = $repository->getRecent($isPublic ? null : $user['id']);
      Template::render('letters/templates/news', compact('letters', 'isPublic'));
    } elseif ($isPublic) {
      self::showPublic($repository, $user, $action);
    } else {
      self::showBox($repository, $user, $action);
    }
  }

  private static function error(string $message, int $status): void
  {
    http_response_code($status);
    Template::render('templates/pages/error', compact('message'));
  }

  private static function getId(string $key): int
  {
    return (int) filter_input(INPUT_GET, $key, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
  }

  private static function send(LetterRepository $repository, CharacterRepository $characters, array $user): void
  {
    $isAdmin = Administrator::isAdmin($user);
    $recipientId = self::getId('to_character_id');
    $recipient = $recipientId ? $characters->find($recipientId) : null;
    if (!$recipient) {
      self::error('宛先の名簿がありません。', 404);
      return;
    }
    $senders = $characters->getSenders($user['id']);
    if (!$senders) {
      http_response_code(400);
      Template::page('私書送信', 'letters/templates/send', [
        'isAdmin' => $isAdmin, 'senders' => [], 'errors' => ['私書を使用する場合は、キャラクター登録を行ってください。'], 'success' => '',
      ]);
      return;
    }
    // 表示後に公開設定が変わった場合は、変更後の範囲を確認してから送信する。
    $tokenName = 'letter_send_' . SITE_LETTER_OPEN . '_' . $recipientId;
    $senderId = self::getId('from_character_id');
    if (!isset($senders[$senderId])) {
      $senderId = (int) array_key_first($senders);
    }
    $title = '';
    $message = '';
    $errors = [];
    $success = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      Csrf::verify($tokenName);
      $senderId = (int) filter_input(INPUT_POST, 'from_character_id', FILTER_VALIDATE_INT);
      $title = inputParam('title', 100);
      $message = inputParam('message', 10000, normalizeNewlines: true);
      $errors = LetterValidator::validate($senderId, $senders, $title, $message);
      if (!$errors) {
        $delivered = $repository->deliver([
          'to_user_id' => $recipient['user_id'], 'to_character_id' => $recipientId,
          'to_full_name' => $recipient['full_name'], 'from_user_id' => $user['id'],
          'from_character_id' => $senderId, 'from_full_name' => $senders[$senderId],
          'title' => $title, 'message' => $message,
        ]);
        unset($_SESSION[Session::CSRF_TOKENS][$tokenName]);
        if ($delivered) {
          $success = '送信しました。';
        } else {
          $errors[] = '送信できませんでした。送信箱に送信エラーとして記録しました。';
        }
      }
    }
    Template::page('私書送信', 'letters/templates/send', compact(
      'isAdmin', 'recipient', 'senders', 'senderId', 'title', 'message', 'errors', 'success', 'tokenName'
    ));
  }

  private static function showPublic(LetterRepository $repository, ?array $user, string $action): void
  {
    $isAdmin = Administrator::isAdmin($user);
    if ($action === 'public_list') {
      $page = min(1000000, max(1, self::getId('page')));
      [$letters, $pageCount, $total] = $repository->getPublicList($page);
      ListNavigation::remember('letters', 'public_list', $page);
      Template::page('公開私書一覧', 'letters/templates/public/list', compact('isAdmin', 'letters', 'page', 'pageCount', 'total'));
      return;
    }
    $letters = $repository->getHistory(self::getId('to_character_id'));
    Template::page('公開私書詳細', 'letters/templates/public/view', compact('letters', 'isAdmin'));
  }

  private static function showBox(LetterRepository $repository, array $user, string $action): void
  {
    $isAdmin = Administrator::isAdmin($user);
    $isInbox = str_starts_with($action, 'inbox_');
    $box = $isInbox ? 'inbox' : 'outbox';
    $heading = $isInbox ? '受信箱' : '送信箱';
    if (str_ends_with($action, '_export')) {
      session_write_close();
      LetterExport::download($repository, $user, $isInbox);
      return;
    }
    if (str_ends_with($action, '_my_list')) {
      $letters = iterator_to_array($repository->getPersonal($isInbox, $user['id']));
      Template::page($heading, 'letters/templates/list', compact('isAdmin', 'letters', 'heading', 'box', 'isInbox'));
      return;
    }

    $id = self::getId('id');
    $letter = $repository->find($isInbox, $id, $user);
    if (!$letter) {
      self::error('指定された私書がありません。', 404);
      return;
    }
    $canReply = $isInbox && (int) $letter['to_user_id'] === $user['id'];
    $isDelete = str_ends_with($action, '_delete');
    $tokenName = 'letter_delete_' . $box . '_' . $id;
    $success = '';
    if ($isDelete && $_SERVER['REQUEST_METHOD'] === 'POST') {
      Csrf::verify($tokenName);
      if (!$repository->delete($isInbox, $id, $user)) {
        self::error('指定された私書がありません。', 404);
        return;
      }
      unset($_SESSION[Session::CSRF_TOKENS][$tokenName]);
      $success = '削除しました。';
    }
    Template::page($heading, 'letters/templates/view', compact(
      'isAdmin', 'heading', 'box', 'isInbox', 'isDelete', 'letter', 'canReply', 'tokenName', 'success'
    ));
  }
}
