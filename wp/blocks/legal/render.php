<?php
// One section of a legal page (privacy notice): a title, then optional text, rows (a title, then two texts under two chips),
// cards (two to a row; a card can span both) and a note. The text sits in the FAQ's right-hand column; js/main.js gathers
// the page's Legal sections and puts a side menu of their titles in the left column, which marks the section in view.
$title = get_field('title');
$id = !empty($block['anchor']) ? $block['anchor'] : sanitize_title($title);
$paras = function ($text, $class = 'body') {
  $out = '';
  foreach (preg_split('/\R\s*\R/', trim((string) $text)) as $p) {
    if (trim($p) !== '') $out .= '<p class="' . $class . '">' . make_clickable(nl2br(esc_html(trim($p)))) . '</p>';
  }
  return $out;
};
$rows = get_field('rows') ?: [];
$cards = get_field('cards') ?: [];
?>
<section class="legal" id="<?= esc_attr($id) ?>">
  <h2 class="h2"><?= esc_html($title) ?></h2>
  <?php if (get_field('text')): ?><div class="legal__text"><?= $paras(get_field('text')) ?></div><?php endif; ?>
  <?php if ($rows): ?>
  <div class="legal__rows">
    <?php foreach ($rows as $r): ?>
    <div class="legal__row">
      <h3 class="h4"><?= esc_html($r['title']) ?></h3>
      <div class="legal__col"><span class="chip"><?= esc_html(get_field('collect_label') ?: 'We collect') ?></span><p class="body"><?= esc_html($r['collect']) ?></p></div>
      <div class="legal__col"><span class="chip"><?= esc_html(get_field('use_label') ?: 'We use it to') ?></span><p class="body"><?= esc_html($r['use']) ?></p></div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <?php if ($cards): ?>
  <div class="legal__cards">
    <?php foreach ($cards as $c): ?>
    <article class="legal__card<?= !empty($c['wide']) ? ' legal__card--wide' : '' ?>">
      <h3 class="h3"><?= esc_html($c['title']) ?></h3>
      <p class="body"><?= esc_html($c['text']) ?></p>
    </article>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <?php if (get_field('note')): ?><div class="legal__note"><?= $paras(get_field('note')) ?></div><?php endif; ?>
</section>
