<?php
// Dome-topped section: intro, then one card of up to three columns (four span the full width), then an optional note
// ("Rule": a dotted line between each title and text), the note keeps its line breaks,
// and optional notes in two columns (chip or title, text with blank-line paragraphs, button).
// An optional one-row box closes it (title, a small link under it, a button). "Flat": no dome, for a section without a glow above. "No card": the columns sit on the page (two sit centred); a column's title is optional. Columns and the chip are optional; notes can carry two buttons.
// "Sans titles": column titles in the sans font (h4). "Numbered": 01, 02… before each title. Four or five columns span the full width.
// "Full width": two columns span the card's width instead of sitting centred. The text keeps its line breaks; a column's text whose
// lines all start with "- " is a bulleted list.
// Straight under a "Hide orb" page hero it sits on the hero's dome instead (css: .page-hero--plain + .why).
$link = get_field('note_link');
$notes = get_field('notes') ?: [];
?>
<section class="why<?= get_field('rule') ? ' why--rule' : '' ?><?= get_field('flat') ? ' why--flat' : '' ?><?= get_field('bare') ? ' why--bare' : '' ?><?= get_field('sans') ? ' why--sans' : '' ?><?= get_field('numbered') ? ' why--numbered' : '' ?><?= get_field('wide') ? ' why--wide' : '' ?>"<?= mc_anchor($block) ?>>
  <?php if (get_field('chip')): ?><span class="chip"><?= esc_html(get_field('chip')) ?></span>
  <i class="stem" aria-hidden="true"></i><?php endif; ?>
  <h2 class="h2"><?= esc_html(get_field('title')) ?></h2>
  <?php if (get_field('text')): ?><p class="body why__text"><?= nl2br(esc_html(get_field('text'))) ?></p><?php endif; ?>
  <?php if (get_field('list_chip')): ?><span class="chip why__chip"><?= esc_html(get_field('list_chip')) ?></span><?php endif; ?>
  <div class="why__card">
    <?php $num = get_field('numbered'); $tcls = get_field('sans') ? 'h4' : 'h3'; foreach (get_field('items') ?: [] as $k => $i): ?>
    <article class="why__item">
      <?php if (!empty($i['chip'])): ?><span class="chip"><?= esc_html($i['chip']) ?></span><?php endif; ?>
      <?php if ($num): ?><div class="why__head"><span class="why__num"><?= sprintf('%02d', $k + 1) ?></span><?php endif; ?>
      <?php if (!empty($i['title'])): ?><h3 class="<?= $tcls ?>"><?= wp_kses_post($i['title']) ?></h3><?php endif; ?>
      <?php if ($num): ?></div><?php endif; ?>
      <?php if (!empty($i['text'])) echo mc_text_or_list($i['text']); ?>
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
      <?php if (!empty($n['button_2']['url'])): ?><div class="note__btns"><?= mc_btn($n['button']) ?><?= mc_btn($n['button_2']) ?></div>
      <?php else: ?><?= mc_btn($n['button']) ?><?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <?php if (get_field('box_title')): $bl = get_field('box_link'); ?>
  <div class="faq__cta faq__cta--row systems__box why__box" data-reveal>
    <div>
      <h2 class="h2"><?= wp_kses_post(get_field('box_title')) ?></h2>
      <?php if (!empty($bl['url'])): ?><a class="why__box-link" href="<?= esc_url($bl['url']) ?>"<?= $bl['target'] ? ' target="_blank" rel="noopener"' : '' ?>><?= esc_html($bl['title']) ?></a><?php endif; ?>
    </div>
    <?= mc_btn(get_field('box_button')) ?>
  </div>
  <?php endif; ?>
</section>
