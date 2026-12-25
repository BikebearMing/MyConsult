<?php
// All published case studies (Case Studies in wp-admin) as cards, three at a time; with more, the arrows step the row one card along
// (js/main.js, with the services slider). "Show filter bar" adds the Sort By bar: its System and
// Industry menus list the values used by published case studies and filter the cards (js/main.js, data-system and data-industry).
$chevron = '<svg class="case-list__chevron" viewBox="0 0 12 7" aria-hidden="true"><path d="M1 1l5 5 5-5"/></svg>';
?>
<section class="case-list"<?= mc_anchor($block) ?>>
  <?php if (get_field('show_filter')): ?>
  <div class="case-list__bar">
    <span class="button_label">Sort By</span>
    <?php foreach (['system' => ['System', 'All systems'], 'industry' => ['Industry', 'All industries']] as $k => [$label, $all]):
      $terms = get_terms(['taxonomy' => "case_$k", 'hide_empty' => true]);
      if (is_wp_error($terms)) $terms = []; ?>
    <div class="case-filter" data-filter="<?= $k ?>" data-label="<?= $label ?>">
      <button class="btn" type="button" aria-expanded="false"><span class="button_label"><?= $label ?></span><?= $chevron ?></button>
      <ul class="case-filter__menu" hidden>
        <li><button type="button" data-value="" aria-pressed="true"><?= $all ?></button></li>
        <?php foreach ($terms as $t): ?><li><button type="button" data-value="<?= esc_attr($t->slug) ?>" aria-pressed="false"><?= esc_html($t->name) ?></button></li><?php endforeach; ?>
      </ul>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="case-list__empty" role="status" hidden>
    <h2 class="h3">No case studies match both choices.</h2>
    <button class="btn" type="button"><span class="button_label">Show all case studies</span></button>
  </div>
  <?php endif; ?>
  <?= mc_case_cards(mc_cases()) ?>
</section>
