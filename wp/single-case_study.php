<?php
// A case study: title, photo (featured image), intro, article text (the editor), tags, back button, then the
// other case studies. Every part but the title is left out while it is empty. Prototype: case-study.html.
get_header();
the_post();
$id = get_the_ID();
$list = get_page_by_path('case-studies');
$intro = get_field('intro');
$content = trim(apply_filters('the_content', get_the_content()));
$tags = get_the_tags() ?: [];
$others = mc_cases($id);
?>
<article class="case-post"<?= mc_case_data($id) ?>>
  <header class="page-hero page-hero--plain page-hero--bare">
    <nav class="h5 page-hero__crumbs" aria-label="Breadcrumb" data-delay="0"><a href="<?= esc_url(home_url('/')) ?>">Home</a> / <?php if ($list): ?><a href="<?= esc_url(get_permalink($list)) ?>">Case Studies</a> / <?php endif; ?><span aria-current="page"><?= esc_html(get_post()->post_title) ?></span></nav>
    <h1 class="h1 page-hero__title" data-delay="0.2"><?= mc_case_title($id) ?></h1>
  </header>
  <div class="case-post__body">
    <?= get_the_post_thumbnail($id, 'full', ['class' => 'case-post__img', 'loading' => 'eager', 'sizes' => '63vw']) ?>
    <?php if ($intro): ?><p class="h4 case-post__intro"><?= wp_kses_post($intro) ?></p><?php endif; ?>
    <?php if ($content !== ''): ?><div class="case-post__content"><?= mc_case_content($content) ?></div><?php endif; ?>
    <?php if ($tags): ?>
    <ul class="case-post__tags" aria-label="Tags">
      <?php foreach ($tags as $t): ?><li class="chip"><?= esc_html($t->name) ?></li><?php endforeach; ?>
    </ul>
    <?php endif; ?>
    <?php if ($list): ?><a class="btn btn--back" href="<?= esc_url(get_permalink($list)) ?>"><?= mc_arrow() ?><span class="button_label">Back to Case Studies</span></a><?php endif; ?>
  </div>
</article>

<?php if ($others): ?>
<section class="case-list case-list--other">
  <h2 class="h2 case-list__title">Other Case Studies</h2>
  <?= mc_case_cards($others, 'h3') ?>
</section>
<?php endif; ?>
<?php get_footer();
