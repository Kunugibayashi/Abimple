'use strict';

const roomPanel = document.querySelector('[data-room-list-url]');
let refreshTimer;
let refreshRequest;

// 画面内に残る最初のルームを基準にし、上の行の増減や高さの変化を補正する。
function visibleRoom(rows, nextRooms) {
  if (window.scrollY === 0) return null;
  for (const [id, row] of rows) {
    const bounds = row.getBoundingClientRect();
    if (bounds.top >= window.innerHeight) break;
    if (bounds.bottom > 0 && nextRooms.has(id)) return {id, top: bounds.top};
  }
  return null;
}

// ルームIDで照合し、内容が変わった行と掲載順だけを更新する。
function updateRoomList(html) {
  const template = document.createElement('template');
  template.innerHTML = html.trim();
  const next = template.content.firstElementChild;
  const current = roomPanel.querySelector('.room-list, .room-list-empty');

  // エラー画面や不完全な応答で表示中の一覧を消さない。
  if (template.content.childNodes.length !== 1 || !next?.matches('ul.room-list, p.room-list-empty')) return;
  if (current.isEqualNode(next)) return;

  const nextRooms = new Map();
  for (const row of next.children) {
    const id = row.dataset.roomId;
    if (!id || nextRooms.has(id) || !row.matches('li[data-room-id]')) return;
    nextRooms.set(id, row);
  }
  if (next.matches('ul') && !nextRooms.size) return;

  // 0件と1件以上の切り替えでは、案内文と一覧を入れ替える。
  if (!current.matches('ul') || !next.matches('ul')) {
    current.replaceWith(next);
    return;
  }

  const rows = new Map(Array.from(current.children, row => [row.dataset.roomId, row]));
  const anchor = visibleRoom(rows, nextRooms);
  const activeLink = document.activeElement;
  const activeRoom = activeLink.closest('li[data-room-id]')?.dataset.roomId;

  for (const [id, row] of rows) {
    if (!nextRooms.has(id)) row.remove();
  }
  let position = current.firstElementChild;
  for (const [id, incoming] of nextRooms) {
    const row = rows.get(id) ?? incoming;
    if (!row.isEqualNode(incoming)) row.replaceChildren(...incoming.childNodes);
    if (row !== position) current.insertBefore(row, position);
    position = row.nextElementSibling;
  }

  // キーボード操作中のリンクと、更新直前に見ていたルームの位置を保つ。
  if (nextRooms.has(activeRoom) && document.activeElement !== activeLink) {
    const selector = activeLink.target === '_blank' ? 'a[target="_blank"]' : 'a';
    rows.get(activeRoom).querySelector(selector)?.focus({preventScroll: true});
  }
  if (anchor) {
    const offset = rows.get(anchor.id).getBoundingClientRect().top - anchor.top;
    if (offset) window.scrollBy(0, offset);
  }
}

// サイトトップと同じ一覧を取得する。通信に失敗したらそのまま次の更新を待つ。
async function refreshRoomList() {
  if (document.hidden || refreshRequest) return;
  const controller = new AbortController();
  refreshRequest = controller;
  const timeout = setTimeout(() => controller.abort(), 12000);
  try {
    const response = await fetch(roomPanel.dataset.roomListUrl, {
      signal: controller.signal, cache: 'no-store', redirect: 'error'
    });
    if (!response.ok) return;
    const html = await response.text();
    if (!document.hidden && !controller.signal.aborted) updateRoomList(html);
  } catch {
    // 通信の中断時も、現在の一覧とスクロール位置を維持する。
  } finally {
    clearTimeout(timeout);
    refreshRequest = null;
  }
}

// 表示中だけ60秒ごとに更新し、タブを隠したときは通信も中断する。
function scheduleRoomRefresh() {
  clearInterval(refreshTimer);
  if (document.hidden) {
    refreshRequest?.abort();
  } else {
    refreshTimer = setInterval(refreshRoomList, 60000);
  }
}

document.addEventListener('visibilitychange', scheduleRoomRefresh);
scheduleRoomRefresh();
