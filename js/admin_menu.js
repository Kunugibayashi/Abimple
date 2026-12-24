'use strict';

// 広い画面ではメニューを畳んで、一覧に使える幅を広げる。
jQuery(function ($) {
  const mobile = window.matchMedia('(max-width: 46rem)');
  const button = $('.admin-site .menu-button');
  const site = $('.admin-site');
  function resetMenu() {
    site.removeClass('menu-collapsed');
    $('#id-site-menu').removeClass('is-open');
    button.attr('aria-expanded', String(!mobile.matches));
  }
  mobile.addEventListener('change', resetMenu);
  resetMenu();
  button.on('click', function () {
    if (mobile.matches) return;
    site.toggleClass('menu-collapsed');
    button.attr('aria-expanded', String(!site.hasClass('menu-collapsed')));
  });
});
