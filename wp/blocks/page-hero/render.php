<?php
$title = get_field('title') ?: get_the_title();
$crumb = get_field('breadcrumb') ?: wp_strip_all_tags($title);
$parent = get_field('breadcrumb_parent');
$plain = get_field('hide_orb');
$cls = 'page-hero' . ($plain ? ' page-hero--plain' : '') . ($plain && get_field('glow') === 'blue' ? ' page-hero--blue' : '');
// the ring and orb are decorative (theme asset)
?>
<section class="<?= $cls ?>"<?= mc_anchor($block) ?>>
  <nav class="h5 page-hero__crumbs" aria-label="Breadcrumb" data-delay="0"><a href="<?= esc_url(home_url('/')) ?>">Home</a> / <?php if (!empty($parent['url'])): ?><a href="<?= esc_url($parent['url']) ?>"><?= esc_html($parent['title']) ?></a> / <?php endif; ?><span aria-current="page"><?= esc_html($crumb) ?></span></nav>
  <h1 class="h1 page-hero__title" data-delay="0.2"><?= wp_kses_post($title) ?></h1>
  <?php if (!$plain): ?>
  <div class="page-hero__orb" aria-hidden="true" data-reveal data-delay="0.5">
    <svg viewBox="0 0 165 165"><defs><linearGradient id="page-ring" x1="0.6" y1="0" x2="0.3" y2="1"><stop offset="0" stop-color="#fff"/><stop offset="0.6" stop-color="#fff" stop-opacity="0.55"/><stop offset="1" stop-color="#fff" stop-opacity="0.08"/></linearGradient></defs><circle cx="82.5" cy="82.5" r="81.75" stroke="url(#page-ring)"/></svg>
    <img src="<?= get_theme_file_uri('assets/myconsult-orb.png') ?>" alt="" width="254" height="254">
  </div>
  <?php endif; ?>
  <?php if (get_field('heading')): ?><h2 class="h3 page-hero__heading" data-delay="0.7"><?= esc_html(get_field('heading')) ?></h2><?php endif; ?>
  <?php if (get_field('text')): ?><p class="body page-hero__text" data-delay="<?= $plain ? '0.7' : '1.1' ?>"><?= wp_kses_post(get_field('text')) ?></p><?php endif; ?>
</section>
