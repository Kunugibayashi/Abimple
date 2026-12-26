<?php
declare(strict_types=1);

final class Auth
{
  public function __construct(private readonly UserRepository $users)
  {
  }

  public function currentUser(): ?array
  {
    $current = $_SESSION[Session::USER] ?? null;
    if ($current === null) {
      return null;
    }
    $account = $this->users->findByName($current['user_name']);
    if (!$account || (int) $account['id'] !== $current['id']) {
      $_SESSION = [];
      Session::renew();
      return null;
    }
    return $current;
  }

  public function requireAdmin(): array
  {
    $user = $this->currentUser();
    if (!Administrator::isAdmin($user)) {
      http_response_code(403);
      Template::render('templates/pages/error', ['message' => '管理ユーザーのみ操作できます。']);
      exit;
    }
    return $user;
  }

  public function requireUser(): array
  {
    $current = $this->currentUser();
    if (!$current) {
      http_response_code(403);
      Template::render('templates/pages/error', ['message' => 'この操作にはログインが必要です。']);
      exit;
    }
    return $current;
  }

  public function login(string $name, string $password): array
  {
    $account = $this->users->findByName($name);
    if (!$account) {
      return ['ユーザー名かパスワードが異なります。'];
    }
    if (!password_verify($password, $account['password_hash'])) {
      return ['認証できませんでした。ユーザー名かパスワードが異なります。'];
    }
    Session::renew();
    $_SESSION[Session::USER] = ['id' => (int) $account['id'], 'user_name' => $account['user_name']];
    return [];
  }

  public function register(string $name, string $password): array
  {
    if (!$this->users->register($name, $password)) {
      return ['このユーザーは登録されています。'];
    }
    Session::renew();
    return [];
  }
}
