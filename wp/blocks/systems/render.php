<?php
// Chip, title, then comparison cards (labelled rows, optional price line), then optional notes in two columns.
// Two cards sit centred; three or more fill the width (css: .systems__grid:has(> :nth-child(3))).
// "Wide" (support plans): the cards fill the width and their rows sit in two columns (css: .systems--wide).
// "Violet glow": violet and pink at the bottom; a systems block straight after it gets a dome (css: .systems--glow + .systems).
// Cards can carry a price list (price, then its label) instead of the single price line. An optional one-row box closes the block.
// An optional heading line (and text) and an optional note (and link) sit centred under the cards. Glow colour: violet or blue. A single note in Notes sits centred too; it can be only a button.
$notes = get_field('notes') ?: [];
$link = get_field('note_link');
$cls = (get_field('wide') ? ' systems--wide' : '') . (get_field('glow') ? ' systems--glow' . (get_field('glow_colour') === 'blue' ? ' systems--glow-blue' : '') : '');
?>
<section class="systems<?= $cls ?>"<?= mc_anchor($block) ?>>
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
        <div><?php if ($r['label']): ?><dt class="h5"><?= esc_html($r['label']) ?></dt><?php endif; ?><dd class="body"><?= wp_kses_post($r['text']) ?></dd></div>
        <?php endforeach; ?>
      </dl>
      <?php endif; ?>
      <?php if (!empty($c['prices'])): ?>
      <div class="system-card__prices">
        <?php foreach ($c['prices'] as $p): ?><span class="h3"><?= esc_html($p['price']) ?></span><span class="h5"><?= esc_html($p['label']) ?></span><?php endforeach; ?>
      </div>
      <?php elseif (!empty($c['price'])): ?><p class="system-card__price"><span class="h5"><?= esc_html($c['price_label']) ?></span> <span class="h3"><?= esc_html($c['price']) ?></span></p><?php endif; ?>
    </article>
    <?php endforeach; ?>
  </div>
  <?php if (get_field('outro_title') || get_field('outro_text')): ?>
  <div class="systems__outro">
    <?php if (get_field('outro_title')): ?><h3 class="h3"><?= esc_html(get_field('outro_title')) ?></h3><?php endif; ?>
    <?php if (get_field('outro_text')): ?><p class="body"><?= esc_html(get_field('outro_text')) ?></p><?php endif; ?>
  </div>
  <?php endif; ?>
  <?php if (get_field('note') || !empty($link['url'])): ?>
  <p class="body systems__note"><?= esc_html(get_field('note')) ?><?php if (!empty($link['url'])): ?> <a href="<?= esc_url($link['url']) ?>"<?= $link['target'] ? ' target="_blank" rel="noopener"' : '' ?>><?= esc_html($link['title']) ?></a><?php endif; ?></p>
  <?php endif; ?>
  <?php if ($notes): ?>
  <div class="notes">
    <?php foreach ($notes as $n): ?>
    <div class="note">
      <?php if (!empty($n['chip'])): ?><span class="chip"><?= esc_html($n['chip']) ?></span><?php endif; ?>
      <?php if ($n['title']): ?><h3 class="h4"><?= esc_html($n['title']) ?></h3><?php endif; ?>
      <?php if ($n['text']): ?><p class="body"><?= esc_html($n['text']) ?></p><?php endif; ?>
      <?= mc_btn($n['button']) ?>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <?php if (get_field('box_title')): ?>
  <div class="faq__cta faq__cta--row systems__box" data-reveal>
    <h2 class="h2"><?= wp_kses_post(get_field('box_title')) ?></h2>
    <?= mc_btn(get_field('box_button')) ?>
  </div>
  <?php endif; ?>
</section>
