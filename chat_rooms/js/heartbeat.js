'use strict';

let stopped = false;
let pending = Promise.resolve();
const resultArea = document.getElementById('id-result-mes');

const replyWarning = document.getElementById('id-reply-warning');
let replyWarningTimer;

// 入室時・通信成功時に本人の計測時間を同期する。手動更新でも入室維持の通信で受け取れる。
function syncReplyWarning(state) {
  if (!replyWarning || !chatForm) return;
  clearTimeout(replyWarningTimer);
  const started = state ? Date.now() - state.elapsed * 1000 : null;

  // 期限までは警告を隠し、期限後は経過した分数だけを更新する。
  function showElapsedMinutes() {
    const elapsed = state ? Math.max(0, Date.now() - started) : 0;
    const minutes = Math.floor(elapsed / 60000);
    const visible = state !== null && minutes >= state.minutes;
    chatForm.elements.message.classList.toggle('is-reply-overdue', visible);
    replyWarning.hidden = !visible;
    const message = visible ? '■ 相手の発言から' + minutes + '分が経過しています。' : '';
    if (replyWarning.textContent !== message) replyWarning.textContent = message;
    if (state) replyWarningTimer = setTimeout(showElapsedMinutes, 60000 - elapsed % 60000);
  }

  showElapsedMinutes();
}

// 操作エラーが見切れたときだけ、上部の操作欄内で表示位置を調整する。
function showChatError(target, message) {
  target.textContent = message;
  const controls = target.closest('#id-chat-controls');
  if (!controls || target !== resultArea || !message) return;

  const bounds = target.getBoundingClientRect();
  const top = controls.getBoundingClientRect().top + controls.clientTop;
  const bottom = top + controls.clientHeight;
  if (bounds.top < top || bounds.height > controls.clientHeight) {
    controls.scrollTop += Math.floor(bounds.top - top);
  } else if (bounds.bottom > bottom) {
    controls.scrollTop += Math.ceil(bounds.bottom - bottom);
  }
}

// ルームが利用できなくなったら、定期更新を止めてログを消し、送信を無効にする。
function disconnect() {
  stopped = true;
  syncReplyWarning(null);
  clearInterval(timer);
  clearInterval(logTimer);
  live.replaceChildren();

  // 利用できなくなった拡張機能の操作欄を取り除く。
  document.querySelectorAll('.extension-panel').forEach(panel => panel.remove());
  document.getElementById('id-log-records')?.replaceChildren();
  document.getElementById('id-viewers')?.remove();
  updateRecipients([]);
  if (!chatForm) return;
  for (const button of document.querySelectorAll('button[type="submit"]')) button.disabled = true;
}

// 在室確認の通信に失敗したときは、閲覧者数を「―」にする。
function markPresenceUnavailable(operation) {
  if (operation !== 'presence') return;
  const online = document.getElementById('id-onlinecount');
  if (online) online.textContent = '―';
}

// 開いているメニューの操作結果はその場に、送信後に閉じた場合は発言欄に表示する。
function chatResultArea(operation) {
  if (operation === 'logs' || operation === 'presence') return logError;
  if (operation === 'game' || operation === 'color') {
    const panel = operation === 'game' ? '.game-actions' : '.chat-settings';
    return document.querySelector('.chat-menu[open] ' + panel + ' .menu-result') ?? resultArea;
  }
  return resultArea;
}

