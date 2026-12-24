<?php
// A card in the middle of the page (844 wide): a title on the left; text and a button on the right. Sits last, above the footer.
?>
<section class="cta-box"<?= mc_anchor($block) ?>>
  <div class="cta-box__card" data-reveal>
    <h2 class="h2"><?= wp_kses_post(get_field('title')) ?></h2>
    <div class="cta-box__body">
      <?php if (get_field('text')): ?><p class="body"><?= esc_html(get_field('text')) ?></p><?php endif; ?>
      <?= mc_btn(get_field('button')) ?>
    </div>
  </div>
</section>
