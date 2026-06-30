document.querySelectorAll('.navbar .nav-link').forEach((link) => {
  link.addEventListener('click', () => {
    const nav = document.getElementById('siteNav');
    if (nav && nav.classList.contains('show') && window.bootstrap) {
      const collapse = bootstrap.Collapse.getOrCreateInstance(nav);
      collapse.hide();
    }
  });
});

// Darken navbar once user scrolls past the hero
(function () {
  const nav = document.querySelector('.site-nav');
  if (!nav) return;
  const threshold = window.innerHeight * 0.75;

  function onScroll() {
    if (window.scrollY > threshold) {
      nav.style.background = 'rgba(11,16,32,0.92)';
      nav.style.borderBottomColor = 'rgba(255,255,255,0.08)';
    } else {
      nav.style.background = 'rgba(11,16,32,0.45)';
      nav.style.borderBottomColor = 'rgba(255,255,255,0.06)';
    }
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll(); // run once on load
})();
