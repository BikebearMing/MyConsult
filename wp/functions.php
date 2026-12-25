<?php
// MyConsult theme. One ACF block per section (blocks/*), field groups in acf-json/ (ACF loads them from there automatically).

add_action('after_setup_theme', function () {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails', ['case_study']);
  register_nav_menus([
    'primary'          => 'Header',
    'footer-solutions' => 'Footer: solutions',
    'footer'           => 'Footer: links',
    'legal'            => 'Footer: legal',
  ]);
});

// Front end and editor canvas both get the site styles, so block previews look like the site.
add_action('enqueue_block_assets', function () {
  $u = get_template_directory_uri();
  wp_enqueue_style('myconsult-fonts', 'https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter+Tight:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap', [], null);
  wp_enqueue_style('myconsult', "$u/css/style.css", [], mc_ver('css/style.css'));
});

add_action('wp_enqueue_scripts', function () {
  $u = get_template_directory_uri();
  foreach (['wp-block-library', 'global-styles', 'classic-theme-styles'] as $h) wp_dequeue_style($h); // only ACF blocks here

  $cdn = 'https://cdn.jsdelivr.net/npm';
  wp_enqueue_script('lenis', "$cdn/lenis@1.3.27/dist/lenis.min.js", [], null, true);
  wp_enqueue_script('gsap', "$cdn/gsap@3.15.0/dist/gsap.min.js", [], null, true);
  wp_enqueue_script('gsap-st', "$cdn/gsap@3.15.0/dist/ScrollTrigger.min.js", ['gsap'], null, true);
  wp_enqueue_script('gsap-split', "$cdn/gsap@3.15.0/dist/SplitText.min.js", ['gsap'], null, true);
  wp_enqueue_script('myconsult', "$u/js/main.js", ['lenis', 'gsap-st', 'gsap-split'], mc_ver('js/main.js'), true);
  wp_enqueue_script('myconsult-booking', "$u/js/booking.js", ['myconsult'], mc_ver('js/booking.js'), true);
  wp_enqueue_script('myconsult-search', "$u/js/search.js", [], mc_ver('js/search.js'), true);

  // three.js (orb + particles) only where the hero is; WP prints the importmap for these ids.
  if (!is_singular() || !has_block('acf/hero')) return;
  $three = "$cdn/three@0.170.0";
  wp_register_script_module('three', "$three/build/three.module.js", [], null);
  wp_register_script_module('three/addons/loaders/GLTFLoader.js', "$three/examples/jsm/loaders/GLTFLoader.js", ['three'], null);
  wp_register_script_module('three/addons/libs/lil-gui.module.min.js', "$three/examples/jsm/libs/lil-gui.module.min.js", [], null);
  wp_enqueue_script_module('myconsult-arcs', "$u/js/arcs.js", ['three', 'three/addons/loaders/GLTFLoader.js', 'three/addons/libs/lil-gui.module.min.js'], mc_ver('js/arcs.js'));
});

add_action('init', function () {
  foreach (glob(__DIR__ . '/blocks/*/block.json') as $f) register_block_type(dirname($f));
});

// Case studies: one post each (single-case_study.php), at /case-studies/<slug>/. The listing is the Case Studies page (case-list block).
// System and Industry are for the listing's filters only: editors pick them on the post, visitors never see them and they have no pages.
add_action('init', function () {
  register_post_type('case_study', [
    'labels' => ['name' => 'Case Studies', 'singular_name' => 'Case Study', 'add_new_item' => 'Add Case Study', 'edit_item' => 'Edit Case Study', 'new_item' => 'New Case Study', 'view_item' => 'View Case Study', 'search_items' => 'Search Case Studies', 'not_found' => 'No case studies found', 'all_items' => 'All Case Studies'],
    'public' => true,
    'has_archive' => false,
    'show_in_rest' => true,
    'menu_icon' => 'dashicons-portfolio',
    'menu_position' => 21,
    'supports' => ['title', 'editor', 'thumbnail', 'revisions', 'page-attributes'],
    'taxonomies' => ['post_tag'],
    'rewrite' => ['slug' => 'case-studies', 'with_front' => false],
  ]);
  foreach (['case_system' => ['System', 'Systems'], 'case_industry' => ['Industry', 'Industries']] as $tax => [$one, $many]) {
    register_taxonomy($tax, 'case_study', [
      'labels' => ['name' => $many, 'singular_name' => $one, 'menu_name' => $many, 'add_new_item' => "Add $one", 'edit_item' => "Edit $one", 'search_items' => "Search $many", 'all_items' => "All $many"],
      'description' => 'Hidden on the site: used by the filters on the Case Studies page.',
      'public' => false,
      'show_ui' => true,
      'show_in_rest' => true,
      'show_admin_column' => true,
      'hierarchical' => true, // checkboxes instead of a free text box
      'rewrite' => false,
    ]);
  }
  // Replacing the theme does not refresh the permalinks: do it once. Raise the number when a slug above changes.
  if (get_option('myconsult_rewrites') !== '1') {
    flush_rewrite_rules(false);
    update_option('myconsult_rewrites', '1');
  }
}, 11);

