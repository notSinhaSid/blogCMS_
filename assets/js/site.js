(function () {
  'use strict';

  // ---- Theme toggle -------------------------------------------------------
  var root = document.documentElement;
  var toggle = document.getElementById('themeToggle');
  if (toggle) {
    toggle.addEventListener('click', function () {
      var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      root.setAttribute('data-bs-theme', next);
      try { localStorage.setItem('blogcms-theme', next); } catch (e) {}
    });
  }

  // ---- Close mobile nav after click --------------------------------------
  document.querySelectorAll('#siteNav .nav-link:not(.dropdown-toggle), #siteNav .dropdown-item').forEach(function (link) {
    link.addEventListener('click', function () {
      var nav = document.getElementById('siteNav');
      if (nav && nav.classList.contains('show') && window.bootstrap) {
        bootstrap.Collapse.getOrCreateInstance(nav).hide();
      }
    });
  });

  // ---- Header shadow + reading progress ----------------------------------
  var header = document.getElementById('siteHeader');
  var progress = document.getElementById('readProgress');
  var article = document.querySelector('.article .prose');

  function onScroll() {
    var y = window.scrollY;
    if (header) header.classList.toggle('is-scrolled', y > 8);

    if (progress && article) {
      var rect = article.getBoundingClientRect();
      var start = rect.top + y - window.innerHeight * 0.3;
      var total = rect.height;
      var pct = Math.min(100, Math.max(0, ((y - start) / total) * 100));
      progress.style.width = pct + '%';
    }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // ---- Copy link ----------------------------------------------------------
  var toast = document.getElementById('copyToast');
  document.querySelectorAll('[data-copy-link]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var done = function () {
        if (!toast) return;
        toast.classList.add('show');
        setTimeout(function () { toast.classList.remove('show'); }, 1800);
      };
      if (navigator.clipboard) {
        navigator.clipboard.writeText(window.location.href).then(done);
      } else {
        var t = document.createElement('textarea');
        t.value = window.location.href;
        document.body.appendChild(t); t.select();
        document.execCommand('copy'); t.remove(); done();
      }
    });
  });
})();
