/**
 * Carousel Block - Frontend Initialization
 * Native scroll-snap carousel (replaces Slick/jQuery). Adds .iw-snap to the
 * saved container; style.css lays it out as a snap flex row. Arrows and dots
 * are built from the saved data-* attributes, so existing block markup and
 * editor settings keep working unchanged.
 */
(function () {
    function slideWidth(track) {
        const first = track.children[0];
        if (!first) {
            return track.clientWidth;
        }
        const gap = parseFloat(getComputedStyle(track).columnGap || '0') || 0;

        return first.getBoundingClientRect().width + gap;
    }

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
        if (block.classList.contains('iw-snap')) {
            return;
        }
        const settings = JSON.parse(block.getAttribute('data-slick') || '{}');
        const slides = Array.from(block.children);
        if (!slides.length) {
            return;
        }

        const rtl = block.getAttribute('dir') === 'rtl';
        const dir = rtl ? -1 : 1;

        block.classList.add('iw-snap');
        block.style.setProperty('--arrow-color', block.dataset.arrowColor || '');
        block.style.setProperty('--arrow-background', block.dataset.arrowBackground || '');
        block.style.setProperty('--arrow-hover-color', block.dataset.arrowHoverColor || '');
        block.style.setProperty('--arrow-hover-background', block.dataset.arrowHoverBackground || '');
        block.style.setProperty('--dots-bottom', block.dataset.dotsBottom || '');
        block.style.setProperty('--iw-slides', perView(settings));

        function scrollAmount() {
            return slideWidth(block) * (settings.slidesToScroll || 1);
        }

        function go(direction) {
            const max = block.scrollWidth - block.clientWidth;
            const atStart = rtl ? block.scrollLeft >= -1 : block.scrollLeft <= 1;
            const atEnd = rtl ? block.scrollLeft <= -(max - 1) : block.scrollLeft >= max - 1;
            if (settings.infinite !== false) {
                if (direction > 0 && atEnd) {
                    block.scrollTo({ left: 0, behavior: 'smooth' });

                    return;
                }
                if (direction < 0 && atStart) {
                    block.scrollTo({ left: rtl ? -max : max, behavior: 'smooth' });

                    return;
                }
            }
            block.scrollBy({ left: direction * scrollAmount(), behavior: 'smooth' });
        }

        let dotsNav = null;
        if (settings.dots) {
            const perClick = settings.slidesToScroll || 1;
            const count = Math.ceil(slides.length / perClick);
            dotsNav = document.createElement('nav');
            dotsNav.className = 'iw-dots';
            for (let i = 0; i < count; i++) {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.setAttribute('aria-label', 'Go to slide group ' + (i + 1));
                dot.addEventListener('click', function () {
                    stopAutoplay();
                    const target = slides[Math.min(i * perClick, slides.length - 1)];
                    target.scrollIntoView({ behavior: 'smooth', inline: 'start', block: 'nearest' });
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
            const raw = rtl ? -block.scrollLeft : block.scrollLeft;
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
        block.addEventListener('scroll', function () {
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
        if (settings.autoplay) {
            timer = setInterval(function () { go(dir); }, settings.autoplaySpeed || 3000);
            block.addEventListener('pointerdown', stopAutoplay);
            block.addEventListener('touchstart', stopAutoplay, { passive: true });
        }

        let resizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                block.style.setProperty('--iw-slides', perView(settings));
            }, 150);
        });
    }

    document.querySelectorAll('.wp-block-imagewize-carousel').forEach(initCarousel);
})();
