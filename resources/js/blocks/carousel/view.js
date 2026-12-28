/**
 * Carousel Block - Frontend Initialization
 * Native scroll-snap carousel (replaces Slick/jQuery). view.js wraps the saved
 * slides in an inner .iw-track that scrolls; arrows and dots are attached to the
 * outer block, so the controls never scroll away with the slides. Existing
 * block markup and data-* attributes are unchanged.
 */
(function () {
    function perView(settings) {
        const responsive = settings.responsive || [];
        for (const bp of responsive) {
            if (window.innerWidth < bp.breakpoint && bp.settings && bp.settings.slidesToShow) {
                return bp.settings.slidesToShow;
            }
        }

        return settings.slidesToShow || 1;
    }

    function initCarousel(block) {
        if (block.dataset.iwSnapInit) {
            return;
        }
        block.dataset.iwSnapInit = '1';

        const settings = JSON.parse(block.getAttribute('data-slick') || '{}');
        const slides = Array.from(block.children);
        if (!slides.length) {
            return;
        }

        const rtl = block.getAttribute('dir') === 'rtl';
        const dir = rtl ? -1 : 1;
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const behavior = reducedMotion ? 'auto' : 'smooth';

        // Inner scrolling track; controls stay on the outer block.
        const track = document.createElement('div');
        track.className = 'iw-track iw-snap';
        slides.forEach(function (slide) { track.appendChild(slide); });
        block.appendChild(track);

        block.style.setProperty('--arrow-color', block.dataset.arrowColor || '');
        block.style.setProperty('--arrow-background', block.dataset.arrowBackground || '');
        block.style.setProperty('--arrow-hover-color', block.dataset.arrowHoverColor || '');
        block.style.setProperty('--arrow-hover-background', block.dataset.arrowHoverBackground || '');
        block.style.setProperty('--dots-bottom', block.dataset.dotsBottom || '');

        const perClick = settings.slidesToScroll || 1;

        function applyPerView() {
            track.style.setProperty('--iw-slides', perView(settings));
        }
        applyPerView();

        function slideWidth() {
            const first = track.children[0];
            if (!first) {
                return track.clientWidth;
            }
            const gap = parseFloat(getComputedStyle(track).columnGap || '0') || 0;

            return first.getBoundingClientRect().width + gap;
        }

        function scrollAmount() {
            return slideWidth() * perClick;
        }

        function maxScroll() {
            return track.scrollWidth - track.clientWidth;
        }

        function go(direction) {
            const max = maxScroll();
            const atStart = rtl ? track.scrollLeft >= -1 : track.scrollLeft <= 1;
            const atEnd = rtl ? track.scrollLeft <= -(max - 1) : track.scrollLeft >= max - 1;
            if (settings.infinite !== false) {
                if (direction > 0 && atEnd) {
                    track.scrollTo({ left: 0, behavior });

                    return;
                }
                if (direction < 0 && atStart) {
                    track.scrollTo({ left: rtl ? -max : max, behavior });

                    return;
                }
            }
            track.scrollBy({ left: direction * scrollAmount(), behavior });
        }

        // One dot per reachable scroll position, not per slide.
        let dotsNav = null;
        if (settings.dots) {
            const positions = Math.max(1, Math.floor((slides.length - perView(settings)) / perClick) + 1);
            dotsNav = document.createElement('nav');
            dotsNav.className = 'iw-dots';
            for (let i = 0; i < positions; i++) {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.setAttribute('aria-label', 'Go to slide group ' + (i + 1));
                dot.addEventListener('click', function () {
                    stopAutoplay();
                    const target = track.children[Math.min(i * perClick, track.children.length - 1)];
                    if (target) {
                        target.scrollIntoView({ behavior, inline: 'start', block: 'nearest' });
                    }
                });
                dotsNav.appendChild(dot);
            }
            block.appendChild(dotsNav);
        }

        function updateDots() {
            if (!dotsNav) {
                return;
            }
            const w = scrollAmount() || 1;
            const raw = rtl ? -track.scrollLeft : track.scrollLeft;
            const index = Math.min(dotsNav.children.length - 1, Math.max(0, Math.round(raw / w)));
            Array.from(dotsNav.children).forEach(function (dot, i) {
                dot.classList.toggle('iw-active', i === index);
                if (i === index) {
                    dot.setAttribute('aria-current', 'true');
                } else {
                    dot.removeAttribute('aria-current');
                }
            });
        }
        track.addEventListener('scroll', function () {
            requestAnimationFrame(updateDots);
        }, { passive: true });
        updateDots();

        if (settings.arrows !== false) {
            const prev = document.createElement('button');
            prev.type = 'button';
            prev.className = 'iw-arrow iw-prev';
            prev.setAttribute('aria-label', 'Previous slide');
            prev.addEventListener('click', function () { stopAutoplay(); go(-dir); });
            const next = document.createElement('button');
            next.type = 'button';
            next.className = 'iw-arrow iw-next';
            next.setAttribute('aria-label', 'Next slide');
            next.addEventListener('click', function () { stopAutoplay(); go(dir); });
            block.append(prev, next);
        }

        let timer = null;
        function stopAutoplay() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }
        if (settings.autoplay && !reducedMotion) {
            timer = setInterval(function () { go(dir); }, settings.autoplaySpeed || 3000);
            block.addEventListener('pointerdown', stopAutoplay);
            block.addEventListener('touchstart', stopAutoplay, { passive: true });
        }

        let resizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(applyPerView, 150);
        });
    }

    document.querySelectorAll('.wp-block-imagewize-carousel').forEach(initCarousel);
})();