add_action('acf/init', function () {
  acf_add_options_page(['page_title' => 'Site settings', 'menu_slug' => 'site-settings', 'icon_url' => 'dashicons-admin-site-alt3', 'position' => 59]);
});

add_action('after_switch_theme', function () {
  if (!get_option('myconsult_seeded')) require __DIR__ . '/inc/seed.php';
});

// ---------- template helpers ----------

// Cache-busting ?ver= from the file's mtime, so a re-uploaded theme is picked up without bumping Version.
function mc_ver($file) { return filemtime(get_theme_file_path($file)); }

function mc_arrow($class = 'btn__arrow') {
  return '<svg class="' . $class . '" viewBox="-4 -4 210 168" aria-hidden="true"><circle cx="15" cy="80" r="15.5" opacity="0.25" style="--i:0"/><circle cx="58" cy="80" r="15.5" opacity="0.45" style="--i:1"/><circle cx="100" cy="80" r="15.5" opacity="0.7" style="--i:2"/><circle cx="143" cy="16" r="15.5" style="--i:3"/><circle cx="143" cy="80" r="15.5" style="--i:3"/><circle cx="143" cy="144" r="15.5" style="--i:3"/><circle cx="165" cy="48" r="15.5" style="--i:4"/><circle cx="165" cy="112" r="15.5" style="--i:4"/><circle cx="186" cy="80" r="15.5" style="--i:5"/></svg>';
}

// ACF link field -> the site's dotted-arrow button.
function mc_btn($link, $class = 'btn', $delay = '') {
  if (empty($link['url'])) return '';
  return sprintf('<a class="%s" href="%s"%s><span class="button_label"%s>%s</span>%s</a>',
    esc_attr($class), esc_url($link['url']),
    $link['target'] ? ' target="' . esc_attr($link['target']) . '" rel="noopener"' : '',
    $delay ? ' data-delay="' . esc_attr($delay) . '"' : '',
    esc_html($link['title']), mc_arrow());
}

// ACF link field -> label + pink arrow pill; the whole thing is the link.
function mc_arrow_link($link) {
  if (empty($link['url'])) return '';
  return sprintf('<a class="arrow-link" href="%s"%s><span class="button_label">%s</span><span class="arrow-link__pill">%s</span></a>',
    esc_url($link['url']), $link['target'] ? ' target="' . esc_attr($link['target']) . '" rel="noopener"' : '',
    esc_html($link['title']), mc_arrow());
}

function mc_menu($location) {
  $l = get_nav_menu_locations();
  return empty($l[$location]) ? [] : (wp_get_nav_menu_items($l[$location]) ?: []);
}

// id="" from the block's Advanced > HTML anchor, for #links.
function mc_anchor($block) {
  return empty($block['anchor']) ? '' : ' id="' . esc_attr($block['anchor']) . '"';
}

// Textarea -> <p class="body"> paragraphs: a blank line starts a new paragraph (factors, text blocks).
// A text whose lines all start with "- " becomes a bulleted list; any other text is one paragraph (line breaks kept).
function mc_text_or_list($text) {
  $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', trim((string) $text))), 'strlen'));
  if ($lines && count(array_filter($lines, fn($l) => str_starts_with($l, '- '))) === count($lines)) {
    return '<ul class="body mc-list">' . implode('', array_map(fn($l) => '<li>' . esc_html(substr($l, 2)) . '</li>', $lines)) . '</ul>';
  }
  return '<p class="body">' . nl2br(esc_html(trim((string) $text))) . '</p>';
}

function mc_paras($text) {
  $out = '';
  foreach (preg_split('/\R\s*\R/', trim((string) $text)) as $p) {
    if (trim($p) !== '') $out .= '<p class="body">' . esc_html(trim($p)) . '</p>';
  }
  return $out;
}

// ---------- case studies ----------

// Published case studies, by their Order (Page Attributes), then newest first.
function mc_cases($exclude = 0) {
  return get_posts(['post_type' => 'case_study', 'numberposts' => -1, 'exclude' => $exclude ? [$exclude] : [], 'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC']]);
}

// The title as the design breaks it (the "Title on the page" field), or the post title.
function mc_case_title($id) {
  return wp_kses_post(get_field('display_title', $id) ?: esc_html(get_post($id)->post_title));
}

// data-system="" data-industry="": the hidden filter values, as slugs separated by spaces.
function mc_case_data($id) {
  $out = '';
  foreach (['system', 'industry'] as $k) {
    $t = get_the_terms($id, "case_$k");
    $out .= sprintf(' data-%s="%s"', $k, esc_attr(is_array($t) ? implode(' ', wp_list_pluck($t, 'slug')) : ''));
  }
  return $out;
}

