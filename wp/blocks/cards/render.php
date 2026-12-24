<?php
// An optional chip, a title, then cards three to a row (four cards: four to a row): each an optional chip, a title, text
// (blank line = new paragraph) and an optional button; a card with a link is clickable as a whole (and has no button).
// Optional text under the title. Then an optional centred note (line breaks kept) and an optional search box (WordPress search). "Blue glow" adds the notes block's glow at
// the sides and bottom (css: .cards-section--glow).
?>
<section class="cards-section<?= get_field('glow') ? ' cards-section--glow' : '' ?>"<?= mc_anchor($block) ?>>
  <?php if (get_field('chip')): ?><span class="chip"><?= esc_html(get_field('chip')) ?></span>
  <i class="stem" aria-hidden="true"></i><?php endif; ?>
  <h2 class="h2"><?= esc_html(get_field('title')) ?></h2>
  <?php if (get_field('text')): ?><p class="body cards__intro"><?= nl2br(esc_html(get_field('text'))) ?></p><?php endif; ?>
  <div class="cards">
    <?php foreach (get_field('cards') ?: [] as $c):
      $url = $c['link']['url'] ?? ''; ?>
    <?php if ($url): ?><a class="cards__item cards__item--link" href="<?= esc_url($url) ?>"<?= !empty($c['link']['target']) ? ' target="_blank" rel="noopener"' : '' ?>><?php else: ?><article class="cards__item"><?php endif; ?>
      <?php if (!empty($c['chip'])): ?><span class="chip"><?= esc_html($c['chip']) ?></span><?php endif; ?>
      <h3 class="h3"><?= wp_kses_post($c['title']) ?></h3>
      <div class="cards__text"><?= mc_paras($c['text']) ?></div>
      <?php if (!$url) echo mc_btn($c['button'] ?? null); ?>
    <?= $url ? '</a>' : '</article>' ?>
    <?php endforeach; ?>
  </div>
  <?php if (get_field('note')): ?><p class="body cards__note"><?= nl2br(esc_html(get_field('note'))) ?></p><?php endif; ?>
  <?php if (get_field('search_title')): ?>
  <?= mc_search_form(get_field('search_title'), get_field('search_placeholder')) ?>
  <?php endif; ?>
</section>
