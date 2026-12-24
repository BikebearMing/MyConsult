<?php
// Dome-topped section: intro, then one card of up to three columns (four span the full width), then an optional note
// ("Rule": a dotted line between each title and text), the note keeps its line breaks,
// and optional notes in two columns (chip or title, text with blank-line paragraphs, button).
// Straight under a "Hide orb" page hero it sits on the hero's dome instead (css: .page-hero--plain + .why).
$link = get_field('note_link');
$notes = get_field('notes') ?: [];
?>
<section class="why<?= get_field('rule') ? ' why--rule' : '' ?>"<?= mc_anchor($block) ?>>
  <span class="chip"><?= esc_html(get_field('chip')) ?></span>
  <i class="stem" aria-hidden="true"></i>
  <h2 class="h2"><?= esc_html(get_field('title')) ?></h2>
  <?php if (get_field('text')): ?><p class="body why__text"><?= esc_html(get_field('text')) ?></p><?php endif; ?>
  <?php if (get_field('list_chip')): ?><span class="chip why__chip"><?= esc_html(get_field('list_chip')) ?></span><?php endif; ?>
  <div class="why__card">
    <?php foreach (get_field('items') ?: [] as $i): ?>
    <article class="why__item">
      <h3 class="h3"><?= wp_kses_post($i['title']) ?></h3>
      <p class="body"><?= esc_html($i['text']) ?></p>
    </article>
    <?php endforeach; ?>
  </div>
  <?php if (get_field('note') || !empty($link['url'])): ?>
  <p class="body why__note"><?= nl2br(esc_html(get_field('note'))) ?><?php if (!empty($link['url'])): ?> <a href="<?= esc_url($link['url']) ?>"<?= $link['target'] ? ' target="_blank" rel="noopener"' : '' ?>><?= esc_html($link['title']) ?></a><?php endif; ?></p>
  <?php endif; ?>
  <?php if ($notes): ?>
  <div class="notes">
    <?php foreach ($notes as $n): ?>
    <div class="note">
      <?php if ($n['chip']): ?><span class="chip"><?= esc_html($n['chip']) ?></span><?php endif; ?>
      <?php if ($n['title']): ?><h3 class="h4"><?= esc_html($n['title']) ?></h3><?php endif; ?>
      <?= mc_paras($n['text']) ?>
      <?= mc_btn($n['button']) ?>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>
