<?php
// Native <details name="faq">: one answer open at a time, keyboard accessible, no JS. The first question is always open on page load.
$toggle = '<span class="faq__toggle" aria-hidden="true"><svg viewBox="-10 -10 20 20"><g><circle cx="-6" r="1.4"/><circle cx="-3" r="1.4"/><circle r="1.4"/><circle cx="3" r="1.4"/><circle cx="6" r="1.4"/></g><g class="faq__v"><circle cy="-6" r="1.4" style="--i:1"/><circle cy="-3" r="1.4" style="--i:0"/><circle cy="3" r="1.4" style="--i:0"/><circle cy="6" r="1.4" style="--i:1"/></g></svg></span>';
?>
<section class="faq"<?= mc_anchor($block) ?>>
  <h2 class="h2"><?= wp_kses_post(get_field('title')) ?></h2>
  <div class="faq__list">
    <?php foreach (get_field('items') ?: [] as $k => $q): ?>
    <details class="faq__item" name="faq" data-reveal<?= $k === 0 ? ' open' : '' ?>>
      <summary><span class="h4"><?= esc_html($q['question']) ?></span><?= $toggle ?></summary>
      <p class="faq__answer"><?= esc_html($q['answer']) ?></p>
    </details>
    <?php endforeach; ?>
  </div>
  <?php if (get_field('cta_title')): // optional box under the questions ?>
  <?php if (get_field('cta_text')): ?>
  <div class="faq__cta" data-reveal>
    <h2 class="h2"><?= wp_kses_post(get_field('cta_title')) ?></h2>
    <div class="faq__cta-body">
      <p class="body"><?= esc_html(get_field('cta_text')) ?></p>
      <?= mc_btn(get_field('cta_button')) ?>
    </div>
  </div>
  <?php else: // no text: one row, title left, button right ?>
  <div class="faq__cta faq__cta--row" data-reveal>
    <h2 class="h2"><?= wp_kses_post(get_field('cta_title')) ?></h2>
    <?= mc_btn(get_field('cta_button')) ?>
  </div>
  <?php endif; ?>
  <?php endif; ?>
</section>
