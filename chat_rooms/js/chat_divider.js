'use strict';

{
  const divider = document.getElementById('id-chat-divider');
  const controls = document.getElementById('id-chat-controls');
  const layout = divider.parentElement;
  const style = getComputedStyle(layout);
  let ratio = null;
  let grabOffset = 0;

  // 分割線と余白を除く高さを、画面の回転やサイズ変更後も同じ割合で分ける。
  function resize(height) {
    const padding = parseFloat(style.paddingTop) + parseFloat(style.paddingBottom);
    const total = Math.floor(layout.clientHeight - padding - divider.offsetHeight);
    if (total <= 0) return;
    const minimum = Math.min(96, Math.floor(total * 0.25));
    const maximum = total - Math.min(192, Math.ceil(total * 0.6));
    if (height !== undefined) {
      ratio = Math.max(minimum, Math.min(maximum, height)) / total;
    }
    if (ratio === null) {
      controls.style.setProperty('--chat-controls-limit', maximum + 'px');
    } else {
      controls.classList.add('is-resized');
      controls.style.height = Math.round(Math.max(minimum, Math.min(maximum, total * ratio))) + 'px';
    }
    divider.setAttribute('aria-valuemin', Math.min(minimum, controls.offsetHeight));
    divider.setAttribute('aria-valuemax', maximum);
    divider.setAttribute('aria-valuenow', controls.offsetHeight);
    divider.setAttribute('aria-valuetext', '発言欄 ' + Math.round(100 * controls.offsetHeight / total) + '％');
  }

  // 分割線をつかんだ位置を記録し、線の外に移動してもドラッグを続けられるようにする。
  divider.addEventListener('pointerdown', event => {
    if (event.button !== 0 || !event.isPrimary) return;
    grabOffset = event.clientY - divider.getBoundingClientRect().top;
    divider.setPointerCapture(event.pointerId);
  });

  // ドラッグ中の分割線の位置に合わせて発言欄の高さを変える。
  divider.addEventListener('pointermove', event => {
    if (!event.isPrimary || !divider.hasPointerCapture(event.pointerId)) return;
    resize(event.clientY - grabOffset - controls.getBoundingClientRect().top);
  });

  // 上下の矢印キーで発言欄の高さを10ピクセルずつ変える。
  divider.addEventListener('keydown', event => {
    if (event.key !== 'ArrowUp' && event.key !== 'ArrowDown') return;
    event.preventDefault();
    resize(controls.offsetHeight + (event.key === 'ArrowUp' ? -10 : 10));
  });

  // 画面や操作欄の大きさが変わったら、発言欄とログの高さを再計算する。
  const observer = new ResizeObserver(() => resize());
  observer.observe(layout);
  observer.observe(divider);
  // 簡易表示への切り替えなどで自動の高さが変わったときにも現在値を更新する。
  observer.observe(controls);
  resize();
}
