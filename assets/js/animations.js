/* =====================================================================
   animations.js — GSAP / ScrollTrigger scroll reveals
   Falls back to IntersectionObserver if GSAP is unavailable.
   ===================================================================== */
(function () {
    'use strict';

    const revealEls = () => Array.from(document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale'));

    function withGsap() {
        if (!window.gsap || !window.ScrollTrigger) return false;
        gsap.registerPlugin(ScrollTrigger);

        // Section heads
        gsap.utils.toArray('.section-head').forEach(head => {
            gsap.from(head.children, {
                opacity: 0, y: 30, duration: 0.7, stagger: 0.12, ease: 'power3.out',
                scrollTrigger: { trigger: head, start: 'top 85%' }
            });
        });

        // Generic reveals
        revealEls().forEach(el => {
            const cls = el.classList.contains('reveal-left') ? 'reveal-left'
                      : el.classList.contains('reveal-right') ? 'reveal-right'
                      : el.classList.contains('reveal-scale') ? 'reveal-scale'
                      : 'reveal';
            gsap.fromTo(el,
                cls === 'reveal-left' ? { opacity: 0, x: -50 }
                : cls === 'reveal-right' ? { opacity: 0, x: 50 }
                : cls === 'reveal-scale' ? { opacity: 0, scale: 0.9 }
                : { opacity: 0, y: 40 },
                {
                    opacity: 1, x: 0, y: 0, scale: 1, duration: 0.8, ease: 'power3.out',
                    scrollTrigger: { trigger: el, start: 'top 88%' }
                }
            );
        });

        // Stagger grids
        gsap.utils.toArray('.projects-grid, .skills-grid, .services-grid, .stat-grid').forEach(grid => {
            const items = Array.from(grid.children);
            if (!items.length) return;
            gsap.from(items, {
                opacity: 0, y: 40, duration: 0.6, stagger: 0.1, ease: 'power2.out',
                scrollTrigger: { trigger: grid, start: 'top 85%' }
            });
        });

        // Hero intro
        const heroIntro = document.querySelector('.hero__intro');
        if (heroIntro) {
            gsap.from(heroIntro.children, {
                opacity: 0, y: 30, duration: 0.8, stagger: 0.12, ease: 'power3.out', delay: 0.2
            });
        }
        const heroVisual = document.querySelector('.hero__visual');
        if (heroVisual) {
            gsap.from(heroVisual, { opacity: 0, scale: 0.85, duration: 1, ease: 'power2.out', delay: 0.3 });
        }

        // Timeline items stagger
        gsap.utils.toArray('.timeline__item').forEach((item, i) => {
            gsap.from(item, {
                opacity: 0, x: -30, duration: 0.6, ease: 'power2.out',
                scrollTrigger: { trigger: item, start: 'top 88%' }
            });
        });

        return true;
    }

    function withIO() {
        if (!('IntersectionObserver' in window)) {
            revealEls().forEach(el => el.classList.add('is-visible'));
            return;
        }
        const io = new IntersectionObserver((entries) => {
            entries.forEach(en => {
                if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
        revealEls().forEach(el => io.observe(el));
    }

    function boot() {
        // Respect reduced motion: just show everything
        if (matchMedia('(prefers-reduced-motion: reduce)').matches) {
            revealEls().forEach(el => el.classList.add('is-visible'));
            return;
        }
        if (!withGsap()) withIO();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
