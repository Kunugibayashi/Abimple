<?php
declare(strict_types=1);

final class Information
{
  public static function display(DatabaseInterface $database, Auth $auth, string $action): void
  {
    $canWrite = in_array($action, ['signup', 'edit', 'delete'], true);
    $methods = $canWrite ? ['GET', 'POST'] : ['GET'];
    if (!in_array($_SERVER['REQUEST_METHOD'], $methods, true)) {
      header('Allow: ' . implode(', ', $methods));
      http_response_code(405);
      return;
    }

    $isAdmin = Administrator::isAdmin($auth->currentUser());
    if ($canWrite && !$isAdmin) {
      http_response_code(403);
      Template::render('templates/pages/error', ['message' => '管理ユーザーのみ操作できます。']);
      return;
    }

    $repository = new InformationRepository($database);
    if ($action === 'news') {
      Template::render('information/templates/news', ['posts' => $repository->getList(true)]);
      return;
    }
    if ($action === 'list') {
      $posts = $repository->getList();
      Template::page('お知らせ一覧', 'information/templates/list', compact('posts', 'isAdmin'));
      return;
    }

    $post = ['id' => 0, 'title' => '', 'message' => ''];
    if ($action !== 'signup') {
      $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
      $post = $id ? $repository->find($id) : null;
      if (!$post) {
        self::showMissing();
        return;
      }
    }
    if ($action === 'view') {
      Template::page('お知らせ', 'information/templates/view', compact('post', 'isAdmin'));
      return;
    }
    self::showForm($repository, $action, $post);
  }

  private static function showMissing(): void
  {
    http_response_code(404);
    Template::page('お知らせ', 'information/templates/missing');
  }

  private static function showForm(InformationRepository $repository, string $action, array $post): void
  {
    $heading = ['signup' => 'お知らせ登録', 'edit' => 'お知らせ更新', 'delete' => 'お知らせ削除'][$action];
    $id = (int) $post['id'];
    $tokenName = 'information_' . $action . '_' . $id;
    $errors = [];
    $success = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      Csrf::verify($tokenName);
      if ($action === 'delete') {
        if (!$repository->delete($id)) {
          self::showMissing();
          return;
        }
        $success = '削除しました。';
      } else {
        $post['title'] = inputParam('title', 100);
        $post['message'] = inputParam('message', 10000, normalizeNewlines: true);
        if ($post['title'] === '') {
          $errors[] = 'タイトルを入力してください。';
        }
        if ($post['message'] === '') {
          $errors[] = 'メッセージを入力してください。';
        }
        if (!$errors) {
          if ($action === 'signup') {
            $post['id'] = $repository->insert($post['title'], $post['message']);
            $success = '投稿しました。';
          } elseif ($repository->update($id, $post['title'], $post['message'])) {
            $success = '更新しました。';
          } else {
            self::showMissing();
            return;
          }
        }
      }
      if ($success !== '') {
        unset($_SESSION[Session::CSRF_TOKENS][$tokenName]);
      }
    }
    Template::page($heading, 'information/templates/form', compact(
      'heading', 'action', 'post', 'tokenName', 'errors', 'success'
    ));
  }
}
