<?php
// Title, then up to two notes in two columns (chip or title, text, button). "Blue glow" adds the glow that the next
// section's dome (why-choose) curves over (css: .notes-section--glow).
?>
<section class="notes-section<?= get_field('glow') ? ' notes-section--glow' : '' ?>"<?= mc_anchor($block) ?>>
  <h2 class="h2"><?= esc_html(get_field('title')) ?></h2>
  <div class="notes">
    <?php foreach (get_field('notes') ?: [] as $n): ?>
    <div class="note">
      <?php if ($n['chip']): ?><span class="chip"><?= esc_html($n['chip']) ?></span><?php endif; ?>
      <?php if ($n['title']): ?><h3 class="h4"><?= esc_html($n['title']) ?></h3><?php endif; ?>
      <p class="body"><?= esc_html($n['text']) ?></p>
      <?= mc_btn($n['button']) ?>
    </div>
    <?php endforeach; ?>
  </div>
</section>