// 先行する送信・更新を反映してから、次の差分を問い合わせる。
function communicate(url, data, operation = 'logs', {refreshOnError = false} = {}) {
  if (operation === 'game' || operation === 'color') chatResultArea(operation).textContent = '';

  // 前の通信が終わってから送信し、操作の種類に応じて画面を更新する。
  pending = pending.then(async () => {
    if (stopped) return;
    const refresh = ['logs', 'speak', 'game'].includes(operation);
    if (refresh && chatForm) data.set('limit', document.getElementById('id-lognum').value);
    if (refresh && document.getElementById('id-log-records')) {
      data.set('known', JSON.stringify(revisions()));
    }
    const controller = new AbortController();
    // 通信が12秒以内に終わらなければ中断する。
    const timeout = setTimeout(() => controller.abort(), 12000);
    try {
      const response = await fetch(url, {method: 'POST', body: data, signal: controller.signal});
      if (response.status === 403 || response.status === 404) disconnect();
      const result = await response.json();
      const target = chatResultArea(operation);
      if (!response.ok || result.code !== 0) {
        markPresenceUnavailable(operation);
        showChatError(target, result.errorMessage);
        // 山札の操作は再送せず、エラーを残したままログだけを更新する。
        if (refreshOnError && !stopped) reloadLogs();
        return;
      }
      if ('replyWarning' in result) syncReplyWarning(result.replyWarning);
      if (['speak', 'game', 'color'].includes(operation)) scheduleLogs();
      if (refresh || (operation === 'presence' && !result.canView)) {
        updateLogs(result);
        logError.textContent = '';
      } else if (operation === 'presence' && result.online !== null) {
        document.getElementById('id-onlinecount').textContent = result.online;
      } else if (operation === 'recipients') {
        updateRecipients(result.recipients);
        target.textContent = '';
      }
      if (operation === 'color') {
        target.textContent = '文字色を変更しました。';
        refreshLogs();
      }
    } catch {
      markPresenceUnavailable(operation);
      showChatError(chatResultArea(operation), ['speak', 'game'].includes(operation)
        ? '発言の送信結果を確認できません。ログを確認してください。'
        : stopped ? 'ルームトップから開き直してください。' : '通信できません。再度お試しください。');
    } finally {
      clearTimeout(timeout);
    }
  });
  return pending;
}

// 入室中または閲覧中の画面に合わせて最新のログを取得する。
function refreshLogs() {
  const source = chatForm ?? live;
  return communicate(source.dataset.heartbeat ?? source.dataset.url, new URLSearchParams({token: source.dataset.token}));
}

// ログを手動更新にしても、入室の維持と閲覧可否の再確認は続ける。
function keepPresence() {
  const data = new URLSearchParams({token: chatForm.dataset.token, presence_only: '1'});
  return communicate(chatForm.dataset.heartbeat, data, 'presence');
}

let logTimer;

// ログの見出しに表示行数と更新間隔を表示する。
function showLogSettings() {
  const heading = document.getElementById('id-room-log-heading');
  if (!heading) return;
  let status = heading.querySelector('#id-log-settings');
  if (!status) {
    status = document.createElement('small');
    status.id = 'id-log-settings';
    heading.append(status);
  }
  const lines = document.getElementById('id-lognum').value;
  const seconds = document.getElementById('id-logsec').value;
  const linesLabel = document.createElement('strong');
  const intervalLabel = document.createElement('strong');
  linesLabel.textContent = 'ログ表示';
  intervalLabel.textContent = 'ログ更新';
  status.replaceChildren(linesLabel, lines + '行', document.createElement('br'),
    intervalLabel, seconds + '秒' + (seconds === '0' ? '（手動）' : ''));
}

// 指定した秒数で自動更新を設定し直す。0秒なら手動更新にする。
function scheduleLogs() {
  clearInterval(logTimer);
  const seconds = Number(document.getElementById('id-logsec').value);
  if (seconds > 0 && !stopped) logTimer = setInterval(refreshLogs, seconds * 1000);
}

const guest = live.dataset.watch === 'guest';
const timer = setInterval(chatForm ? keepPresence : refreshLogs, guest ? 60000 : 15000);
if (guest && document.getElementById('id-viewers')) {
  // 閲覧者数を表示する見学画面では、30秒ごとに閲覧中であることを知らせる。
  logTimer = setInterval(() => {
    const data = new URLSearchParams({token: live.dataset.token, presence_only: '1'});
    communicate(live.dataset.url, data, 'presence');
  }, 30000);
}
if (chatForm) {
  if (replyWarning) syncReplyWarning(JSON.parse(replyWarning.dataset.warning));
  showLogSettings();
  scheduleLogs();

  // 更新間隔の変更を表示に反映し、ログを取得してタイマーを設定し直す。
  document.getElementById('id-logsec').addEventListener('change', () => {
    showLogSettings();
    refreshLogs();
    scheduleLogs();
  });

  // 表示行数の変更を見出しに反映し、指定した件数でログを取得し直す。
  document.getElementById('id-lognum').addEventListener('change', () => {
    showLogSettings();
    refreshLogs();
  });
}

// ログをすぐに取得し、次の自動更新までの時間を数え直す。
function reloadLogs() {
  refreshLogs();
  scheduleLogs();
}

document.getElementById('id-refresh-logs')?.addEventListener('click', reloadLogs);

// ブラウザーの「戻る」「進む」で保存済みの画面に戻ったとき、ログを最新にする。
window.addEventListener('pageshow', event => {
  if (event.persisted) refreshLogs();
});
