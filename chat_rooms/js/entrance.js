'use strict';

let reloadTimer;

// ルーム一覧の表示中は1分後の再読み込みを予約し、非表示の間は予約を解除する。
function scheduleReload() {
  clearTimeout(reloadTimer);
  if (!document.hidden) {
    // 再読み込みの直前に、ページがまだ表示されているか確認する。
    reloadTimer = setTimeout(() => {
      if (!document.hidden) location.reload();
    }, 60000);
  }
}
document.addEventListener('visibilitychange', scheduleReload);
scheduleReload();
