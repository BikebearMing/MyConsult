// Phones and tablets: the stacked layout at the end of css/style.css (same width there).
var small = window.matchMedia('(max-width: 1024px)');

// ---------- phone menu ----------
// The bar's button opens the menu under it. An item with a dropdown gets its own arrow button, so the item itself stays a link.
(function () {
  var toggle = document.querySelector('.header__toggle'), nav = document.querySelector('.header__nav');
  if (!toggle || !nav) return;
  function open(on) {
    toggle.setAttribute('aria-expanded', on);
    nav.classList.toggle('is-open', on);
    if (window.lenis) window.lenis[on ? 'stop' : 'start']();       // the page behind stays put
  }
  function isOpen() { return nav.classList.contains('is-open'); }
  Array.prototype.forEach.call(nav.querySelectorAll('.has-sub'), function (li) {
    var b = document.createElement('button');
    b.type = 'button'; b.className = 'header__sub-toggle'; b.setAttribute('aria-expanded', 'false');
    b.setAttribute('aria-label', 'Show ' + li.querySelector('a').textContent.trim() + ' links');
    b.innerHTML = '<svg viewBox="0 0 12 7" aria-hidden="true"><path d="M1 1l5 5 5-5"/></svg>';
    b.addEventListener('click', function () { b.setAttribute('aria-expanded', li.classList.toggle('is-open')); });
    li.insertBefore(b, li.querySelector('.header__sub'));
  });
  toggle.addEventListener('click', function () { open(!isOpen()); });
  nav.addEventListener('click', function (e) { if (isOpen() && e.target.closest('a')) open(false); });
  document.addEventListener('click', function (e) { if (isOpen() && !e.target.closest('.header')) open(false); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && isOpen()) { open(false); toggle.focus(); } });
  small.addEventListener('change', function () { if (isOpen()) open(false); });
})();

// The titles' line breaks are set for the wide design: on small screens they become spaces, and the text wraps on its own.
if (small.matches) {
  Array.prototype.forEach.call(document.querySelectorAll(':is(section, article) :is(h1, h2, h3, .about__stat-label) br'), function (br) { br.replaceWith(' '); });
  // The page hero's text keeps the breaks that end a sentence or make a blank line; the ones that only wrap a line go.
  Array.prototype.forEach.call(document.querySelectorAll('.page-hero__text'), function (p) {
    p.innerHTML = p.innerHTML.replace(/([^\s.!?:>])\s*<br>\s*(?!\s*<br>)/g, '$1 ');
  });
}

// ---------- services and case list slider ----------
// Three cards show at a time. With more, the arrows under them appear and step the row one card along (--i, css/style.css).
// Cards outside the window are inert, so keyboard focus can't land on a hidden card. Runs before the animation code
// below (and without it, under reduced motion too), so ScrollTrigger measures the page with the arrows already shown.
// The case list (Case Studies) always shows its arrows; with three cards or fewer they stay disabled, as in the markup.
Array.prototype.forEach.call(document.querySelectorAll('.services, .case-list'), function (sec) {
  var grid = sec.querySelector('.services__grid'), nav = sec.querySelector('.services__nav');
  if (!grid || !nav) return;
  var list = sec.classList.contains('case-list'), i = 0;
  if (!list && grid.children.length < 4) return;
  var prev = nav.querySelector('[data-dir="-1"]'), next = nav.querySelector('[data-dir="1"]');
  function go(n) {
    var cards = Array.prototype.filter.call(grid.children, function (c) { return !c.hidden; });   // the case list's filter hides cards
    var max = Math.max(0, cards.length - 3);
    i = Math.max(0, Math.min(max, n));
    grid.style.setProperty('--i', i);
    prev.disabled = i === 0; next.disabled = i === max;
    var swipe = small.matches;                                      // on small screens the cards swipe or stack: none is out of reach
    cards.forEach(function (c, k) { c.inert = !swipe && (k < i || k >= i + 3); });
  }
  sec.addEventListener('case-filter', function () { go(0); });
  small.addEventListener('change', function () { go(0); });
  nav.hidden = false;
  nav.addEventListener('click', function (e) { var b = e.target.closest('button'); if (b) go(i + +b.dataset.dir); });
  go(0);
});

