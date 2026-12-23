<?php
declare(strict_types=1);

final class AccountForm
{
  public static function display(Auth $auth, bool $register): void
  {
    $action = $register ? 'signup' : 'login';
    $title = $register ? 'ユーザー登録' : 'ログイン';
    $user = $auth->currentUser();
    $errors = [];
    $success = '';
    $name = '';
    $canRegister = $register && Administrator::isAdmin($user);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      Csrf::verify($action);
      if ($user !== null && !$canRegister) {
        http_response_code(403);
        $errors[] = '既にログインしています。';
      } else {
        $name = inputParam('user_name', 20);
        $password = inputParam('password', 20);
        $confirmation = inputParam('password_confirmation', 20);
        $errors = self::validate($name, $password, $confirmation, $register);
        if (!$errors) {
          $errors = $register ? $auth->register($name, $password) : $auth->login($name, $password);
        }
        if (!$errors) {
          $success = $register ? '登録が完了しました。各機能を使用するにはログイン画面からログインして下さい。'
            : 'ログインに成功しました。';
          $user = $auth->currentUser();
        }
      }
    }
    Template::page($title, 'users/templates/account', compact(
      'action', 'title', 'name', 'register', 'user', 'errors', 'success', 'canRegister'
    ));
  }

  private static function validate(string $name, string $password, string $confirmation, bool $register): array
  {
    $errors = [];
    if ($name === '') {
      $errors[] = 'ユーザー名を入力してください。';
    } elseif (mb_strlen($name) < 4) {
      $errors[] = 'ユーザー名は 4 文字以上 20 文字以内で入力してください。';
    } elseif ($register && !ctype_alnum($name)) {
      $errors[] = 'ユーザー名は英数字で入力してください。';
    }
    if ($password === '') {
      $errors[] = 'パスワードを入力してください。';
    } elseif (mb_strlen($password) < 4) {
      $errors[] = 'パスワードは 4 文字以上 20 文字以内で入力してください。';
    }
    if ($register && $confirmation === '') {
      $errors[] = 'パスワード確認を入力してください。';
    } elseif ($register && $password !== $confirmation) {
      $errors[] = 'パスワードとパスワード確認が一致しません。';
    }
    return $errors;
  }
}
