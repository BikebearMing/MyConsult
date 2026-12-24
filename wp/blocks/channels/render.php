<?php
// Chip, title, one wide card (a lead and its button | up to two numbers), then cards of a title and a button.
// After a Map block with Glow it curves its dome over the map's glow. "Glow": blue at the bottom, for a FAQ after it.
$contacts = get_field('contacts') ?: [];
$cards = get_field('cards') ?: [];
?>
<section class="channels<?= get_field('glow') ? ' channels--glow' : '' ?>"<?= mc_anchor($block) ?>>
  <?php if (get_field('chip')): ?><span class="chip"><?= esc_html(get_field('chip')) ?></span>
  <i class="stem" aria-hidden="true"></i><?php endif; ?>
  <h2 class="h2"><?= esc_html(get_field('title')) ?></h2>
  <div class="channels__main">
    <div class="channels__lead">
      <h3 class="h3"><?= wp_kses_post(get_field('lead')) ?></h3>
      <?= mc_btn(get_field('lead_button')) ?>
    </div>
    <?php if ($contacts): ?>
    <div class="channels__contacts">
      <?php foreach ($contacts as $c): $ext = str_starts_with((string) $c['url'], 'http'); ?>
      <div class="channels__contact"><p class="body"><?= esc_html($c['label']) ?></p><a class="h3" href="<?= esc_url($c['url'], ['tel', 'https', 'http', 'mailto']) ?>"<?= $ext ? ' target="_blank" rel="noopener"' : '' ?>><?= esc_html($c['value']) ?></a></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
  <?php if ($cards): ?>
  <div class="channels__cards">
    <?php foreach ($cards as $c): ?>
    <article class="channels__card"><h3 class="h3"><?= wp_kses_post($c['title']) ?></h3><?= mc_btn($c['button']) ?></article>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>
