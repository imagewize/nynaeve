/**
 * Blueprint Diagram: packet and glow animation. Vanilla JS, no library.
 * The static SVG is already complete; this only adds motion, and only while
 * the diagram is on screen and the visitor has not asked for reduced motion.
 */
(function () {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    return;
  }

  var ease = function (p) {
    return p < 0.5 ? 2 * p * p : 1 - Math.pow(-2 * p + 2, 2) / 2;
  };
  var clamp = function (v) {
    return Math.max(0, Math.min(1, v));
  };

  function init(root) {
    var svg = root.querySelector('.bpd__die');
    if (!svg) {
      return;
    }
    var ins = svg.querySelectorAll('.bpd-in .hl');
    var outs = svg.querySelectorAll('.bpd-out .hl');
    var pulse = svg.querySelector('.corepulse');
    var packets = {};
    var paths = {};
    svg.querySelectorAll('circle.packet').forEach(function (c) {
      packets[c.getAttribute('data-lane')] = c;
    });
    svg.querySelectorAll('.trace path').forEach(function (p) {
      paths[p.getAttribute('data-lane')] = { el: p, len: p.getTotalLength() };
    });

    // Event list in seconds, same rhythm as the approved mockup.
    var ev = [];
    var t = 0;
    var i;
    for (i = 0; i < 4; i++) {
      ev.push({ k: 'glow', el: ins[i], s: i * 0.7, d: 0.5 });
      ev.push({ k: 'run', lane: 'L' + (i + 1), s: i * 0.7 + 0.1, d: 1.1 });
      t = i * 0.7 + 0.1 + 1.1;
    }
    var pulseStart = t - 0.1;
    ev.push({ k: 'pulse', s: pulseStart, d: 1.6 });
    t = pulseStart + 1.6;
    var at = t - 0.2;
    for (i = 0; i < 4; i++) {
      ev.push({ k: 'run', lane: 'R' + (i + 1), s: at, d: 1.1 });
      ev.push({ k: 'glow', el: outs[i], s: at + 1.1 - 0.35, d: 0.5 });
      at += 0.55;
    }
    var total = at + 0.55 + 1.2 + 0.8;

    function frame(now) {
      var time = (now / 1000) % total;
      ev.forEach(function (e) {
        var p = clamp((time - e.s) / e.d);
        var active = p > 0 && p < 1;
        if (e.k === 'glow' && e.el) {
          e.el.style.opacity = active ? 1 - Math.abs(2 * p - 1) : 0;
        } else if (e.k === 'pulse' && pulse) {
          pulse.style.opacity = active ? 0.35 * (0.5 - 0.5 * Math.cos(4 * Math.PI * p)) : 0;
        } else if (e.k === 'run') {
          var c = packets[e.lane];
          var path = paths[e.lane];
          if (!c || !path) {
            return;
          }
          if (active) {
            var pt = path.el.getPointAtLength(ease(p) * path.len);
            c.setAttribute('cx', pt.x);
            c.setAttribute('cy', pt.y);
            c.setAttribute('opacity', 1);
          } else {
            c.setAttribute('opacity', 0);
          }
        }
      });
    }

    var raf = 0;
    var loop = function (now) {
      frame(now);
      raf = requestAnimationFrame(loop);
    };
    var stop = function () {
      cancelAnimationFrame(raf);
      raf = 0;
    };
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(
        function (entries) {
          entries.forEach(function (en) {
            if (en.isIntersecting && !raf) {
              raf = requestAnimationFrame(loop);
            } else if (!en.isIntersecting) {
              stop();
            }
          });
        },
        { threshold: 0.25 }
      ).observe(svg);
    } else {
      raf = requestAnimationFrame(loop);
    }
  }

  document.querySelectorAll('.wp-block-imagewize-blueprint-diagram').forEach(init);
})();
