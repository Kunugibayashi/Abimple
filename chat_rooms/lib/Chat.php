<?php
declare(strict_types=1);

final class Chat
{
  public static function respond(string $action, RoomContext $context, Auth $auth, EntryRepository $entries): void
  {
    header('Content-Type: application/json; charset=UTF-8');
    try {
      $visitor = $action === 'logs' && !isset($_GET['character_id']) && !isset($_GET['visit_id']);
      if ($visitor) {
        self::verify($context, 'watch', 0);
        $presenceOnly = ($_POST['presence_only'] ?? '') === '1';
        $top = (new RoomRepository($context))->top(true, !$presenceOnly);
        if (!$top) {
          throw new DomainException('閲覧には入室キーワードの確認が必要です。');
        }
        [$settings, $participants, $logs, $online] = $top;
        $data = compact('participants', 'logs', 'online', 'settings') + ['canView' => true, 'recipients' => []];
        if ($presenceOnly) {
          $action = 'presence';
          $data = ['canView' => true, 'online' => $online];
        }
        $characterId = 0;
      } else {
        $user = $auth->currentUser();
        if (!$user) {
          throw new DomainException('ログイン状態を確認できません。');
        }
        [$characterId, $visitId] = RoomEntry::visit();
        if ($action === 'logs') {
          $action = 'heartbeat';
        }
        $id = (int) filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        self::verify($context, $action === 'edit' ? 'edit_' . $id : $action, $visitId);
        if (isset($_GET['extension_id'])) {
          $screen = is_string($_GET['extension_id']) ? $_GET['extension_id'] : '';
          if (!isset(RoomExtensions::discover($context->directory)[$screen]['page'])) {
            throw new DomainException('拡張機能が利用できません。');
          }
        }
        $values = match ($action) {
          'dice' => ['dice' => inputParam('dice', 201)],
          'omikuji' => ['number' => filter_input(INPUT_POST, 'omikuji_id', FILTER_VALIDATE_INT)],
          'edit' => ['id' => $id, 'message' => inputParam('message', 3001, true)],
          'speak' => ['message' => inputParam('message', 3001, true), 'recipient_id' => self::recipient(),
            'color' => isset($_POST['color']) ? inputParam('color', 8) : null,
            'background_color' => isset($_POST['background_color']) ? inputParam('background_color', 8) : null,
            'memo' => isset($_POST['memo']) ? inputParam('memo', 201) : null],
          'color' => ['color' => inputParam('color', 8),
            'background_color' => isset($_POST['background_color']) ? inputParam('background_color', 8) : null],
          default => [],
        };
        if (isset($screen)) {
          $values['extension_id'] = $screen;
        }
        $limit = filter_input(INPUT_POST, 'limit', FILTER_VALIDATE_INT);
        $values['limit'] = in_array($limit, [25, 50, 100], true) ? $limit : 25;
        if ($action === 'heartbeat' && ($_POST['presence_only'] ?? '') === '1') {
          $action = 'presence';
        }
        $data = $entries->operate($user, $characterId, $visitId, $action, $values);
      }
      if (GameRepository::handles($action) || in_array($action, ['heartbeat', 'logs', 'speak'], true)
          || ($action === 'presence' && !$data['canView'])) {
        $data = self::updates($context, $data, $characterId);
      }
      echo json_encode(['code' => 0, 'errorMessage' => ''] + $data, JSON_THROW_ON_ERROR);
    } catch (InvalidArgumentException $error) {
      self::error(422, $error->getMessage());
    } catch (DomainException $error) {
      self::error(403, $error->getMessage());
    } catch (Throwable $error) {
      error_log(date('c') . ' room=' . $context->id . ' ' . get_class($error) . ' ' . basename($error->getFile())
        . ' ' . $error->getLine() . PHP_EOL, 3, APP_ROOT . '/system_log/errors.log');
      self::error(503, 'ルームでの処理に失敗しました。');
    }
  }

  private static function verify(RoomContext $context, string $action, int $visitId): void
  {
    if (!Csrf::matches(RoomEntry::token($context, $action, $visitId))) {
      throw new DomainException('画面を開き直してから操作してください。');
    }
  }

  private static function recipient(): int
  {
    $value = $_POST['recipient_id'] ?? '0';
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    if ($id === false) {
      throw new InvalidArgumentException('ささやき先を選び直してください。');
    }
    return $id;
  }

  private static function error(int $status, string $message): void
  {
    http_response_code($status);
    echo json_encode(['code' => 1, 'errorMessage' => $message], JSON_THROW_ON_ERROR);
  }

  private static function fragment(string $name, array $values): string
  {
    ob_start();
    try {
      Room::render('parts/' . $name, $values);
      return ob_get_contents();
    } finally {
      ob_end_clean();
    }
  }

  // 取得範囲は必ずサーバーで決める。画面のIDと版番号は再送を省くためだけに使う。
  private static function updates(RoomContext $context, array $data, int $characterId): array
  {
    $result = [
      'canView' => $data['canView'], 'online' => $data['online'], 'recipients' => $data['recipients'],
      'participants' => array_column($data['participants'], 'full_name'), 'ringBell' => false,
    ];
    if ($characterId) {
      $result['replyWarning'] = $data['replyWarning'];
    }
    if (!isset($_POST['known']) || !$data['canView']) {
      $result['html'] = self::fragment('live', $data + compact('context'));
      return $result;
    }
    $known = json_decode(inputParam('known', 10000), true, 3);
    if (!is_array($known) || count($known) > 200) {
      $result['html'] = self::fragment('live', $data + compact('context'));
      return $result;
    }
    $result['membersHtml'] = self::fragment('members', $data + compact('context'));
    $latest = $known ? max(array_map('intval', array_keys($known))) : 0;
    $result['order'] = $result['added'] = $result['updated'] = [];
    foreach ($data['logs'] as $log) {
      $id = (int) $log['id'];
      $result['order'][] = $id;
      if (($known[$id] ?? null) === (int) $log['revision']) {
        continue;
      }
      $group = isset($known[$id]) ? 'updated' : 'added';
      $result[$group][] = ['id' => $id, 'html' => self::fragment('message', compact('context', 'log'))];
      if (count($result['order']) === 1 && $id > $latest && $characterId && (int) $log['character_id'] !== $characterId) {
        $result['ringBell'] = true;
      }
    }
    return $result;
  }
}
