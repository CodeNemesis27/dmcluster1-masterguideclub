/* Light / dark mode switch.
   - Until the visitor clicks the button, the site follows the computer's light/dark setting.
   - After a click, the choice is remembered in this browser (localStorage key "mg-theme").
   The small script in each page's <head> applies the saved choice before the page paints. */
(function () {
  'use strict';
  var root = document.documentElement;
  var btn = document.querySelector('.theme-toggle');
  if (!btn) return;
  var KEY = 'mg-theme';
  var mq = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function current() {
    return root.dataset.theme || (mq && mq.matches ? 'dark' : 'light');
  }
  function sync() {
    var mode = current();
    root.dataset.mode = mode;
    var next = mode === 'dark' ? 'light' : 'dark';
    btn.setAttribute('aria-label', 'Switch to ' + next + ' mode');
    btn.title = 'Switch to ' + next + ' mode';
  }

  btn.addEventListener('click', function () {
    var next = current() === 'dark' ? 'light' : 'dark';
    if (!reduce) {
      root.classList.add('theme-anim');
      window.setTimeout(function () { root.classList.remove('theme-anim'); }, 450);
    }
    root.dataset.theme = next;
    try { localStorage.setItem(KEY, next); } catch (e) { /* private mode: the choice just lasts for this page */ }
    sync();
  });

  // Follow the computer's setting while the visitor has not made a choice.
  if (mq) {
    var onSystem = function () { sync(); };
    if (mq.addEventListener) mq.addEventListener('change', onSystem); else if (mq.addListener) mq.addListener(onSystem);
  }
  // Keep other open tabs of the site in step with a choice made in this one.
  window.addEventListener('storage', function (e) {
    if (e.key !== KEY) return;
    if (e.newValue === 'light' || e.newValue === 'dark') root.dataset.theme = e.newValue;
    else delete root.dataset.theme;
    sync();
  });
  sync();
})();
