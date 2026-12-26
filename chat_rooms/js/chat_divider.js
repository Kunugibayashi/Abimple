'use strict';

{
  const divider = document.getElementById('id-chat-divider');
  const layout = divider.parentElement;
  const controls = document.getElementById('id-chat-controls') ?? layout.querySelector('.watch-controls');
  const viewerBar = layout.querySelector(':scope > .room-links');
  const heightLabel = divider.getAttribute('aria-label').replace(/の高さ$/, '');
  const style = getComputedStyle(layout);
  // 共通JSのパスで設置先を区別し、全ルームで同じ割合を使う。更新日時はキーに含めない。
  const storageKey = 'abimple:chat-divider:' + new URL(document.currentScript.src).pathname;
  let ratio = null;
  let grabOffset = 0;
  let dragChanged = false;

  // 手動で調整した割合だけを保存する。保存できない環境では、この画面内だけで保持する。
  function saveRatio() {
    if (ratio === null) return;
    try {
      localStorage.setItem(storageKey, String(ratio));
    } catch {
      // ブラウザの保存制限があっても高さの調整は続けられる。
    }
  }

  // 前回の割合を復元する。未設定や無効な値の場合は、上部の内容に応じた高さに戻す。
  function restoreRatio() {
    let saved;
    try {
      saved = Number(localStorage.getItem(storageKey));
    } catch {
      return;
    }
    if (saved > 0 && saved < 1) {
      ratio = saved;
    } else if (ratio !== null) {
      ratio = null;
      controls.classList.remove('is-resized');
      controls.style.removeProperty('height');
    }
  }

  // 分割線と余白を除く高さを、画面の回転やサイズ変更後も同じ割合で分ける。
  function resize(height) {
    const padding = parseFloat(style.paddingTop) + parseFloat(style.paddingBottom);
    const total = Math.floor(layout.clientHeight - padding - divider.offsetHeight);
    if (total <= 0) return;
    // 閲覧者数が操作欄の外にある画面でも、区切り線の位置を上端から同じ割合にする。
    const barHeight = viewerBar?.offsetHeight ?? 0;
    const minimum = Math.min(96, Math.floor(total * 0.25));
    const maximum = total - Math.min(192, Math.ceil(total * 0.6));
    if (height !== undefined) {
      ratio = Math.max(minimum, Math.min(maximum, height + barHeight)) / total;
    }
    if (ratio === null) {
      controls.style.setProperty('--chat-controls-limit', (maximum - barHeight) + 'px');
    } else {
      controls.classList.add('is-resized');
      controls.style.height = (Math.round(Math.max(minimum, Math.min(maximum, total * ratio))) - barHeight) + 'px';
    }
    const current = controls.offsetHeight + barHeight;
    divider.setAttribute('aria-valuemin', Math.min(minimum, current));
    divider.setAttribute('aria-valuemax', maximum);
    divider.setAttribute('aria-valuenow', current);
    divider.setAttribute('aria-valuetext', heightLabel + ' ' + Math.round(100 * current / total) + '％');
  }

  // 分割線をつかんだ位置を記録し、線の外に移動してもドラッグを続けられるようにする。
  divider.addEventListener('pointerdown', event => {
    if (event.button !== 0 || !event.isPrimary) return;
    grabOffset = event.clientY - divider.getBoundingClientRect().top;
    divider.setPointerCapture(event.pointerId);
  });

  // ドラッグ中の分割線の位置に合わせて上部の高さを変える。
  divider.addEventListener('pointermove', event => {
    if (!event.isPrimary || !divider.hasPointerCapture(event.pointerId)) return;
    const previous = ratio;
    resize(event.clientY - grabOffset - controls.getBoundingClientRect().top);
    if (ratio !== previous) dragChanged = true;
  });

  // ドラッグを終えたときに一度だけ保存する。
  divider.addEventListener('lostpointercapture', () => {
    if (dragChanged) saveRatio();
    dragChanged = false;
  });

  // 上下の矢印キーで上部の高さを10ピクセルずつ変える。
  divider.addEventListener('keydown', event => {
    if (event.key !== 'ArrowUp' && event.key !== 'ArrowDown') return;
    event.preventDefault();
    resize(controls.offsetHeight + (event.key === 'ArrowUp' ? -10 : 10));
    saveRatio();
  });

  // 別タブのルームで調整した場合や、ブラウザの「戻る」で復帰した場合も最新の割合に合わせる。
  function syncRatio() {
    if (dragChanged) return;
    restoreRatio();
    resize();
  }

  window.addEventListener('storage', event => {
    if (event.key === storageKey || event.key === null) syncRatio();
  });
  window.addEventListener('pageshow', event => {
    if (event.persisted) syncRatio();
  });

  // 画面や操作欄の大きさが変わったら、上部とログの高さを再計算する。
  const observer = new ResizeObserver(() => resize());
  observer.observe(layout);
  observer.observe(divider);
  if (viewerBar) observer.observe(viewerBar);
  // 簡易表示への切り替えなどで自動の高さが変わったときにも現在値を更新する。
  observer.observe(controls);
  syncRatio();
}
