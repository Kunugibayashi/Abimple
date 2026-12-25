'use strict';

let stopped = false;
let pending = Promise.resolve();
const resultArea = document.getElementById('id-result-mes');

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

function disconnect() {
  stopped = true;
  clearInterval(timer);
  clearInterval(logTimer);
  live.replaceChildren();
  document.querySelectorAll('.extension-panel').forEach(panel => panel.remove());
  document.getElementById('id-log-records')?.replaceChildren();
  document.getElementById('id-viewers')?.remove();
  updateRecipients([]);
  if (!chatForm) return;
  for (const button of document.querySelectorAll('button[type="submit"]')) button.disabled = true;
}

function markPresenceUnavailable(operation) {
  if (operation !== 'presence') return;
  const online = document.getElementById('id-onlinecount');
  if (online) online.textContent = '―';
}

// 先行する送信・更新を反映してから、次の差分を問い合わせる。
function communicate(url, data, operation = 'logs', {refreshOnError = false} = {}) {
  const target = ['logs', 'presence'].includes(operation) ? logError : resultArea;
  pending = pending.then(async () => {
    if (stopped) return;
    const refresh = ['logs', 'speak', 'game'].includes(operation);
    if (refresh && chatForm) data.set('limit', document.getElementById('id-lognum').value);
    if (refresh && document.getElementById('id-log-records')) {
      data.set('known', JSON.stringify(revisions()));
    }
    const controller = new AbortController();
    const timeout = setTimeout(() => controller.abort(), 12000);
    try {
      const response = await fetch(url, {method: 'POST', body: data, signal: controller.signal});
      if (response.status === 403 || response.status === 404) disconnect();
      const result = await response.json();
      if (!response.ok || result.code !== 0) {
        markPresenceUnavailable(operation);
        showChatError(target, result.errorMessage);
        // 山札の操作は再送せず、エラーを残したままログだけを更新する。
        if (refreshOnError && !stopped) reloadLogs();
        return;
      }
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
      showChatError(target, ['speak', 'game'].includes(operation)
        ? '発言の送信結果を確認できません。ログを確認してください。'
        : stopped ? 'ルームトップから開き直してください。' : '通信できません。再度お試しください。');
    } finally {
      clearTimeout(timeout);
    }
  });
  return pending;
}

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
function showLogSettings() {
  const heading = live.querySelector('.chat-log h2');
  if (!heading) return;
  let status = heading.querySelector('#id-log-settings');
  if (!status) {
    status = document.createElement('small');
    status.id = 'id-log-settings';
    heading.append('　', status);
  }
  const seconds = document.getElementById('id-logsec').value;
  status.textContent = 'ログ表示' + document.getElementById('id-lognum').value + '行　ログ更新'
    + seconds + '秒' + (seconds === '0' ? '（手動）' : '');
}

function scheduleLogs() {
  clearInterval(logTimer);
  const seconds = Number(document.getElementById('id-logsec').value);
  if (seconds > 0 && !stopped) logTimer = setInterval(refreshLogs, seconds * 1000);
}

const guest = live.dataset.watch === 'guest';
const timer = setInterval(chatForm ? keepPresence : refreshLogs, guest ? 60000 : 15000);
if (guest && document.getElementById('id-viewers')) {
  logTimer = setInterval(() => {
    const data = new URLSearchParams({token: live.dataset.token, presence_only: '1'});
    communicate(live.dataset.url, data, 'presence');
  }, 30000);
}
if (chatForm) {
  showLogSettings();
  scheduleLogs();
  document.getElementById('id-logsec').addEventListener('change', () => {
    showLogSettings();
    refreshLogs();
    scheduleLogs();
  });
  document.getElementById('id-lognum').addEventListener('change', () => {
    showLogSettings();
    refreshLogs();
  });
}

function reloadLogs() {
  refreshLogs();
  scheduleLogs();
}

document.getElementById('id-refresh-logs')?.addEventListener('click', reloadLogs);
window.addEventListener('pageshow', event => {
  if (event.persisted) refreshLogs();
});
