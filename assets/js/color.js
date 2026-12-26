'use strict';

for (const code of document.querySelectorAll('[data-color-code]')) {
  const picker = code.nextElementSibling;

  // 「#」に続く6桁の色コードを色選択欄に反映する。
  code.addEventListener('input', () => {
    if (/^#[0-9a-f]{6}$/i.test(code.value)) picker.value = code.value;
  });

  // 色選択欄で選んだ色をコード欄に反映する。
  picker.addEventListener('input', () => { code.value = picker.value; });
}
