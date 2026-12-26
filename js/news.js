'use strict';

// 各欄に指定されたURLから新着情報を取得して表示する。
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