// ---------- case list filter ----------
// The Sort By bar's System and Industry buttons each open a menu. One choice per menu; with both set, a card must match both.
// The cards carry their values as data-system and data-industry (slugs separated by spaces). The button shows the choice.
Array.prototype.forEach.call(document.querySelectorAll('.case-list__bar'), function (bar) {
  var sec = bar.closest('.case-list'), empty = sec.querySelector('.case-list__empty'), slider = sec.querySelector('.services__slider'), nav = sec.querySelector('.services__nav');
  var filters = Array.prototype.slice.call(bar.querySelectorAll('.case-filter')), chosen = {};
  function open(f, on) { f.querySelector('.btn').setAttribute('aria-expanded', on); f.querySelector('.case-filter__menu').hidden = !on; }
  function closeAll(but) { filters.forEach(function (f) { if (f !== but) open(f, false); }); }
  function choose(f, value) {
    chosen[f.dataset.filter] = value;
    var label = f.querySelector('.button_label');
    Array.prototype.forEach.call(f.querySelectorAll('.case-filter__menu button'), function (b) {
      var on = b.dataset.value === value;
      b.setAttribute('aria-pressed', on);
      if (on) { label.textContent = value ? b.textContent : f.dataset.label; label.removeAttribute('aria-label'); }   // SplitText's aria-label holds the old text
    });
    f.classList.toggle('is-set', !!value);
  }
  function apply() {
    var shown = 0;
    Array.prototype.forEach.call(sec.querySelectorAll('.case-card'), function (c) {
      c.hidden = !filters.every(function (f) { var k = f.dataset.filter; return !chosen[k] || (c.dataset[k] || '').split(' ').indexOf(chosen[k]) > -1; });
      if (!c.hidden) shown++;
    });
    empty.hidden = shown > 0; slider.hidden = nav.hidden = !shown;
    sec.dispatchEvent(new CustomEvent('case-filter'));
    if (window.ScrollTrigger) ScrollTrigger.refresh();   // the page can change height
  }
  filters.forEach(function (f) {
    var btn = f.querySelector('.btn');
    btn.addEventListener('click', function () { closeAll(f); open(f, btn.getAttribute('aria-expanded') !== 'true'); });
    f.querySelector('.case-filter__menu').addEventListener('click', function (e) {
      var b = e.target.closest('button');
      if (!b) return;
      choose(f, b.dataset.value); open(f, false); btn.focus(); apply();
    });
    f.addEventListener('keydown', function (e) { if (e.key === 'Escape' && btn.getAttribute('aria-expanded') === 'true') { open(f, false); btn.focus(); } });
    f.addEventListener('focusout', function (e) { if (e.relatedTarget && !f.contains(e.relatedTarget)) open(f, false); });
  });
  document.addEventListener('click', function (e) { if (!bar.contains(e.target)) closeAll(); });
  empty.querySelector('button').addEventListener('click', function () { filters.forEach(function (f) { choose(f, ''); }); apply(); filters[0].querySelector('.btn').focus(); });
});

// ---------- phases and timeline slider ----------
// The same as the services slider: three cards show at a time (the next peeks in), the arrows step the row one card along (--i).
// The timeline (Implementation: how it works) steps the same way.
Array.prototype.forEach.call(document.querySelectorAll('.phases, .timeline'), function (sec) {
  var track = sec.querySelector('.phases__track, .timeline__track'), nav = sec.querySelector('.services__nav');
  if (!track || !nav) return;
  var cards = track.children, max = cards.length - (sec.classList.contains('phases--small') || (sec.classList.contains('timeline') && cards.length === 4) ? 4 : 3), i = 0;   // small cards, or a timeline of four: four show
  if (max < 1) return;
  var prev = nav.querySelector('[data-dir="-1"]'), next = nav.querySelector('[data-dir="1"]');
  function go(n) {
    i = Math.max(0, Math.min(max, n));
    track.style.setProperty('--i', i);
    prev.disabled = i === 0; next.disabled = i === max;
  }
  nav.hidden = false;
  nav.addEventListener('click', function (e) { var b = e.target.closest('button'); if (b) go(i + +b.dataset.dir); });
  go(0);
});

