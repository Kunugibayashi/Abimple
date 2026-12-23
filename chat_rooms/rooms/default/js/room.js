'use strict';

const fields = document.querySelector('.entry-form').elements;
fields.character_id.addEventListener('change', () => {
  const selected = fields.character_id.selectedOptions[0];
  fields.color.value = selected.dataset.color;
  fields.background_color.value = selected.dataset.background;
  for (const field of [fields.color, fields.background_color]) field.dispatchEvent(new Event('input'));
});
