/* Home page behavior: the compass tick marks and the topographic hero background. */
(function () {
  'use strict';

  var $ = function (s, r) { return (r || document).querySelector(s); };

  /* ---------- tick marks for the compass ---------- */
  (function ticks() {
    var g = $('#ticks'); if (!g) return;
    var NS = 'http://www.w3.org/2000/svg', out = '';
    for (var i = 0; i < 72; i++) {
      var a = i * 5 * Math.PI / 180, major = i % 6 === 0;
      var r1 = major ? 164 : 174, r2 = 186;
      var x1 = 200 + Math.sin(a) * r1, y1 = 200 - Math.cos(a) * r1;
      var x2 = 200 + Math.sin(a) * r2, y2 = 200 - Math.cos(a) * r2;
      out += '<line x1="' + x1.toFixed(2) + '" y1="' + y1.toFixed(2) + '" x2="' + x2.toFixed(2) + '" y2="' + y2.toFixed(2) +
        '" stroke="' + (major ? '#E2A71B' : 'rgba(238,242,248,.35)') + '" stroke-width="' + (major ? 2 : 1) + '"/>';
    }
    g.innerHTML = out;
  })();

  /* ---------- topographic lines (hero canvas) ---------- */
  var topoCanvas = $('#topo');
  function drawTopo() {
    if (!topoCanvas) return;
    var host = topoCanvas.parentElement;
    var w = host.clientWidth, h = host.clientHeight;
    if (!w || !h) return;
    var dpr = Math.min(window.devicePixelRatio || 1, 2);
    topoCanvas.width = Math.round(w * dpr);
    topoCanvas.height = Math.round(h * dpr);
    var ctx = topoCanvas.getContext('2d');
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    ctx.clearRect(0, 0, w, h);
    var hills = [
      { x: 0.80, y: 0.30, ph: 0.4, ph2: 1.7, step: 28, n: 26 },
      { x: 0.10, y: 0.95, ph: 2.1, ph2: 0.3, step: 30, n: 22 },
      { x: 0.46, y: 1.12, ph: 4.0, ph2: 2.6, step: 26, n: 18 }
    ];
    ctx.lineWidth = 1;
    hills.forEach(function (c) {
      var cx = c.x * w, cy = c.y * h;
      for (var k = 1; k <= c.n; k++) {
        var r = k * c.step;
        ctx.beginPath();
        for (var t = 0; t <= Math.PI * 2 + 0.05; t += 0.05) {
          var rad = r * (1 + 0.09 * Math.sin(3 * t + c.ph + k * 0.22) + 0.05 * Math.sin(5 * t + c.ph2 + k * 0.13));
          var x = cx + Math.cos(t) * rad, y = cy + Math.sin(t) * rad;
          if (t === 0) ctx.moveTo(x, y); else ctx.lineTo(x, y);
        }
        ctx.closePath();
        var alpha = Math.max(0.04, 0.24 - k * 0.008);
        ctx.strokeStyle = 'rgba(226,167,27,' + alpha.toFixed(3) + ')';
        ctx.stroke();
      }
    });
  }
  var rsT;
  window.addEventListener('resize', function () { clearTimeout(rsT); rsT = setTimeout(drawTopo, 150); });

  if (document.fonts && document.fonts.ready) document.fonts.ready.then(drawTopo);
  drawTopo();
})();
