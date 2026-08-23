// ============================================
// Reid & McGlade — Scroll Animations
// IntersectionObserver-based reveal animations
// ============================================

(function() {
    'use strict';

    // Elements that should animate on scroll
    var SELECTORS = [
        '.anim-fade-up',
        '.anim-fade-in',
        '.anim-slide-left',
        '.anim-slide-right',
        '.anim-zoom-in',
        '.anim-flip'
    ];

    // Debounce helper
    function debounce(fn, ms) {
        var t;
        return function() {
            clearTimeout(t);
            t = setTimeout(fn, ms);
        };
    }

    // Counter animation for stat numbers
    function animateCounters() {
        document.querySelectorAll('[data-count]').forEach(function(el) {
            if (el.dataset.animated) return;
            var target = parseInt(el.dataset.count, 10);
            var suffix = el.dataset.suffix || '';
            var prefix = el.dataset.prefix || '';
            var duration = 2000;
            var start = 0;
            var startTime = null;

            function step(timestamp) {
                if (!startTime) startTime = timestamp;
                var progress = Math.min((timestamp - startTime) / duration, 1);
                // Ease out cubic
                var eased = 1 - Math.pow(1 - progress, 3);
                var current = Math.floor(eased * target);
                el.textContent = prefix + current.toLocaleString() + suffix;
                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    el.textContent = prefix + target.toLocaleString() + suffix;
                    el.dataset.animated = 'true';
                }
            }
            el.dataset.animated = 'true';
            requestAnimationFrame(step);
        });
    }

    // Initialize IntersectionObserver
    function initScrollAnimations() {
        // Check for reduced motion preference
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            // Just show everything immediately
            document.querySelectorAll(SELECTORS.join(',')).forEach(function(el) {
                el.classList.add('anim-visible');
            });
            return;
        }

        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('anim-visible');
                    // Animate counters if present
                    if (entry.target.querySelector('[data-count]')) {
                        entry.target.querySelectorAll('[data-count]').forEach(function(c) {
                            animateCounter(c);
                        });
                    }
                    // Unobserve after animation
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.15,
            rootMargin: '0px 0px -50px 0px'
        });

        document.querySelectorAll(SELECTORS.join(',')).forEach(function(el) {
            observer.observe(el);
        });

        // Also observe counter containers
        document.querySelectorAll('[data-count]').forEach(function(el) {
            var parent = el.closest('.section, .stats-bar, .hero');
            if (parent) {
                var counterObserver = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            animateCounters();
                            counterObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.3 });
                counterObserver.observe(parent);
            }
        });
    }

    // Parallax effect for hero
    function initParallax() {
        var hero = document.querySelector('.hero');
        if (!hero) return;

        window.addEventListener('scroll', debounce(function() {
            var scrolled = window.pageYOffset;
            var heroHeight = hero.offsetHeight;
            if (scrolled < heroHeight) {
                var overlay = hero.querySelector('.hero-content');
                if (overlay) {
                    overlay.style.transform = 'translateY(' + (scrolled * 0.15) + 'px)';
                    overlay.style.opacity = 1 - (scrolled / heroHeight) * 0.6;
                }
            }
        }, 5));
    }

    // Smooth reveal for staggered children
    function initStaggerReveal() {
        var staggerContainers = document.querySelectorAll('.property-grid, .blog-grid, .reviews-grid, .lifestyle-grid');
        staggerContainers.forEach(function(container) {
            var children = container.children;
            for (var i = 0; i < children.length; i++) {
                children[i].classList.add('anim-fade-up');
                children[i].classList.add('anim-delay-' + Math.min(i + 1, 6));
            }
        });
    }

    // Initialize everything on DOM ready
    function init() {
        initStaggerReveal();
        initScrollAnimations();
        initParallax();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
