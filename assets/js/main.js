document.addEventListener('DOMContentLoaded', () => {
  // Home page loader only
  const homeLoader = document.getElementById('homeLoader');
  if (homeLoader) {
    const minShowMs = 1400;
    const started = Date.now();
    const hideLoader = () => {
      const wait = Math.max(0, minShowMs - (Date.now() - started));
      setTimeout(() => {
        homeLoader.classList.add('is-done');
        homeLoader.setAttribute('aria-busy', 'false');
        document.body.classList.remove('has-home-loader');
        document.body.classList.add('loader-complete', 'page-enter');
        setTimeout(() => homeLoader.remove(), 600);
      }, wait);
    };
    if (document.readyState === 'complete') {
      hideLoader();
    } else {
      window.addEventListener('load', hideLoader, { once: true });
    }
  } else {
    // Other pages: no loader splash
    document.body.classList.add('page-enter');
  }

  // Scroll / load reveal animations (skip admin shell)
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!reduceMotion && !document.body.classList.contains('admin-body')) {
    const revealSelector = [
      '.section .section-title',
      '.section .eyebrow',
      '.section .section-subtitle',
      '.section-header-row',
      '.testimonials-intro',
      '.attractions-intro',
      '.about-prose',
      '.about-media',
      '.about-split > div',
      '.villa-prose',
      '.villa-life-media',
      '.villa-gallery-item',
      '.villa-highlight',
      '.highlight-item',
      '.facility-chip',
      '.locale-card',
      '.testimonial-slider',
      '.availability-bar',
      '.card',
      '.bento-card',
      '.day-idea-card',
      '.attractions-tip',
      '.about-value-card',
      '.cta-banner .container',
      '.auth-card',
      '.nearby-layout > div',
    ].join(', ');

    const candidates = Array.from(document.querySelectorAll(revealSelector));
    candidates.forEach((el, index) => {
      if (el.closest('.site-header') || el.closest('.admin-shell')) return;
      if (el.classList.contains('av-reveal')) return;
      el.classList.add('av-reveal');
      if (el.matches('.about-media, .villa-life-media')) {
        el.classList.add('av-reveal-scale');
      } else if (index % 5 === 0) {
        el.classList.add('av-reveal-left');
      } else if (index % 5 === 1) {
        el.classList.add('av-reveal-right');
      }
    });

    // Stagger children in common grids
    document.querySelectorAll(
      '.highlights-grid, .facilities-mini-grid, .nearby-cards, .villa-gallery, .villa-highlights, .bento-showcase, .day-ideas, .about-values'
    ).forEach((grid) => {
      grid.classList.add('av-reveal-stagger');
    });

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -8% 0px' }
    );

    document.querySelectorAll('.av-reveal').forEach((el) => observer.observe(el));
  }

  // Mobile Navigation Drawer
  const mobileToggle = document.getElementById('mobileToggle');
  const navLinks = document.getElementById('navLinks');
  const siteHeader = document.querySelector('.site-header');
  if (mobileToggle && navLinks) {
    const setMenuOpen = (open) => {
      navLinks.classList.toggle('open', open);
      siteHeader?.classList.toggle('menu-open', open);
      mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      mobileToggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      const icon = mobileToggle.querySelector('i');
      if (icon) {
        icon.className = open ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
      }
    };

    mobileToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      setMenuOpen(!navLinks.classList.contains('open'));
    });

    navLinks.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => setMenuOpen(false));
    });

    document.addEventListener('click', (e) => {
      if (!navLinks.classList.contains('open')) return;
      if (!siteHeader?.contains(e.target)) {
        setMenuOpen(false);
      }
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth > 992) setMenuOpen(false);
    });
  }

  // Close user dropdown when clicking outside
  document.addEventListener('click', (e) => {
    const dropdown = document.getElementById('userDropdown');
    if (dropdown && !dropdown.contains(e.target)) {
      dropdown.classList.remove('open');
    }
  });

  // Hero Slider Dots (Home Page)
  const heroBg = document.getElementById('heroBg');
  const heroDots = document.querySelectorAll('.hero-dot');
  if (heroBg && heroDots.length > 0) {
    const slides = Array.from(heroDots).map(dot => dot.dataset.img);
    let current = 0;

    const setSlide = (idx) => {
      current = idx;
      heroBg.style.opacity = '0.35';
      setTimeout(() => {
        heroBg.style.backgroundImage = `url('${slides[idx]}')`;
        heroBg.style.opacity = '1';
      }, 220);
      heroDots.forEach((d, i) => d.classList.toggle('active', i === idx));
    };

    heroDots.forEach((dot, idx) => {
      dot.addEventListener('click', () => setSlide(idx));
    });

    setInterval(() => {
      setSlide((current + 1) % slides.length);
    }, 6500);
  }

  // Date helpers (timezone-safe YYYY-MM-DD math)
  const toYmd = (date) => {
    const y = date.getFullYear();
    const m = String(date.getMonth() + 1).padStart(2, '0');
    const d = String(date.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
  };
  const parseYmd = (value) => {
    const parts = String(value).split('-').map(Number);
    if (parts.length !== 3 || parts.some((n) => Number.isNaN(n))) return null;
    return new Date(parts[0], parts[1] - 1, parts[2]);
  };
  const addDaysYmd = (value, days) => {
    const date = parseYmd(value);
    if (!date) return value;
    date.setDate(date.getDate() + days);
    return toYmd(date);
  };

  // Date Picker Minimums (Prevent past / invalid ranges)
  const checkInInput = document.getElementById('check_in');
  const checkOutInput = document.getElementById('check_out');
  if (checkInInput && checkOutInput) {
    const today = toYmd(new Date());
    if (!checkInInput.min) checkInInput.min = today;

    const syncCheckoutMin = () => {
      if (!checkInInput.value) return;
      const minOut = addDaysYmd(checkInInput.value, 1);
      checkOutInput.min = minOut;
      if (!checkOutInput.value || checkOutInput.value <= checkInInput.value) {
        checkOutInput.value = minOut;
      }
    };

    checkInInput.addEventListener('change', syncCheckoutMin);
    syncCheckoutMin();
  }

  // Availability form: block submit if checkout is not after check-in
  document.querySelectorAll('form.availability-bar').forEach((form) => {
    form.addEventListener('submit', (e) => {
      const cin = form.querySelector('[name="check_in"]');
      const cout = form.querySelector('[name="check_out"]');
      if (cin && cout && cout.value && cin.value && cout.value <= cin.value) {
        e.preventDefault();
        alert('Check-out date must be after the check-in date.');
        cout.focus();
      }
    });
  });

  // Testimonials: one at a time with fixed height (no footer jump)
  const slider = document.getElementById('testimonialSlider');
  if (slider) {
    const viewport = document.getElementById('testimonialViewport') || slider.querySelector('.testimonial-slider-viewport');
    const slides = Array.from(slider.querySelectorAll('.testimonial-slide'));
    const dots = Array.from(slider.querySelectorAll('.testimonial-dot'));
    const prevBtn = document.getElementById('testimonialPrev');
    const nextBtn = document.getElementById('testimonialNext');
    let current = 0;
    let timer = null;

    const lockHeight = () => {
      if (!viewport || !slides.length) return;
      const width = viewport.clientWidth || slider.clientWidth;
      let maxH = 0;
      slides.forEach((slide) => {
        const clone = slide.cloneNode(true);
        clone.classList.add('is-active');
        clone.style.cssText = [
          'position:absolute',
          'visibility:hidden',
          'pointer-events:none',
          'left:-9999px',
          'top:0',
          `width:${width}px`,
          'height:auto',
          'opacity:1',
          'transform:none',
          'z-index:-1',
        ].join(';');
        document.body.appendChild(clone);
        maxH = Math.max(maxH, clone.offsetHeight);
        clone.remove();
      });
      viewport.style.height = `${Math.max(maxH, 240)}px`;
    };

    const showSlide = (index) => {
      if (!slides.length) return;
      current = (index + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        slide.classList.toggle('is-active', i === current);
      });
      dots.forEach((dot, i) => {
        const active = i === current;
        dot.classList.toggle('active', active);
        dot.setAttribute('aria-selected', active ? 'true' : 'false');
      });
    };

    const startAuto = () => {
      stopAuto();
      if (slides.length < 2) return;
      timer = setInterval(() => showSlide(current + 1), 5500);
    };

    const stopAuto = () => {
      if (timer) {
        clearInterval(timer);
        timer = null;
      }
    };

    prevBtn?.addEventListener('click', () => {
      showSlide(current - 1);
      startAuto();
    });
    nextBtn?.addEventListener('click', () => {
      showSlide(current + 1);
      startAuto();
    });
    dots.forEach((dot) => {
      dot.addEventListener('click', () => {
        showSlide(Number(dot.dataset.slide) || 0);
        startAuto();
      });
    });

    slider.addEventListener('mouseenter', stopAuto);
    slider.addEventListener('mouseleave', startAuto);
    window.addEventListener('resize', () => {
      lockHeight();
      showSlide(current);
    });

    lockHeight();
    showSlide(0);
    startAuto();
  }
});
