/* site-ui.js - فقط افزودنی.
   به attributeهای data، به idهای منو، تقویم شمسی و مرتب‌سازی دسته‌بندی و به
   منطق گالری app.js ([data-product-thumbnail]) دست نمی‌زند. */
(function () {
  'use strict';
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function ready(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  function initHeroBackdrop(reduceMotionPref) {
    var stage = document.querySelector('[data-hero-stage]');
    if (!stage) return;

    // Interactive cursor spotlight behind Hero text
    if (!reduceMotionPref) {
      var spotTicking = false;
      stage.addEventListener('pointermove', function (e) {
        if (e.pointerType !== 'mouse' || spotTicking) return;
        spotTicking = true;
        var clientX = e.clientX;
        var clientY = e.clientY;
        requestAnimationFrame(function () {
          var rect = stage.getBoundingClientRect();
          if (rect.width > 0 && rect.height > 0) {
            var xPct = ((clientX - rect.left) / rect.width) * 100;
            var yPct = ((clientY - rect.top) / rect.height) * 100;
            stage.style.setProperty('--hx', xPct.toFixed(2) + '%');
            stage.style.setProperty('--hy', yPct.toFixed(2) + '%');
          }
          spotTicking = false;
        });
      }, { passive: true });
    }

    // Lightweight glowing constellation particle canvas behind Hero text
    var canvas = stage.querySelector('[data-hero-canvas]');
    if (!canvas || !canvas.getContext) return;

    var ctx = canvas.getContext('2d');
    if (!ctx) return;

    var palette = [
      [91, 91, 214],   // brand indigo
      [8, 145, 178],   // blog cyan
      [242, 98, 47],   // shop coral-orange
      [124, 58, 237]   // accent violet
    ];

    var width = 0;
    var height = 0;
    var dpr = 1;
    var particles = [];
    var rafId = null;
    var inView = true;
    var pointer = { x: -9999, y: -9999, active: false };

    function buildParticles() {
      var targetCount = width >= 900 ? 38 : 20;
      particles = [];
      for (var i = 0; i < targetCount; i++) {
        var c = palette[i % palette.length];
        particles.push({
          x: Math.random() * width,
          y: Math.random() * height,
          vx: (Math.random() - 0.5) * 0.42,
          vy: (Math.random() - 0.5) * 0.36,
          r: 1.6 + Math.random() * 2.4,
          alpha: 0.35 + Math.random() * 0.4,
          color: c
        });
      }
    }

    function resize() {
      var rect = stage.getBoundingClientRect();
      width = Math.max(1, Math.floor(rect.width));
      height = Math.max(1, Math.floor(rect.height));
      dpr = Math.min(window.devicePixelRatio || 1, 2);
      canvas.width = width * dpr;
      canvas.height = height * dpr;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      buildParticles();
    }

    function drawFrame(animate) {
      ctx.clearRect(0, 0, width, height);
      var maxDist = width >= 768 ? 145 : 105;

      for (var i = 0; i < particles.length; i++) {
        var p = particles[i];
        if (animate) {
          p.x += p.vx;
          p.y += p.vy;

          if (pointer.active) {
            var dxm = p.x - pointer.x;
            var dym = p.y - pointer.y;
            var dm = Math.sqrt(dxm * dxm + dym * dym);
            if (dm > 1 && dm < 140) {
              var force = (1 - dm / 140) * 0.25;
              p.x += (dxm / dm) * force;
              p.y += (dym / dm) * force;
            }
          }

          if (p.x < -10) p.x = width + 10;
          else if (p.x > width + 10) p.x = -10;
          if (p.y < -10) p.y = height + 10;
          else if (p.y > height + 10) p.y = -10;
        }

        // Draw subtle particle glow
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(' + p.color[0] + ',' + p.color[1] + ',' + p.color[2] + ',' + p.alpha + ')';
        ctx.fill();

        // Connect neighboring nodes
        for (var j = i + 1; j < particles.length; j++) {
          var q = particles[j];
          var dx = p.x - q.x;
          var dy = p.y - q.y;
          var distSq = dx * dx + dy * dy;
          if (distSq < maxDist * maxDist) {
            var dist = Math.sqrt(distSq);
            var lineAlpha = (1 - dist / maxDist) * 0.16;
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(q.x, q.y);
            ctx.strokeStyle = 'rgba(91, 91, 214, ' + lineAlpha.toFixed(3) + ')';
            ctx.lineWidth = 1;
            ctx.stroke();
          }
        }
      }
    }

    function loop() {
      if (!inView || document.hidden || reduceMotionPref) {
        rafId = null;
        return;
      }
      drawFrame(true);
      rafId = requestAnimationFrame(loop);
    }

    function start() {
      if (reduceMotionPref) {
        drawFrame(false);
        return;
      }
      if (!rafId && inView && !document.hidden) {
        rafId = requestAnimationFrame(loop);
      }
    }

    stage.addEventListener('pointermove', function (e) {
      if (e.pointerType !== 'mouse') return;
      var rect = stage.getBoundingClientRect();
      pointer.x = e.clientX - rect.left;
      pointer.y = e.clientY - rect.top;
      pointer.active = true;
    }, { passive: true });

    stage.addEventListener('pointerleave', function () {
      pointer.active = false;
    });

    window.addEventListener('resize', resize);
    document.addEventListener('visibilitychange', function () {
      if (!document.hidden) start();
    });

    if ('IntersectionObserver' in window) {
      var heroObserver = new IntersectionObserver(function (entries) {
        inView = !!entries[0]?.isIntersecting;
        if (inView) start();
      }, { threshold: 0.05 });
      heroObserver.observe(stage);
    }

    resize();
    start();
  }

  function initHeroSearch() {
    var form = document.querySelector('[data-hero-search-form]');
    if (!form) return;

    var tabs = form.querySelectorAll('[data-search-target]');
    var input = form.querySelector('[data-hero-search-input]');
    var submitBtn = form.querySelector('[data-hero-search-btn]');

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var action = tab.getAttribute('data-search-target');
        var placeholder = tab.getAttribute('data-search-placeholder');
        var mode = tab.getAttribute('data-search-mode');

        if (action) form.setAttribute('action', action);
        if (input && placeholder) input.setAttribute('placeholder', placeholder);

        tabs.forEach(function (item) {
          var active = item === tab;
          item.classList.toggle('is-active', active);
          item.setAttribute('aria-selected', active ? 'true' : 'false');
        });

        if (submitBtn) {
          submitBtn.classList.toggle('btn-glow--blog', mode === 'blog');
        }
        if (input) input.focus();
      });
    });
  }

  ready(function () {
    document.documentElement.classList.add('js');

    initHeroBackdrop(reduceMotion);
    initHeroSearch();

    /* هدر: جمع شدن با اسکرول (کلاس is-scrolled از قبل در style.css هم تعریف شده) */
    var header = document.querySelector('.site-header-glass');
    var backToTopBtn = document.querySelector('[data-back-to-top]');
    if (header || backToTopBtn) {
      var ticking = false;
      var onScroll = function () {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(function () {
          var y = window.scrollY;
          if (header) header.classList.toggle('is-scrolled', y > 12);
          if (backToTopBtn) {
            var showTop = y > 420;
            backToTopBtn.hidden = !showTop;
            backToTopBtn.classList.toggle('is-visible', showTop);
          }
          ticking = false;
        });
      };
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();

      if (backToTopBtn) {
        backToTopBtn.addEventListener('click', function () {
          window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
        });
      }
    }

    /* نوار پیشرفت مطالعه */
    var target = document.querySelector('[data-reading-target]');
    var bar = document.querySelector('[data-read-progress]');
    if (target && bar) {
      var upd = function () {
        var r = target.getBoundingClientRect();
        var total = r.height - window.innerHeight;
        var p = total > 0 ? Math.min(1, Math.max(0, -r.top / total)) : 0;
        bar.style.transform = 'scaleX(' + p + ')';
      };
      window.addEventListener('scroll', upd, { passive: true });
      window.addEventListener('resize', upd);
      upd();
    }

    /* اسکلت بارگذاری عکس */
    document.querySelectorAll('.frame.is-loading img').forEach(function (img) {
      var frame = img.closest('.frame');
      var done = function () { frame.classList.remove('is-loading'); };
      if (img.complete) done();
      else { img.addEventListener('load', done, { once: true }); img.addEventListener('error', done, { once: true }); }
    });

    /* ظاهر شدن با اسکرول */
    var reveals = document.querySelectorAll('.reveal');
    if (reveals.length) {
      if (reduceMotion || !('IntersectionObserver' in window)) {
        reveals.forEach(function (el) { el.classList.add('is-visible'); });
      } else {
        var io = new IntersectionObserver(function (entries) {
          entries.forEach(function (e) {
            if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
          });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        reveals.forEach(function (el) { io.observe(el); });
      }
    }

    /* Bottom Sheet فیلتر (موبایل). در دسکتاپ پنل همیشه نمایان است. */
    var sheet = document.querySelector('[data-sheet]');
    var backdrop = document.querySelector('[data-sheet-backdrop]');
    if (sheet) {
      var lastFocus = null;
      var openers = document.querySelectorAll('[data-sheet-open]');
      var setSheet = function (open) {
        sheet.classList.toggle('is-open', open);
        if (backdrop) backdrop.classList.toggle('is-open', open);
        openers.forEach(function (b) { b.setAttribute('aria-expanded', open ? 'true' : 'false'); });
        document.body.style.overflow = open ? 'hidden' : '';
        if (open) { lastFocus = document.activeElement; var f = sheet.querySelector('input,select,a,button'); if (f) f.focus(); }
        else if (lastFocus) { lastFocus.focus(); lastFocus = null; }
      };
      openers.forEach(function (b) { b.addEventListener('click', function () { setSheet(true); }); });
      document.querySelectorAll('[data-sheet-close]').forEach(function (b) { b.addEventListener('click', function () { setSheet(false); }); });
      if (backdrop) backdrop.addEventListener('click', function () { setSheet(false); });
      if (typeof window.matchMedia === 'function') {
        var mq = window.matchMedia('(min-width: 1024px)');
        if (mq) {
          if (typeof mq.addEventListener === 'function') {
            mq.addEventListener('change', function (m) { if (m.matches && sheet.classList.contains('is-open')) setSheet(false); });
          } else if (typeof mq.addListener === 'function') {
            mq.addListener(function (m) { if (m.matches && sheet.classList.contains('is-open')) setSheet(false); });
          }
        }
      }
    }

    /* تب‌ها: بدون JS همه‌ی پنل‌ها دیده می‌شوند و tablist مخفی است. */
    document.querySelectorAll('[data-tabs]').forEach(function (wrap) {
      var list = wrap.querySelector('[role="tablist"]');
      var tabs = Array.prototype.slice.call(wrap.querySelectorAll('[role="tab"]'));
      if (!tabs.length) return;
      if (list) list.hidden = false;
      var select = function (tab) {
        tabs.forEach(function (t) {
          var on = t === tab;
          t.setAttribute('aria-selected', on ? 'true' : 'false');
          t.tabIndex = on ? 0 : -1;
          var p = document.getElementById(t.getAttribute('aria-controls'));
          if (p) p.hidden = !on;
        });
      };
      tabs.forEach(function (t, i) {
        t.addEventListener('click', function () { select(t); });
        t.addEventListener('keydown', function (e) {
          var n = e.key === 'ArrowLeft' ? i + 1 : e.key === 'ArrowRight' ? i - 1 : null; /* RTL */
          if (n === null) return;
          n = (n + tabs.length) % tabs.length; tabs[n].focus(); select(tabs[n]); e.preventDefault();
        });
      });
      select(tabs.filter(function (t) { return t.getAttribute('aria-selected') === 'true'; })[0] || tabs[0]);
    });

    /* بستن خودکار پیام موفقیت: [data-auto-dismiss="5000"] */
    document.querySelectorAll('[data-auto-dismiss]').forEach(function (el) {
      var ms = parseInt(el.getAttribute('data-auto-dismiss'), 10) || 5000;
      setTimeout(function () { el.hidden = true; }, ms);
    });
  });
})();