'use strict';

async function loadLetterNews(container) {
  try {
    const response = await fetch(container.dataset.letterNews);
    if (!response.ok) {
      throw new Error();
    }
    container.innerHTML = await response.text();
  } catch {
    container.textContent = 'error';
  }
}

document.querySelectorAll('[data-letter-news]').forEach(loadLetterNews);
