'use strict';

document.querySelector('.game-actions').addEventListener('submit', async event => {
  event.preventDefault();
  const form = event.target;
  const button = form.querySelector('button');
  if (button.disabled || stopped) return;
  const data = new FormData(form);
  button.disabled = true;
  resultArea.textContent = '';
  const refreshOnError = form.matches('.deck-form, .reset-deck-form');
  await communicate(form.action, data, 'game', {refreshOnError});
  button.disabled = stopped;
});