// ---------- legal pages: side menu ----------
// The page's Legal sections (privacy notice) are wrapped, with a menu of their titles in the left column. The menu sticks under
// the header and marks the section in view; its links are #anchors (Lenis scrolls to them). Runs before the animation code,
// so ScrollTrigger measures the wrapped page, and reads the titles before they are split into letters.
(function () {
  var first = document.querySelector('.legal');
  if (!first) return;
  var doc = document.createElement('div'), nav = document.createElement('nav'), list = document.createElement('ul'), links = {};
  doc.className = 'legal-doc'; nav.className = 'legal-nav'; nav.setAttribute('aria-label', 'On this page');
  first.parentNode.insertBefore(doc, first);
  nav.appendChild(list); doc.appendChild(nav);
  for (var sec = first, next; sec && sec.classList.contains('legal'); sec = next) {
    next = sec.nextElementSibling;
    doc.appendChild(sec);
    var h = sec.querySelector('h2');
    if (!h || !sec.id) continue;
    var li = document.createElement('li'), a = document.createElement('a');
    a.className = 'legal-nav__link'; a.href = '#' + sec.id; a.textContent = h.textContent;
    li.appendChild(a); list.appendChild(li); links[sec.id] = a;
  }
  function mark(id) { for (var k in links) { links[k].classList.toggle('is-active', k === id); if (k === id) links[k].setAttribute('aria-current', 'location'); else links[k].removeAttribute('aria-current'); } }
  mark(first.id);
  // a link scrolls its section to 120 below the top (under the header), smoothly when Lenis runs
  nav.addEventListener('click', function (e) {
    var l = e.target.closest('a'), t = l && document.getElementById(l.hash.slice(1));
    if (!t) return;
    e.preventDefault(); e.stopPropagation();
    var off = -innerWidth * 0.08333;
    if (window.lenis) window.lenis.scrollTo(t, { offset: off }); else scrollTo({ top: t.getBoundingClientRect().top + scrollY + off, behavior: 'smooth' });
    history.replaceState(null, '', l.hash); mark(t.id);
  });
  var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) mark(e.target.id); }); }, { rootMargin: '-35% 0px -60% 0px' });   // the section across a band 35% down the screen
  Array.prototype.forEach.call(doc.querySelectorAll('.legal'), function (s) { io.observe(s); });
  // at the bottom of the page the last sections can't reach that band: mark the last one with a menu entry
  var ids = Object.keys(links), atEnd = false;
  addEventListener('scroll', function () {
    var end = scrollY + innerHeight >= document.documentElement.scrollHeight - 2;
    if (end && !atEnd) mark(ids[ids.length - 1]);
    atEnd = end;
  }, { passive: true });
})();

// ---------- factors slider ----------
// The active card sits in the middle, open; the arrows or a click on another card move it (--i and .is-active, css/style.css).
Array.prototype.forEach.call(document.querySelectorAll('.factors'), function (sec) {
  var track = sec.querySelector('.factors__track'), nav = sec.querySelector('.factors__nav');
  if (!track || !nav || track.children.length < 2) return;
  var cards = track.children, i = Math.max(0, Array.prototype.indexOf.call(cards, track.querySelector('.is-active')));
  var prev = nav.querySelector('[data-dir="-1"]'), next = nav.querySelector('[data-dir="1"]');
  function go(n) {
    i = Math.max(0, Math.min(cards.length - 1, n));
    track.style.setProperty('--i', i);
    prev.disabled = i === 0; next.disabled = i === cards.length - 1;
    Array.prototype.forEach.call(cards, function (c, k) { c.classList.toggle('is-active', k === i); c.querySelector('.factor__body').inert = !small.matches && k !== i;   /* small screens show them all */ });
  }
  nav.hidden = false;
  nav.addEventListener('click', function (e) { var b = e.target.closest('button'); if (b) go(i + +b.dataset.dir); });
  track.addEventListener('click', function (e) { var c = e.target.closest('.factor'); if (c) go(Array.prototype.indexOf.call(cards, c)); });
  go(i);
});

