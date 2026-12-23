'use strict';

for (const code of document.querySelectorAll('[data-color-code]')) {
  const picker = code.nextElementSibling;
  code.addEventListener('input', () => {
    if (/^#[0-9a-f]{6}$/i.test(code.value)) picker.value = code.value;
  });
  picker.addEventListener('input', () => { code.value = picker.value; });
}
