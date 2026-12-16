/* Mobile menu: opens and closes the site navigation on small screens. */
(function () {
  'use strict';
  var btn = document.querySelector('.nav-toggle');
  var nav = document.getElementById('siteNav');
  if (!btn || !nav) return;

  function set(open) {
    nav.classList.toggle('open', open);
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    btn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
  }
  btn.addEventListener('click', function () { set(!nav.classList.contains('open')); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && nav.classList.contains('open')) { set(false); btn.focus(); }
  });
  document.addEventListener('click', function (e) {
    if (nav.classList.contains('open') && !nav.contains(e.target) && !btn.contains(e.target)) set(false);
  });
  window.addEventListener('resize', function () { if (window.innerWidth > 820) set(false); });
})();
