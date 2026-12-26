'use strict';

// 編集した発言の本文を送信し、保存結果をその発言の編集欄に表示する。
document.addEventListener('submit', async event => {
  const form = event.target;
  if (!form.matches('.edit-message')) return;
  event.preventDefault();
  const status = form.querySelector('[role="status"]');
  const button = form.querySelector('button');
  button.disabled = true;
  status.textContent = '';
  status.classList.remove('error');
  try {
    const response = await fetch(form.action, {method: 'POST', body: new FormData(form)});
    const result = await response.json();
    if (response.ok && result.code === 0) {
      status.textContent = '本文を保存しました。';
    } else {
      status.classList.add('error');
      status.textContent = result.errorMessage;
    }
  } catch {
    status.classList.add('error');
    status.textContent = '更新結果を確認できません。発言内容を確認してください。';
  } finally {
    button.disabled = false;
  }
});
