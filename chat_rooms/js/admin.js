'use strict';

for (const button of document.querySelectorAll('.preview-button')) {
  const group = button.closest('fieldset');
  const preview = group.querySelector('.game-preview');
  const field = group.querySelector('textarea');

  // 入力内容が変わったら古いプレビューを消す。
  field.addEventListener('input', () => { preview.textContent = ''; });

  // 山札やおみくじの内容を一覧でプレビューし、HTMLを含む場合はサーバーで整形する。
  button.addEventListener('click', async () => {
    const text = field.value.trim();
    let rows;
    if (button.dataset.game === 'deck') {
      // カードごとに使用状況を表示し、書式が違うものにはエラーを付ける。
      rows = text ? text.split(',').map(item => {
        const card = item.trim();
        const match = /^(?:([01])#)?([^#]+)$/s.exec(card);
        if (!match || !match[2].trim()) return '［形式エラー］' + card;
        return (match[1] === '1' ? '［済］' : '［未］') + match[2].trim();
      }) : [];
    } else {
      // おみくじの各項目の前後の空白を取り、空の項目を除く。
      rows = text.split(',').map(item => item.trim()).filter(Boolean)
        // 残った項目に1から順に番号を付ける。
        .map((item, index) => '［' + (index + 1) + '］' + item);
    }
    const content = rows.join('\n');
    preview.textContent = content || '内容が設定されていません。';
    if (!content.includes('<')) return;
    const data = new URLSearchParams({
      operation: 'preview', token: button.form.elements.token.value, rows: JSON.stringify(rows),
    });
    try {
      const response = await fetch(button.form.action, {method: 'POST', body: data});
      if (response.ok) {
        const html = await response.json();
        if (preview.textContent === content) preview.innerHTML = html;
      }
    } catch {
      // 通信できなかった場合は文字列のまま表示する。
    }
  });
}
