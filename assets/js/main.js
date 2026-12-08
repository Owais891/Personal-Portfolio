/* =====================================================================
   main.js — UI interactions & progressive enhancement
   - Loading screen
   - Navbar scroll state + mobile toggle
   - Custom cursor
   - Back-to-top
   - Typing effect for hero
   - 3D tilt on project cards (pointer-driven)
   - Contact form AJAX submission + toast
   - Smooth anchor scrolling
   - Lazy-load images
   ===================================================================== */
(function () {
    'use strict';

    const $  = (sel, ctx = document) => ctx.querySelector(sel);
    const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

    /* ---------- Loading screen ---------- */
    window.addEventListener('load', () => {
        const loader = $('#loader');
        if (!loader) return;
        setTimeout(() => loader.classList.add('is-hidden'), 600);
    });
    // Fallback: hide loader after 2.5s even if 'load' didn't fire
    setTimeout(() => {
        const loader = $('#loader');
        if (loader) loader.classList.add('is-hidden');
    }, 2500);

    /* ---------- Navbar scroll state ---------- */
    const nav = $('#nav');
    const toTop = $('#toTop');
    const onScroll = () => {
        const y = window.scrollY;
        if (nav) nav.classList.toggle('is-scrolled', y > 40);
        if (toTop) toTop.classList.toggle('is-visible', y > 600);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    /* ---------- Mobile nav toggle ---------- */
    const toggle = $('#navToggle');
    const menu = $('#navMenu');
    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            const open = menu.classList.toggle('is-open');
            toggle.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        // Close on link click
        $$('a', menu).forEach(a => a.addEventListener('click', () => {
            menu.classList.remove('is-open');
            toggle.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
        }));
    }

    /* ---------- Back to top ---------- */
    if (toTop) {
        toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    /* ---------- Custom cursor ---------- */
    const cursor = $('#cursor');
    const dot = $('#cursor-dot');
    if (cursor && dot && !matchMedia('(hover: none)').matches) {
        let x = 0, y = 0;
        window.addEventListener('mousemove', (e) => {
            x = e.clientX; y = e.clientY;
            dot.style.transform = `translate(${x}px, ${y}px) translate(-50%, -50%)`;
            cursor.style.transform = `translate(${x}px, ${y}px) translate(-50%, -50%)`;
        });
        const grow = () => cursor.classList.add('is-active');
        const shrink = () => cursor.classList.remove('is-active');
        document.addEventListener('mouseover', (e) => {
            if (e.target.closest('a, button, .project-card, .skill-card, .service-card, input, textarea, .to-top')) grow();
            else shrink();
        });
    }

    /* ---------- Typing effect ---------- */
    const typedEl = $('[data-typed]');
    if (typedEl) {
        const phrases = (typedEl.dataset.typed || '').split('|').filter(Boolean);
        if (phrases.length) {
            let pi = 0, ci = 0, deleting = false;
            const tick = () => {
                const word = phrases[pi];
                if (!deleting) {
                    ci++;
                    typedEl.textContent = word.slice(0, ci);
                    if (ci === word.length) { deleting = true; return setTimeout(tick, 1600); }
                } else {
                    ci--;
                    typedEl.textContent = word.slice(0, ci);
                    if (ci === 0) { deleting = false; pi = (pi + 1) % phrases.length; }
                }
                setTimeout(tick, deleting ? 45 : 90);
            };
            setTimeout(tick, 800);
        }
    }

    /* ---------- 3D tilt on project cards ---------- */
    if (!matchMedia('(hover: none)').matches) {
        $$('.project-card').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const r = card.getBoundingClientRect();
                const px = (e.clientX - r.left) / r.width - 0.5;
                const py = (e.clientY - r.top) / r.height - 0.5;
                card.style.transform = `perspective(900px) rotateY(${px * 10}deg) rotateX(${-py * 10}deg) translateY(-6px)`;
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
            });
        });
        $$('.skill-card').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const r = card.getBoundingClientRect();
                const px = (e.clientX - r.left) / r.width - 0.5;
                const py = (e.clientY - r.top) / r.height - 0.5;
                card.style.transform = `perspective(700px) rotateY(${px * 8}deg) rotateX(${-py * 8}deg) translateY(-4px)`;
            });
            card.addEventListener('mouseleave', () => { card.style.transform = ''; });
        });
    }

    /* ---------- Smooth anchor scroll ---------- */
    $$('a[href^="#"]').forEach(a => {
        a.addEventListener('click', (e) => {
            const id = a.getAttribute('href');
            if (id.length <= 1) return;
            const target = document.querySelector(id);
            if (!target) return;
            e.preventDefault();
            const top = target.getBoundingClientRect().top + window.scrollY - 70;
            window.scrollTo({ top, behavior: 'smooth' });
        });
    });

    /* ---------- Lazy-load images ---------- */
    const lazyImgs = $$('img[loading="lazy"]');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries, obs) => {
            entries.forEach(en => {
                if (en.isIntersecting) {
                    const img = en.target;
                    if (img.dataset.src) { img.src = img.dataset.src; delete img.dataset.src; }
                    obs.unobserve(img);
                }
            });
        }, { rootMargin: '200px' });
        lazyImgs.forEach(img => {
            if (img.dataset.src) io.observe(img);
        });
    } else {
        lazyImgs.forEach(img => { if (img.dataset.src) img.src = img.dataset.src; });
    }

    /* ---------- Toast helper ---------- */
    const toast = $('#toast');
    window.showToast = (msg, type = '') => {
        if (!toast) return;
        toast.textContent = msg;
        toast.className = 'toast is-visible ' + (type ? 'is-' + type : '');
        clearTimeout(window.__toastT);
        window.__toastT = setTimeout(() => { toast.className = 'toast'; }, 4500);
    };

    /* ---------- Contact form AJAX ---------- */
    const form = $('#contactForm');
    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = form.querySelector('[type="submit"]');
            if (submitBtn) { submitBtn.disabled = true; submitBtn.dataset.label = submitBtn.innerHTML; submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending…'; }

            // Clear inline errors
            $$('.field .err', form).forEach(el => el.remove());
            $$('.field input, .field textarea', form).forEach(el => el.classList.remove('has-error'));

            try {
                const data = new FormData(form);
                data.append('X-Requested-With', 'fetch');
                const res = await fetch(form.action, { method: 'POST', body: data, headers: { 'X-Requested-With': 'fetch' } });
                const json = await res.json().catch(() => null);

                if (json && json.success) {
                    window.showToast(json.message || 'Message sent successfully!', 'success');
                    form.reset();
                } else if (json && json.errors && json.errors.length) {
                    json.errors.forEach(errText => {
                        // Try to attach error near a matching field, else show in toast
                        const map = { 'name': 'name', 'email': 'email', 'subject': 'subject', 'message': 'message' };
                        let attached = false;
                        Object.keys(map).forEach(k => {
                            if (!attached && errText.toLowerCase().includes(k)) {
                                const field = form.querySelector(`[name="${k}"]`);
                                if (field) {
                                    field.classList.add('has-error');
                                    const err = document.createElement('span');
                                    err.className = 'err';
                                    err.textContent = errText;
                                    field.closest('.field').appendChild(err);
                                    attached = true;
                                }
                            }
                        });
                    });
                    window.showToast(json.message || 'Please fix the errors.', 'error');
                } else {
                    window.showToast('Unexpected response. Please try again.', 'error');
                }
            } catch (err) {
                window.showToast('Network error. Please try again.', 'error');
            } finally {
                if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = submitBtn.dataset.label; }
            }
        });
    }
})();
