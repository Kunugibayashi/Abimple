'use strict';

const fields = document.querySelector('.entry-form').elements;

// 入室するキャラクターを選んだら、名簿の文字色と背景色を入力欄と色選択欄に反映する。
fields.character_id.addEventListener('change', () => {
  const selected = fields.character_id.selectedOptions[0];
  fields.color.value = selected.dataset.color;
  fields.background_color.value = selected.dataset.background;
  for (const field of [fields.color, fields.background_color]) field.dispatchEvent(new Event('input'));
});
