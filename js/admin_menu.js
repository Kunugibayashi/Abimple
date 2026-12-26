'use strict';

// 広い画面ではメニューを畳んで、一覧に使える幅を広げる。
jQuery(function ($) {
  const mobile = window.matchMedia('(max-width: 46rem)');
  const button = $('.admin-site .menu-button');
  const site = $('.admin-site');

  // 初期表示時と画面幅の切り替わり時に、管理メニューの折り畳みを解除する。
  function resetMenu() {
    site.removeClass('menu-collapsed');
  }
  mobile.addEventListener('change', resetMenu);
  resetMenu();

  // 広い画面でボタンを押すと、管理メニューを開閉する。
  button.on('click', function () {
    if (mobile.matches) return;
    site.toggleClass('menu-collapsed');
    button.attr('aria-expanded', String(!site.hasClass('menu-collapsed')));
  });
});
