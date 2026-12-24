<?php
// A title and centred paragraphs.
?>
<section class="text-section"<?= mc_anchor($block) ?>>
  <h2 class="h2"><?= esc_html(get_field('title')) ?></h2>
  <?= mc_paras(get_field('text')) ?>
</section>
