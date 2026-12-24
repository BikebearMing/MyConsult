<?php
// Dome-topped section: intro, then one card of up to three columns, then an optional note.
// Straight under a "Hide orb" page hero it sits on the hero's dome instead (css: .page-hero--plain + .why).
$link = get_field('note_link');
?>
<section class="why"<?= mc_anchor($block) ?>>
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
  <p class="body why__note"><?= esc_html(get_field('note')) ?><?php if (!empty($link['url'])): ?> <a href="<?= esc_url($link['url']) ?>"<?= $link['target'] ? ' target="_blank" rel="noopener"' : '' ?>><?= esc_html($link['title']) ?></a><?php endif; ?></p>
  <?php endif; ?>
</section>
