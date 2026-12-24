<?php
// An optional chip, a title and centred paragraphs; an optional link is added to the end of the last paragraph.
$link = get_field('link');
$html = mc_paras(get_field('text'));
if (!empty($link['url'])) {
  $a = sprintf(' <a class="text-section__link" href="%s"%s>%s</a>', esc_url($link['url']),
    $link['target'] ? ' target="_blank" rel="noopener"' : '', esc_html($link['title']));
  $html = $html ? substr($html, 0, -4) . $a . '</p>' : '<p class="body">' . ltrim($a) . '</p>';
}
?>
<section class="text-section"<?= mc_anchor($block) ?>>
  <?php if (get_field('chip')): ?><span class="chip"><?= esc_html(get_field('chip')) ?></span>
  <i class="stem" aria-hidden="true"></i><?php endif; ?>
  <h2 class="h2"><?= esc_html(get_field('title')) ?></h2>
  <?= $html ?>
</section>
