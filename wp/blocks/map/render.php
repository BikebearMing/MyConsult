<?php
// A title with a button beside it, then the Google map. "Map embed" takes Google's "Embed a map" HTML or only its src;
// only a google.com address is used. An optional photo sits over the map's right side, linked to the button's address.
// "Glow": violet and pink at the bottom, for a Channels block after it.
$embed = trim((string) get_field('embed'));
if (preg_match('/src=["\']([^"\']+)/i', $embed, $m)) $embed = html_entity_decode($m[1]);
$host = (string) wp_parse_url($embed, PHP_URL_HOST);
if (!preg_match('/(^|\.)google\.[a-z.]+$/', $host)) $embed = '';
$photo = get_field('photo');
$btn = get_field('button');
?>
<section class="map-section<?= get_field('glow') ? ' map-section--glow' : '' ?>"<?= mc_anchor($block) ?>>
  <div class="map-section__head">
    <h2 class="h2"><?= esc_html(get_field('title')) ?></h2>
    <?= mc_btn($btn) ?>
  </div>
  <?php if ($embed): ?>
  <div class="map-section__map">
    <iframe src="<?= esc_url($embed) ?>" title="<?= esc_attr(get_field('title') ?: 'Map') ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    <?php if ($photo): $img = sprintf('<img src="%s" alt="%s" width="%d" height="%d" loading="lazy">', esc_url($photo['url']), esc_attr($photo['alt']), $photo['width'], $photo['height']); ?>
    <?php if (!empty($btn['url'])): ?><a class="map-section__card" href="<?= esc_url($btn['url']) ?>" target="_blank" rel="noopener"><?= $img ?></a>
    <?php else: ?><div class="map-section__card"><?= $img ?></div><?php endif; ?>
    <?php endif; ?>
  </div>
  <?php endif; ?>
</section>
