'use strict';

const menu = document.getElementById('id-site-menu');
const menuButton = document.querySelector('.menu-button');

function setMenuOpen(isOpen, animate = false) {
  const panel = jQuery(menu).stop(true, true);
  menuButton.setAttribute('aria-expanded', String(isOpen));
  if (animate) {
    // 開閉中だけjQueryで表示を制御し、完了後は画面幅に応じたCSSに戻す。
    if (isOpen) {
      menu.classList.add('is-open');
      panel.hide();
    }
    panel.toggle('slow', () => {
      menu.classList.toggle('is-open', isOpen);
      menu.style.removeProperty('display');
    });
  } else {
    menu.classList.toggle('is-open', isOpen);
  }
  if (isOpen) menu.querySelector('button')?.focus();
}

const mobile = window.matchMedia('(max-width: 46rem)');
const groups = [...menu.querySelectorAll('.menu-group')];
let dropdown;

function expandGroup(group, open, animate = false) {
  group.querySelector('button').setAttribute('aria-expanded', String(open));
  const items = jQuery(group.querySelector('.menu-items')).stop(true, true);
  if (animate) items.toggle('slow');
  else items.toggle(open);
}

function resetGroups() {
  dropdown = getComputedStyle(menu).getPropertyValue('--dropdown').trim() === '1';
  jQuery(menu).stop(true, true);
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
      for (const other of groups) if (other !== group) expandGroup(other, false);
    }
    expandGroup(group, open, true);
  });
}

document.body.classList.add('menu-ready');
resetGroups();
mobile.addEventListener('change', resetGroups);
menuButton.addEventListener('click', () => {
  if (mobile.matches) setMenuOpen(menuButton.getAttribute('aria-expanded') !== 'true', true);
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
