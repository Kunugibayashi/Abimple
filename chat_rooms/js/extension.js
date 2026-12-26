'use strict';

// 拡張機能の操作を送信し、成功時は処理結果を通知してログを更新する。
// 操作欄の form[data-extension] は通常発言と同じ退避欄とエラー欄を使う。
document.addEventListener('submit', async event => {
  const form = event.target;
  if (!form.matches('.extension-panel form[data-extension]')) return;
  event.preventDefault();
  if (stopped || form.dataset.pending) return;
  const data = new FormData(form, event.submitter);
  if (form.hasAttribute('data-message')) {
    backup.value = draft.value;
    data.set('message', draft.value);
    draft.value = '';
  }
  form.dataset.pending = '1';
  resultArea.textContent = '';
  try {
    const response = await fetch(form.action, {method: 'POST', body: data});
    const result = await response.json();
    if (!response.ok || result.code !== 0) {
      if (response.status === 403 || response.status === 404) {
        form.closest('.extension-panel')?.remove();
        await refreshLogs();
      }
      showChatError(resultArea, result.errorMessage);
      return;
    }
    form.dispatchEvent(new CustomEvent('extension-result', {detail: result.data}));
    await refreshLogs();
  } catch {
    showChatError(resultArea, '処理結果を確認できません。ログを確認してください。');
  } finally {
    delete form.dataset.pending;
  }
});
