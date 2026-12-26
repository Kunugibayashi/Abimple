'use strict';

// 文字の変換中を除き、入力欄でのEnterキーによるフォームの誤送信を防ぐ。
document.addEventListener('keydown', event => {
  if (event.key === 'Enter' && !event.isComposing && event.target instanceof HTMLInputElement &&
      !['button', 'submit', 'reset', 'file', 'image'].includes(event.target.type)) {
    event.preventDefault();
  }
});
