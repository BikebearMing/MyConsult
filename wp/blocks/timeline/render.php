<?php
// Optional chip, a title, then steps along a dotted line, each on a pink dot (title, text). Three show at a time; with more,
// the arrows appear and step the row one along (js/main.js, as the phases slider). Four steps all show, 320 apart.
// Optional text under the title and a note under the steps; "Blue glow": the notes block's glow (a cards or why-choose block after it curves its dome over it).
?>
<section class="timeline<?= get_field('glow') ? ' timeline--glow' : '' ?>"<?= mc_anchor($block) ?>>
  <?php if (get_field('chip')): ?><span class="chip"><?= esc_html(get_field('chip')) ?></span>
  <i class="stem" aria-hidden="true"></i><?php endif; ?>
  <h2 class="h2"><?= esc_html(get_field('title')) ?></h2>
  <?php if (get_field('text')): ?><p class="body timeline__text"><?= nl2br(esc_html(get_field('text'))) ?></p><?php endif; ?>
  <div class="timeline__view">
  <div class="timeline__track">
    <?php foreach (get_field('steps') ?: [] as $s): ?>
    <article class="tstep">
      <span class="tstep__dot" aria-hidden="true"><?= mc_arrow() ?></span>
      <h3 class="h4"><?= esc_html($s['title']) ?></h3>
      <?php if ($s['text']): ?><p class="body"><?= esc_html($s['text']) ?></p><?php endif; ?>
    </article>
    <?php endforeach; ?>
  </div>
  </div>
  <div class="services__nav" hidden>
    <button class="btn services__arrow services__arrow--prev" type="button" data-dir="-1" aria-label="Previous steps"><?= mc_arrow() ?></button>
    <button class="btn services__arrow" type="button" data-dir="1" aria-label="Next steps"><?= mc_arrow() ?></button>
  </div>
  <?php if (get_field('note')): ?><p class="body timeline__note"><?= nl2br(esc_html(get_field('note'))) ?></p><?php endif; ?>
</section>
