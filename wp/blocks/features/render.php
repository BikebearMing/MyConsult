<?php
// Chip, title, then up to three cards and an image: the first card spans two rows, the next two stack beside it,
// the image fills the third column. A card: title, text, an optional chip with its text, an optional italic note.
$img = get_field('image');
?>
<section class="features"<?= mc_anchor($block) ?>>
  <?php if (get_field('chip')): ?><span class="chip"><?= esc_html(get_field('chip')) ?></span>
  <i class="stem" aria-hidden="true"></i><?php endif; ?>
  <h2 class="h2"><?= esc_html(get_field('title')) ?></h2>
  <div class="features__grid">
    <?php foreach (get_field('cards') ?: [] as $c): ?>
    <article class="feature">
      <h3 class="h3"><?= wp_kses_post($c['title']) ?></h3>
      <?= mc_paras($c['text']) ?>
      <?php if ($c['chip']): ?><span class="chip feature__chip"><?= esc_html($c['chip']) ?></span><?php endif; ?>
      <?php if ($c['chip_text']): ?><p class="body feature__chip-text"><?= esc_html($c['chip_text']) ?></p><?php endif; ?>
      <?php if ($c['note']): ?><p class="body feature__note"><?= esc_html($c['note']) ?></p><?php endif; ?>
    </article>
    <?php endforeach; ?>
    <?php if ($img): ?><div class="features__image"><img src="<?= esc_url($img['url']) ?>" alt="<?= esc_attr($img['alt']) ?>" width="<?= (int) $img['width'] ?>" height="<?= (int) $img['height'] ?>" loading="lazy"></div><?php endif; ?>
  </div>
</section>
