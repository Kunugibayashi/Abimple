'use strict';

let reloadTimer;
function scheduleReload() {
  clearTimeout(reloadTimer);
  if (!document.hidden) {
    reloadTimer = setTimeout(() => {
      if (!document.hidden) location.reload();
    }, 60000);
  }
}
document.addEventListener('visibilitychange', scheduleReload);
scheduleReload();
