/**
 * Lens Studio — Main JavaScript
 *
 * Handles: Preloader, Custom Cursor, Header scroll behavior,
 * Mobile menu, Counter animation, Intersection Observer fallback,
 * Process timeline scroll progress, Smooth scroll anchors.
 *
 * Zero dependencies — Vanilla JS only.
 *
 * @package LensStudio
 */

(function () {
    'use strict';

    /* ─── Preloader ─── */
    function initPreloader() {
        const preloader = document.querySelector('.wow-preloader');
        if (!preloader) return;

        const dismiss = () => {
            preloader.classList.add('is-loaded');
            document.body.classList.remove('is-loading');
        };

        if (document.readyState === 'complete') {
            setTimeout(dismiss, 800);
        } else {
            window.addEventListener('load', () => setTimeout(dismiss, 800));
        }

        /* Safety timeout — dismiss after 4s regardless */
        setTimeout(dismiss, 4000);
    }


    /* ─── Custom Cursor ─── */
    function initCursor() {
        const cursor = document.querySelector('.wow-cursor');
        if (!cursor || !window.matchMedia('(pointer: fine)').matches) return;

        let mx = -100, my = -100;
        let cx = -100, cy = -100;

        document.addEventListener('mousemove', (e) => {
            mx = e.clientX;
            my = e.clientY;
        });

        /* Smooth follow with lerp */
        function lerp(a, b, t) {
            return a + (b - a) * t;
        }

        function render() {
            cx = lerp(cx, mx, 0.15);
            cy = lerp(cy, my, 0.15);
            cursor.style.setProperty('--cx', cx + 'px');
            cursor.style.setProperty('--cy', cy + 'px');
            requestAnimationFrame(render);
        }
        render();

        /* Hover state for interactive elements */
        const interactives = document.querySelectorAll('a, button, [data-cursor]');
        interactives.forEach((el) => {
            el.addEventListener('mouseenter', () => cursor.classList.add('is-hover'));
            el.addEventListener('mouseleave', () => cursor.classList.remove('is-hover'));
        });
    }


    /* ─── Header Scroll Behavior ─── */
    function initHeader() {
        const header = document.querySelector('.wow-header');
        if (!header) return;

        let lastY = 0;
        let ticking = false;

        function onScroll() {
            const y = window.scrollY;

            if (y > 100) {
                header.classList.add('is-scrolled');
            } else {
                header.classList.remove('is-scrolled');
            }

            /* Hide on scroll down, show on scroll up */
            if (y > lastY && y > 300) {
                header.classList.add('is-hidden');
            } else {
                header.classList.remove('is-hidden');
            }

            lastY = y;
            ticking = false;
        }

        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(onScroll);
                ticking = true;
            }
        }, { passive: true });
    }


    /* ─── Mobile Menu ─── */
    function initMobileMenu() {
        const hamburger = document.querySelector('.wow-hamburger');
        const menu = document.querySelector('.wow-mobile-menu');
        if (!hamburger || !menu) return;

        function toggleMenu() {
            const isOpen = menu.classList.contains('is-open');
            hamburger.classList.toggle('is-active', !isOpen);
            menu.classList.toggle('is-open', !isOpen);
            menu.setAttribute('aria-hidden', isOpen ? 'true' : 'false');
            hamburger.setAttribute('aria-expanded', !isOpen);
            document.body.style.overflow = isOpen ? '' : 'hidden';
        }

        hamburger.addEventListener('click', toggleMenu);

        /* Close on link click */
        menu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('is-active');
                menu.classList.remove('is-open');
                menu.setAttribute('aria-hidden', 'true');
                hamburger.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            });
        });

        /* Close on Escape */
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && menu.classList.contains('is-open')) {
                toggleMenu();
                hamburger.focus();
            }
        });
    }


    /* ─── Counter Animation ─── */
    function initCounters() {
        const counters = document.querySelectorAll('[data-count]');
        if (!counters.length) return;

        function animateCounter(el) {
            const target = parseInt(el.getAttribute('data-count'), 10);
            if (isNaN(target)) return;

            const duration = 2000;
            const start = performance.now();

            function easeOutCubic(t) {
                return 1 - Math.pow(1 - t, 3);
            }

            function tick(now) {
                const elapsed = now - start;
                const progress = Math.min(elapsed / duration, 1);
                const eased = easeOutCubic(progress);
                el.textContent = Math.round(eased * target);

                if (progress < 1) {
                    requestAnimationFrame(tick);
                }
            }

            requestAnimationFrame(tick);
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.3,
            rootMargin: '0px 0px -50px 0px',
        });

        counters.forEach((c) => observer.observe(c));
    }


    /* ─── Intersection Observer Fallback for Scroll Animations ─── */
    function initScrollRevealFallback() {
        /* Only activate if browser doesn't support animation-timeline */
        if (CSS.supports && CSS.supports('animation-timeline', 'view()')) return;

        const animatedEls = document.querySelectorAll(
            '.wow-scroll-reveal, .wow-blur-reveal, .wow-reveal-wipe-left, ' +
            '.wow-reveal-scale-center, .wow-reveal-slide-rotate, .wow-reveal-split-h'
        );

        if (!animatedEls.length) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.15,
            rootMargin: '0px 0px -40px 0px',
        });

        animatedEls.forEach((el) => observer.observe(el));
    }


    /* ─── Process Timeline Scroll Progress ─── */
    function initProcessTimeline() {
        const timeline = document.querySelector('.wow-process__timeline');
        const lineFill = document.querySelector('.wow-process__line-fill');
        const steps = document.querySelectorAll('.wow-process__step');
        if (!timeline || !lineFill || !steps.length) return;

        function updateProgress() {
            const rect = timeline.getBoundingClientRect();
            const windowH = window.innerHeight;

            /* Calculate how much of the timeline is above viewport center */
            const timelineTop = rect.top;
            const timelineH = rect.height;
            const scrolled = Math.max(0, Math.min(1, (windowH * 0.6 - timelineTop) / timelineH));

            lineFill.style.height = (scrolled * 100) + '%';

            /* Activate steps */
            steps.forEach((step, i) => {
                const stepProgress = (i + 1) / steps.length;
                if (scrolled >= stepProgress - 0.15) {
                    step.classList.add('is-active');
                }
            });
        }

        let ticking = false;
        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(() => {
                    updateProgress();
                    ticking = false;
                });
                ticking = true;
            }
        }, { passive: true });

        updateProgress();
    }


    /* ─── Smooth Scroll for Anchor Links ─── */
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach((link) => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href');
                if (href === '#') return;

                const target = document.querySelector(href);
                if (!target) return;

                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    }


    /* ─── Contact Form AJAX ─── */
    function initContactForm() {
        const form = document.querySelector('.wow-contact-form');
        if (!form) return;

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const btn = form.querySelector('[type="submit"]');
            const statusEl = form.querySelector('.wow-form-status');
            if (!btn || !statusEl) return;

            const originalText = btn.textContent;
            btn.textContent = 'Wysyłanie...';
            btn.disabled = true;

            statusEl.className = 'wow-form-status';
            statusEl.style.display = 'none';
            statusEl.textContent = '';

            const formData = new FormData(form);
            formData.append('action', 'lens_contact');
            formData.append('nonce', typeof lensData !== 'undefined' ? lensData.nonce : '');

            try {
                const url = typeof lensData !== 'undefined' ? lensData.ajaxUrl : '/wp-admin/admin-ajax.php';
                const resp = await fetch(url, {
                    method: 'POST',
                    body: formData,
                });
                const json = await resp.json();

                if (json.success) {
                    statusEl.className = 'wow-form-status wow-form-status--success';
                    statusEl.textContent = json.data.message;
                    statusEl.style.display = 'block';
                    form.reset();
                } else {
                    statusEl.className = 'wow-form-status wow-form-status--error';
                    statusEl.textContent = json.data?.message || 'Wystąpił błąd. Spróbuj ponownie.';
                    statusEl.style.display = 'block';
                }
            } catch {
                statusEl.className = 'wow-form-status wow-form-status--error';
                statusEl.textContent = 'Błąd połączenia. Sprawdź internet i spróbuj ponownie.';
                statusEl.style.display = 'block';
            }

            btn.textContent = originalText;
            btn.disabled = false;
        });
    }


    /* ─── Pause Marquee on Hover ─── */
    function initMarqueeHover() {
        const marquees = document.querySelectorAll('.wow-marquee');
        marquees.forEach((m) => {
            m.addEventListener('mouseenter', () => {
                m.querySelectorAll('.wow-marquee__inner').forEach((inner) => {
                    inner.style.animationPlayState = 'paused';
                });
            });
            m.addEventListener('mouseleave', () => {
                m.querySelectorAll('.wow-marquee__inner').forEach((inner) => {
                    inner.style.animationPlayState = 'running';
                });
            });
        });
    }


    /* ─── Initialize Everything ─── */
    function init() {
        initPreloader();
        initCursor();
        initHeader();
        initMobileMenu();
        initCounters();
        initScrollRevealFallback();
        initProcessTimeline();
        initSmoothScroll();
        initContactForm();
        initMarqueeHover();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
