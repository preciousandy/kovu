// 0. KOVU Brand Preloader — smooth, fast dismissal with safety fallback
(() => {
  const preloader = document.getElementById('kovuPreloader');
  if (!preloader) return;

  const startTime = Date.now();
  const minDisplayMs = 550;
  let dismissed = false;

  const hidePreloader = () => {
    if (dismissed) return;
    dismissed = true;
    const elapsed = Date.now() - startTime;
    const delay = Math.max(0, minDisplayMs - elapsed);
    setTimeout(() => {
      preloader.classList.add('is-hidden');
      setTimeout(() => preloader.remove(), 620);
    }, delay);
  };

  if (document.readyState === 'complete') {
    hidePreloader();
  } else {
    window.addEventListener('load', hidePreloader, { once: true });
    setTimeout(hidePreloader, 2400);
  }
})();

document.addEventListener('DOMContentLoaded', () => {
  // 1. Sticky Header shadow on scroll
  const header = document.getElementById('siteHeader');
  if (header) {
    window.addEventListener('scroll', () => {
      header.classList.toggle('is-scrolled', window.scrollY > 12);
    }, { passive: true });
  }

  // 2. Mobile Navigation Drawer
  const mobileToggle = document.getElementById('mobileToggle');
  const mobileDrawer = document.getElementById('mobileDrawer');
  if (mobileToggle && mobileDrawer) {
    mobileToggle.addEventListener('click', () => {
      const open = mobileDrawer.classList.toggle('is-open');
      mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // 3. Hero Rotating Pain-Point Slider + Dots (SpiritDog signature)
  const rotatorEl = document.getElementById('heroRotatorText');
  const dots = document.querySelectorAll('.hero-dot');
  if (rotatorEl && dots.length) {
    const slides = [
      'Wish you knew if your dog or cat is stressed, anxious, or just excited?',
      'Want to catch early signs of discomfort before your pet hides or reacts?',
      'Curious how your dog or cat really feels while you are away from home?',
      'Ready to turn daily pet body language into a stronger, calmer bond?'
    ];
    let current = 0;
    let timer = null;

    const showSlide = (index) => {
      current = index % slides.length;
      rotatorEl.textContent = slides[current];
      dots.forEach((dot, i) => dot.classList.toggle('is-active', i === current));
    };

    const startAuto = () => {
      clearInterval(timer);
      timer = setInterval(() => showSlide(current + 1), 4200);
    };

    dots.forEach((dot, i) => {
      dot.addEventListener('click', () => {
        showSlide(i);
        startAuto();
      });
    });

    showSlide(0);
    startAuto();
  }

  // 4. Interactive KOVU App Live Emotion Switcher
  const emotionChips = document.querySelectorAll('.emotion-chip');
  const phoneTitle = document.getElementById('phoneEmotionTitle');
  const phoneConf = document.getElementById('phoneEmotionConf');
  const phoneNote = document.getElementById('phoneEmotionNote');

  if (emotionChips.length && phoneTitle && phoneConf && phoneNote) {
    emotionChips.forEach((chip) => {
      chip.addEventListener('click', () => {
        emotionChips.forEach((c) => c.classList.remove('is-active'));
        chip.classList.add('is-active');
        phoneTitle.textContent = chip.dataset.title;
        phoneConf.textContent = chip.dataset.confidence + ' Confidence';
        phoneNote.textContent = chip.dataset.note;
      });
    });
  }

  // 5. Testimonials Horizontal Carousel Controls
  const track = document.getElementById('reviewsTrack');
  const prevBtn = document.getElementById('reviewsPrev');
  const nextBtn = document.getElementById('reviewsNext');
  if (track && prevBtn && nextBtn) {
    prevBtn.addEventListener('click', () => {
      track.scrollBy({ left: -380, behavior: 'smooth' });
    });
    nextBtn.addEventListener('click', () => {
      track.scrollBy({ left: 380, behavior: 'smooth' });
    });
  }

  // 6. Interactive KOVU Wellness & Savings Calculator
  const calcBtn = document.getElementById('calcSubmit');
  if (calcBtn) {
    const updateCalc = () => {
      const dogs = Math.max(1, parseInt(document.getElementById('calcDogs').value || '1', 10));
      const sessions = Math.max(1, parseInt(document.getElementById('calcSessions').value || '6', 10));
      const rate = Math.max(40, parseInt(document.getElementById('calcRate').value || '115', 10));

      const traditionalCost = dogs * sessions * rate;
      const kovuCost = dogs === 1 ? 199 : 199 + (dogs - 1) * 160;
      const saved = Math.max(0, traditionalCost - kovuCost);
      const hoursSaved = dogs * sessions * 2;

      document.getElementById('resTraditional').textContent = '$' + traditionalCost.toLocaleString();
      document.getElementById('resKovu').textContent = '$' + kovuCost.toLocaleString();
      document.getElementById('resSaved').textContent = '$' + saved.toLocaleString();
      document.getElementById('resHours').textContent = hoursSaved + ' hrs/yr';
    };

    calcBtn.addEventListener('click', updateCalc);
    updateCalc();
  }

  // 7. FAQ Accordion
  const accordionTriggers = document.querySelectorAll('.accordion-trigger');
  accordionTriggers.forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const item = trigger.closest('.accordion-item');
      const isOpen = item.classList.contains('is-open');
      document.querySelectorAll('.accordion-item').forEach((el) => el.classList.remove('is-open'));
      if (!isOpen) {
        item.classList.add('is-open');
      }
    });
  });
});

