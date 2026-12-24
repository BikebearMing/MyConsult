<?php
// A title, then cards of a title and text, three to a row. "Blue glow" adds the notes block's glow at the sides and bottom
// (css: .cards-section--glow).
?>
<section class="cards-section<?= get_field('glow') ? ' cards-section--glow' : '' ?>"<?= mc_anchor($block) ?>>
  <h2 class="h2"><?= esc_html(get_field('title')) ?></h2>
  <div class="cards">
    <?php foreach (get_field('cards') ?: [] as $c): ?>
    <article class="cards__item">
      <h3 class="h3"><?= wp_kses_post($c['title']) ?></h3>
      <p class="body"><?= esc_html($c['text']) ?></p>
    </article>
    <?php endforeach; ?>
  </div>
</section>
