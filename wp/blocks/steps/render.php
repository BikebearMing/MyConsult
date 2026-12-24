<?php
// A title, then numbered steps three to a row (the number is added: 01, 02...), each a chip and text, with dotted lines
// between the columns and rows. "Blue glow" adds the notes block's glow at the sides and bottom (css: .steps-section--glow).
?>
<section class="steps-section<?= get_field('glow') ? ' steps-section--glow' : '' ?>"<?= mc_anchor($block) ?>>
  <h2 class="h2"><?= esc_html(get_field('title')) ?></h2>
  <div class="steps">
    <?php foreach (get_field('steps') ?: [] as $k => $s): ?>
    <article class="step">
      <div class="step__head"><span class="step__num"><?= sprintf('%02d', $k + 1) ?></span><span class="chip"><?= esc_html($s['label']) ?></span></div>
      <p class="body"><?= esc_html($s['text']) ?></p>
    </article>
    <?php endforeach; ?>
  </div>
</section>
