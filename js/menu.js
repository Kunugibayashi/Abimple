'use strict';

const menu = document.getElementById('id-site-menu');
const menuButton = document.querySelector('.menu-button');
const mainFrame = document.getElementById('id-index-top');

function setMenuOpen(isOpen) {
  menuButton.setAttribute('aria-expanded', String(isOpen));
  menu.classList.toggle('is-open', isOpen);
  if (isOpen) menu.querySelector('button')?.focus();
}

const mobile = window.matchMedia('(max-width: 46rem)');
const groups = [...menu.querySelectorAll('.menu-group')];
let dropdown;

function expandGroup(group, open) {
  group.querySelector('button').setAttribute('aria-expanded', String(open));
  group.querySelector('.menu-items').hidden = !open;
}

function resetGroups() {
  dropdown = getComputedStyle(menu).getPropertyValue('--dropdown').trim() === '1';
  menu.classList.remove('is-open');
  menuButton.setAttribute('aria-expanded', String(!mobile.matches));
  for (const group of groups) expandGroup(group, !dropdown);
}

for (const group of groups) {
  const heading = group.querySelector('h2');
  const button = document.createElement('button');
  button.type = 'button';
  button.textContent = heading.textContent;
  heading.replaceChildren(button);
  button.addEventListener('click', () => {
    const open = button.getAttribute('aria-expanded') !== 'true';
    if (dropdown) {
      for (const other of groups) expandGroup(other, false);
    }
    expandGroup(group, open);
  });
}

document.body.classList.add('menu-ready');
resetGroups();
mobile.addEventListener('change', resetGroups);
menuButton.addEventListener('click', () => {
  if (mobile.matches) setMenuOpen(!menu.classList.contains('is-open'));
});
function closeMenu() {
  if (dropdown) {
    for (const group of groups) expandGroup(group, false);
  }
  if (menu.classList.contains('is-open')) {
    setMenuOpen(false);
    menuButton.focus();
  }
}
document.addEventListener('keydown', event => {
  if (event.key !== 'Escape') return;
  if (dropdown) menu.querySelector('[aria-expanded="true"]')?.focus();
  closeMenu();
});
document.addEventListener('click', event => {
  if (event.target.closest('a') || !event.target.closest('.menu, .menu-button')) closeMenu();
});
window.addEventListener('blur', () => {
  if (dropdown) closeMenu();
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
