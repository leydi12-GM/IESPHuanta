document.addEventListener('DOMContentLoaded', () => {
    // 1. Sticky Header
    const stickyHeader = document.getElementById('stickyHeader');
    const scrollTopBtn = document.getElementById('scrollTopBtn');

    window.addEventListener('scroll', () => {
        const y = window.scrollY;
        if (stickyHeader) {
            stickyHeader.classList.toggle('is-stuck', y > 120);
        }
        if (scrollTopBtn) {
            scrollTopBtn.classList.toggle('visible', y > 350);
        }
    });

    if (scrollTopBtn) {
        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 2. Mobile Navigation Drawer
    const mobileOpen = document.getElementById('mobileMenuOpen');
    const mobileClose = document.getElementById('mobileMenuClose');
    const mobileDrawer = document.getElementById('mobileDrawer');
    const mobileOverlay = document.getElementById('mobileOverlay');

    function setDrawer(open) {
        if (!mobileDrawer || !mobileOverlay) return;
        mobileDrawer.classList.toggle('open', open);
        mobileOverlay.classList.toggle('open', open);
        mobileDrawer.setAttribute('aria-hidden', open ? 'false' : 'true');
    }

    if (mobileOpen) mobileOpen.addEventListener('click', () => setDrawer(true));
    if (mobileClose) mobileClose.addEventListener('click', () => setDrawer(false));
    if (mobileOverlay) mobileOverlay.addEventListener('click', () => setDrawer(false));

    document.querySelectorAll('.mobile-sub-toggle').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.parentElement.classList.toggle('open');
        });
    });

    // 3. Hero Slider
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('#heroDots button');
    const prevBtn = document.getElementById('heroPrev');
    const nextBtn = document.getElementById('heroNext');
    let currentSlide = 0;
    let slideTimer = null;

    function goToSlide(index) {
        if (!slides.length) return;
        slides[currentSlide].classList.remove('active');
        if (dots[currentSlide]) dots[currentSlide].classList.remove('active');
        currentSlide = (index + slides.length) % slides.length;
        slides[currentSlide].classList.add('active');
        if (dots[currentSlide]) dots[currentSlide].classList.add('active');
    }

    function resetTimer() {
        if (slideTimer) clearInterval(slideTimer);
        if (slides.length > 1) {
            slideTimer = setInterval(() => goToSlide(currentSlide + 1), 6500);
        }
    }

    if (slides.length > 0) {
        if (prevBtn) prevBtn.addEventListener('click', () => { goToSlide(currentSlide - 1); resetTimer(); });
        if (nextBtn) nextBtn.addEventListener('click', () => { goToSlide(currentSlide + 1); resetTimer(); });
        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                goToSlide(parseInt(dot.dataset.slide, 10) || 0);
                resetTimer();
            });
        });
        resetTimer();
    }

    // 4. Tabs (Misión / Visión / Valores)
    const tabBtns = document.querySelectorAll('.ct-tab-btn');
    const tabPanes = document.querySelectorAll('.ct-tab-pane');
    tabBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.tab;
            tabBtns.forEach((b) => b.classList.remove('active'));
            tabPanes.forEach((p) => p.classList.remove('active'));
            btn.classList.add('active');
            const pane = document.getElementById(target);
            if (pane) pane.classList.add('active');
        });
    });

    // 5. Animated Counters on Scroll
    const counterNums = document.querySelectorAll('.counter-num[data-to]');
    if (counterNums.length && 'IntersectionObserver' in window) {
        const obs = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.dataset.to, 10) || 0;
                const duration = 1400;
                const start = performance.now();

                function tick(now) {
                    const progress = Math.min((now - start) / duration, 1);
                    el.textContent = Math.floor(progress * target);
                    if (progress < 1) {
                        requestAnimationFrame(tick);
                    } else {
                        el.textContent = target;
                    }
                }
                requestAnimationFrame(tick);
                observer.unobserve(el);
            });
        }, { threshold: 0.3 });

        counterNums.forEach((el) => obs.observe(el));
    }

    // 6. Modals (Video, Gallery Lightbox, Welcome Popup)
    function openModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        const vid = modal.querySelector('video');
        if (vid) vid.pause();
    }

    const openVideoBtn = document.getElementById('openVideoModal');
    if (openVideoBtn) {
        openVideoBtn.addEventListener('click', () => {
            openModal('videoModal');
            const vid = document.getElementById('institucionalVideo');
            if (vid) vid.play().catch(() => {});
        });
    }

    document.querySelectorAll('.gallery-card[data-lightbox]').forEach((card) => {
        card.addEventListener('click', () => {
            const img = document.getElementById('lightboxImg');
            const cap = document.getElementById('lightboxCaption');
            if (img) img.src = card.dataset.lightbox;
            if (cap) cap.textContent = card.dataset.caption || '';
            openModal('lightboxModal');
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach((el) => {
        el.addEventListener('click', () => closeModal(el.dataset.closeModal));
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.ct-modal.open').forEach((m) => closeModal(m.id));
        }
    });

    // Welcome popup (shown once per session on homepage, matching live site)
    const convPopup = document.getElementById('convocatoriaPopup');
    if (convPopup && !sessionStorage.getItem('iesp_popup_seen')) {
        setTimeout(() => {
            openModal('convocatoriaPopup');
            sessionStorage.setItem('iesp_popup_seen', '1');
        }, 700);
    }

    // 7. Libro de Reclamaciones: toggle apoderado si es menor de edad
    const esMenor = document.getElementById('esMenorCheck');
    const apoderadoWrap = document.getElementById('apoderadoWrap');
    if (esMenor && apoderadoWrap) {
        esMenor.addEventListener('change', () => {
            apoderadoWrap.style.display = esMenor.checked ? 'block' : 'none';
        });
    }
});