(function () {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !window.gsap || !window.Lenis) return;

  gsap.registerPlugin(ScrollTrigger, SplitText);
  document.documentElement.classList.add('js');

  // ---------- lenis ----------
  // anchors: true makes Lenis handle #links; set scroll-padding-top on html for the sticky-header offset.
  var lenis = window.lenis = new Lenis({ anchors: true });
  lenis.on('scroll', ScrollTrigger.update);
  gsap.ticker.add(function (t) { lenis.raf(t * 1000); });
  // Lag smoothing stays on (Lenis' docs turn it off): the orb's load and shader compile freeze the main
  // thread, and with it off every intro tween running at the time would jump to its end.

  // ---------- reveals the page can't scroll far enough to reach ----------
  // A reveal near the bottom of the page can have its start below the furthest scroll. Reaching the bottom plays those.
  // (clamp() would fix that too, but it also clamps the hero's starts to 0, which only fire after the first scroll.)
  var reveals = [];
  function late(anim) { reveals.push(anim); return anim; }
  ScrollTrigger.create({ start: function () { return ScrollTrigger.maxScroll(window) - 1; }, onEnter: function () {
    reveals.forEach(function (a) { if (a.scrollTrigger && a.scrollTrigger.start > ScrollTrigger.maxScroll(window) - 1) a.play(); });
  } });

  // Reveals play once without `once: true`: the default toggleActions (play none none none) never reverse.
  // `once` kills each trigger as it fires, and on a reload part-way down the page every trigger above the fold
  // fires during ScrollTrigger's refresh loop, shrinking the list under it and crashing it (the rest of this file then never ran).

  // ---------- serif heading reveal ----------
  // Characters sharpen out of a heavy blur, sweeping left to right along each line.
  // Scroll-triggered, plays once. Applies to every Instrument Serif heading automatically.
  // data-delay="seconds" on any revealed element offsets it, for sequencing (see the hero).
  gsap.utils.toArray('h1, h2, h3, .h1, .h2, .h3').forEach(function (el) {
    if (el.closest('.gform_wrapper')) return;   // the form's error summary heading, re-rendered by Gravity Forms
    var d = +el.dataset.delay || 0;
    // Small screens: whole words, not letters. A blur per letter is too heavy for phones. (A word takes the .char class, for its gradient.)
    SplitText.create(el, {
      type: small.matches ? 'words' : 'words,chars', // words keep chars from wrapping mid-word
      wordsClass: small.matches ? 'char' : 'word',
      charsClass: 'char',
      autoSplit: true, // waits for fonts, re-splits on resize
      onSplit: function (self) {
        var bits = self.chars.length ? self.chars : self.words;
        // Line each character's gradient slice up with its position in the heading.
        var left = el.getBoundingClientRect().left, width = el.offsetWidth;
        bits.forEach(function (c) {
          c.style.backgroundSize = width + 'px 100%';
          c.style.backgroundPosition = (left - c.getBoundingClientRect().left) + 'px 0';
        });
        // Resting text colour (resolves var(--text)); chars start fully transparent so the gradient shows through.
        var rgb = gsap.utils.splitColor(getComputedStyle(el).color);
        var solid = 'rgb(' + rgb[0] + ',' + rgb[1] + ',' + rgb[2] + ')';
        gsap.set(bits, { color: 'rgba(' + rgb[0] + ',' + rgb[1] + ',' + rgb[2] + ',0)' });
        gsap.set(el, { visibility: 'visible' });

        var stagger = small.matches ? 0.05 : Math.min(0.02, 1 / bits.length); // per-char, but the whole sweep never exceeds ~1s
        return late(gsap.timeline({ scrollTrigger: { trigger: el, start: 'top 85%' } }))
          .from(bits, { filter: 'blur(20px)', autoAlpha: 0, duration: 1.2, ease: 'power2.out', stagger: stagger }, d)
          .to(bits, { color: solid, duration: 0.8, ease: 'power1.inOut', stagger: stagger }, d + 0.6) // gradient -> plain
          .set(bits, { backgroundImage: 'none' }); // nothing left behind
      }
    });
  });

  // ---------- sans text reveal (.h5, .body, .button_label) ----------
  // Letters swing up into place line by line as each line scrolls in. Plays once.
  // Adapted from madewithgsap effect 058; the original also swings lines back out at the top.
  document.fonts.ready.then(function () {
    gsap.utils.toArray('h5, .h5, .body, .button_label').forEach(function (el) {
      // services body text is not animated, just shown (its slides carry a lot of text)
      if (el.matches('.services .body')) return gsap.set(el, { visibility: 'visible' });
      if (el.closest('.gform_wrapper')) return;   // the form's text is shown as is: Gravity Forms re-renders it after each submit (css/style.css)
      var split = SplitText.create(el, { type: 'words,chars', mask: 'chars', charsClass: 'char' });
      gsap.set(el, { visibility: 'visible' });

      // Group characters by line (same top edge). No line wrappers, so the text still reflows on resize.
      var lines = {};
      split.chars.forEach(function (c) {
        var top = Math.round(c.parentNode.getBoundingClientRect().top);
        (lines[top] = lines[top] || []).push(c);
      });

      var swing = { rotate: -80, xPercent: -14, duration: 0.4, stagger: 0.007, ease: 'back.out(1.1)' };
      // With data-delay: one trigger for the element, lines follow each other. Without: each line triggers as it scrolls in.
      if ('delay' in el.dataset) {
        var tl = late(gsap.timeline({ scrollTrigger: { trigger: el, start: 'top 90%' } }));
        Object.keys(lines).forEach(function (top, i) { tl.from(lines[top], swing, +el.dataset.delay + i * 0.12); });
      } else Object.keys(lines).forEach(function (top) {
        late(gsap.from(lines[top], Object.assign({ scrollTrigger: { trigger: lines[top][0], start: 'bottom 80%' } }, swing)));
      });
    });
  });

  // ---------- [data-reveal] blocks (hero cards) ----------
  // Block rises out of a blur, then its insides animate. Delays go in the timeline, not the tween:
  // ScrollTrigger skips a tween's own delay.
  gsap.utils.toArray('[data-reveal]').forEach(function (el) {
    var d = +el.dataset.delay || 0;
    var tl = late(gsap.timeline({ scrollTrigger: { trigger: el, start: 'top 90%' } }))
      .from(el, { autoAlpha: 0, y: '2vw', filter: 'blur(12px)', duration: 1.1, ease: 'power3.out', clearProps: 'filter' }, d); // a leftover blur(0) keeps a filter layer
    function part(sel, vars, at) { var t = el.querySelectorAll(sel); if (t.length) tl.from(t, vars, d + at); }
    part('.bars i', { scaleY: 0, transformOrigin: '50% 100%', duration: 0.8, ease: 'power3.out', stagger: 0.04, clearProps: 'transform' }, 0.3);
    part('.stat__chart', { clipPath: 'inset(0 45% 0 0)', duration: 1.2, ease: 'power2.inOut' }, 0.3);
    part('.stat__tag', { autoAlpha: 0, y: 4, duration: 0.5, ease: 'power2.out' }, 1.1);
    part('.ai-card__bar i', { width: 0, duration: 1.4, ease: 'power2.out', clearProps: 'width' }, 0.4);
  });

  // ---------- header ----------
  // Drops in on load; its labels then swing in (data-delay, sans reveal above). clearProps: a leftover
  // filter would switch off the bar's backdrop blur.
  gsap.from('.header', { y: '-1.5vw', autoAlpha: 0, filter: 'blur(10px)', duration: 1, ease: 'power3.out', clearProps: 'filter' });

  // hero arcs scroll animation lives in js/arcs.js (it needs three.js)

  // the logo strip only runs while it is on screen (see .is-in in style.css)
  gsap.utils.toArray('.logos').forEach(function (el) { ScrollTrigger.create({ trigger: el, toggleClass: 'is-in' }); });

  // ---------- card images (home services cards, about what-we-do cards) ----------
  // Each card's two dashboard images fade in one after the other (back first) when the card scrolls into view,
  // a beat after the card to its left.
  gsap.utils.toArray('.service, .what-card').forEach(function (card) {
    var i = Array.prototype.indexOf.call(card.parentNode.children, card);
    var imgs = card.querySelectorAll('.service__img, .what-card__img');
    if (imgs.length) late(gsap.timeline({ scrollTrigger: { trigger: card, start: 'top 75%' } }))
      .from(imgs, { autoAlpha: 0, y: '1.2vw', duration: 1.1, ease: 'power2.out', stagger: 0.25 }, i % 3 * 0.15);
  });

  // ---------- logos marquee ----------
  // Repeat the set until half the track is at least a screen wide; CSS then moves the track left by half and loops.
  // Sizes are all vw, so the count never changes on resize. Copies are hidden from screen readers.
  gsap.utils.toArray('.logos__track').forEach(function (track) {
    var set = Array.prototype.slice.call(track.children), copies = (Math.ceil(innerWidth / track.scrollWidth) + 1) * 2; // +1 spare: font loading can shift widths
    for (var n = 1; n < copies; n++) set.forEach(function (li) {
      var c = li.cloneNode(true); c.setAttribute('aria-hidden', 'true'); track.appendChild(c);
    });
  });
})();
