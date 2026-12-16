/* Photo slots: if an image in public/site/program-images/ is missing, hide it so the designed background shows instead. */
(function () {
  'use strict';
  Array.prototype.slice.call(document.querySelectorAll('.photo img')).forEach(function (img) {
    function hide() { img.classList.add('missing'); }
    img.addEventListener('error', hide);
    if (img.complete && img.naturalWidth === 0) hide();
  });
})();
