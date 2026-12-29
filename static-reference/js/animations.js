/* ==========================================================================
   BEE AGENCY — MOTION & MICRO-INTERACTIONS ENGINE
   Pure Vanilla JS (ES6+), requestAnimationFrame & IntersectionObserver
   Updates only CSS classes and CSS Custom Properties (--vars)
   ========================================================================== */

(() => {
  'use strict';

  // Always run full motion experience regardless of OS Animation Effects setting
  // unless an explicit `body.reduced-motion` class is applied.
  let prefersReducedMotion = false;
  const isFinePointer = () =>
    window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  const safeStorage = {
    get(key) {
      try {
        return window.sessionStorage.getItem(key);
      } catch (_err) {
        return null;
      }
    },
    set(key, value) {
      try {
        window.sessionStorage.setItem(key, value);
      } catch (_err) {
        // Ignore storage restrictions in embedded previews
      }
    },
  };

  // Run immediately before body paints to avoid preloader flash on revisit
  if (safeStorage.get('bee_intro_seen')) {
    document.documentElement.classList.add('bee-intro-skip');
  }

  /* ------------------------------------------------------------------------
     1. Minimalist Home Preloader (0.8s loading bar + smooth fade-out)
     ------------------------------------------------------------------------ */
  function initPreloader() {
    const preloader = document.querySelector('.site-preloader');
    const isHome = document.body.classList.contains('page-home');

    const revealHeroNow = () => {
      const heroSplits = document.querySelectorAll('[data-hero-reveal]');
      heroSplits.forEach((el) => el.classList.add('is-revealed'));
    };

    const revealHeroAnimated = () => {
      window.requestAnimationFrame(() => {
        window.requestAnimationFrame(revealHeroNow);
      });
    };

    if (
      !preloader ||
      !isHome ||
      prefersReducedMotion ||
      document.documentElement.classList.contains('bee-intro-skip')
    ) {
      document.documentElement.classList.add('bee-intro-skip');
      if (prefersReducedMotion) {
        revealHeroNow();
      } else {
        revealHeroAnimated();
      }
      return;
    }

    safeStorage.set('bee_intro_seen', '1');

    window.setTimeout(() => {
      preloader.classList.add('is-leaving');
      revealHeroAnimated();
      window.setTimeout(() => {
        document.documentElement.classList.add('bee-intro-skip');
        preloader.classList.remove('is-leaving');
      }, 420);
    }, 800);
  }

  /* ------------------------------------------------------------------------
     2. Top Scroll Progress Bar
     ------------------------------------------------------------------------ */
  function initScrollProgress() {
    const bar = document.querySelector('.scroll-progress-bar');
    if (!bar || prefersReducedMotion) return;

    let ticking = false;

    const updateProgress = () => {
      const doc = document.documentElement;
      const scrollable = doc.scrollHeight - window.innerHeight;
      const progress = scrollable > 0 ? Math.min(Math.max(window.scrollY / scrollable, 0), 1) : 0;
      doc.style.setProperty('--scroll-progress', progress.toFixed(4));
      ticking = false;
    };

    window.addEventListener(
      'scroll',
      () => {
        if (!ticking) {
          window.requestAnimationFrame(updateProgress);
          ticking = true;
        }
      },
      { passive: true }
    );

    updateProgress();
  }

  /* ------------------------------------------------------------------------
     4. Custom Cursor (Single dot tracking mouse directly via left/top)
     ------------------------------------------------------------------------ */
  function initCustomCursor() {
    if (prefersReducedMotion || !isFinePointer()) return;

    let dot = document.querySelector('.custom-cursor-dot');

    if (!dot) {
      dot = document.createElement('div');
      dot.className = 'custom-cursor-dot';
      dot.setAttribute('aria-hidden', 'true');

      const label = document.createElement('span');
      label.className = 'custom-cursor-label';
      dot.appendChild(label);

      document.body.appendChild(dot);
    }

    const labelEl = dot.querySelector('.custom-cursor-label');
    document.body.classList.add('has-custom-cursor');

    let mouseX = -100;
    let mouseY = -100;
    let cursorVisible = false;

    const hideCursor = () => {
      cursorVisible = false;
      document.body.classList.remove(
        'cursor-visible',
        'cursor-hover-badge',
        'cursor-hover-interactive'
      );
    };

    const updateCursorContext = (rawTarget) => {
      const target = rawTarget instanceof Element ? rawTarget : null;
      if (!target) return;

      const badgeTarget = target.closest('[data-cursor]');
      const interactiveTarget = target.closest(
        'a, button, .filter-btn, [data-magnetic], .service-trigger, input, select, textarea'
      );
      const darkTarget = target.closest('.surface-dark, .site-footer, .mobile-drawer.is-open');

      document.body.classList.toggle('cursor-hover-dark', Boolean(darkTarget));

      if (badgeTarget) {
        const mode = badgeTarget.getAttribute('data-cursor') || 'view';
        if (labelEl) {
          labelEl.textContent = mode === 'explore' ? 'ĐỌC' : 'XEM';
        }
        document.body.classList.add('cursor-hover-badge');
        document.body.classList.remove('cursor-hover-interactive');
      } else if (interactiveTarget) {
        document.body.classList.remove('cursor-hover-badge');
        document.body.classList.add('cursor-hover-interactive');
      } else {
        document.body.classList.remove('cursor-hover-badge', 'cursor-hover-interactive');
      }
    };

    const handleMove = (event) => {
      mouseX = event.clientX;
      mouseY = event.clientY;

      dot.style.setProperty('--cx', `${mouseX}px`);
      dot.style.setProperty('--cy', `${mouseY}px`);

      if (!cursorVisible) {
        cursorVisible = true;
        document.body.classList.add('cursor-visible');
      }

      updateCursorContext(event.target);
    };

    window.addEventListener('mousemove', handleMove, { passive: true, capture: true });

    window.addEventListener(
      'scroll',
      () => {
        if (!cursorVisible) return;
        const underCursor = document.elementFromPoint(mouseX, mouseY);
        updateCursorContext(underCursor);
      },
      { passive: true }
    );

    document.addEventListener('mouseleave', hideCursor);
    document.documentElement.addEventListener('mouseleave', hideCursor);
    window.addEventListener('blur', hideCursor);
    window.addEventListener('mouseout', (event) => {
      if (!event.relatedTarget && !event.toElement) {
        hideCursor();
      }
    });

    window.addEventListener('resize', () => {
      if (!isFinePointer()) {
        hideCursor();
        document.body.classList.remove('has-custom-cursor');
      } else {
        document.body.classList.add('has-custom-cursor');
      }
    });
  }

  /* ------------------------------------------------------------------------
     5. Magnetic Buttons ([data-magnetic])
     ------------------------------------------------------------------------ */
  function initMagneticButtons() {
    if (prefersReducedMotion || !isFinePointer()) return;

    const buttons = document.querySelectorAll('[data-magnetic]');
    buttons.forEach((btn) => {
      btn.addEventListener('mousemove', (event) => {
        const rect = btn.getBoundingClientRect();
        const relX = event.clientX - rect.left - rect.width / 2;
        const relY = event.clientY - rect.top - rect.height / 2;

        const maxShift = 12;
        const magX = Math.max(-maxShift, Math.min(maxShift, relX * 0.28));
        const magY = Math.max(-maxShift, Math.min(maxShift, relY * 0.28));

        btn.classList.add('is-magnetized');
        btn.style.setProperty('--mag-x', `${magX.toFixed(2)}px`);
        btn.style.setProperty('--mag-y', `${magY.toFixed(2)}px`);
      });

      btn.addEventListener('mouseleave', () => {
        btn.classList.remove('is-magnetized');
        btn.style.setProperty('--mag-x', '0px');
        btn.style.setProperty('--mag-y', '0px');
      });
    });
  }

  /* ------------------------------------------------------------------------
     6. Interactive Brand Glow (Home & Subpage Heroes)
     ------------------------------------------------------------------------ */
  function initHeroBrandGlow() {
    if (prefersReducedMotion) return;

    const attachGlow = (container, targetEl, defaultX, defaultY) => {
      let targetX = defaultX;
      let targetY = defaultY;
      let currentX = defaultX;
      let currentY = defaultY;
      let running = false;

      const tickGlow = () => {
        currentX += (targetX - currentX) * 0.12;
        currentY += (targetY - currentY) * 0.12;

        targetEl.style.setProperty('--glow-x', `${currentX.toFixed(2)}%`);
        targetEl.style.setProperty('--glow-y', `${currentY.toFixed(2)}%`);

        if (Math.abs(targetX - currentX) > 0.05 || Math.abs(targetY - currentY) > 0.05) {
          window.requestAnimationFrame(tickGlow);
        } else {
          running = false;
        }
      };

      container.addEventListener('mousemove', (event) => {
        if (!isFinePointer()) return;
        const rect = container.getBoundingClientRect();
        targetX = ((event.clientX - rect.left) / rect.width) * 100;
        targetY = ((event.clientY - rect.top) / rect.height) * 100;

        if (!running) {
          running = true;
          window.requestAnimationFrame(tickGlow);
        }
      });
    };

    const homeHero = document.querySelector('.home-hero');
    const homeGlow = document.querySelector('.hero-brand-glow');
    if (homeHero && homeGlow) {
      attachGlow(homeHero, homeGlow, 72, 32);
    }

    document.querySelectorAll('.page-hero--glow:not(.detail-hero)').forEach((subHero) => {
      attachGlow(subHero, subHero, 82, 22);
    });
  }

  /* ------------------------------------------------------------------------
     7. Intersection Reveals (Split-Text, Fade-Up, Image Curtain)
     ------------------------------------------------------------------------ */
  function initScrollReveals() {
    const targets = document.querySelectorAll(
      '.split-reveal:not([data-hero-reveal]), [data-reveal], .curtain-reveal'
    );

    if (!targets.length) return;

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
      targets.forEach((el) => el.classList.add('is-revealed'));
      return;
    }

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-revealed');
            observer.unobserve(entry.target);
          }
        });
      },
      {
        threshold: 0.12,
        rootMargin: '0px 0px -40px 0px',
      }
    );

    targets.forEach((el) => observer.observe(el));
  }

  /* ------------------------------------------------------------------------
     8. Scroll-Scrub Manifesto Text Highlight
     ------------------------------------------------------------------------ */
  function initManifestoScrub() {
    const blocks = document.querySelectorAll('.manifesto-scrub');
    if (!blocks.length) return;

    const preparedBlocks = [];

    blocks.forEach((block) => {
      const childNodes = Array.from(block.childNodes);
      const fragment = document.createDocumentFragment();
      const words = [];

      childNodes.forEach((node) => {
        if (node.nodeType === Node.TEXT_NODE) {
          const parts = node.textContent.split(/(\s+)/);
          parts.forEach((part) => {
            if (!part) return;
            if (/^\s+$/.test(part)) {
              fragment.appendChild(document.createTextNode(part));
            } else {
              const span = document.createElement('span');
              span.className = 'scrub-word';
              span.textContent = part;
              fragment.appendChild(span);
              words.push({ el: span, highlight: null });
            }
          });
        } else if (node.nodeType === Node.ELEMENT_NODE && node.classList.contains('manifesto-highlight')) {
          const mark = document.createElement('mark');
          mark.className = 'manifesto-highlight';
          const parts = node.textContent.split(/(\s+)/);
          parts.forEach((part) => {
            if (!part) return;
            if (/^\s+$/.test(part)) {
              mark.appendChild(document.createTextNode(part));
            } else {
              const span = document.createElement('span');
              span.className = 'scrub-word';
              span.textContent = part;
              mark.appendChild(span);
              words.push({ el: span, highlight: mark });
            }
          });
          fragment.appendChild(mark);
        } else {
          fragment.appendChild(node.cloneNode(true));
        }
      });

      block.textContent = '';
      block.appendChild(fragment);
      preparedBlocks.push({ block, words });
    });

    if (prefersReducedMotion) {
      preparedBlocks.forEach(({ words }) => {
        words.forEach(({ el, highlight }) => {
          el.style.setProperty('--word-opacity', '1');
          if (highlight) highlight.style.setProperty('--highlight-progress', '1');
        });
      });
      return;
    }

    let ticking = false;

    const updateScrub = () => {
      const vh = window.innerHeight;
      preparedBlocks.forEach(({ block, words }) => {
        const rect = block.getBoundingClientRect();
        const start = vh * 0.88;
        const end = vh * 0.25;
        const rawProgress = (start - rect.top) / (start - end + rect.height * 0.35);
        const progress = Math.max(0, Math.min(1, rawProgress));
        const total = words.length;

        const highlightMarks = new Set();
        words.forEach(({ el, highlight }, idx) => {
          const threshold = idx / Math.max(total - 1, 1);
          const local = Math.max(0, Math.min(1, (progress - threshold * 0.85) / 0.15));
          const opacity = 0.18 + local * 0.82;
          el.style.setProperty('--word-opacity', opacity.toFixed(3));
          if (highlight && local > 0.65) {
            highlightMarks.add(highlight);
          } else if (highlight && !highlightMarks.has(highlight)) {
            highlight.style.setProperty('--highlight-progress', '0');
          }
        });

        highlightMarks.forEach((mark) => {
          mark.style.setProperty('--highlight-progress', '1');
        });
      });
      ticking = false;
    };

    window.addEventListener(
      'scroll',
      () => {
        if (!ticking) {
          window.requestAnimationFrame(updateScrub);
          ticking = true;
        }
      },
      { passive: true }
    );

    updateScrub();
  }

  /* ------------------------------------------------------------------------
     9. Subtle Scroll Parallax (Desktop >= 1024px only, -24px to +24px)
     ------------------------------------------------------------------------ */
  function initScrollParallax() {
    const items = document.querySelectorAll('[data-parallax]');
    if (!items.length || prefersReducedMotion) return;

    let ticking = false;

    const updateParallax = () => {
      if (window.innerWidth < 1024) {
        items.forEach((el) => el.style.setProperty('--parallax-y', '0px'));
        ticking = false;
        return;
      }

      const vh = window.innerHeight;
      items.forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.bottom < 0 || rect.top > vh) return;

        const centerRatio = (rect.top + rect.height / 2 - vh / 2) / (vh / 2);
        const clamped = Math.max(-1, Math.min(1, centerRatio));
        const offset = clamped * 24;
        el.style.setProperty('--parallax-y', `${offset.toFixed(2)}px`);
      });
      ticking = false;
    };

    window.addEventListener(
      'scroll',
      () => {
        if (!ticking) {
          window.requestAnimationFrame(updateParallax);
          ticking = true;
        }
      },
      { passive: true }
    );

    window.addEventListener('resize', () => {
      if (!ticking) {
        window.requestAnimationFrame(updateParallax);
        ticking = true;
      }
    });

    updateParallax();
  }

  /* ------------------------------------------------------------------------
     10. Editorial Hover Image Preview (Floating Thumbnail)
     ------------------------------------------------------------------------ */
  function initHoverImagePreview() {
    const rows = document.querySelectorAll('[data-preview-img]');
    if (!rows.length || prefersReducedMotion) return;

    let card = document.querySelector('.hover-preview-card');
    if (!card) {
      card = document.createElement('div');
      card.className = 'hover-preview-card';
      card.setAttribute('aria-hidden', 'true');
      const img = document.createElement('img');
      img.className = 'hover-preview-img';
      img.alt = '';
      card.appendChild(img);
      document.body.appendChild(card);
    }

    const previewImg = card.querySelector('.hover-preview-img');
    let targetX = -400;
    let targetY = -400;
    let currentX = -400;
    let currentY = -400;
    let lastMouseX = 0;
    let tilt = 0;
    let active = false;
    let rafId = null;

    const animatePreview = () => {
      currentX += (targetX - currentX) * 0.16;
      currentY += (targetY - currentY) * 0.16;
      tilt += (0 - tilt) * 0.12;

      card.style.setProperty('--preview-x', `${currentX.toFixed(1)}px`);
      card.style.setProperty('--preview-y', `${currentY.toFixed(1)}px`);
      card.style.setProperty('--preview-tilt', `${tilt.toFixed(2)}deg`);

      if (active) {
        rafId = window.requestAnimationFrame(animatePreview);
      } else {
        rafId = null;
      }
    };

    rows.forEach((row) => {
      row.addEventListener('mouseenter', (event) => {
        if (!isFinePointer()) return;
        const src = row.getAttribute('data-preview-img');
        if (src && previewImg.getAttribute('src') !== src) {
          previewImg.setAttribute('src', src);
        }
        lastMouseX = event.clientX;
        targetX = event.clientX + 28;
        targetY = event.clientY - 110;
        currentX = targetX;
        currentY = targetY;
        active = true;
        card.classList.add('is-visible');
        if (!rafId) {
          rafId = window.requestAnimationFrame(animatePreview);
        }
      });

      row.addEventListener('mousemove', (event) => {
        if (!isFinePointer()) return;
        const dx = event.clientX - lastMouseX;
        lastMouseX = event.clientX;
        tilt = Math.max(-6, Math.min(6, dx * 0.35));
        targetX = Math.min(window.innerWidth - 320, event.clientX + 28);
        targetY = Math.max(24, Math.min(window.innerHeight - 240, event.clientY - 110));
      });

      row.addEventListener('mouseleave', () => {
        active = false;
        card.classList.remove('is-visible');
      });
    });
  }

  /* ------------------------------------------------------------------------
     11. Scroll-Direction Kinetic Marquee
     ------------------------------------------------------------------------ */
  function initKineticMarquee() {
    const marquees = document.querySelectorAll('.kinetic-marquee');
    if (!marquees.length || prefersReducedMotion) return;

    let lastScrollY = window.scrollY;
    let scrollDirection = -1;
    let scrollBoost = 0;

    window.addEventListener(
      'scroll',
      () => {
        const delta = window.scrollY - lastScrollY;
        if (Math.abs(delta) > 1) {
          scrollDirection = delta > 0 ? -1 : 1;
          scrollBoost = Math.min(3.5, Math.abs(delta) * 0.08);
        }
        lastScrollY = window.scrollY;
      },
      { passive: true }
    );

    marquees.forEach((container) => {
      const track = container.querySelector('.marquee-track');
      if (!track) return;

      const groups = track.querySelectorAll('.marquee-group');
      if (groups.length > 0) {
        const baseGroup = groups[0];
        const minTotalWidth = Math.max(container.offsetWidth * 2.2, baseGroup.offsetWidth * 2);
        while (track.scrollWidth < minTotalWidth) {
          const clone = baseGroup.cloneNode(true);
          clone.setAttribute('aria-hidden', 'true');
          track.appendChild(clone);
        }
      }

      let offset = 0;
      let hovered = false;

      container.addEventListener('mouseenter', () => {
        hovered = true;
      });
      container.addEventListener('mouseleave', () => {
        hovered = false;
      });

      const step = () => {
        const firstGroup = track.querySelector('.marquee-group');
        const groupWidth = firstGroup ? firstGroup.offsetWidth : 0;

        if (groupWidth > 0) {
          const speedFactor = hovered ? 0.15 : 1;
          const velocity = (1.1 + scrollBoost) * scrollDirection * speedFactor;
          offset += velocity;

          if (offset <= -groupWidth) {
            offset += groupWidth;
          } else if (offset > 0) {
            offset -= groupWidth;
          }

          track.style.setProperty('--marquee-x', `${offset.toFixed(2)}px`);
        }

        scrollBoost *= 0.92;
        window.requestAnimationFrame(step);
      };

      window.requestAnimationFrame(step);
    });
  }

  /* ------------------------------------------------------------------------
     12. Counter Animation (Ease-out once on scroll)
     ------------------------------------------------------------------------ */
  function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;

    const formatFinal = (el, val) => {
      const prefix = el.getAttribute('data-prefix') || '';
      const suffix = el.getAttribute('data-suffix') || '';
      el.textContent = `${prefix}${val}${suffix}`;
    };

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
      counters.forEach((el) => {
        formatFinal(el, el.getAttribute('data-target') || '0');
      });
      return;
    }

    const animateCounter = (el) => {
      if (el.dataset.counted === '1') return;
      el.dataset.counted = '1';

      const target = parseFloat(el.getAttribute('data-target') || '0');
      const isFloat = String(target).includes('.');
      const duration = 1400;
      const startTime = performance.now();

      const frame = (now) => {
        const elapsed = now - startTime;
        const t = Math.min(elapsed / duration, 1);
        const eased = 1 - Math.pow(1 - t, 3);
        const value = target * eased;
        const formatted = isFloat ? value.toFixed(1) : Math.round(value).toString();
        formatFinal(el, formatted);

        if (t < 1) {
          window.requestAnimationFrame(frame);
        } else {
          formatFinal(el, target);
        }
      };

      window.requestAnimationFrame(frame);
    };

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.35 }
    );

    counters.forEach((el) => observer.observe(el));
  }

  /* ------------------------------------------------------------------------
     13. Interactive Portrait Project Card Tilt, Glare & Parallax
     ------------------------------------------------------------------------ */
  function initPortraitProjectCards() {
    if (prefersReducedMotion || !isFinePointer()) return;

    const cards = document.querySelectorAll('[data-portrait-tilt]');
    if (!cards.length) return;

    cards.forEach((card) => {
      card.addEventListener('mousemove', (event) => {
        const rect = card.getBoundingClientRect();
        const normX = (event.clientX - rect.left) / rect.width;
        const normY = (event.clientY - rect.top) / rect.height;

        const tiltY = (normX - 0.5) * 8;
        const tiltX = (0.5 - normY) * 8;
        const imgX = (0.5 - normX) * 14;
        const imgY = (0.5 - normY) * 14;

        card.style.setProperty('--tilt-x', `${tiltX.toFixed(2)}deg`);
        card.style.setProperty('--tilt-y', `${tiltY.toFixed(2)}deg`);
        card.style.setProperty('--img-x', `${imgX.toFixed(2)}px`);
        card.style.setProperty('--img-y', `${imgY.toFixed(2)}px`);
      });

      card.addEventListener('mouseleave', () => {
        card.style.setProperty('--tilt-x', '0deg');
        card.style.setProperty('--tilt-y', '0deg');
        card.style.setProperty('--img-x', '0px');
        card.style.setProperty('--img-y', '0px');
      });
    });
  }

  /* ------------------------------------------------------------------------
     Initialize All Motion Modules
     ------------------------------------------------------------------------ */
  const initAllMotion = () => {
    prefersReducedMotion = Boolean(
      document.body && document.body.classList.contains('reduced-motion')
    );
    const modules = [
      initPreloader,
      initScrollProgress,
      initCustomCursor,
      initMagneticButtons,
      initHeroBrandGlow,
      initScrollReveals,
      initManifestoScrub,
      initScrollParallax,
      initHoverImagePreview,
      initKineticMarquee,
      initCounters,
      initPortraitProjectCards,
    ];
    modules.forEach((fn) => {
      try {
        fn();
      } catch (_err) {
        // Keep remaining motion modules running if one fails
      }
    });
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAllMotion);
  } else {
    initAllMotion();
  }
})();
