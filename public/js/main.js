/* ==========================================================================
   BEE AGENCY — CORE INTERACTIONS & PAGE CONTROLLERS (DATABASE-DRIVEN)
   ========================================================================== */

(() => {
  'use strict';

  const getCsrfToken = () =>
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  /* ------------------------------------------------------------------------
     1. Sticky Header on Scroll (> 60px)
     ------------------------------------------------------------------------ */
  function initStickyHeader() {
    const header = document.querySelector('.site-header');
    if (!header) return;

    const onScroll = () => {
      header.classList.toggle('is-scrolled', window.scrollY > 60);
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ------------------------------------------------------------------------
     2. Mobile Fullscreen Drawer Menu
     ------------------------------------------------------------------------ */
  function initMobileDrawer() {
    const toggle = document.querySelector('.mobile-menu-toggle');
    const drawer = document.querySelector('.mobile-drawer');
    if (!toggle || !drawer) return;

    const closeDrawer = () => {
      toggle.classList.remove('is-open');
      drawer.classList.remove('is-open');
      document.body.classList.remove('drawer-open');
      toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', () => {
      const opening = !drawer.classList.contains('is-open');
      toggle.classList.toggle('is-open', opening);
      drawer.classList.toggle('is-open', opening);
      document.body.classList.toggle('drawer-open', opening);
      toggle.setAttribute('aria-expanded', String(opening));
    });

    drawer.querySelectorAll('a, button').forEach((item) => {
      item.addEventListener('click', closeDrawer);
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && drawer.classList.contains('is-open')) {
        closeDrawer();
      }
    });
  }

  /* ------------------------------------------------------------------------
     Shared Pagination Builder & Horizontal Sliding Carousel
     ------------------------------------------------------------------------ */
  function buildPaginationHtml(currentPage, totalPages) {
    const arrowLeftSvg =
      '<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M13 8H3m0 0 4-4M3 8l4 4" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    const arrowRightSvg =
      '<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10m0 0L9 4m4 4-4 4" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/></svg>';

    let html = `
      <button type="button" class="page-num-btn" data-page="${currentPage - 1}" ${
      currentPage === 1 ? 'disabled' : ''
    } aria-label="Trang trước">${arrowLeftSvg}</button>
    `;

    for (let i = 1; i <= totalPages; i += 1) {
      html += `
        <button type="button" class="page-num-btn ${
          i === currentPage ? 'is-active' : ''
        }" data-page="${i}">${i}</button>
      `;
    }

    html += `
      <button type="button" class="page-num-btn" data-page="${currentPage + 1}" ${
      currentPage === totalPages ? 'disabled' : ''
    } aria-label="Trang sau">${arrowRightSvg}</button>
    `;

    return html;
  }

  function bindRelatedCarousel(trackEl) {
    if (!trackEl) return;
    const stage = trackEl.closest('[data-related-carousel]');
    if (!stage) return;

    const prevBtn = stage.querySelector('[data-related-prev]');
    const nextBtn = stage.querySelector('[data-related-next]');
    const cards = trackEl.children;
    if (!cards.length) return;

    let offset = 0;

    const getVisibleCount = () => {
      const val = parseInt(
        window.getComputedStyle(trackEl).getPropertyValue('--visible-cards'),
        10
      );
      return Number.isFinite(val) && val > 0 ? val : 1;
    };

    const syncTrack = () => {
      const visible = getVisibleCount();
      const maxOffset = Math.max(0, cards.length - visible);
      if (offset > maxOffset) offset = maxOffset;

      const cardWidth = cards[0].getBoundingClientRect().width;
      const gap = parseFloat(window.getComputedStyle(trackEl).columnGap) || 0;
      const shiftX = offset * (cardWidth + gap);
      trackEl.style.transform = `translate3d(${-shiftX.toFixed(2)}px, 0, 0)`;
    };

    if (prevBtn) {
      prevBtn.addEventListener('click', () => {
        const maxOffset = Math.max(0, cards.length - getVisibleCount());
        if (maxOffset === 0) return;
        offset = offset > 0 ? offset - 1 : maxOffset;
        syncTrack();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', () => {
        const maxOffset = Math.max(0, cards.length - getVisibleCount());
        if (maxOffset === 0) return;
        offset = offset < maxOffset ? offset + 1 : 0;
        syncTrack();
      });
    }

    window.addEventListener('resize', syncTrack);
    syncTrack();
  }

  const getDetailUrl = (baseAttr, fallbackHtml, id) => {
    const base = document.body ? document.body.dataset[baseAttr] : '';
    return base
      ? `${base.replace(/\/+$/, '')}/${encodeURIComponent(id)}`
      : `${fallbackHtml}?id=${encodeURIComponent(id)}`;
  };

  /* ------------------------------------------------------------------------
     3. Project Navigation, Pagination & Detail Carousel
     ------------------------------------------------------------------------ */
  function initProjectController() {
    const navigateToProject = (id) => {
      if (!id) return;
      window.location.href = getDetailUrl('projectBaseUrl', 'project-detail.html', id);
    };

    document.querySelectorAll('[data-project-id]').forEach((el) => {
      if (!el.hasAttribute('tabindex')) el.setAttribute('tabindex', '0');
      if (!el.hasAttribute('role')) el.setAttribute('role', 'link');
    });

    document.addEventListener('click', (event) => {
      if (event.target.closest('a, button')) return;
      const card = event.target.closest('[data-project-id]');
      if (!card || card.id === 'projectDetailPage') return;
      navigateToProject(card.getAttribute('data-project-id'));
    });

    document.addEventListener('keydown', (event) => {
      if (event.key !== 'Enter' && event.key !== ' ') return;
      const card = event.target.closest('[data-project-id]');
      if (!card || card.id === 'projectDetailPage') return;
      event.preventDefault();
      navigateToProject(card.getAttribute('data-project-id'));
    });

    const projectsGrid = document.getElementById('projectsGrid');
    const projectsPagination = document.getElementById('projectsPagination');
    if (projectsGrid && projectsPagination) {
      const cards = Array.from(projectsGrid.querySelectorAll('.case-card'));
      const perPage = 4;
      const totalPages = Math.max(1, Math.ceil(cards.length / perPage));
      let currentPage = 1;

      const renderProjectsPage = (animateIn = false) => {
        const start = (currentPage - 1) * perPage;
        const end = start + perPage;

        cards.forEach((card, idx) => {
          const visible = idx >= start && idx < end;
          card.classList.toggle('is-hidden-paged', !visible);
          card.classList.remove('is-paged-in');

          if (visible && animateIn) {
            card.style.setProperty('--card-i', String(idx - start));
            card.classList.add('is-revealed', 'is-paged-in');
            const curtain = card.querySelector('.curtain-reveal');
            if (curtain) curtain.classList.add('is-revealed');
          }
        });

        projectsPagination.innerHTML = buildPaginationHtml(currentPage, totalPages);
      };

      projectsPagination.addEventListener('click', (event) => {
        const btn = event.target.closest('[data-page]');
        if (!btn || btn.disabled) return;
        currentPage = parseInt(btn.getAttribute('data-page'), 10);
        renderProjectsPage(true);
        const section = document.getElementById('projectsSection') || projectsGrid;
        section.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });

      renderProjectsPage(false);
    }

    const featuredGrid = document.getElementById('featuredProjectsGrid');
    if (featuredGrid) {
      bindRelatedCarousel(featuredGrid);
    }

    const relatedGrid = document.getElementById('relatedProjectsGrid');
    if (relatedGrid) {
      bindRelatedCarousel(relatedGrid);
    }
  }

  function initSmoothFilterGroup(containerSelector, countSelector) {
    const filterBars = document.querySelectorAll(containerSelector);
    if (!filterBars.length) return;

    filterBars.forEach((bar) => {
      const targetGridId = bar.getAttribute('data-filter-target');
      const grid = document.getElementById(targetGridId);
      if (!grid) return;

      const buttons = bar.querySelectorAll('.filter-btn');
      const items = Array.from(grid.querySelectorAll('.filter-item'));
      const countEl = countSelector ? document.querySelector(countSelector) : null;

      buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
          const category = btn.getAttribute('data-filter');
          buttons.forEach((b) => b.classList.remove('is-active'));
          btn.classList.add('is-active');

          let visibleCount = 0;

          items.forEach((item) => {
            const itemCats = (item.getAttribute('data-category') || '').split(',');
            const matches = category === 'all' || itemCats.includes(category);

            if (!matches) {
              item.classList.add('is-filtering-out');
              window.setTimeout(() => {
                if (item.classList.contains('is-filtering-out')) {
                  item.classList.add('is-hidden-filtered');
                }
              }, 260);
            } else {
              visibleCount += 1;
              item.classList.remove('is-hidden-filtered');
              window.requestAnimationFrame(() => {
                item.classList.remove('is-filtering-out');
              });
            }
          });

          if (countEl) {
            countEl.textContent = `${visibleCount} kết quả phù hợp`;
          }
        });
      });
    });
  }

  /* ------------------------------------------------------------------------
     4. Services Accordion
     ------------------------------------------------------------------------ */
  function initServicesAccordion() {
    const accordion = document.querySelector('.services-accordion');
    if (!accordion) return;

    const items = accordion.querySelectorAll('.service-item');
    items.forEach((item) => {
      const trigger = item.querySelector('.service-trigger');
      if (!trigger) return;

      trigger.addEventListener('click', () => {
        const isOpen = item.classList.contains('is-open');
        items.forEach((other) => {
          other.classList.remove('is-open');
          const otherTrigger = other.querySelector('.service-trigger');
          if (otherTrigger) otherTrigger.setAttribute('aria-expanded', 'false');
        });

        if (!isOpen) {
          item.classList.add('is-open');
          trigger.setAttribute('aria-expanded', 'true');
        }
      });
    });
  }

  /* ------------------------------------------------------------------------
     5. News Filter, Pagination & Detail Carousel
     ------------------------------------------------------------------------ */
  function escapeHtml(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function initNewsController() {
    const grid = document.getElementById('newsGrid');
    const pagination = document.getElementById('newsPagination');
    const filterBar = document.querySelector('[data-news-filter]');
    const dataScript = document.getElementById('newsArticlesData');

    const navigateToArticle = (articleId) => {
      if (!articleId) return;
      window.location.href = getDetailUrl('articleBaseUrl', 'article-detail.html', articleId);
    };

    document.querySelectorAll('[data-article-id]').forEach((el) => {
      if (!el.hasAttribute('tabindex')) el.setAttribute('tabindex', '0');
      if (!el.hasAttribute('role')) el.setAttribute('role', 'link');
    });

    document.addEventListener('click', (event) => {
      if (event.target.closest('a, button')) return;
      const trigger = event.target.closest('[data-article-id]');
      if (trigger && trigger.id !== 'articleDetailPage') {
        navigateToArticle(trigger.getAttribute('data-article-id'));
      }
    });

    document.addEventListener('keydown', (event) => {
      if (event.key !== 'Enter' && event.key !== ' ') return;
      const trigger = event.target.closest('[data-article-id]');
      if (!trigger || trigger.id === 'articleDetailPage') return;
      event.preventDefault();
      navigateToArticle(trigger.getAttribute('data-article-id'));
    });

    const relatedArticlesGrid = document.getElementById('relatedArticlesGrid');
    if (relatedArticlesGrid) {
      bindRelatedCarousel(relatedArticlesGrid);
    }

    if (!grid || !pagination || !dataScript) return;

    let articles = [];
    try {
      articles = JSON.parse(dataScript.textContent || '[]');
    } catch (_err) {
      articles = [];
    }

    let activeCategory = 'all';
    let currentPage = 1;
    const perPage = 6;

    const renderNews = () => {
      const nonFeatured = articles.filter((a) => !a.featured);
      const filtered =
        activeCategory === 'all'
          ? nonFeatured
          : articles.filter((a) => a.category === activeCategory);

      const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
      if (currentPage > totalPages) currentPage = 1;

      const start = (currentPage - 1) * perPage;
      const pageItems = filtered.slice(start, start + perPage);

      grid.innerHTML = pageItems
        .map(
          (item, idx) => `
          <article class="article-card filter-item" style="--card-i: ${idx}" data-article-id="${escapeHtml(item.id)}" data-cursor="explore" tabindex="0" role="link">
            <div class="article-card-media">
              <img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.title)}" loading="lazy">
            </div>
            <div class="article-meta-line">
              <span>${escapeHtml(item.date)}</span>
            </div>
            <h3 class="article-card-title">${escapeHtml(item.title)}</h3>
            <p class="article-card-excerpt">${escapeHtml(item.excerpt)}</p>
          </article>
        `
        )
        .join('');

      pagination.innerHTML = buildPaginationHtml(currentPage, totalPages);
    };

    if (filterBar) {
      filterBar.querySelectorAll('.filter-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          filterBar.querySelectorAll('.filter-btn').forEach((b) => b.classList.remove('is-active'));
          btn.classList.add('is-active');
          activeCategory = btn.getAttribute('data-filter') || 'all';
          currentPage = 1;
          renderNews();
        });
      });
    }

    pagination.addEventListener('click', (event) => {
      const btn = event.target.closest('[data-page]');
      if (!btn || btn.disabled) return;
      currentPage = parseInt(btn.getAttribute('data-page'), 10);
      renderNews();
      grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    renderNews();
  }

  /* ------------------------------------------------------------------------
     6. Careers Application Modal & Global Consultation Form (Real Backend POST)
     ------------------------------------------------------------------------ */
  async function submitJsonForm(form, payload, feedbackEl) {
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalHtml = submitBtn ? submitBtn.innerHTML : '';
    const defaultSuccess = feedbackEl ? feedbackEl.dataset.defaultMessage || feedbackEl.textContent : '';
    if (feedbackEl && !feedbackEl.dataset.defaultMessage) {
      feedbackEl.dataset.defaultMessage = defaultSuccess;
    }

    if (submitBtn) submitBtn.disabled = true;
    if (feedbackEl) {
      feedbackEl.classList.remove('is-visible', 'is-error');
      feedbackEl.style.color = '';
    }

    try {
      const isFormData = payload instanceof FormData;
      const headers = {
        Accept: 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
      };
      if (!isFormData) {
        headers['Content-Type'] = 'application/json';
      }

      const response = await fetch(form.getAttribute('action'), {
        method: 'POST',
        headers,
        body: isFormData ? payload : JSON.stringify(payload),
      });

      const body = await response.json().catch(() => ({}));

      if (!response.ok) {
        const firstError =
          body?.errors && typeof body.errors === 'object'
            ? Object.values(body.errors).flat()[0]
            : null;
        throw new Error(firstError || body?.message || 'Có lỗi xảy ra, vui lòng thử lại.');
      }

      if (feedbackEl) {
        feedbackEl.textContent = defaultSuccess;
        feedbackEl.classList.add('is-visible');
      }
      form.reset();
    } catch (err) {
      if (feedbackEl) {
        feedbackEl.textContent = err.message;
        feedbackEl.style.color = '#b91c1c';
        feedbackEl.classList.add('is-visible');
      }
    } finally {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalHtml;
      }
    }
  }

  function initFormsAndModals() {
    const applyModalEl = document.getElementById('applyModal');
    if (applyModalEl && typeof bootstrap !== 'undefined') {
      const applyModal = new bootstrap.Modal(applyModalEl);
      const roleInput = document.getElementById('applyRoleInput');
      const jobIdInput = document.getElementById('applyJobId');
      const roleTitleEl = document.getElementById('applyRoleTitle');
      const applyForm = document.getElementById('applyForm');
      const applyFeedback = document.getElementById('applyFeedback');

      document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-apply-role]');
        if (!trigger) return;

        const role = trigger.getAttribute('data-apply-role') || 'Ứng viên tự do';
        const jobId = trigger.getAttribute('data-job-id') || '';
        if (applyFeedback) applyFeedback.classList.remove('is-visible');
        if (applyForm) applyForm.reset();
        if (roleInput) roleInput.value = role;
        if (jobIdInput) jobIdInput.value = jobId;
        if (roleTitleEl) roleTitleEl.textContent = role;
        applyModal.show();
      });

      if (applyForm) {
        applyForm.addEventListener('submit', async (event) => {
          event.preventDefault();
          if (!applyForm.checkValidity()) {
            applyForm.reportValidity();
            return;
          }

          const currentRole = roleInput ? roleInput.value : '';
          const currentJobId = jobIdInput ? jobIdInput.value : '';
          const portfolioVal = (document.getElementById('applyPortfolio')?.value || '').trim();
          const cvFileInput = document.getElementById('applyCvFile');
          const cvFile = cvFileInput?.files?.[0] || null;

          if (!portfolioVal && !cvFile) {
            if (applyFeedback) {
              applyFeedback.textContent = 'Vui lòng tải lên tệp CV (PDF) hoặc nhập đường dẫn Portfolio/CV.';
              applyFeedback.style.color = '#b91c1c';
              applyFeedback.classList.add('is-visible');
            }
            return;
          }

          const formData = new FormData();
          if (currentJobId) formData.append('job_posting_id', currentJobId);
          formData.append('role_title', currentRole);
          formData.append('name', document.getElementById('applyName')?.value || '');
          formData.append('email', document.getElementById('applyEmail')?.value || '');
          formData.append('phone', document.getElementById('applyPhone')?.value || '');
          if (portfolioVal) formData.append('portfolio_url', portfolioVal);
          if (cvFile) formData.append('cv_file', cvFile);
          formData.append('message', document.getElementById('applyMessage')?.value || '');

          await submitJsonForm(applyForm, formData, applyFeedback);

          if (roleInput) roleInput.value = currentRole;
          if (jobIdInput) jobIdInput.value = currentJobId;
        });
      }
    }

    const consultForm = document.getElementById('consultationForm');
    const consultFeedback = document.getElementById('consultationFeedback');
    if (consultForm) {
      consultForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!consultForm.checkValidity()) {
          consultForm.reportValidity();
          return;
        }

        await submitJsonForm(
          consultForm,
          {
            name: document.getElementById('consultName')?.value || '',
            company: document.getElementById('consultCompany')?.value || '',
            email: document.getElementById('consultEmail')?.value || '',
            phone: document.getElementById('consultPhone')?.value || '',
            service_interest: document.getElementById('consultService')?.value || '',
            brief: document.getElementById('consultBrief')?.value || '',
            source_page: window.location.pathname,
          },
          consultFeedback
        );
      });
    }
  }

  /* ------------------------------------------------------------------------
     7. Stacked Projects Deck Carousel (Home)
     ------------------------------------------------------------------------ */
  function initProjectsDeck() {
    const stage = document.querySelector('[data-projects-deck]');
    if (!stage) return;

    const cards = Array.from(stage.querySelectorAll('.deck-card'));
    const prevBtn = stage.querySelector('[data-deck-prev]');
    const nextBtn = stage.querySelector('[data-deck-next]');
    const counterEl = stage.querySelector('[data-deck-counter]');
    if (!cards.length) return;

    const total = cards.length;
    let activeIndex = 0;
    let locked = false;

    const syncPositions = () => {
      cards.forEach((card, idx) => {
        const pos = (idx - activeIndex + total) % total;
        card.setAttribute('data-stack-pos', String(pos));
      });
      if (counterEl) {
        counterEl.textContent = `${activeIndex + 1} / ${total}`;
      }
    };

    const goNext = () => {
      if (locked) return;
      locked = true;
      const outgoing = cards[activeIndex];
      const nextIndex = (activeIndex + 1) % total;

      outgoing.classList.add('is-flipping-back');

      window.setTimeout(() => {
        activeIndex = nextIndex;
        outgoing.classList.remove('is-flipping-back');
        syncPositions();

        window.setTimeout(() => {
          locked = false;
        }, 320);
      }, 170);
    };

    const goPrev = () => {
      if (locked) return;
      locked = true;
      const prevIndex = (activeIndex - 1 + total) % total;
      const incoming = cards[prevIndex];

      incoming.classList.add('is-flipping-front');

      window.setTimeout(() => {
        activeIndex = prevIndex;
        incoming.classList.remove('is-flipping-front');
        syncPositions();

        window.setTimeout(() => {
          locked = false;
        }, 320);
      }, 150);
    };

    if (nextBtn) nextBtn.addEventListener('click', goNext);
    if (prevBtn) prevBtn.addEventListener('click', goPrev);

    syncPositions();
  }

  /* ------------------------------------------------------------------------
     Initialize Core Site Scripts
     ------------------------------------------------------------------------ */
  document.addEventListener('DOMContentLoaded', () => {
    initStickyHeader();
    initMobileDrawer();
    initProjectController();
    initSmoothFilterGroup('[data-filter-bar]', '[data-filter-count]');
    initServicesAccordion();
    initNewsController();
    initFormsAndModals();
    initProjectsDeck();
  });
})();
