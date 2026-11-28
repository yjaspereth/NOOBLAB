/**
 * NOOBLAB Theme Scripts (Zero-lag GPU interactions + WP AJAX Inquiry Modal)
 */
document.addEventListener('DOMContentLoaded', () => {
  /* ── Scroll Progress Bar ── */
  const bar = document.getElementById('scroll-bar');
  if (bar) {
    let ticking = false;
    window.addEventListener('scroll', () => {
      if (!ticking) {
        requestAnimationFrame(() => {
          const max = document.documentElement.scrollHeight - window.innerHeight;
          const pct = max > 0 ? (window.scrollY / max) : 0;
          bar.style.transform = `scaleX(${Math.min(Math.max(pct, 0), 1)})`;
          ticking = false;
        });
        ticking = true;
      }
    }, { passive: true });
  }

  /* ── Scroll Reveal ── */
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('in');
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
  document.querySelectorAll('.rv').forEach(el => io.observe(el));

  /* ── Hero Glass Sheen ── */
  const heroWrap = document.getElementById('heroVisual');
  if (heroWrap) {
    setTimeout(() => heroWrap.classList.add('glass-active'), 450);
  }

  /* ── Work Filter & Sort ── */
  const filterBtns = document.querySelectorAll('.work-filter-btn');
  const clientGrid = document.getElementById('workClientGrid');
  const productGrid = document.getElementById('workProductGrid');
  const allWorkCards = document.querySelectorAll('#workClientGrid .work-feat-card, #workProductGrid .work-prod-card');

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const filter = btn.dataset.filter;
      filterBtns.forEach(b => {
        const active = b === btn;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-pressed', String(active));
      });
      allWorkCards.forEach(card => {
        const show = filter === 'all' || card.dataset.category === filter;
        card.classList.toggle('is-hidden', !show);
      });
      if (clientGrid) clientGrid.classList.toggle('is-hidden', filter === 'product');
      if (productGrid) productGrid.classList.toggle('is-hidden', filter === 'client');
    });
  });

  const sortWrap = document.getElementById('workSortWrap');
  const sortBtn = document.getElementById('workSortBtn');
  const sortLabel = document.getElementById('workSortLabel');
  const sortOpts = document.querySelectorAll('.work-sort-opt');

  if (sortWrap && sortBtn) {
    sortBtn.addEventListener('click', e => {
      e.stopPropagation();
      const open = sortWrap.classList.toggle('is-open');
      sortBtn.setAttribute('aria-expanded', String(open));
    });
    document.addEventListener('click', () => {
      sortWrap.classList.remove('is-open');
      sortBtn.setAttribute('aria-expanded', 'false');
    });
    sortOpts.forEach(opt => {
      opt.addEventListener('click', () => {
        const mode = opt.dataset.sort;
        sortLabel.textContent = opt.textContent;
        sortOpts.forEach(o => o.classList.toggle('is-selected', o === opt));
        sortWrap.classList.remove('is-open');
        sortBtn.setAttribute('aria-expanded', 'false');
        [clientGrid, productGrid].forEach(grid => {
          if (!grid) return;
          const cards = Array.from(grid.children);
          cards.sort((a, b) => {
            if (mode === 'alpha') return a.dataset.name.localeCompare(b.dataset.name);
            if (mode === 'oldest') return Number(b.dataset.order) - Number(a.dataset.order);
            return Number(a.dataset.order) - Number(b.dataset.order);
          });
          cards.forEach(c => grid.appendChild(c));
        });
      });
    });
  }

  /* ── Hero Typewriter Effect ── */
  const typeEl = document.getElementById('heroTypeText');
  if (typeEl && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const phrases = ['Grow Businesses.', 'Scale Brands.', 'Drive Real Impact.'];
    let pIdx = 0, cIdx = phrases[0].length, deleting = false;
    function tick() {
      const word = phrases[pIdx];
      if (!deleting) {
        cIdx++;
        typeEl.textContent = word.slice(0, cIdx);
        if (cIdx === word.length) { deleting = true; setTimeout(tick, 1900); return; }
        setTimeout(tick, 75);
      } else {
        cIdx--;
        typeEl.textContent = word.slice(0, cIdx);
        if (cIdx === 0) { deleting = false; pIdx = (pIdx + 1) % phrases.length; setTimeout(tick, 320); return; }
        setTimeout(tick, 42);
      }
    }
    setTimeout(() => { deleting = true; tick(); }, 2200);
  }

  /* ── Pricing Mode Toggle ── */
  const ptBtns = document.querySelectorAll('.pt-btn');
  const customCard = document.getElementById('customProjectCard');
  ptBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      ptBtns.forEach(b => b.classList.toggle('is-active', b === btn));
      if (customCard) {
        customCard.classList.toggle('is-spotlight', btn.dataset.pmode === 'custom');
      }
    });
  });

  /* ── WP AJAX Inquiry Modal ── */
  const modal = document.getElementById('inquiryModal');
  const pkgSelect = document.getElementById('nlInquiryPackage');
  const form = document.getElementById('nlInquiryForm');
  const statusEl = document.getElementById('nlInquiryStatus');

  if (modal) {
    document.querySelectorAll('[data-open-inquiry]').forEach(trigger => {
      trigger.addEventListener('click', e => {
        e.preventDefault();
        const pkg = trigger.getAttribute('data-open-inquiry');
        if (pkgSelect && pkg) {
          Array.from(pkgSelect.options).forEach(opt => {
            if (opt.value.toLowerCase().includes(pkg.toLowerCase())) {
              pkgSelect.value = opt.value;
            }
          });
        }
        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');
      });
    });

    document.querySelectorAll('[data-close-inquiry]').forEach(closer => {
      closer.addEventListener('click', () => {
        modal.hidden = true;
        modal.setAttribute('aria-hidden', 'true');
      });
    });
  }

  if (form && typeof nooblabAjax !== 'undefined') {
    form.addEventListener('submit', async e => {
      e.preventDefault();
      if (statusEl) statusEl.textContent = 'Sending inquiry...';
      const fd = new FormData(form);
      fd.append('action', 'nooblab_submit_inquiry');
      fd.append('nonce', nooblabAjax.nonce);

      try {
        const res = await fetch(nooblabAjax.ajaxUrl, { method: 'POST', body: fd });
        const data = await res.json();
        if (data.success) {
          if (statusEl) statusEl.textContent = data.data.message;
          form.reset();
        } else {
          if (statusEl) statusEl.textContent = (data.data && data.data.message) || 'Something went wrong.';
        }
      } catch (err) {
        if (statusEl) statusEl.textContent = 'Network error. Please try again.';
      }
    });
  }
});