// The cards, three at a time, and the arrows (js/main.js enables them when there are more). $h: the card titles' heading level.
function mc_case_cards($cases, $h = 'h2') {
  ob_start(); ?>
  <div class="services__slider">
    <div class="services__grid">
      <?php foreach ($cases as $c): $text = get_field('card_text', $c->ID); ?>
      <article class="case-card"<?= mc_case_data($c->ID) ?>>
        <?= get_the_post_thumbnail($c->ID, 'large', ['class' => 'case-card__img']) ?>
        <div class="case-card__body">
          <<?= $h ?> class="h3"><?= mc_case_title($c->ID) ?></<?= $h ?>>
          <?php if ($text): ?><p class="body"><?= esc_html($text) ?></p><?php endif; ?>
          <?= mc_btn(['title' => 'View Case Study', 'url' => get_permalink($c), 'target' => '']) ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="services__nav">
    <button class="btn services__arrow services__arrow--prev" type="button" data-dir="-1" aria-label="Previous" disabled><?= mc_arrow() ?></button>
    <button class="btn services__arrow" type="button" data-dir="1" aria-label="Next" disabled><?= mc_arrow() ?></button>
  </div>
  <?php return ob_get_clean();
}

// The article text: gives the editor's plain paragraphs, headings and lists the site's text classes.
function mc_case_content($html) {
  $t = new WP_HTML_Tag_Processor($html);
  $classes = ['P' => ['body'], 'H2' => ['h3'], 'H3' => ['h4'], 'H4' => ['h4'], 'UL' => ['body', 'mc-list'], 'OL' => ['body', 'mc-list']];
  while ($t->next_tag()) foreach ($classes[$t->get_tag()] ?? [] as $c) $t->add_class($c);
  return $t->get_updated_html();
}

// ---------- Gravity Forms (the contact block's form) ----------
// Its own CSS is off: css/style.css draws the form as the design (.gform_wrapper rules). The submit button becomes the site's .btn with its arrow.
add_filter('gform_disable_css', '__return_true');
add_filter('gform_disable_form_theme_css', '__return_true');
add_filter('gform_submit_button', function ($button) {
  $button = preg_replace('/class=([\'"])gform_button button\1/', 'class=$1gform_button btn$1', $button);
  return preg_replace('~>([^<]*)</button>~', '><span class="button_label">$1</span>' . mc_arrow() . '</button>', $button, 1);
});

// ---------- guide search ----------
// Guides are Posts for now, so the site search (the search box in a cards block, and search.php) looks at Posts only.
add_action('pre_get_posts', function ($q) {
  if (!is_admin() && $q->is_main_query() && $q->is_search()) {
    $q->set('post_type', 'post');
    $q->set('posts_per_page', 9);
  }
});

// The live list under a search box (js/search.js): up to five matching guides, the total, and the results page link.
add_action('rest_api_init', function () {
  register_rest_route('myconsult/v1', '/search', [
    'methods' => 'GET',
    'permission_callback' => '__return_true',
    'args' => ['q' => ['required' => true, 'sanitize_callback' => 'sanitize_text_field']],
    'callback' => function ($req) {
      $q = new WP_Query(['s' => $req['q'], 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 5, 'ignore_sticky_posts' => true]);
      $items = array_map(fn($p) => ['title' => html_entity_decode(get_the_title($p), ENT_QUOTES, 'UTF-8'), 'url' => get_permalink($p), 'chip' => mc_guide_chip($p)], $q->posts);
      return ['total' => (int) $q->found_posts, 'items' => $items, 'all' => add_query_arg('s', rawurlencode($req['q']), home_url('/'))];
    },
  ]);
});

// A guide's product: its first category, unless that is the default one ("Uncategorized").
function mc_guide_chip($post) {
  foreach (get_the_category(is_object($post) ? $post->ID : $post) as $c) {
    if ((int) $c->term_id !== (int) get_option('default_category')) return $c->name;
  }
  return '';
}

// The search box: title left, field right; with JS, matching guides list under the field as you type (js/search.js).
function mc_search_form($title, $placeholder = '', $value = '') {
  ob_start(); ?>
  <form class="cards__search" role="search" action="<?= esc_url(home_url('/')) ?>" method="get" data-live="<?= esc_url(rest_url('myconsult/v1/search')) ?>">
    <h3 class="h3"><?= esc_html($title) ?></h3>
    <div class="cards__field">
      <input type="search" name="s" value="<?= esc_attr($value) ?>" placeholder="<?= esc_attr($placeholder) ?>" aria-label="<?= esc_attr($title) ?>" autocomplete="off">
      <button type="submit" aria-label="Search"><svg viewBox="0 0 20 20" aria-hidden="true"><circle cx="8.5" cy="8.5" r="6"/><path d="M13 13l5 5"/></svg></button>
      <div class="cards__results" hidden></div>
    </div>
  </form>
  <?php return ob_get_clean();
}
