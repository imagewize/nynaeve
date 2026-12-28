/**
 * Testimonial Grid - Frontend
 * Native scroll-snap replacement for the old Slick behavior:
 * - Desktop (>=768px): carousel when 4+ cards, static grid otherwise
 * - Mobile: carousel when 2+ cards, single column otherwise
 * Cards are wrapped in .testimonial-grid__slides-wrapper (the scrolling track);
 * arrows and dots are attached to the outer block, and the arrow color
 * variables are set on the block too, so the controls pick them up.
 * Block markup and data-* attributes are unchanged.
 */
(function () {
    const DESKTOP_BREAKPOINT = 768;

    function isHeading(el) {
        return el.matches('h1, h2, h3, h4, h5, h6');
    }

    function cardsOf(block) {
        return Array.from(block.children).filter(function (el) {
            return !isHeading(el)
                && !el.classList.contains('testimonial-grid__slides-wrapper')
                && !el.classList.contains('iw-arrow')
                && !el.classList.contains('iw-dots');
        });
    }

    function shouldEnable(cardCount) {
        if (window.innerWidth >= DESKTOP_BREAKPOINT) {
            return cardCount >= 4;
        }

        return cardCount >= 2;
    }

    function initBlock(block) {
        if (block.dataset.iwSnapInit) {
            return;
        }
        block.dataset.iwSnapInit = '1';

        const settings = JSON.parse(block.getAttribute('data-slick') || '{}');
        const slideSpacing = parseFloat(block.dataset.slideSpacing || '12') || 12;
        const cardCount = cardsOf(block).length;
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const behavior = reducedMotion ? 'auto' : 'smooth';
        const perClick = settings.slidesToScroll || 1;
        let wrapper = null;
        let dotsNav = null;
        let prevBtn = null;
        let nextBtn = null;
        let timer = null;

        function perView() {
            const responsive = settings.responsive || [];
            for (const bp of responsive) {
                if (window.innerWidth < bp.breakpoint && bp.settings && bp.settings.slidesToShow) {
                    return bp.settings.slidesToShow;
                }
            }

            return settings.slidesToShow || 1;
        }

        function slideWidth() {
            const first = wrapper && wrapper.children[0];
            if (!first) {
                return wrapper ? wrapper.clientWidth : 0;
            }

            return first.getBoundingClientRect().width + slideSpacing;
        }

        function scrollAmount() {
            return slideWidth() * perClick;
        }

        function stopAutoplay() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        function go(direction) {
            if (!wrapper) {
                return;
            }
            const max = wrapper.scrollWidth - wrapper.clientWidth;
            const atStart = wrapper.scrollLeft <= 1;
            const atEnd = wrapper.scrollLeft >= max - 1;
            if (settings.infinite !== false) {
                if (direction > 0 && atEnd) {
                    wrapper.scrollTo({ left: 0, behavior });

                    return;
                }
                if (direction < 0 && atStart) {
                    wrapper.scrollTo({ left: max, behavior });

                    return;
                }
            }
            wrapper.scrollBy({ left: direction * scrollAmount(), behavior });
        }

        function updateDots() {
            if (!dotsNav || !wrapper) {
                return;
            }
            const w = scrollAmount() || 1;
            const index = Math.min(dotsNav.children.length - 1, Math.max(0, Math.round(wrapper.scrollLeft / w)));
            Array.from(dotsNav.children).forEach(function (dot, i) {
                dot.classList.toggle('iw-active', i === index);
                if (i === index) {
                    dot.setAttribute('aria-current', 'true');
                } else {
                    dot.removeAttribute('aria-current');
                }
            });
        }

        function buildControls() {
            // One dot per reachable scroll position, not per card.
            if (settings.dots && cardCount > 0) {
                const positions = Math.max(1, Math.floor((cardCount - perView()) / perClick) + 1);
                dotsNav = document.createElement('nav');
                dotsNav.className = 'iw-dots';
                for (let i = 0; i < positions; i++) {
                    const dot = document.createElement('button');
                    dot.type = 'button';
                    dot.setAttribute('aria-label', 'Go to slide group ' + (i + 1));
                    dot.addEventListener('click', function () {
                        stopAutoplay();
                        const target = wrapper.children[Math.min(i * perClick, wrapper.children.length - 1)];
                        if (target) {
                            target.scrollIntoView({ behavior, inline: 'start', block: 'nearest' });
                        }
                    });
                    dotsNav.appendChild(dot);
                }
                block.appendChild(dotsNav);
            }
            if (settings.arrows !== false) {
                prevBtn = document.createElement('button');
                prevBtn.type = 'button';
                prevBtn.className = 'iw-arrow iw-prev';
                prevBtn.setAttribute('aria-label', 'Previous slide');
                prevBtn.addEventListener('click', function () { stopAutoplay(); go(-1); });
                nextBtn = document.createElement('button');
                nextBtn.type = 'button';
                nextBtn.className = 'iw-arrow iw-next';
                nextBtn.setAttribute('aria-label', 'Next slide');
                nextBtn.addEventListener('click', function () { stopAutoplay(); go(1); });
                block.append(prevBtn, nextBtn);
            }
            wrapper.addEventListener('scroll', function () {
                requestAnimationFrame(updateDots);
            }, { passive: true });
        }

        function enable() {
            const cards = cardsOf(block);
            if (!wrapper) {
                wrapper = document.createElement('div');
                wrapper.className = 'testimonial-grid__slides-wrapper iw-snap';
                block.appendChild(wrapper);
                cards.forEach(function (card) { wrapper.appendChild(card); });
                buildControls();
            }
            block.classList.add('testimonial-grid--carousel-active');
            // Arrow/dot color variables live on the block so the controls (siblings
            // of the track) inherit them.
            block.style.setProperty('--arrow-color', block.dataset.arrowColor || '');
            block.style.setProperty('--arrow-background', block.dataset.arrowBackground || '');
            block.style.setProperty('--arrow-hover-color', block.dataset.arrowHoverColor || '');
            block.style.setProperty('--arrow-hover-background', block.dataset.arrowHoverBackground || '');
            block.style.setProperty('--dots-bottom', block.dataset.dotsBottom || '-45px');
            wrapper.style.setProperty('--slide-spacing', slideSpacing + 'px');
            wrapper.style.setProperty('--iw-slides', perView());
            updateDots();

            if (settings.autoplay && !reducedMotion) {
                stopAutoplay();
                timer = setInterval(function () { go(1); }, settings.autoplaySpeed || 3000);
                block.addEventListener('pointerdown', stopAutoplay);
                block.addEventListener('touchstart', stopAutoplay, { passive: true });
            }
        }

        function disable() {
            stopAutoplay();
            if (!wrapper) {
                return;
            }
            block.classList.remove('testimonial-grid--carousel-active');
            Array.from(wrapper.children).forEach(function (card) {
                block.insertBefore(card, wrapper);
            });
            wrapper.remove();
            wrapper = null;
            [dotsNav, prevBtn, nextBtn].forEach(function (el) {
                if (el) {
                    el.remove();
                }
            });
            dotsNav = prevBtn = nextBtn = null;
        }

        function refresh() {
            if (shouldEnable(cardCount)) {
                enable();
            } else {
                disable();
            }
        }

        refresh();

        let resizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                if (shouldEnable(cardCount) && wrapper) {
                    wrapper.style.setProperty('--iw-slides', perView());
                } else {
                    refresh();
                }
            }, 250);
        });
    }

    document.querySelectorAll('.wp-block-imagewize-testimonial-grid').forEach(initBlock);
})();
