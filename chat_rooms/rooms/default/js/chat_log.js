'use strict';

const chatForm = document.getElementById('chat-form');
const live = document.getElementById('room-live');
const logError = document.getElementById('id-log-error');
const recipient = document.getElementById('recipient');
const bell = document.getElementById('bell');
const bellSound = bell ? new Audio(bell.dataset.sound) : null;

if (bellSound) bellSound.volume = 0.5;

function ringBell() {
  if (!bell?.checked) return;
  bellSound.currentTime = 0;
  // ブラウザーの自動再生制限がある場合もログ更新を続ける。
  bellSound.play().catch(() => {});
}

function updateSpeakLabel() {
  if (!recipient) return;
  const button = chatForm.querySelector('button[type="submit"]');
  button.textContent = recipient.value === '0' ? '発言' : 'ささやく';
}

recipient?.addEventListener('change', updateSpeakLabel);
updateSpeakLabel();

function updateRecipients(people) {
  if (!recipient) return;
  const current = recipient.value;
  const options = [new Option('全員に発言', '0')];
  for (const person of people) {
    options.push(new Option('ささやき　' + person.full_name, String(person.character_id)));
  }
  // 選択中の相手が退室しても、全員向けの送信に切り替えない。
  if (!options.some(option => option.value === current)) {
    options.push(new Option('宛先を選び直してください', '-1'));
  }
  recipient.replaceChildren(...options);
  recipient.value = options.some(option => option.value === current) ? current : '-1';
  updateSpeakLabel();
}

function revisions() {
  const records = document.querySelectorAll('#log-records > article');
  return Object.fromEntries(Array.from(records, row => [row.dataset.logId, Number(row.dataset.revision)]));
}

function updateLogs(result) {
  if (result.canView === false) {
    document.querySelectorAll('.extension-panel, a[href*="download_current_log.php"]').forEach(node => node.remove());
  }
  const viewers = document.getElementById('viewers');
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
  const records = document.getElementById('log-records');
  const rows = new Map(Array.from(records.children, row => [Number(row.dataset.logId), row]));
  for (const change of [...result.added, ...result.updated]) {
    const template = document.createElement('template');
    template.innerHTML = change.html;
    rows.set(change.id, template.content.firstElementChild);
  }
  if (result.added.length || result.updated.length || records.children.length !== result.order.length) {
    records.replaceChildren(...result.order.map(id => rows.get(id)));
  }
  document.getElementById('empty-log').hidden = result.order.length > 0;
  if (result.ringBell) ringBell();
}
