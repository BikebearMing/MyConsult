<?php
$location = get_field('location');
$chip     = get_field('chip');
$stats    = get_field('stats');
?>
<section class="about"<?= mc_anchor($block) ?>>
  <?php if ($location) : ?>
  <p class="body about__location"><svg class="about__pin" viewBox="0 0 12 14" aria-hidden="true"><path d="M6 13s4.5-4.1 4.5-7.5a4.5 4.5 0 0 0-9 0C1.5 8.9 6 13 6 13Z"/><circle cx="6" cy="5.5" r="1.6"/></svg><?= esc_html($location) ?></p>
  <?php endif; ?>
  <div class="about__head">
    <?php if ($chip) : ?><span class="about__tag"><span class="chip"><?= esc_html($chip) ?></span></span><?php endif; ?>
    <h2 class="h2 about__title"><?= wp_kses_post(get_field('title')) ?></h2>
  </div>
  <p class="body about__text"><?= esc_html(get_field('text')) ?></p>
  <?php if ($stats) : ?>
  <ul class="about__stats">
    <?php foreach ($stats as $stat) : ?>
    <li class="about__stat"><span class="h2 about__stat-value"><?= esc_html($stat['value']) ?></span><span class="body about__stat-label"><?= wp_kses_post($stat['label']) ?></span></li>
    <?php endforeach; ?>
  </ul>
  <?php endif; ?>
  <?= mc_btn(get_field('button')) ?>
</section>
