<?php
// Chip, title, text, then a slider of cards (chip, title, a label and value under a rule). Three show at a time; with more,
// the arrows appear and step the row one card along (js/main.js). An optional note sits under the arrows.
// "Small cards": narrower cards (title and text), four at a time, from the page side. A card's chip, text and label/value are optional.
?>
<section class="phases<?= get_field('small') ? ' phases--small' : '' ?>"<?= mc_anchor($block) ?>>
  <?php if (get_field('chip')): ?><span class="chip"><?= esc_html(get_field('chip')) ?></span>
  <i class="stem" aria-hidden="true"></i><?php endif; ?>
  <h2 class="h2"><?= esc_html(get_field('title')) ?></h2>
  <?php if (get_field('text')): ?><p class="body phases__text"><?= esc_html(get_field('text')) ?></p><?php endif; ?>
  <div class="phases__track">
    <?php foreach (get_field('phases') ?: [] as $p): ?>
    <article class="phase">
      <?php if ($p['chip']): ?><span class="chip"><?= esc_html($p['chip']) ?></span><?php endif; ?>
      <h3 class="h3"><?= wp_kses_post($p['title']) ?></h3>
      <?php if (!empty($p['text'])): ?><div class="phase__text"><?= mc_paras($p['text']) ?></div><?php endif; ?>
      <?php if ($p['label'] || $p['value']): ?><p class="phase__when"><span class="h5"><?= esc_html($p['label']) ?></span><span class="h4"><?= esc_html($p['value']) ?></span></p><?php endif; ?>
    </article>
    <?php endforeach; ?>
  </div>
  <div class="services__nav" hidden>
    <button class="btn services__arrow services__arrow--prev" type="button" data-dir="-1" aria-label="Previous"><?= mc_arrow() ?></button>
    <button class="btn services__arrow" type="button" data-dir="1" aria-label="Next"><?= mc_arrow() ?></button>
  </div>
  <?php if (get_field('note')): ?><p class="body phases__note"><?= esc_html(get_field('note')) ?></p><?php endif; ?>
</section>
