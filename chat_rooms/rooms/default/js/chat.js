'use strict';

const backup = document.getElementById('id-backup-mes');
const draft = chatForm.elements.message;
document.getElementById('id-restore-message').addEventListener('click', () => {
  if (draft.value !== '') {
    showChatError(resultArea, '復元する場合は発言欄を空にしてください。');
    return;
  }
  draft.value = backup.value;
  resultArea.textContent = '';
  draft.focus();
});

chatForm.addEventListener('submit', async event => {
  event.preventDefault();
  const button = chatForm.querySelector('button[type="submit"]');
  if (button.disabled || stopped) return;
  if (recipient?.value === '-1') {
    showChatError(resultArea, 'ささやき先を選び直してください。');
    return;
  }
  const message = draft.value.trim();
  if (!message) {
    showChatError(resultArea, '発言する場合は発言欄に文字を入力してください。');
    return;
  }
  const data = new FormData(chatForm);
  const colors = document.getElementById('id-color-form').elements;
  data.set('color', colors.color.value);
  data.set('background_color', colors.background_color.value);
  backup.value = message;
  draft.value = '';
  button.disabled = true;
  resultArea.textContent = '';
  await communicate(chatForm.action, data, 'speak');
  button.disabled = stopped;
});

document.getElementById('id-color-form').addEventListener('submit', event => {
  event.preventDefault();
  communicate(event.target.action, new FormData(event.target), 'color');
});

document.getElementById('id-update-recipients')?.addEventListener('click', event => {
  const {url, token} = event.currentTarget.dataset;
  communicate(url, new URLSearchParams({token}), 'recipients');
});

draft.addEventListener('keydown', event => {
  if ((event.ctrlKey || event.metaKey) && event.key === 'Enter' && !event.isComposing) {
    event.preventDefault();
    chatForm.requestSubmit();
  }
});

document.getElementById('id-display-mode').addEventListener('click', event => {
  const compact = document.body.classList.toggle('is-compact');
  event.currentTarget.setAttribute('aria-pressed', String(compact));
  event.currentTarget.textContent = compact ? '通常表示' : '簡易表示';
});
