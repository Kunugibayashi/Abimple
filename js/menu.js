'use strict';

const menu = document.getElementById('site-menu');
const menuButton = document.querySelector('.menu-button');
const mainFrame = document.getElementById('index-top');

function setMenuOpen(isOpen) {
  menuButton.setAttribute('aria-expanded', String(isOpen));
  menu.classList.toggle('is-open', isOpen);
  if (isOpen) menu.querySelector('a')?.focus();
}

for (const heading of menu.querySelectorAll(':scope > h2')) {
  const items = [];
  for (let item = heading.nextElementSibling; item?.matches('a, span'); item = item.nextElementSibling) {
    items.push(item);
  }
  const button = document.createElement('button');
  button.type = 'button';
  button.textContent = heading.textContent;
  button.setAttribute('aria-expanded', 'true');
  heading.replaceChildren(button);
  heading.addEventListener('click', () => {
    const collapse = button.getAttribute('aria-expanded') === 'true';
    button.setAttribute('aria-expanded', String(!collapse));
    for (const item of items) item.hidden = collapse;
  });
}

document.body.classList.add('menu-ready');
menuButton.addEventListener('click', () => {
  if (window.matchMedia('(max-width: 46rem)').matches) {
    setMenuOpen(!menu.classList.contains('is-open'));
  }
});
document.addEventListener('keydown', event => {
  if (event.key === 'Escape' && menu.classList.contains('is-open')) {
    setMenuOpen(false);
    menuButton.focus();
  }
});
document.addEventListener('click', event => {
  if (event.target.closest('a') && menu.classList.contains('is-open')) {
    setMenuOpen(false);
    menuButton.focus();
  }
});

function markCurrentPage() {
  const path = mainFrame.contentDocument?.location.pathname;
  for (const link of menu.querySelectorAll('a')) {
    if (link.pathname === path) link.setAttribute('aria-current', 'page');
    else link.removeAttribute('aria-current');
  }
}
mainFrame.addEventListener('load', markCurrentPage);
markCurrentPage();
