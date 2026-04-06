/* 
    NEW APP SCRIPT FILE
    Main script file for the UI upgrade interactivity.
*/

document.addEventListener('DOMContentLoaded', () => {
    console.log('--- ObejorDev New UI Script Initialized ---');

    // Example: Initialize Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-new-fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Target elements with .reveal class for scroll animations
    document.querySelectorAll('.reveal').forEach(el => {
        observer.observe(el);
    });
});

// 5
// FILE: resources/js/new-app-script.js
document.addEventListener('DOMContentLoaded', () => {
    const metricCards = document.querySelectorAll('.metric-item');

    if (metricCards.length) {
        const circumference = 2 * Math.PI * 46;

        metricCards.forEach((card) => {
            const progressCircle = card.querySelector('.metric-ring__progress');
            const counter = card.querySelector('.metric-counter');
            const percentLabel = card.querySelector('.metric-ring__percent');

            if (!progressCircle || !counter || !percentLabel) return;

            const target = parseInt(counter.dataset.target || '0', 10);
            const duration = parseInt(counter.dataset.duration || '1800', 10);
            const percent = parseInt((percentLabel.textContent || '0').replace('%', '').trim(), 10) || 0;

            progressCircle.style.strokeDasharray = `${circumference}`;
            progressCircle.style.strokeDashoffset = `${circumference}`;

            card.dataset.metricAnimated = 'false';
            card.dataset.metricTarget = `${target}`;
            card.dataset.metricPercent = `${percent}`;
            card.dataset.metricDuration = `${duration}`;
        });

        const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);

        const animateCounter = (el, target, duration) => {
            const startTime = performance.now();

            const update = (now) => {
                const elapsed = now - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const eased = easeOutCubic(progress);
                const current = Math.round(target * eased);

                el.textContent = current.toLocaleString();

                if (progress < 1) {
                    requestAnimationFrame(update);
                } else {
                    el.textContent = target.toLocaleString();
                }
            };

            requestAnimationFrame(update);
        };

        const animateMetric = (card) => {
            if (card.dataset.metricAnimated === 'true') return;

            const progressCircle = card.querySelector('.metric-ring__progress');
            const counter = card.querySelector('.metric-counter');

            if (!progressCircle || !counter) return;

            const target = parseInt(card.dataset.metricTarget || '0', 10);
            const percent = parseInt(card.dataset.metricPercent || '0', 10);
            const duration = parseInt(card.dataset.metricDuration || '1800', 10);

            const offset = circumference - (circumference * percent) / 100;

            requestAnimationFrame(() => {
                progressCircle.style.strokeDashoffset = `${offset}`;
            });

            animateCounter(counter, target, duration);
            card.dataset.metricAnimated = 'true';
        };

        const metricsObserver = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                animateMetric(entry.target);
                obs.unobserve(entry.target);
            });
        }, {
            threshold: 0.35,
            rootMargin: '0px 0px -40px 0px'
        });

        metricCards.forEach((card) => metricsObserver.observe(card));
    }


    if (window.feather && typeof window.feather.replace === 'function') {
        window.feather.replace();
    }
});


// hero-section 

// FILE: public/assets/front/js/new-app-script.js

