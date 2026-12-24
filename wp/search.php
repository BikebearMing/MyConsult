<?php
// Search results (guides are Posts for now; functions.php limits the search to them, nine to a page).
// A plain hero with the count, product filter chips (categories with guides), result cards, pages, then the search box again.
// No results: a hint and a link to the support plans. Prototype: search.html.
get_header();
$q = get_search_query();
$total = (int) $GLOBALS['wp_query']->found_posts;
$cat = (int) get_query_var('cat');
$hub = get_page_by_path('knowledge-hub');
$support = get_page_by_path('accounting-software/support');
$cats = get_categories(['hide_empty' => true, 'exclude' => [(int) get_option('default_category')]]);
$filter = fn($id) => esc_url(add_query_arg(array_filter(['s' => $q, 'cat' => $id]), home_url('/')));
?>
<section class="page-hero page-hero--plain search-hero">
  <nav class="h5 page-hero__crumbs" aria-label="Breadcrumb" data-delay="0"><a href="<?= esc_url(home_url('/')) ?>">Home</a> / <?php if ($hub): ?><a href="<?= esc_url(get_permalink($hub)) ?>">Knowledge</a> / <?php endif; ?><span aria-current="page">Search</span></nav>
  <h1 class="h1 page-hero__title" data-delay="0.2"><?php if ($q === ''): ?>Search the guides<?php else: ?><?= $total ? esc_html(sprintf(_n('%d guide', '%d guides', $total), $total)) . ' for' : 'No guides for' ?><br>“<?= esc_html($q) ?>”<?php endif; ?></h1>
</section>

<section class="cards-section search-results">
  <?php if ($cats && $q !== ''): ?>
  <nav class="search-results__filters" aria-label="Filter by product">
    <a class="chip<?= $cat ? '' : ' is-active' ?>" href="<?= $filter(0) ?>"<?= $cat ? '' : ' aria-current="true"' ?>>All</a>
    <?php foreach ($cats as $c): ?>
    <a class="chip<?= $cat === (int) $c->term_id ? ' is-active' : '' ?>" href="<?= $filter((int) $c->term_id) ?>"<?= $cat === (int) $c->term_id ? ' aria-current="true"' : '' ?>><?= esc_html($c->name) ?></a>
    <?php endforeach; ?>
  </nav>
  <?php endif; ?>

  <?php if (have_posts()): ?>
  <div class="cards">
    <?php while (have_posts()): the_post(); $chip = mc_guide_chip(get_post()); ?>
    <a class="cards__item cards__item--link" href="<?php the_permalink(); ?>">
      <?php if ($chip): ?><span class="chip"><?= esc_html($chip) ?></span><?php endif; ?>
      <h3 class="h3"><?php the_title(); ?></h3>
      <div class="cards__text"><p class="body"><?= esc_html(wp_trim_words(get_the_excerpt(), 24)) ?></p></div>
    </a>
    <?php endwhile; ?>
  </div>
  <?php $pages = paginate_links(['type' => 'array', 'prev_text' => '‹', 'next_text' => '›']); if ($pages): ?>
  <nav class="search-results__pages" aria-label="Result pages"><?= implode('', $pages) ?></nav>
  <?php endif; ?>
  <?php elseif ($q !== ''): ?>
  <div class="search-results__empty">
    <p class="body">Try a product name, such as AutoCount or SQL Payroll, or a task, such as bank reconciliation. Can’t find your answer? Our support team can help.</p>
    <?php if ($support) echo mc_btn(['title' => 'Support Plans', 'url' => get_permalink($support), 'target' => '']); ?>
  </div>
  <?php endif; ?>

  <?= mc_search_form($q === '' ? 'Search for guides' : 'Search again', 'Ex. AutoCount bank reconciliation', $q) ?>
</section>
<?php get_footer();
