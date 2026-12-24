<?php
// Title, then a row of cards: the open one sits in the middle and shows its text; the others show only their title.
// The arrows under the row, or a click on a card, move it (js/main.js). Without JS the first open card stays open.
$cards = get_field('cards') ?: [];
$open = max(0, min(count($cards) - 1, (int) (get_field('active') ?: 1) - 1));
?>
<section class="factors"<?= mc_anchor($block) ?>>
  <h2 class="h2"><?= esc_html(get_field('title')) ?></h2>
  <div class="factors__track" style="--i: <?= $open ?>">
    <?php foreach ($cards as $k => $c): ?>
    <article class="factor<?= $k === $open ? ' is-active' : '' ?>">
      <h3 class="h3"><?= wp_kses_post($c['title']) ?></h3>
      <div class="factor__body"><?= mc_paras($c['text']) ?></div>
    </article>
    <?php endforeach; ?>
  </div>
  <div class="factors__nav" hidden>
    <button class="btn services__arrow services__arrow--prev" type="button" data-dir="-1" aria-label="Previous factor"><?= mc_arrow() ?></button>
    <button class="btn services__arrow" type="button" data-dir="1" aria-label="Next factor"><?= mc_arrow() ?></button>
  </div>
</section>
