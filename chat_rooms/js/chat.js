'use strict';

const backup = document.getElementById('id-backup-mes');
const draft = chatForm.elements.message;

// 通常チャットと拡張機能専用画面で、退室前に確認する。
const exitDialog = document.getElementById('id-exit-dialog');
if (exitDialog) {
  const exitForm = exitDialog.closest('form');
  const confirmButton = exitDialog.querySelector('.exit-confirm');

  // 開いたときは「キャンセル」にフォーカスし、Escでも閉じられるようにする。
  exitForm.querySelector('.exit-button').addEventListener('click', () => exitDialog.showModal());
  exitDialog.querySelector('button[type="button"]').addEventListener('click', () => exitDialog.close());

  // 確認画面の「退室する」を押したときだけ、選択中の退室メッセージ設定を送信する。
  exitForm.addEventListener('submit', event => {
    if (!exitDialog.open || event.submitter !== confirmButton) {
      event.preventDefault();
      return;
    }
    exitDialog.close();
  });
}

// 発言欄が空のときだけ、送信前に控えた本文を復元する。
document.getElementById('id-restore-message').addEventListener('click', () => {
  if (draft.value !== '') {
    showChatError(resultArea, '復元する場合は発言欄を空にしてください。');
    return;
  }
  draft.value = backup.value;
  resultArea.textContent = '';
  draft.focus();
});

// 宛先と本文を確認し、復元用に本文を残してから発言を送信する。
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

// 文字色と背景色の変更を送信する。
document.getElementById('id-color-form').addEventListener('submit', event => {
  event.preventDefault();
  communicate(event.target.action, new FormData(event.target), 'color');
});

// 現在の参加者からささやき先の一覧を取得し直す。
document.getElementById('id-update-recipients')?.addEventListener('click', event => {
  const {url, token} = event.currentTarget.dataset;
  communicate(url, new URLSearchParams({token}), 'recipients');
});

// 文字の変換中を除き、Ctrl＋Enter または Command＋Enter で発言を送信する。
draft.addEventListener('keydown', event => {
  if ((event.ctrlKey || event.metaKey) && event.key === 'Enter' && !event.isComposing) {
    event.preventDefault();
    chatForm.requestSubmit();
  }
});

const chatMenus = document.querySelectorAll('.chat-menu');

// 高さ調整した発言欄の外にもメニューを開けるよう、画面内で見出しの下に配置する。
function positionChatMenu(menu) {
  const bar = menu.closest('.chat-title') ?? menu.parentElement;
  const bottom = bar.getBoundingClientRect().bottom;
  const right = menu.getBoundingClientRect().right;
  menu.style.setProperty('--menu-top', Math.max(0, bottom) + 'px');
  menu.style.setProperty('--menu-right', (document.documentElement.clientWidth - right) + 'px');
}

for (const menu of chatMenus) {
  // toggle の通知は初回の描画より遅れることがあるため、開く直前に位置を決める。
  menu.querySelector('summary').addEventListener('click', () => {
    if (!menu.open) positionChatMenu(menu);
  });

  // 別のメニューを開いたときは閉じ、内部の操作では開いたままにする。
  menu.addEventListener('toggle', () => {
    if (!menu.open) return;
    positionChatMenu(menu);
    for (const other of chatMenus) {
      if (other !== menu) other.open = false;
    }
  });
}

// 抽選中にボタンが無効になってフォーカスが外れても、Escで閉じて見出しに戻す。
document.addEventListener('keydown', event => {
  if (event.key !== 'Escape' || event.defaultPrevented || event.isComposing) return;
  const menu = document.querySelector('.chat-menu[open]');
  if (!menu) return;
  menu.open = false;
  menu.querySelector('summary').focus();
});

// メニュー外を押したときや、キーボード操作で外に移動したときは閉じる。
function closeOtherChatMenus(event) {
  for (const menu of chatMenus) {
    if (menu.open && !menu.contains(event.target)) menu.open = false;
  }
}
document.addEventListener('click', closeOtherChatMenus);
document.addEventListener('focusin', closeOtherChatMenus);

// 画面幅やヘッダーの折り返しが変わったときに表示位置を合わせる。
function alignChatMenus() {
  for (const menu of chatMenus) {
    if (menu.open) positionChatMenu(menu);
  }
}
window.addEventListener('resize', alignChatMenus);
document.getElementById('id-chat-controls')?.addEventListener('scroll', alignChatMenus);
