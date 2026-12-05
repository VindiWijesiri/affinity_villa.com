document.addEventListener('DOMContentLoaded', () => {
  // Mobile Navigation Drawer
  const mobileToggle = document.getElementById('mobileToggle');
  const navLinks = document.getElementById('navLinks');
  if (mobileToggle && navLinks) {
    mobileToggle.addEventListener('click', () => {
      navLinks.classList.toggle('open');
      const mobileLogin = navLinks.querySelector('.mobile-only-nav');
      if (mobileLogin) {
        mobileLogin.style.display = navLinks.classList.contains('open') ? 'block' : 'none';
      }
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

  // Date Picker Minimums (Prevent past check-in dates)
  const checkInInput = document.getElementById('check_in');
  const checkOutInput = document.getElementById('check_out');
  if (checkInInput && checkOutInput) {
    const today = new Date().toISOString().split('T')[0];
    if (!checkInInput.min) checkInInput.min = today;
    checkInInput.addEventListener('change', () => {
      if (checkInInput.value) {
        const nextDay = new Date(checkInInput.value);
        nextDay.setDate(nextDay.getDate() + 1);
        const minOut = nextDay.toISOString().split('T')[0];
        checkOutInput.min = minOut;
        if (!checkOutInput.value || checkOutInput.value <= checkInInput.value) {
          checkOutInput.value = minOut;
        }
      }
    });
  }
});