document.addEventListener('DOMContentLoaded', function () {
    const heroCarouselEl = document.getElementById('heroProductsCarousel');

    if (heroCarouselEl && window.bootstrap) {
        const heroCarousel = new bootstrap.Carousel(heroCarouselEl, {
            interval: 5000,
            ride: 'carousel',
            pause: 'hover', // Pause when user hovers
            touch: true,
            wrap: true
        });

        const getAnimatedNodes = (scope) => {
            if (!scope) return [];
            return scope.querySelectorAll(
                '.hero-editorial-badge, .hero-editorial-title, .hero-editorial-description, .hero-editorial-actions, .hero-editorial-visual'
            );
        };

        const resetSlideAnimations = (slide) => {
            const nodes = getAnimatedNodes(slide);

            nodes.forEach((node, index) => {
                node.classList.remove('animate-new-fade-in-up', 'animate-new-slide-left');
                node.style.opacity = '0';
                node.style.transform = index === 4 ? 'translateY(24px) scale(0.985)' : 'translateY(24px)';
                node.style.transition = 'none';
            });
        };

        const runSlideAnimations = (slide) => {
            const badge = slide.querySelector('.hero-editorial-badge');
            const title = slide.querySelector('.hero-editorial-title');
            const description = slide.querySelector('.hero-editorial-description');
            const actions = slide.querySelector('.hero-editorial-actions');
            const visual = slide.querySelector('.hero-editorial-visual');

            const sequence = [
                { el: badge, delay: 80, type: 'up' },
                { el: title, delay: 180, type: 'up' },
                { el: description, delay: 320, type: 'up' },
                { el: actions, delay: 470, type: 'up' },
                { el: visual, delay: 240, type: 'visual' }
            ];

            sequence.forEach((item) => {
                if (!item.el) return;

                item.el.classList.remove('animate-new-fade-in-up', 'animate-new-slide-left');
                item.el.style.opacity = '0';
                item.el.style.transition = 'none';

                if (item.type === 'visual') {
                    item.el.style.transform = 'translateY(28px) scale(0.985)';
                } else {
                    item.el.style.transform = 'translateY(24px)';
                }

                window.setTimeout(() => {
                    item.el.style.transition = 'all 0.85s cubic-bezier(0.22, 1, 0.36, 1)';
                    item.el.style.opacity = '1';
                    item.el.style.transform = 'translateY(0) scale(1)';
                    item.el.classList.add('animate-new-fade-in-up');
                }, item.delay);
            });
        };

        const allSlides = heroCarouselEl.querySelectorAll('.carousel-item');
        allSlides.forEach((slide) => resetSlideAnimations(slide));

        const activeSlide = heroCarouselEl.querySelector('.carousel-item.active');
        if (activeSlide) {
            runSlideAnimations(activeSlide);
        }

        heroCarouselEl.addEventListener('slide.bs.carousel', function (event) {
            const currentSlide = heroCarouselEl.querySelector('.carousel-item.active');
            if (currentSlide) {
                resetSlideAnimations(currentSlide);
            }

            if (event.relatedTarget) {
                resetSlideAnimations(event.relatedTarget);
            }
        });

        heroCarouselEl.addEventListener('slid.bs.carousel', function (event) {
            if (event.relatedTarget) {
                runSlideAnimations(event.relatedTarget);
            }
        });

        const prevBtn = heroCarouselEl.querySelector('[data-bs-slide="prev"]');
        const nextBtn = heroCarouselEl.querySelector('[data-bs-slide="next"]');

        prevBtn?.addEventListener('click', function () {
            heroCarousel.prev();
        });

        nextBtn?.addEventListener('click', function () {
            heroCarousel.next();
        });

        document.addEventListener('keydown', function (e) {
            if (!heroCarouselEl.closest('body')) return;

            if (e.key === 'ArrowLeft') {
                heroCarousel.prev();
            }

            if (e.key === 'ArrowRight') {
                heroCarousel.next();
            }
        });
    }
});

// feature 
// FILE: public/assets/front/js/new-app-script.js
document.addEventListener('DOMContentLoaded', function () {
    if (window.feather && typeof window.feather.replace === 'function') {
        window.feather.replace();
    }

    const featureCards = document.querySelectorAll('.feature-premium-card');

    if (featureCards.length) {
        const featureObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                entry.target.classList.add('is-visible');
                featureObserver.unobserve(entry.target);
            });
        }, {
            threshold: 0.18,
            rootMargin: '0px 0px -40px 0px'
        });

        featureCards.forEach((card) => {
            featureObserver.observe(card);
        });
    }
});