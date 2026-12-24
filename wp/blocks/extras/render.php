<?php
// Title, then one card of icon columns (four to a row, dotted dividers between them), then optional notes in two columns
// (one note sits centred: css .notes:has(> .note:only-child)).
$notes = get_field('notes') ?: [];
?>
<section class="extras"<?= mc_anchor($block) ?>>
  <h2 class="h2"><?= esc_html(get_field('title')) ?></h2>
  <div class="extras__card">
    <?php foreach (get_field('items') ?: [] as $i): ?>
    <article class="extras__item">
      <?php if (!empty($i['icon']['url'])): ?><img class="extras__icon" src="<?= esc_url($i['icon']['url']) ?>" alt="" width="32" height="32"><?php endif; ?>
      <h3 class="h3"><?= wp_kses_post($i['title']) ?></h3>
      <p class="body"><?= esc_html($i['text']) ?></p>
    </article>
    <?php endforeach; ?>
  </div>
  <?php if ($notes): ?>
  <div class="notes">
    <?php foreach ($notes as $n): ?>
    <div class="note">
      <?php if ($n['chip']): ?><span class="chip"><?= esc_html($n['chip']) ?></span><?php endif; ?>
      <?php if (!empty($n['title'])): ?><h3 class="h3"><?= esc_html($n['title']) ?></h3><?php endif; ?>
      <p class="body"><?= esc_html($n['text']) ?></p>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>
