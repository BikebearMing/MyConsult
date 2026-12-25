# MyConsult website

Marketing site for MyConsult, a Malaysian accounting consultancy. Live on WordPress at
https://myconsult.bear-demo.com (staging/demo host). Pages: Home (live), About (live as page ID 44, slug `about`; prototype `about.html`),
Accounting Software (live as page ID 94, slug `accounting-software`; prototype `accounting-software.html`),
AutoCount (live as page ID 105, child of Accounting Software; prototype `autocount.html`),
SQL Accounting (live as page ID 109, child of Accounting Software; prototype `sql-accounting.html`),
AutoCount vs SQL Accounting (live as page ID 113, child of Accounting Software; prototype `autocount-vs-sql.html`; some copy is placeholder),
Support (live as page ID 118, child of Accounting Software; prototype `support.html`; sections: hero, compare plans (systems, wide), how support works (cards, glow), switching support (why-choose, four columns, notes), first year included (text), FAQ (only the price answer is real copy)),
SQL Payroll (live as page ID 126, top level for now; prototype `sql-payroll.html`; breadcrumb parent Payroll Software is `#`, that page does not exist yet),
Outsourced Accounting (live as page ID 132, top level; prototype `outsourced-accounting.html`; most FAQ answers are placeholder),
e-Invoice (live as page ID 134, top level; prototype `e-invoice.html`; dates read off a blurry mock, check them),
Knowledge Hub (live as page ID 136, top level; prototype `knowledge-hub.html`; category cards link to `#`; its search box searches guides = Posts, see Guide search),
Implementation (live as page ID 142, top level; prototype `implementation.html`; the timeline steps 4 to 6, the unseen factor cards and most FAQ answers are placeholder; the Complex price is read off a blurry mock),
Contact (live as page ID 146, top level; prototype `contact.html`; the form is Gravity Forms form ID 1, "Contact: Book a free consultation", emailing info@myconsult.com.my; FAQ answers 1 and 3 are placeholder; the marketing checkbox is only recorded until a mailing-list add-on is chosen),
Myconsult HealthCheck (live as page ID 150, top level, slug `myconsult-healthcheck`; prototype `healthcheck.html`; FAQ answers other than "Who can get" are placeholder),
Request My Free HealthCheck (live as page ID 151, child of HealthCheck; prototype `healthcheck-request.html`; Gravity Forms form ID 2, "HealthCheck: Request my free HealthCheck": up to 5 PDF/Excel files of 10 MB, attached to the email to info@myconsult.com.my),
Careers (live as page ID 156, top level, slug `careers`; prototype `careers.html`; Gravity Forms form ID 4, "Careers: Application form" (form 3 is its first version, without the Privacy notice checkbox: trash it): one CV file (pdf/doc/docx, 10 MB), attached to the email to dax@myconsult.com.my; role links go to the form (`#apply`); the Privacy notice link is in the label of form 4 field 11 (edit it in Forms); value cards 5 to 7, the benefits intro line and most FAQ answers are placeholder),
Junior Accounts Executive (live as page ID 160, child of Careers, slug `junior-accounts-executive`; its row on Careers links here; prototype `junior-accounts-executive.html`; "Apply now" goes to the Careers form; the copy reads as account management, not accounting, and the benefits note "Suggested benefits copy, subject to confirmation with HR" is the design's own: confirm both),
Privacy Notice (live as page ID 163, top level, slug `privacy-notice`; the footer "Privacy Notice" menu item, the HealthCheck box link and the consent labels of forms 1, 2 and 4 point here (relative `/privacy-notice/`, set in each form's consent field in Forms); prototype `privacy-notice.html`; one `legal` block per section; "[publication date]", "[English / Bahasa Malaysia, lawyer to confirm]" and the company number (read off the design) need confirming; it names Google Analytics, Meta Pixel and a cookie banner, which the site does not have yet),
Case Studies (live as page ID 172, top level, slug `case-studies`; prototype `case-studies.html`; its cards are the Case Study posts; the Sort By bar filters them by System and Industry; the header and footer menus link here; the home "View case study" button is still `#`),
Case study posts (live as Case Studies in wp-admin, post type `case_study`, at `/case-studies/<slug>/`; template `wp/single-case_study.php`; prototype `case-study.html`; IDs 169 `six-outlet-retailer-autocount`, 170 `private-college-outsourced-accounting`, 171 `aps-manja-sql-accounting`; their Systems and Industries are our proposal, the client will edit them; all three use photo 21, only 473 px wide: replace with ones at least 1810 px wide).

## How the project is set up

There are two copies of the site, and the work flows one way:

1. **Static prototype** (`index.html`, `css/`, `js/`, `assets/`): the design source. Build and test changes here first.
2. **WordPress theme** (`wp/`): the same page split into ACF blocks so the client can edit it.
   `wp/build.sh` zips `wp/` together with the prototype's `css/`, `js/` and `assets/` into `dist/myconsult.zip`.

CSS and JS exist **only** in `css/` and `js/`; the theme has no copy of them. Section markup is the exception: it lives in two places,
the prototype pages and the theme's `render.php` files, so a markup change must be made in both.

Content (text, images, links) does **not** live in the repo. It lives in the WordPress Home page's blocks and the
"Site settings" options page, and the client edits it there.

## Repo map

```
index.html, about.html, accounting-software.html, autocount.html, sql-accounting.html, autocount-vs-sql.html, support.html, sql-payroll.html, outsourced-accounting.html, e-invoice.html, knowledge-hub.html, implementation.html, contact.html, healthcheck.html, healthcheck-request.html, careers.html, junior-accounts-executive.html, privacy-notice.html, case-studies.html, case-study.html, search.html (search results, sample data)
                           prototype pages; each <section> starts with a comment naming its ACF block and fields
css/style.css              all styles (desktop, vw-based, see Conventions)
js/main.js                 Lenis smooth scroll, GSAP text/section reveals, logo marquee, card-image fade-ins
js/search.js               live list under a search box (data-live = REST route myconsult/v1/search, in functions.php)
js/arcs.js + js/orb.js     hero: three.js particles + 3D orb (ES modules), scroll-pinned hero
assets/                    logo, orb model (.glb), footer orb, case image; about/ = the dashboard card images used by the home services and about what-we-do cards in the prototype (webp, extracted from the design PDF)
wp/style.css               theme header only
wp/functions.php           enqueues, menus, block registration, options page, template helpers (mc_btn, mc_arrow, mc_arrow_link, mc_menu, mc_anchor, mc_paras, mc_text_or_list)
wp/header.php, footer.php  header and footer (content from Site settings + 4 menus)
wp/index.php               renders the_content (the page's blocks)
wp/single-case_study.php   one case study (post type case_study)
wp/search.php              search results (guides = Posts): plain hero with the count, product filter chips, result cards, pages, the search box again
wp/blocks/<name>/          block.json + render.php, one per section
wp/acf-json/               ACF field groups (loaded automatically by ACF from the theme)
wp/inc/seed.php            one-time content seed on first theme activation (already ran on the live site)
wp/build.sh                builds dist/myconsult.zip
dist/myconsult.zip         last built theme (build output)
```

## WordPress setup on the live site

- Theme: `myconsult` (this repo). Plugin for fields: **ACF Pro** (Secure Custom Fields, the free fork, is installed but inactive; the theme works with either). Also active: SVG Support, Custom CSS & JS, Insert PHP Code Snippet,
  Disable Comments, a security headers plugin, Imunify.
- No FTP or server access was used. Deploys are through wp-admin only (see Deploying).
- Home page = static front page, built entirely from the blocks below.

### Blocks and fields

| Block (`acf/...`) | Fields |
|---|---|
| `hero` | eyebrow, title, text, arc_left_label, arc_right_label (side cards are decorative, hard-coded) |
| `page-hero` | title (line breaks kept; falls back to the page title), breadcrumb (optional; the last breadcrumb, falls back to the title), breadcrumb_parent (optional link: a middle breadcrumb), heading, text (line breaks kept), hide_orb (no ring/orb, text right under the title, dome lower: `.page-hero--plain`; the hero takes its height from its text, the dome 120 below it), glow (violet | blue; blue only with hide_orb: `.page-hero--blue`); ring and orb are decorative |
| `extras` | title, items, labelled "Columns" (repeater: icon (Media Library image, white, shown 32 px), title (line breaks kept), text); four to a row; notes (repeater, max 2: chip, title (optional, serif), text), two columns under the card; a single note sits centred (`.notes:has(> .note:only-child)`, shared by all notes) |
| `systems` | chip, title, cards (repeater: title, rows (repeater: label (optional), text (line breaks kept)), price_label, price (price line shows only when filled), prices (optional price list: price, label after it; used instead of price_label/price)), notes (repeater, max 2: chip, title, text, button; one note with only a button is a centred button). Two cards sit centred, three or more fill the width (four: four columns); wide (cards fill the width, rows in two columns lined up across the cards by a subgrid: `.systems--wide`), note, note_link (optional centred line under the cards), box_title, box_button (optional one-row box under the notes), glow (violet and pink at the bottom; a systems block straight after it gets a dome: `.systems--glow + .systems`), glow_colour (violet | blue; blue is the notes block's glow, for a why-choose after it: `.systems--glow-blue`), outro_title, outro_text (optional centred heading line under the cards) |
| `what-we-do` | chip, title, cards (repeater: image_back, image_front (Media Library images; position and tilt come from the card's place in the row), title (line breaks kept), links (repeater: link), note (line breaks kept, optional)) |
| `why-choose` | chip (optional), title, text, list_chip, items, labelled "Columns" (repeater: chip (optional), title (optional, line breaks kept), text), rule (dotted line between each column's title and text: `.why--rule`), note (line breaks kept), note_link (optional line under the card), notes (repeater, max 2: chip, title, text (blank line = new paragraph), button, button_2 (a second button beside the first)), two columns under the card. Four columns span the full width. flat (no dome, for a section without a glow above: `.why--flat`). Straight under a hide_orb page hero it drops its own dome (`.page-hero--plain + .why`). bare, labelled "No card" (columns straight on the page: `.why--bare`), box_title, box_link, box_button (optional one-row box under the columns: `.why__box`); a column's title is optional; two columns sit centred, 844 wide; four or five columns span the full width; sans, labelled "Sans titles" (column titles in the sans font: `.why--sans`); numbered (01, 02… before each title: `.why--numbered`); a column's text is optional; wide, labelled "Full width" (two columns span the card's width: `.why--wide`); the text keeps line breaks; a column's text whose lines all start with "- " is a bulleted list (`mc_text_or_list()`) |
| `leadership` | title, people (repeater: photo, name, role (line breaks kept), bio, linkedin, youtube; an icon shows only when its link is filled) |
| `partners` | title, groups (repeater: title, text (both keep line breaks), logos (repeater: logo, name)), cert_logo, cert_label, cert_text |
| `about-intro` | location (optional, pin icon), chip (optional, sits in the title's first-line indent), title (line breaks kept), text, stats (repeater: value, label (line breaks kept)), button (link) |
| `logos` | label, logos (repeater: logo image, name, gap in design px) |
| `services` | chip, title, text, slides, labelled "Cards" (repeater: image_back, image_front, title, points repeater, button) |
| `case-studies` | chip, title, cases (repeater: image, title, text, solution, results, link) |
| `case-list` | show_filter (the "Sort By" bar: System and Industry menus, one choice each, a card must match both; the options are the values in use by published case studies, `js/main.js`). The cards are all published Case Study posts, by Order, then newest first; each carries its hidden filter values as `data-system` / `data-industry`. Three show at a time (the services slider in `js/main.js`); the arrows always show, disabled with three cards or fewer. Straight under a blue hide_orb page hero, the hero has a soft glow and no dome |
| `factors` | chip (optional), title, cards (repeater: title (line breaks kept), text (blank line = new paragraph)), active (the card open at first, from 1). Slider: the open card is centred and shows its text, the others only their title; arrows or a click move it (`js/main.js`). compact (shorter cards, the open card's text at the bottom: `.factors--compact`), note (optional centred line under the arrows) |
| `notes` | title, notes (repeater, max 2: chip, title, text, button (optional)), glow (blue glow at the sides and bottom; follow it with a why-choose block, whose dome curves over it) |
| `phases` | chip, title, text, phases, labelled "Cards" (repeater: chip (optional), title (line breaks kept), text (optional, blank line = new paragraph), label, value (optional)), note. Slider: three show at a time, the arrows step one card along (`js/main.js`); small, labelled "Small cards" (310 cards from the 82 side, four show at a time: `.phases--small`) |
| `steps` | title, steps (repeater: label (chip; the number 01, 02… is added), text), three to a row with dotted lines between columns and rows; glow (the notes block's blue glow: `.steps-section--glow`) |
| `text` | chip (optional), title, text (blank line = new paragraph), link (optional, added to the end of the text), centred |
| `contact` | title (falls back to the page title), hours_label, hours (line breaks kept), form_title, form (Gravity Forms form ID; rendered with `gravity_form()`). Address, email and phone come from Site settings. Breadcrumb Home / page title. The prototype holds a copy of the form's Gravity Forms markup, so one set of `.gform_wrapper` rules styles both |
| `map` | title, button (link), embed (Google Maps "Embed a map" HTML or its src; only google.* hosts are used), photo (optional image over the map's right side, 302 wide, linked to the button), glow (violet and pink at the bottom: `.map-section--glow`; a channels block after it gets a dome) |
| `channels` | chip, title, lead (line breaks kept), lead_button, contacts, labelled "Numbers" (repeater, max 2: label, value, url (tel:, https://wa.me/…)), cards (repeater: title (line breaks kept), button), glow (blue at the bottom, on `::after` over its own dome; a faq straight after it gets a dome: `.channels--glow + .faq`) |
| `features` | chip (optional), title, cards (repeater, max 3: title (line breaks kept), text (blank line = new paragraph), chip, chip_text, note (italic)), image (Media Library image). The first card spans two rows, the next two stack beside it, the image fills the third column |
| `form-section` | title, form (Gravity Forms form ID), in the 741 middle. The multi-file upload field is drawn as an input row with its label inside (`.gfield--type-fileupload`); side, labelled "Title at the side" (title left, form right, in the FAQ's columns: `.form-section--side`), note (optional small line under the form; an email address becomes a link) |
| `timeline` | chip (optional), title, steps (repeater: title, text). Steps on pink dots along a dotted line; three show at a time, the arrows step one along (`js/main.js`, with the phases slider); text (under the title), note (under the steps), glow (the notes block's blue glow: `.timeline--glow`; a cards block after it gets a dome). Four steps all show, 320 apart, no arrows |
| `roles` | title (line breaks kept), text (blank line = new paragraph), roles (repeater: chip, title, text, link (the whole row; the arrow shows only with a link)), glow (the notes block's blue glow: `.roles--glow`; a why-choose after it curves its dome over it). Title and text left, the list right, in the FAQ's columns |
| `cta-box` | title (line breaks kept), text, button: a card in the middle (844), title left, text and button right; 150 to the footer, as the FAQ |
| `legal` | title (also its side menu entry; the section id is the title as a slug, or the block's anchor), text (blank line = new paragraph, line breaks kept, emails become links), collect_label, use_label (the rows' chips, default "We collect" / "We use it to"), rows (repeater: title, collect, use), cards (repeater: title, text, wide), note. Sits in the FAQ's right-hand column; `js/main.js` wraps the page's legal sections in `.legal-doc` with a sticky side menu of their titles that marks the section in view |
| `cards` | chip (optional), title, text (optional, under the title), cards (repeater: chip, title (line breaks kept), text (blank line = new paragraph), button, link (the whole card is a link; no button then)), three to a row (four cards: four), each card a subgrid so chips, titles, texts and buttons line up; note (optional centred line under the cards); search_title, search_placeholder (optional search box, WordPress search); glow (the notes block's blue glow: `.cards-section--glow`); the note keeps line breaks |
| `faq` | title (line breaks kept), items (repeater: question, answer; the first is always open), optional box under the questions: cta_title (line breaks kept), cta_text, cta_button (with no cta_text the box is one row: `.faq__cta--row`) |

- **Case Study posts** (`case_study`, registered in functions.php): post title, Featured image (photo), editor (article text), Tags (shown above the back button), Order (Page Attributes), fields display_title (title with line breaks, optional), card_text, intro (`group_case_study.json`). Systems and Industries are taxonomies (`case_system`, `case_industry`) for the filters only, never shown on the site. Empty parts are left out. Permalinks refresh once per `myconsult_rewrites` number: raise it in functions.php when a slug changes.
- **Site settings** (options page): header_cta, cta_title, cta_address, cta_button, phone, email, contact_address,
  copyright (the year is added automatically).
- **Menus** (Appearance > Menus): Header, Footer: solutions, Footer: links, Footer: legal. Linked to their pages, except Business Process Automation (footer) and Payroll Software / SQL E-Leave (header), still `#`. Footer Payroll items go to SQL Payroll until there is a payroll page.
- **Card images** (home `services`, about `what-we-do`): each card has a Back image and a Front image set from the Media Library.
  Position, width and tilt come from the card's place in the row (CSS), not from the image. Images in blocks are always
  Media Library image fields, never a dropdown of built-in visuals.
- Logos: upload **white logos on transparent background, exported at 3x**. Each displays at a third of its pixel height.

## Conventions

- **Gravity Forms:** its own CSS is off (`gform_disable_css`, `gform_disable_form_theme_css` in functions.php) and `css/style.css` styles its markup
  (`.gform_wrapper`): placeholders only (labels hidden: field label visibility "hidden"), half-width fields two to a row, consent and
  checkbox fields as switch pills. The submit button is turned into `.btn` with the arrow (`gform_submit_button`). The text reveals skip everything inside `.gform_wrapper`: Gravity Forms replaces its markup after an AJAX submit, which would leave revealed text hidden. Its REST API is off;
  forms were created with Forms > Import/Export. After changing a form's fields, copy its markup from the form preview into the prototype.

- **Guide search:** guides are standard Posts for now (categories = products: AutoCount, SQL Accounting, SQL Payroll...).
  The site search looks at Posts only (`pre_get_posts` in functions.php, nine to a page) and renders `search.php`. A cards block
  with search_title shows the box (`mc_search_form()`); as you type, `js/search.js` lists up to five guides from the REST route
  `myconsult/v1/search?q=`. The filter chips list categories that have guides; "Uncategorized" never shows.

- **Sizing:** the design is 1440 px wide. Every size is written as `design px / 1440 * 100vw` and commented with the
  design px value, e.g. `width: 13.611vw; /* 196 */`. Keep doing this.
- **Small screens** (up to 1024 wide; no mock): one stacked layout at the end of `css/style.css`, in **px, not vw**, with a tablet part (700 to 1024). It covers every page.
  Rows of columns stack, with the dotted dividers turned horizontal; card grids fit as many 300 px columns as there is room for; phases swipe; factor cards are all open;
  the timeline runs down the page; form fields are 16 px (smaller makes iPhones zoom in). The page hero's text keeps only the line breaks that end a sentence or make a blank line.
  One side margin (`--gutter`: 28 on a 390 phone, 48 on tablets) for the header, every section and the footer.
  A new block needs its own rules there. `small` in `js/main.js` is the same breakpoint: line breaks in titles become spaces, headings reveal per word. The menu button
  opens `.header__nav` as a card; the header button is repeated inside it for phones. Services cards swipe. The hero stage is wider than the screen (200vw, tablets 140vw).
- **Spacing scale** (`:root` in `css/style.css`): the designer's spacing drifts by a few px between sections, so use the
  tokens, not the px measured off the mock. `--space-xs` 7, `--space-s` 20 (text under a heading or card title, between cards),
  `--space-m` 40 (heading to cards, card to notes/box, card padding top/bottom and after a divider), `--space-btn` 32 (text to button),
  `--space-section` 120 (one section's content to the next section's chip/heading), `--gutter` 24 (full-width card rows),
  `--card-pad-x` 30, `--card-radius`, `--card-bg`, `--stem` 62 (every section chip has the same stem; no inline `--h`).
  Exceptions kept on purpose: the dome/glow geometry (services, cases, what, footer), the FAQ's 150 to the footer, and
  bespoke layouts (hero, about intro, case and leader card insides). A section chip (`.chip:has(+ .stem)`) is 12px.
- **Fonts:** Instrument Serif (headings, `.h1–.h3`), Inter Tight (body/UI, `.body`, `.h4`, `.button_label`),
  Space Mono (labels, chips, numbers). Loaded from Google Fonts.
- **Block names** use hyphens (`about-intro`). WordPress block names can't contain underscores.
- **ACF field keys** follow `field_<group>_<name>[_<sub>]` (e.g. `field_services_slides_points_text`). Never rename
  an existing key or field name; existing content is stored against them. Add new fields instead.
- **Editing fields:** edit the JSON in `wp/acf-json/` (bump `modified`), rebuild and deploy. Editing field groups in
  wp-admin writes to the server's copy, which the next theme upload overwrites. If someone changed fields in wp-admin,
  use ACF's sync/export first.
- **Notes** (`.notes` / `.note`): the two-column chip-or-title + text + button row under a card, shared by `extras`, `systems` and the `notes` block. A button linking to `#book` opens the booking popup (`js/booking.js`).
- **Blue glow + curve between sections** (home services/case studies, about what-we-do/why-choose): the upper section carries the
  whole gradient (`transparent calc(100% - Nvw), #045A93`, to its very bottom, with 8vw extra bottom padding); the lower section has
  no background, `margin-top: -8vw`, and a `::before` dome, so the curve is cut out of one continuous gradient. Don't split the
  glow across the two sections.
- **One block per section**, so the client can duplicate and reorder sections with Gutenberg's native tools.
- **Comments:** each `<section>` in `index.html` carries a comment listing its block and fields. Keep it accurate.

## Making a change

1. Change the prototype (`index.html`, `css/`, `js/`). Serve it locally (`python3 -m http.server` in the repo root) and check it.
2. If markup changed, mirror it in `wp/blocks/<name>/render.php`. If fields changed, update `wp/acf-json/`.
3. Check in a browser at 1440x900, including scrolling, reloading mid-page and the animations. Playwright screenshots work well for this.
4. `wp/build.sh`, then deploy.
5. Update content in WordPress if the change needs new content.

## Deploying

1. Run `wp/build.sh`. It writes `dist/myconsult.zip` (about 3.8 MB).
2. In wp-admin: Appearance > Themes > Add New > Upload Theme, choose the zip, then **"Replace installed with uploaded"**.
3. Content is unaffected by theme uploads. `inc/seed.php` only runs on first activation and is guarded by the
   `myconsult_seeded` option, so it won't re-run. Don't delete that option, or the seed creates a second Home page.
4. Cache busting: CSS/JS `?ver=` comes from each file's modification time (`mc_ver()`), so no version bump is needed.
5. Check the live site after deploying.

Content can be edited by hand in the block editor, or scripted through the WP REST API from a logged-in session
(nonce `wpApiSettings.nonce` in wp-admin). ACF block data in `post_content` is stored flat, postmeta-style:
`name`, `_name` = field key, repeaters as `name` = row count plus `name_0_sub` / `_name_0_sub`.

## Animation rules (learned the hard way)

- **Don't use `once: true` on ScrollTriggers.** Each one deletes itself when it fires. Reloading mid-page fires many at
  once during ScrollTrigger's refresh loop, which crashed it and stopped `main.js` partway. The default
  `toggleActions` already plays once without reversing.
- **Per-letter CSS blur is GPU-expensive.** Every blurred element is its own GPU pass per frame, so dozens of letters
  blurring at once drops scrolling to about 30 fps on an M1. Measured fixes, currently **not applied**, held for a
  later performance pass:
  - blur per word instead of per letter
  - keep not-yet-revealed letters only `visibility: hidden` (no transform or blur) until their tween starts
  - revert SplitText once a reveal finishes
  - cap the hero canvas DPR at 1.5
  - precompile the particle shaders (`renderer.compile`) to avoid a roughly 90 ms stall on first scroll
- Services body text (`.services .body`) is deliberately **not** animated (client request).
- The hero pin is created in `js/arcs.js`, which loads after three.js from the CDN. See Known issues.

## Known issues and open items

- **Reloading mid-page can land at the wrong position**, occasionally leaving reveals below unplayed. Cause: the hero
  pin (which adds a screen of height) is created only after three.js downloads, after the browser has restored the
  scroll position. Suggested fix: create the pin in `main.js` straight away and have `arcs.js` reuse it.
- **Scroll smoothness:** see the animation rules above. The work is measured but not applied.
- **Admin bar:** when logged in, the WP admin bar covers the fixed header. Visitors aren't affected.
- **Placeholder content:**
  - some menu links (see Menus) and most button links are `#`; in the prototype, nearly all are
  - services card 3 ("e-Invoice and MyInvois") bullets 2–4 were written from earlier copy, because the mock repeated
    card 1's bullets; confirm with the client
  - the hero side cards and the dashboard images on the cards are illustrative
- **Header logo** is the theme asset `assets/myconsult-logo.svg`. Custom-logo support isn't wired up.
- `orb.js` loads `lil-gui` for a debug panel (open the page with `?lab`); it's imported on every hero page load.
- `dist/myconsult.zip` is committed. Either rebuild it before each deploy or gitignore it; don't hand-edit it.

## Access

No credentials are stored in the repo. WordPress admin access comes from the site owner.
Design files: Figma "[WEB] MyConsult" (page "Rework" holds the current homepage frames). Use your own Figma access token, and
never commit one.

