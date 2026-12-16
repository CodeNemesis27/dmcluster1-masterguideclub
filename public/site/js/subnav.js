/* Page menu behavior (About and Programs pages): highlights the current section in the sticky menu. */
(function () {
  'use strict';

  var links = Array.prototype.slice.call(document.querySelectorAll('.subnav a'));
  if (!links.length || !('IntersectionObserver' in window)) return;
  var byId = {};
  links.forEach(function (a) { byId[a.getAttribute('href').slice(1)] = a; });

  function setCurrent(id) {
    links.forEach(function (a) {
      if (byId[id] === a) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current');
    });
    var cur = byId[id];
    if (cur && cur.scrollIntoView && cur.parentNode.parentNode.scrollWidth > cur.parentNode.parentNode.clientWidth) {
      var box = cur.parentNode.parentNode;
      box.scrollTo({ left: cur.offsetLeft - 16, behavior: 'smooth' });
    }
  }
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) { if (e.isIntersecting) setCurrent(e.target.id); });
  }, { rootMargin: '-30% 0px -65% 0px' });
  Object.keys(byId).forEach(function (id) { var el = document.getElementById(id); if (el) io.observe(el); });
})();
