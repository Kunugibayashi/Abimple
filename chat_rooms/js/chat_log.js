'use strict';

const chatForm = document.getElementById('id-chat-form');
const live = document.getElementById('id-room-live');
const logError = document.getElementById('id-log-error');
const recipient = document.getElementById('id-recipient');
const bell = document.getElementById('id-bell');
const bellSound = bell ? new Audio(bell.dataset.sound) : null;

if (bellSound) bellSound.volume = 0.5;

// ベル通知が有効なときだけ、通知音を先頭から再生する。
function ringBell() {
  // 既存のルーム独自テンプレートではチェックボックスも利用できる。
  if (!bell || (bell.type === 'checkbox' ? !bell.checked : bell.value !== 'on')) return;
  bellSound.currentTime = 0;
  // ブラウザーの自動再生制限がある場合もログ更新を続ける。
  bellSound.play().catch(() => {});
}

// 選択した宛先に合わせて送信ボタンを「発言」と「ささやく」で切り替える。
function updateSpeakLabel() {
  if (!recipient) return;
  const button = chatForm.querySelector('button[type="submit"]');
  button.textContent = recipient.value === '0' ? '発言' : 'ささやく';
}

recipient?.addEventListener('change', updateSpeakLabel);
updateSpeakLabel();

// 参加者に合わせてささやき先の一覧を更新し、選択中の相手がいれば選択を保つ。
function updateRecipients(people) {
  if (!recipient) return;
  const current = recipient.value;
  const options = [new Option('なし', '0')];
  for (const person of people) {
    options.push(new Option(person.full_name, String(person.character_id)));
  }
  // 選択中の相手が退室しても、全員向けの送信に切り替えない。
  const hasRecipient = options.some(option => option.value === current);
  if (!hasRecipient) {
    options.push(new Option('宛先を選び直してください', '-1'));
  }
  recipient.replaceChildren(...options);
  recipient.value = hasRecipient ? current : '-1';
  updateSpeakLabel();
}

// 表示中のログとサーバー側の変更を照合するための一覧を作る。
function revisions() {
  const records = document.querySelectorAll('#id-log-records > article');

  // ログIDをキーにして更新番号を数値で記録する。
  return Object.fromEntries(Array.from(records, row => [row.dataset.logId, Number(row.dataset.revision)]));
}

// 閲覧者数、参加者、宛先を更新し、受信内容に応じてログ全体または変更分を反映する。
function updateLogs(result) {
  if (result.canView === false) {
    // 閲覧できなくなったら、拡張機能の操作欄と現行ログのダウンロードリンクを取り除く。
    document.querySelectorAll('.extension-panel, a[href*="download_current_log.php"]').forEach(node => node.remove());
  }
  const viewers = document.getElementById('id-viewers');
  if (viewers) {
    viewers.hidden = result.online === null;
    document.getElementById('id-onlinecount').textContent = result.online ?? '';
  }
  updateRecipients(result.recipients);
  if (result.html !== undefined) {
    live.innerHTML = result.html;
    if (chatForm) showLogSettings();
    return;
  }
  live.querySelector('.room-members').outerHTML = result.membersHtml;
  const records = document.getElementById('id-log-records');

  // 更新のない行を再利用するため、ログIDと表示中の行を対応付ける。
  const rows = new Map(Array.from(records.children, row => [Number(row.dataset.logId), row]));
  for (const change of [...result.added, ...result.updated]) {
    const template = document.createElement('template');
    template.innerHTML = change.html;
    rows.set(change.id, template.content.firstElementChild);
  }
  if (result.added.length || result.updated.length || records.children.length !== result.order.length) {
    // サーバーが指定した順にログを並べ、表示対象から外れた行を除く。
    records.replaceChildren(...result.order.map(id => rows.get(id)));
  }
  document.getElementById('id-empty-log').hidden = result.order.length > 0;
  if (result.ringBell) ringBell();
}
