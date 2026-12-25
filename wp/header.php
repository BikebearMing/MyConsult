<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header">
  <a class="header__logo" href="<?= esc_url(home_url('/')) ?>"><img src="<?= get_theme_file_uri('assets/myconsult-logo.svg') ?>" alt="<?= esc_attr(get_bloginfo('name')) ?>" width="114" height="33"></a>
  <button class="header__toggle" type="button" aria-expanded="false" aria-controls="menu" aria-label="Menu"></button>
  <nav class="header__nav" id="menu" aria-label="Main" data-lenis-prevent>
    <ul>
      <?php
      // Menu tree: top level = bar items; 2nd level = dropdown links; a 2nd-level item that has its own
      // children becomes a column title (its URL is ignored) with those children listed under it.
      $kids = [];
      foreach (mc_menu('primary') as $item) $kids[(int) $item->menu_item_parent][] = $item;
      $link = function ($item) { return '<li><a href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a></li>'; };
      foreach ($kids[0] ?? [] as $i => $item):
        $sub = $kids[$item->ID] ?? [];
      ?>
      <li<?= $sub ? ' class="has-sub"' : '' ?>><a href="<?= esc_url($item->url) ?>" class="button_label" data-delay="<?= 0.3 + $i * 0.05 ?>"<?= $sub ? ' aria-haspopup="true"' : '' ?>><?= esc_html($item->title) ?></a>
        <?php if ($sub): ?>
        <div class="header__sub">
          <?php $grouped = array_filter($sub, function ($c) use ($kids) { return !empty($kids[$c->ID]); }); ?>
          <?php if ($grouped): foreach ($sub as $group): ?>
          <div class="header__sub-group">
            <span class="header__sub-title"><?= esc_html($group->title) ?></span>
            <ul><?php foreach ($kids[$group->ID] ?? [] as $c) echo $link($c); ?></ul>
          </div>
          <?php endforeach; else: ?>
          <ul><?php foreach ($sub as $c) echo $link($c); ?></ul>
          <?php endif; ?>
        </div>
        <?php endif; ?>
      </li>
      <?php endforeach; ?>
    </ul>
    <?= mc_btn(get_field('header_cta', 'option'), 'btn header__nav-btn') ?>
  </nav>
  <?= mc_btn(get_field('header_cta', 'option'), 'btn header__btn', '0.65') ?>
</header>
