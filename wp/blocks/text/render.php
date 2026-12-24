<?php
// An optional chip, a title and centred paragraphs.
?>
<section class="text-section"<?= mc_anchor($block) ?>>
  <?php if (get_field('chip')): ?><span class="chip"><?= esc_html(get_field('chip')) ?></span>
  <i class="stem" aria-hidden="true"></i><?php endif; ?>
  <h2 class="h2"><?= esc_html(get_field('title')) ?></h2>
  <?= mc_paras(get_field('text')) ?>
</section>
