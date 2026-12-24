<?php
// A title, then a Gravity Form, in the middle of the page (741 wide, as the contact form). Without Gravity Forms or a form ID,
// only the title shows (and a hint to editors).
$form = (int) get_field('form');
?>
<section class="form-section"<?= mc_anchor($block) ?>>
  <div class="form-section__inner">
    <?php if (get_field('title')): ?><h2 class="h3"><?= esc_html(get_field('title')) ?></h2><?php endif; ?>
    <?php if ($form && function_exists('gravity_form')): gravity_form($form, false, false, false, null, true);
    elseif (is_admin() || (defined('REST_REQUEST') && REST_REQUEST)): ?><p class="body">Set a Gravity Form ID in this block to show the form.</p><?php endif; ?>
  </div>
</section>
