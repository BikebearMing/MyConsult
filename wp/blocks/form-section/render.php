<?php
// A title, then a Gravity Form, in the middle of the page (741 wide, as the contact form). "Title at the side": the title on
// the left and the form on the right, in the FAQ's columns. An optional note sits under the form (an email address becomes a link).
// Without Gravity Forms or a form ID, only the title shows (and a hint to editors).
$form = (int) get_field('form');
?>
<section class="form-section<?= get_field('side') ? ' form-section--side' : '' ?>"<?= mc_anchor($block) ?>>
  <div class="form-section__inner">
    <?php if (get_field('title')): ?><h2 class="<?= get_field('side') ? 'h2' : 'h3' ?>"><?= esc_html(get_field('title')) ?></h2><?php endif; ?>
    <div class="form-section__form">
      <?php if ($form && function_exists('gravity_form')): gravity_form($form, false, false, false, null, true);
      elseif (is_admin() || (defined('REST_REQUEST') && REST_REQUEST)): ?><p class="body">Set a Gravity Form ID in this block to show the form.</p><?php endif; ?>
      <?php if (get_field('note')): ?><p class="form-section__note"><?= make_clickable(esc_html(get_field('note'))) ?></p><?php endif; ?>
    </div>
  </div>
</section>
