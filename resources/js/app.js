// Import our local domReady function with named import
import { domReady } from './utils/dom-ready';

/**
 * Application entrypoint
 */
domReady(async () => {
  // Dutch landing pages: mobile menu toggle
  const nlToggle = document.querySelector('.nl-menu-toggle');
  const nlMenu = document.getElementById('nl-menu');
  if (nlToggle && nlMenu) {
    const setMenu = (open) => {
      nlMenu.hidden = !open;
      nlMenu.classList.toggle('hidden', !open);
      nlToggle.setAttribute('aria-expanded', String(open));
      nlToggle.querySelector('.nl-menu-icon-open').classList.toggle('hidden', open);
      nlToggle.querySelector('.nl-menu-icon-close').classList.toggle('hidden', !open);
    };
    nlToggle.addEventListener('click', () => setMenu(nlMenu.hidden));
    nlMenu.addEventListener('click', (e) => { if (e.target.closest('a')) setMenu(false); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !nlMenu.hidden) { setMenu(false); nlToggle.focus(); } });
    window.matchMedia('(min-width: 1024px)').addEventListener('change', (e) => { if (e.matches) setMenu(false); });
  }
  // Product gallery
  const gallery = document.querySelector('.product-gallery');
  if (gallery) {
    const mainImage = gallery.querySelector('.main-image');
    const thumbs = gallery.querySelectorAll('.gallery-thumb');
    
    if (mainImage && thumbs.length > 0) {
      // console.log('Gallery initialized with', thumbs.length, 'thumbnails.');
      
      thumbs.forEach(thumb => {
        thumb.addEventListener('click', function() {
          const fullSrc = this.dataset.full;
          const fullSrcset = this.dataset.srcset;
          // console.log('Thumbnail clicked:', fullSrc);
          mainImage.src = fullSrc;
          mainImage.srcset = fullSrcset;
          
          // Update active state
          thumbs.forEach(t => t.classList.remove('active'));
          this.classList.add('active');
        });
      });
    } else {
      // console.error('Main image or thumbnails not found.');
    }
  } else {
    // console.error('Gallery not found.');
  }

});

// Back to top button functionality
document.addEventListener('DOMContentLoaded', function() {
  const goTop = document.getElementById('go-top');

  window.addEventListener('scroll', function() {
    if (window.scrollY > 300) {
      goTop.classList.remove('hidden');
      goTop.classList.add('is-visible');
    } else {
      goTop.classList.remove('is-visible');
      goTop.classList.add('hidden');
    }
  });
});

// Transparent-to-solid nav on hero/contact pages
// Adds .has-dark-hero to header when first content block is a dark hero,
// and .is-scrolled after 80px scroll for semi-transparent background.
document.addEventListener('DOMContentLoaded', function () {
  const header = document.querySelector('.banner');
  if (!header) return;

  // Blocks that opt into the transparent-nav effect. These blocks have
  // full-width dark backgrounds where the nav can be transparent.
  const transparentNavBlocks = [
    'wp-block-imagewize-elayne-hero',
    'wp-block-imagewize-service-hero',
    'wp-block-imagewize-contact-section',
  ];
  const matchesAllowlist = (el) => transparentNavBlocks.some(cls => el.classList.contains(cls));

  // Find the first content block - check inside .wp-block-post-content first (for pages with page-header),
  // then fall back to direct child of #main.
  let firstBlock =
    document.querySelector('#main .wp-block-post-content > *:first-child') ||
    document.querySelector('#main > *:first-child');

  if (!firstBlock) return;

  // If the first block is a wrapper (e.g. core/group), check one level deeper.
  if (!matchesAllowlist(firstBlock)) {
    const nested = firstBlock.querySelector(':scope > *:first-child');
    if (nested && matchesAllowlist(nested)) firstBlock = nested;
  }

  if (!matchesAllowlist(firstBlock)) return;

  header.classList.add('has-dark-hero');

  const SCROLL_THRESHOLD = 80;
  const updateNav = () => {
    header.classList.toggle('is-scrolled', window.scrollY > SCROLL_THRESHOLD);
  };

  window.addEventListener('scroll', updateNav, { passive: true });
  updateNav();
});

// Smooth scroll for anchor links
document.addEventListener('DOMContentLoaded', function() {
  // Look up by ID instead of querySelector(), which throws on hashes that are
  // not valid CSS selectors (e.g. "#" or "#2-pricing").
  const findTarget = (hash) => {
    const id = hash.slice(1);
    try {
      return document.getElementById(decodeURIComponent(id));
    } catch {
      return document.getElementById(id);
    }
  };

  // True when the link points at the page we are on, ignoring the hash.
  const isSamePage = (url) =>
    url.origin === window.location.origin &&
    url.pathname === window.location.pathname &&
    url.search === window.location.search;

  // Helper function to handle smooth scrolling
  const smoothScrollTo = (targetId) => {
    // Special case for #top
    if (targetId === '#top') {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
      return;
    }

    const targetElement = findTarget(targetId);
    if (!targetElement) return;

    const headerHeight = document.querySelector('header').offsetHeight || 0;
    const elementPosition = targetElement.getBoundingClientRect().top;
    const offsetPosition = elementPosition + window.scrollY - headerHeight - 20;

    window.scrollTo({
      top: offsetPosition,
      behavior: 'smooth'
    });
  };

  // Handle all anchor links
  document.querySelectorAll('a[href*="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      let url;
      try {
        url = new URL(this.getAttribute('href'), document.baseURI);
      } catch {
        return;
      }

      // Links to another page navigate normally, hash included.
      if (!isSamePage(url)) return;

      const { hash } = url;

      // Bare "#" placeholder: stay where we are.
      if (!hash) {
        e.preventDefault();
        return;
      }

      // No such section on this page: leave the click to the browser.
      if (hash !== '#top' && !findTarget(hash)) return;

      e.preventDefault();
      smoothScrollTo(hash);
      
      // Update URL without scrolling
      history.pushState(null, null, hash);
    });
  });

  // Handle initial load with hash in URL
  if (window.location.hash) {
    setTimeout(() => {
      smoothScrollTo(window.location.hash);
    }, 100);
  }
});

// Search overlay
document.addEventListener('DOMContentLoaded', function () {
  const overlay    = document.getElementById('search-overlay');
  const input      = document.getElementById('overlay-search-input');
  const closeBtn   = document.getElementById('search-close');
  const toggleBtns = document.querySelectorAll('#search-toggle, #search-toggle-mobile');

  if (!overlay || !input || !closeBtn) return;

  function openOverlay() {
    overlay.classList.add('is-open');
    input.focus();
    document.body.style.overflow = 'hidden';
  }

  function closeOverlay() {
    overlay.classList.remove('is-open');
    document.body.style.overflow = '';
  }

  toggleBtns.forEach(btn => btn.addEventListener('click', openOverlay));
  closeBtn.addEventListener('click', closeOverlay);

  // Close on backdrop click (outside the inner panel)
  overlay.addEventListener('click', function (e) {
    if (e.target === overlay) closeOverlay();
  });

  // Close on Escape key
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && overlay.classList.contains('is-open')) {
      closeOverlay();
    }
  });
});

/**
 * @see {@link https://webpack.js.org/api/hot-module-replacement/}
 */
if (import.meta.webpackHot) import.meta.webpackHot.accept(console.error);
