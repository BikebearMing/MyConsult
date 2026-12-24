// Footer "Book a free consultation" button (and any link to #book): opens the TidyCal booking form in a popup (<dialog class="booking">).
// The TidyCal script is added on the first open, so it only loads for people who ask for it.
(function () {
  var dlg = document.querySelector('.booking');
  if (!dlg) return;
  var loaded = false;

  function open() {
    if (!loaded) {
      loaded = true;
      var s = document.createElement('script');
      s.src = dlg.dataset.script; s.async = true;
      document.body.appendChild(s);
    }
    if (window.lenis) window.lenis.stop();       // the page behind stays put
    dlg.showModal();
  }

  document.addEventListener('click', function (e) {
    var trigger = e.target.closest('[data-booking], a[href="#book"]');   // any link to #book opens it too (e.g. a button set in a block)
    if (trigger) { e.preventDefault(); open(); return; }
    if (e.target === dlg || e.target.closest('.booking__close')) dlg.close();   // backdrop (the dialog itself) or the X
  });
  dlg.addEventListener('close', function () { if (window.lenis) window.lenis.start(); });   // also fires on Esc
})();
