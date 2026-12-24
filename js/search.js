// ---------- guide search: live list ----------
// A search box with data-live (the theme's REST route, myconsult/v1/search) lists up to five matching guides under the
// field as you type, with a link to all results. Enter submits the form to the results page (search.php) as before.
// Arrow keys move through the list, Escape closes it. Without JS the form still works.
Array.prototype.forEach.call(document.querySelectorAll('.cards__search[data-live]'), function (form, n) {
  var input = form.querySelector('input[name="s"]'), box = form.querySelector('.cards__results');
  if (!input || !box) return;
  var timer, ctrl, id = 'search-results-' + n;
  box.id = id;
  box.setAttribute('role', 'region');
  box.setAttribute('aria-live', 'polite');
  input.setAttribute('aria-controls', id);
  input.setAttribute('aria-expanded', 'false');

  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
  function close() { box.hidden = true; input.setAttribute('aria-expanded', 'false'); }
  function open() { box.hidden = false; input.setAttribute('aria-expanded', 'true'); }

  function render(d, q) {
    var html = d.items.map(function (it) {
      return '<a class="cards__result" href="' + esc(it.url) + '">' + (it.chip ? '<span class="cards__result-chip">' + esc(it.chip) + '</span>' : '') +
        '<span class="cards__result-title">' + esc(it.title) + '</span></a>';
    }).join('');
    if (!d.items.length) html = '<p class="cards__result-none">No guides match “' + esc(q) + '” yet.</p>';
    else html += '<a class="cards__result cards__result--all" href="' + esc(d.all) + '">See all ' + d.total + ' result' + (d.total === 1 ? '' : 's') + ' →</a>';
    box.innerHTML = html;
    open();
  }

  input.addEventListener('input', function () {
    var q = input.value.trim();
    clearTimeout(timer);
    if (q.length < 2) { close(); return; }
    timer = setTimeout(function () {
      if (ctrl) ctrl.abort();
      ctrl = window.AbortController ? new AbortController() : null;
      var url = form.dataset.live + (form.dataset.live.indexOf('?') < 0 ? '?' : '&') + 'q=' + encodeURIComponent(q);
      fetch(url, ctrl ? { signal: ctrl.signal } : {}).then(function (r) { return r.json(); })
        .then(function (d) { if (input.value.trim() === q && d && d.items) render(d, q); })
        .catch(function () {});
    }, 200);
  });

  form.addEventListener('keydown', function (e) {
    var links = Array.prototype.slice.call(box.querySelectorAll('a')), k = links.indexOf(document.activeElement);
    if (e.key === 'Escape') { input.focus(); close(); }   // focus first: the field's focus handler would reopen the list
    else if ((e.key === 'ArrowDown' || e.key === 'ArrowUp') && !box.hidden && links.length) {
      e.preventDefault();
      var next = e.key === 'ArrowDown' ? k + 1 : (k < 0 ? links.length - 1 : k - 1);
      if (next < 0 || next >= links.length) input.focus(); else links[next].focus();
    }
  });
  input.addEventListener('focus', function () { if (box.innerHTML && input.value.trim().length >= 2) open(); });
  document.addEventListener('click', function (e) { if (!form.contains(e.target)) close(); });
  form.addEventListener('focusout', function (e) { if (!form.contains(e.relatedTarget)) close(); });
});
