<?php
// A title and text on the left, a list of roles on the right (chip, title, text), each row a link with an arrow.
// "Blue glow" adds the notes block's glow at the sides and bottom; a why-choose after it curves its dome over it.
?>
<section class="roles<?= get_field('glow') ? ' roles--glow' : '' ?>"<?= mc_anchor($block) ?>>
  <div class="roles__intro">
    <h2 class="h2"><?= wp_kses_post(get_field('title')) ?></h2>
    <?php if (get_field('text')): ?><div class="roles__text"><?= mc_paras(get_field('text')) ?></div><?php endif; ?>
  </div>
  <ul class="roles__list">
    <?php foreach (get_field('roles') ?: [] as $r): $l = $r['link']; $tag = !empty($l['url']) ? 'a' : 'div'; ?>
    <li class="role" data-reveal>
      <<?= $tag ?> class="role__row"<?php if ($tag === 'a'): ?> href="<?= esc_url($l['url']) ?>"<?= $l['target'] ? ' target="_blank" rel="noopener"' : '' ?><?php endif; ?>>
        <?php if ($r['chip']): ?><span class="chip"><?= esc_html($r['chip']) ?></span><?php endif; ?>
        <h3 class="h4"><?= esc_html($r['title']) ?></h3>
        <?php if ($r['text']): ?><p class="body"><?= esc_html($r['text']) ?></p><?php endif; ?>
        <?php if ($tag === 'a'): ?><span class="role__arrow" aria-hidden="true"><?= mc_arrow() ?></span><?php endif; ?>
      </<?= $tag ?>>
    </li>
    <?php endforeach; ?>
  </ul>
</section>
