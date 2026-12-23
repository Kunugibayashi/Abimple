'use strict';

async function loadNews(container) {
  try {
    const response = await fetch(container.dataset.newsUrl);
    if (!response.ok) throw new Error();
    container.innerHTML = await response.text();
  } catch {
    container.textContent = 'error';
  }
}

document.querySelectorAll('[data-news-url]').forEach(loadNews);
