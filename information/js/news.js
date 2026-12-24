'use strict';

async function loadInformationNews() {
  const container = document.getElementById('id-information-contents');
  try {
    const response = await fetch(container.dataset.url);
    if (!response.ok) {
      throw new Error();
    }
    container.innerHTML = await response.text();
  } catch {
    container.textContent = 'error';
  }
}

loadInformationNews();
