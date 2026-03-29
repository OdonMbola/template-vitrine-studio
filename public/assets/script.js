
  /* ── Navigation entre pages ── */
  function showPage(id) {
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    const target = document.getElementById('page-' + id);
    if (target) {
      target.classList.add('active');
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    // Update active nav link
    document.querySelectorAll('.nav-links a').forEach(a => {
      a.classList.toggle('active', a.dataset.page === id);
    });
    return false;
  }

  /* ── Scroll nav ── */
  window.addEventListener('scroll', () => {
    document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 60);
  });

  /* ── Mobile menu ── */
  let mobileOpen = false;
  function toggleMobile() {
    mobileOpen = !mobileOpen;
    document.getElementById('mobileMenu').classList.toggle('open', mobileOpen);
    document.body.style.overflow = mobileOpen ? 'hidden' : '';
  }

  /* ── Gallery filter ── */
  function filterGallery(cat) {
    document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    document.querySelectorAll('.masonry-item').forEach(item => {
      if (cat === 'all' || item.dataset.cat === cat) {
        item.style.display = 'block';
        item.style.animation = 'fadeUp 0.4s ease forwards';
      } else {
        item.style.display = 'none';
      }
    });
  }

  /* ── Lightbox ── */
  let currentLightbox = 0;
  const lightboxColors = [
    'linear-gradient(160deg,#2a1a08 0%,#150d04 100%)',
    'linear-gradient(135deg,#0d1825 0%,#060f18 100%)',
    'linear-gradient(180deg,#1a1a1a 0%,#0d0d0d 100%)',
    'linear-gradient(135deg,#1e1510 0%,#0f0b06 100%)',
    'linear-gradient(160deg,#1a0a0a 0%,#0d0505 100%)',
    'linear-gradient(160deg,#0a1520 0%,#060c14 100%)',
    'linear-gradient(135deg,#12101a 0%,#0a0810 100%)',
    'linear-gradient(160deg,#1a1208 0%,#0f0c05 100%)',
    'linear-gradient(135deg,#141a0a 0%,#0c1005 100%)',
  ];

  function openLightbox(index) {
    currentLightbox = index;
    document.getElementById('lightboxImg').style.background = lightboxColors[index];
    document.getElementById('lightbox').classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function closeLightbox() {
    document.getElementById('lightbox').classList.remove('open');
    document.body.style.overflow = '';
  }
  function navLightbox(dir) {
    currentLightbox = (currentLightbox + dir + lightboxColors.length) % lightboxColors.length;
    document.getElementById('lightboxImg').style.background = lightboxColors[currentLightbox];
  }
  // Close on backdrop click
  document.getElementById('lightbox').addEventListener('click', function(e) {
    if (e.target === this) closeLightbox();
  });
  // Keyboard nav
  document.addEventListener('keydown', e => {
    if (!document.getElementById('lightbox').classList.contains('open')) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowLeft') navLightbox(-1);
    if (e.key === 'ArrowRight') navLightbox(1);
  });

  /* ── Form submit (demo) ── */
  function submitForm(e) {
    e.preventDefault();
    document.getElementById('formSuccess').style.display = 'block';
    e.target.style.opacity = '0.4';
    e.target.style.pointerEvents = 'none';
    document.getElementById('formSuccess').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  /* ── Intersection observer for animations ── */
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.animation = 'fadeUp 0.7s ease forwards';
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.service-card, .value-card, .stat-item, .contact-info-card').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    observer.observe(el);
  });
