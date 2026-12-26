'use strict';

const menu = document.getElementById('id-site-menu');
const menuButton = document.querySelector('.menu-button');

// サイトメニューを開閉し、開いたときは先頭のボタンにフォーカスを移す。
function setMenuOpen(isOpen, animate = false) {
  const panel = jQuery(menu).stop(true, true);
  menuButton.setAttribute('aria-expanded', String(isOpen));
  if (animate) {
    // 開閉中だけjQueryで表示を制御し、完了後は画面幅に応じたCSSに戻す。
    if (isOpen) {
      menu.classList.add('is-open');
      panel.hide();
    }
    // 開閉後の状態を確定し、jQueryが設定した表示指定を外す。
    panel.toggle('slow', () => {
      menu.classList.toggle('is-open', isOpen);
      menu.style.removeProperty('display');
      if (isOpen) menu.scrollTop = 0;
    });
  } else {
    menu.classList.toggle('is-open', isOpen);
  }
  if (isOpen) {
    menu.scrollTop = 0;
    menu.querySelector('button')?.focus({preventScroll: true});
  }
}

const mobile = window.matchMedia('(max-width: 46rem)');
const groups = [...menu.querySelectorAll('.menu-group')];
let dropdown;

// 指定したグループの項目を開閉し、見出しボタンの状態も更新する。
function expandGroup(group, open, animate = false) {
  group.querySelector('button').setAttribute('aria-expanded', String(open));
  const items = jQuery(group.querySelector('.menu-items')).stop(true, true);
  if (animate) items.toggle('slow');
  else items.toggle(open);
}

// 画面幅とCSSの設定に合わせて、メニューと各グループの開閉状態を初期化する。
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

  // 見出しを押すとそのグループを開閉し、ドロップダウン表示では他のグループを閉じる。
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

// 狭い画面では、メニューボタンでサイトメニューを開閉する。
menuButton.addEventListener('click', () => {
  if (mobile.matches) setMenuOpen(menuButton.getAttribute('aria-expanded') !== 'true', true);
});

// ドロップダウンや狭い画面のメニューを閉じる。
function closeMenu() {
  if (dropdown) {
    for (const group of groups) expandGroup(group, false);
  }
  if (menu.classList.contains('is-open')) {
    setMenuOpen(false);
    menuButton.focus();
  }
}

// Escキーでメニューを閉じ、操作ボタンにフォーカスを戻す。
document.addEventListener('keydown', event => {
  if (event.key !== 'Escape') return;
  if (dropdown) menu.querySelector('[aria-expanded="true"]')?.focus();
  closeMenu();
});

// リンクまたはメニューの外側を押したときにメニューを閉じる。
document.addEventListener('click', event => {
  if (event.target.closest('a') || !event.target.closest('.menu, .menu-button')) closeMenu();
});

// ウィンドウからフォーカスが外れたら、ドロップダウンを閉じる。
window.addEventListener('blur', () => {
  if (dropdown) closeMenu();
});
