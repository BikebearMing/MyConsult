<?php
// Breadcrumb, title, the contact details (from Site settings, as the footer) and opening hours | the form's title and the Gravity Form.
// Without Gravity Forms or a form ID, the form column shows only its title (and a hint to editors).
$o = fn($k) => get_field($k, 'option');
$phone = $o('phone'); $email = $o('email'); $address = $o('contact_address');
$form = (int) get_field('form');
?>
<section class="contact"<?= mc_anchor($block) ?>>
  <div class="contact__info">
    <nav class="h5 page-hero__crumbs" aria-label="Breadcrumb" data-delay="0"><a href="<?= esc_url(home_url('/')) ?>">Home</a> / <span aria-current="page"><?= esc_html(get_the_title()) ?></span></nav>
    <h1 class="h1 contact__title" data-delay="0.2"><?= esc_html(get_field('title') ?: get_the_title()) ?></h1>
    <dl class="contact__details">
      <?php if ($address): ?><div><dt class="h5">Address</dt><dd class="body"><?= wp_kses_post($address) ?></dd></div><?php endif; ?>
      <?php if ($email): ?><div><dt class="h5">Email</dt><dd class="body"><a href="mailto:<?= esc_attr(antispambot($email)) ?>"><?= esc_html(antispambot($email)) ?></a></dd></div><?php endif; ?>
      <?php if ($phone): ?><div><dt class="h5">Phone</dt><dd class="body"><a href="tel:<?= esc_attr(preg_replace('/[^\d+]/', '', $phone)) ?>"><?= esc_html($phone) ?></a></dd></div><?php endif; ?>
    </dl>
    <?php if (get_field('hours')): ?>
    <dl class="contact__details contact__hours">
      <div><dt class="h5"><?= esc_html(get_field('hours_label') ?: 'Opening hours') ?></dt><dd class="body"><?= nl2br(esc_html(get_field('hours'))) ?></dd></div>
    </dl>
    <?php endif; ?>
  </div>
  <div class="contact__form">
    <?php if (get_field('form_title')): ?><h2 class="h3"><?= esc_html(get_field('form_title')) ?></h2><?php endif; ?>
    <?php if ($form && function_exists('gravity_form')): gravity_form($form, false, false, false, null, true);
    elseif (is_admin() || (defined('REST_REQUEST') && REST_REQUEST)): ?><p class="body">Set a Gravity Form ID in this block to show the form.</p><?php endif; ?>
  </div>
</section>
