<?php
// Sits on the page hero's dome: chip, title, then comparison cards (labelled rows, optional price line).
?>
<section class="systems"<?= mc_anchor($block) ?>>
  <?php if (get_field('chip')): ?><span class="chip"><?= esc_html(get_field('chip')) ?></span>
  <i class="stem" aria-hidden="true"></i><?php endif; ?>
  <h2 class="h2"><?= esc_html(get_field('title')) ?></h2>
  <div class="systems__grid">
    <?php foreach (get_field('cards') ?: [] as $c): ?>
    <article class="system-card">
      <h3 class="h3"><?= esc_html($c['title']) ?></h3>
      <?php if (!empty($c['rows'])): ?>
      <dl class="system-card__rows">
        <?php foreach ($c['rows'] as $r): ?>
        <div><dt class="h5"><?= esc_html($r['label']) ?></dt><dd class="body"><?= wp_kses_post($r['text']) ?></dd></div>
        <?php endforeach; ?>
      </dl>
      <?php endif; ?>
      <?php if (!empty($c['price'])): ?><p class="system-card__price"><span class="h5"><?= esc_html($c['price_label']) ?></span> <span class="h3"><?= esc_html($c['price']) ?></span></p><?php endif; ?>
    </article>
    <?php endforeach; ?>
  </div>
</section>
