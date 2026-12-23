'use strict';

document.addEventListener('keydown', event => {
  if (event.key === 'Enter' && !event.isComposing && event.target instanceof HTMLInputElement &&
      !['button', 'submit', 'reset', 'file', 'image'].includes(event.target.type)) {
    event.preventDefault();
  }
});
