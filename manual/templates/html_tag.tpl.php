<article class="panel">
  <h1>使用可能タグ</h1>
  <p>HTMLを使用できる欄での記入例です。お知らせ本文では、改行はそのまま表示されます。</p>
  <h2>ルビ</h2>
  <p><code>&lt;ruby&gt;漢字&lt;rp&gt;（&lt;/rp&gt;&lt;rt&gt;かんじ&lt;/rt&gt;&lt;rp&gt;）&lt;/rp&gt;&lt;/ruby&gt;</code></p>
  <p><ruby>漢字<rp>（</rp><rt>かんじ</rt><rp>）</rp></ruby></p>
  <h2>文字の装飾</h2>
  <p><code>&lt;span style="color:teal; font-weight:bold;"&gt;強調&lt;/span&gt;</code></p>
  <p><?= InformationMessage::format('<span style="color:teal; font-weight:bold;">強調</span>') ?></p>
  <p>お知らせでは span の style に文字色、背景色、太さ、大きさ、斜体、下線や取り消し線を指定できます。span と div には class を指定する書き方もあります。</p>
</article>
