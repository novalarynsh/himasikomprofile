/* HIMASIKOM — app.js */
document.addEventListener('DOMContentLoaded', () => {
    initPreloader();
    initNavbar();
    initAOS();
    initScrollTop();
    initCounters();
    initLightbox();
    initLazyFallback();
});

function initPreloader() {
    const el = document.getElementById('preloader');
    if (!el) return;
    window.addEventListener('load', () => setTimeout(() => el.classList.add('hidden'), 250));
    setTimeout(() => el.classList.add('hidden'), 3000);
}

function initNavbar() {
    const nav = document.getElementById('mainNavbar');
    if (!nav) return;
    const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 30);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    // Close mobile menu on link click
    nav.querySelectorAll('.nav-link:not(.dropdown-toggle), .dropdown-item').forEach(link => {
        link.addEventListener('click', () => {
            const c = document.getElementById('navMenu');
            if (c && c.classList.contains('show')) new bootstrap.Collapse(c).hide();
        });
    });
}

function initAOS() {
    if (typeof AOS === 'undefined') return;
    AOS.init({ duration: 550, once: true, offset: 50, easing: 'ease-out-cubic' });
}

function initScrollTop() {
    const btn = document.getElementById('scrollToTop');
    if (!btn) return;
    window.addEventListener('scroll', () => btn.classList.toggle('show', window.scrollY > 400), { passive: true });
    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

function initCounters() {
    const items = document.querySelectorAll('[data-counter]');
    if (!items.length) return;
    const ease = t => 1 - Math.pow(1 - t, 3);
    const animate = (el, target) => {
        const dur = 1600, start = performance.now();
        const tick = now => {
            const p = Math.min((now - start) / dur, 1);
            el.textContent = Math.round(ease(p) * target);
            if (p < 1) requestAnimationFrame(tick);
            else el.textContent = target;
        };
        requestAnimationFrame(tick);
    };
    const obs = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (!e.isIntersecting) return;
            animate(e.target, parseInt(e.target.dataset.counter, 10));
            obs.unobserve(e.target);
        });
    }, { threshold: 0.5 });
    items.forEach(el => obs.observe(el));
}

function initLightbox() {
    const overlay = document.getElementById('lightbox');
    const img = document.getElementById('lightboxImg');
    const cap = document.getElementById('lightboxCaption');
    const closeBtn = document.getElementById('lightboxClose');
    const prevBtn = document.getElementById('lightboxPrev');
    const nextBtn = document.getElementById('lightboxNext');
    if (!overlay) return;

    let items = [], current = 0;
    const open = idx => {
        current = (idx + items.length) % items.length;
        img.src = items[current].src;
        cap.textContent = items[current].caption || '';
        overlay.classList.add('open');
        document.body.style.overflow = 'hidden';
    };
    const close = () => {
        overlay.classList.remove('open');
        document.body.style.overflow = '';
        img.src = '';
    };

    document.addEventListener('click', e => {
        const t = e.target.closest('.gallery-lightbox-trigger');
        if (!t) return;
        e.preventDefault();
        const all = [...document.querySelectorAll('.gallery-lightbox-trigger')];
        items = all.map(el => ({
            src: el.dataset.full || el.getAttribute('href') || el.querySelector('img')?.src || '',
            caption: el.dataset.caption || '',
        }));
        open(all.indexOf(t));
    });

    closeBtn?.addEventListener('click', close);
    overlay.addEventListener('click', e => { if (e.target === overlay) close(); });
    prevBtn?.addEventListener('click', () => open(current - 1));
    nextBtn?.addEventListener('click', () => open(current + 1));
    document.addEventListener('keydown', e => {
        if (!overlay.classList.contains('open')) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowLeft') open(current - 1);
        if (e.key === 'ArrowRight') open(current + 1);
    });
}

function initLazyFallback() {
    document.querySelectorAll('img[loading="lazy"]').forEach(img => {
        img.addEventListener('error', () => {
            img.src = `data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='240'%3E%3Crect fill='%23f3f4f6' width='400' height='240'/%3E%3Ctext fill='%239ca3af' font-family='sans-serif' font-size='13' x='50%25' y='50%25' text-anchor='middle' dy='.35em'%3EGambar tidak tersedia%3C/text%3E%3C/svg%3E`;
        });
    });
}