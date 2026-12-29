# Changelog

All notable changes to the Nynaeve theme will be documented in this file.

## [Unreleased]

## [4.21.0] - 2026-12-29

### Added

- Mobile menu (`resources/views/components/mobile-menu.blade.php`, `app.css` 3.5) for screens below 1024px: service groups at the first level, one open at a time, with the same icons and descriptions as the desktop mega menu, the other links below them, and a "Get a Free Quote" button (#230). Built on `<details>`, no JavaScript.

### Fixed

- Dutch mobile menu (`nl-mobile-menu.blade.php`): the panel was taller than the screen and did not scroll, so the button was out of reach. The links now scroll and the button stays in view.
- Back-to-top and the Warder cookie button no longer cover the menu button while a mobile menu is open.

### Technical

- Removed the checkbox accordion and the second copy of the mega menu links from `navigation.blade.php`, `menu-item.blade.php` and `mega-menu.blade.php`. These render the desktop menu only; it looks the same as before.

## [4.20.1] - 2026-12-29

### Fixed

- Preload Montserrat 800 on pages whose H1 block is set in it. The heading re-wrapped when the font loaded late (mobile CLS 0.053 on `/local-ai-coding-setup/`). Throttled local test: CLS 0.035 before, 0 after; LCP unchanged.

## [4.20.0] - 2026-12-29

### Added

- Mega menu icons `icon-agent`, `icon-ollama` and `icon-draft`, as SVG files in `resources/images/icons/`, inlined by `resources/views/components/mega-icon.blade.php`. The Ollama mark comes from Simple Icons (CC0).
- Mega menu supports a fifth group in column 4. The quote card then becomes a strip below the columns; with four groups nothing changes (`mega-menu.blade.php`, `app.css`).

## [4.19.4] - 2026-12-28

### Fixed

- Stop loading `wp-block-library` asynchronously (`app/filters.php`). Core layouts such as columns depend on it, so the homepage hero painted stacked and then rearranged (layout shift).

## [4.19.3] - 2026-12-28

### Changed

- `carousel` (block 1.1.0) and `testimonial-grid` (block 0.2.0) use native CSS scroll-snap with a vanilla `view.js` instead of Slick and jQuery. Saved block markup is unchanged.
- 12 more block stylesheets load asynchronously (`app/filters.php`).

### Fixed

- Preload Montserrat 800/700 and JetBrains Mono 600 on `page-webshop` templates to stop the hero heading re-wrapping on font swap.

## [4.19.2] - 2026-12-28

### Fixed

- Default style for `core/table` blocks in single post content (`resources/css/app.css`, new section 5.1, scoped to `.e-content` so pages and landing-page stylesheets keep their own table styles): no vertical grid lines, thin `border-light` row dividers, tinted `tertiary` header row with semibold `main` labels, larger left-aligned cell padding, rounded outer corners, and sideways scrolling below the 34rem table minimum instead of squeezed columns. Verified at 390px/768px/1440px with no page overflow; header contrast 15.8:1. Fixes #226.

## [4.19.1] - 2026-12-27

### Technical

- Re-release of 4.19.0 with no code changes: its tag was first pushed to the wrong commit and Packagist will not accept a moved version. Files: `style.css`, `readme.txt`, `CHANGELOG.md`.

## [4.19.0] - 2026-12-27

### Added

- "Services Home" page template (`resources/views/template-services-home.blade.php`): loads `webshop.css` and keeps the main header. Adds the `page-services-home` body class (`app/filters.php`, `resources/views/layouts/app.blade.php`).
- Site-color overrides for that template and borderless carousel slides (`resources/css/webshop.css`).

## [4.18.3] - 2026-12-27

### Technical

- Removed `!important` declarations from three blocks (part of #221): `related-links` (block 1.0.1, one kept to beat the hover shadow in `resources/css/buttons.css`), `icon-grid` (1.0.2) and `service-hero` (1.2.5). Files: `style.css`, `editor.css` and `block.json` under `resources/js/blocks/`.
- Selectors are made more specific where needed to keep the same computed styles.

## [4.18.2] - 2026-12-27

### Technical

- Removed 189 `!important` declarations from three blocks (part of #221): `service-blocks` (74, block 1.0.2), `expect-list` (68, block 1.0.1) and `testimonial-grid` (47, block 0.1.1). Files: `style.css`, `editor.css` and `block.json` under `resources/js/blocks/`.
- Selectors are scoped under the block class where needed to keep the same computed styles.

## [4.18.1] - 2026-12-26

### Security

- `app/setup.php`: the Theme Options page now requires `manage_options` instead of `edit_posts`. Contributors, Authors and Editors could open it and change the WooCommerce mode.

### Fixed

- `resources/js/app.js`: links to an anchor on another page (e.g. `https://imagewize.com/contact/#form`) navigate again. The smooth-scroll handler treated every same-origin URL, and on the homepage every root-relative URL, as the current page and cancelled the click. It now compares origin, path and query string, leaves the click alone when the section does not exist, and no longer throws on a bare `#`.
- `app/setup.php`: quote and catalog mode now block purchasing through `woocommerce_is_purchasable`. Only the buttons were hidden, so `?add-to-cart=ID` and the Store API could still fill the cart. The old `/wc/store/v1/checkout` override is removed: WooCommerce's own handler was registered first, and the override would have written customer details to the error log.

### Technical

- `app/setup.php`: removed the `woocommerce/product-collection` `queryId` filter. It generated an ID and logged "auto-fixed" but never applied it.
- `resources/views/components/menu-item.blade.php`: removed the `data-home-anchor` attribute, no longer used by `app.js`.

## [4.18.0] - 2026-12-25

### Security

- `package.json`, `package-lock.json`: Vite updated to 8.4.6 (minimum now `^8.3.7`). Versions 8.3.0 up to 8.3.7 allow remote code execution when the dev server is exposed to the network (Dependabot alert 57). Development only; built assets are not affected.

### Fixed

- `vite.config.js`: `base` is now relative (`./`) instead of `/app/themes/nynaeve/public/build/`. The hardcoded Bedrock path made every font in the built CSS fail to load on a regular WordPress install (`/wp-content/themes`).
- `resources/js/blocks/content-image-text-card/editor.jsx`: the default image no longer hardcodes `/app/themes/nynaeve`. It uses `window.imagewizeThemeUri`, which `app/setup.php` now passes to the block editor.
- `style.css`: typo in the Author URI (`magewize.com`).
- `readme.txt`: added the missing 4.17.4 entry; `Stable tag` was still 4.17.3.

### BREAKING

- PHP 8.4+ is now required (`composer.json`, `style.css`, `readme.txt`, `README.md`). The locked Symfony 8.2 packages need PHP >=8.4.1, so `composer install` already failed on PHP 8.3.

### Technical

- `README.md`, `composer.json`, `CLAUDE.md`, `AGENTS.md`: block count corrected to 31.

## [4.17.4] - 2026-12-24

### Fixed

- `app/filters.php`: the author photo is now served from the media library instead of Gravatar (blog index, admin bar, comments). Gravatar is blocked in Thailand, which left a broken image. Mapping is filterable via `nynaeve/local_avatars`; users without a mapped or uploaded photo keep their Gravatar.

## [4.17.3] - 2026-12-24

### Fixed

- `functions.php`: `vendor/autoload.php` inside the theme is now required only when `Roots\Acorn\Application` is not already loaded. Installed as a Composer package, the site's root autoloader supplies Acorn and the theme's `App\` namespace, so no second set of `Illuminate\*` / `Symfony\*` classes is registered (the cause of the 4.17.1 and 4.17.2 failures) and `composer update imagewize/nynaeve` no longer leaves a white screen until the theme's `composer install` is re-run. Standalone checkouts still use the theme's own vendor.

## [4.17.2] - 2026-12-24

### Fixed

- `composer.lock`: aligned with `~/code/imagewize.com/site/composer.lock` — `illuminate/*` 13.39.0 to 13.49.0, `roots/acorn` 6.3.0 to 6.4.0, `symfony/*` to 8.2.2, `guzzlehttp/guzzle` to 8.8.1, `monolog/monolog` to 3.14.0, `nesbot/carbon` to 3.16.1, and the other shared packages. The site lock had moved to illuminate 13.49 while this lock still held 13.39, so the theme's own vendor (installed from this lock by `trellis/deploy-hooks/build-after.yml` on the server and by the local rebuild) autoloaded `Illuminate\Support\EncodedHtmlString` without `encode()` while the site's illuminate/support 13.49 `e()` helper called it — every front-end page 500'd with "Call to undefined method Illuminate\Support\EncodedHtmlString::encode()" while the REST API stayed 200. Verified in the Trellis VM: homepage 500 with the stale lock, 200 after aligning.

### Changed

- `CLAUDE.md`, `AGENTS.md`: documented the invariant — after any site-side `composer update` of shared packages, run `composer update` here and release before `composer update imagewize/nynaeve` in the site, with a parity check command.

## [4.17.1] - 2026-12-18

### Fixed

- `composer.lock`: `symfony/*` updated with `composer update "symfony/*" --with-all-dependencies` (console 8.1.10 to 8.2.2, plus event-dispatcher, http-foundation, http-kernel, routing, string, translation, var-dumper, polyfills). The production deploy of 4.17.0 failed at `wp acorn optimize` with "Call to undefined method Symfony\Component\Console\Input\InputDefinition::setIgnoreExtraArguments()": the theme's own vendor loaded `InputDefinition` from its 8.1.10 copy while `HelpCommand` came from the site's 8.2.0 copy, which only shows when Acorn builds its caches from scratch (a fresh release has none). Tested on the inactive release on production: `wp acorn optimize` completes with the new lock.

### Added

- `resources/css/christmas.css`: `.xm-form` white card for a Contact Form 7 shortcode in the closing band (inputs, focus ring, red submit button, validation messages).

### Changed

- `resources/views/layouts/app.blade.php`: the Dutch header button of the Christmas NL template jumps to `#contact` (the form) instead of the checkup card.

## [4.17.0] - 2026-12-18

### Added

- `resources/views/template-christmas.blade.php` ("Christmas Home") and `template-christmas-nl.blade.php` ("Christmas Home NL", Dutch header): seasonal home templates for Dec 18 to Jan 2. Both render the page's block content, so switching back is assigning the previous template and re-importing the previous content.
- `resources/css/christmas.css`, built as its own Vite entry and loaded only on these templates (`layouts/app.blade.php`). Scoped by an `.xm-*` class contract described in the file header: full-width `.xm-hero` / `.xm-section` / `.xm-close` bands, the checkup card as a full moon (`.xm-moon`), ruled rows, three-column offers under a candy-cane stripe, a calendar strip. The closing band is red with a gold button; its light string uses gold, green and white bulbs and a dark-red off state.
- `resources/views/partials/christmas-decor.blade.php`: snow layers, light string, sleigh with two reindeer (CSS animated, parked under `prefers-reduced-motion`) and snow drift. Injected into groups with the class `xm-hero` / `xm-close` by a `render_block_core/group` filter in `app/filters.php`, so it is not saved in page content. New helpers `is_christmas_template()` / `is_christmas_nl_template()` and the `page-christmas` body class.
- `resources/fonts/fraunces-v40-latin-600-700.woff2`: self-hosted Fraunces for the seasonal headlines.

### Changed

- `resources/css/buttons.css`: `:not(.page-christmas)` added to the four global button rules (same pattern as blueprint, checkup and webshop) so the seasonal red and gold buttons are not overridden.
- `resources/views/sections/header-nl.blade.php`: optional `$navLinks` / `$navCta` variables for nav links and CTA; defaults unchanged for the existing Dutch pages. The Christmas NL template passes its own anchors (`#check`, `#fout`, `#prijs`, `#beschikbaar`).
- `resources/views/layouts/app.blade.php`: loads `christmas.css`, `webshop.css` and the Dutch header for the NL template.

### Documentation

- `AGENTS.md`, `CLAUDE.md`: Sentinel login notes. "Login rejected: unexpected URL after submit" with a correct password is the WP 2FA enforcement screen that arrives with a production database pull; deactivate `wp-2fa` locally.

## [4.16.1] - 2026-12-16

### Fixed

- `app/setup.php`: SVG uploads are now allowed only for users with the `unfiltered_html` capability (Administrators and Editors on a single site, Super Admins on multisite). Previously the `upload_mimes` filter added `svg` for every role with `upload_files`, so an Author could upload an SVG containing script that runs in the site origin when an administrator opens the file URL. The filter now honours the `$user` argument core passes to `get_allowed_mime_types()`. Found while fixing the same issue in moiraine-blocks, reported by kta1kri (https://github.com/kta1kri).

## [4.16.0] - 2026-12-13

### Added

- `app/filters.php`: per-page `_nl_nav_links` (`#anchor|Label` per line) and `_nl_nav_cta` (`#anchor|Label[|Short]`) post meta, edited in a new "Dutch header nav" meta box on pages. `webshop_nav()` reads them first and falls back per half (links, CTA) to the slug map, then the default set; the `nynaeve/webshop_nav` filter still runs last. Parsers `parse_nl_nav_links()` / `parse_nl_nav_cta()` accept in-page `#anchors` only.
- `app/setup.php`: `nl_navigation` menu location ("NL Header Navigation"); `app/NlHeaderMenuWalker.php` renders it as desktop links.

### Changed

- `header-webshop.blade.php`: shows the `nl_navigation` menu instead of the hardcoded "← Alle diensten" link once a menu is assigned; the link stays as fallback.

### Technical

- The per-slug `webshop_nav()` entries and `nl_network_pages()` stay for now so existing pages keep working. They can be removed once each page's meta and the menus are set on production.

## [4.15.4] - 2026-12-13

### Changed

- Re-release of 4.15.3. Packagist cached a `v4.15.3` entry that pointed at the 4.15.2 commit, so composer installed the old code under the new version number. No code changes.

## [4.15.3] - 2026-12-13

### Added

- `webshop.css`: `.ws-table--plain` modifier that switches off the highlighted last row of `.ws-table` (for tables whose last row is not a recommendation).
- `app/filters.php`: `webshop_nav()` entry for `nl-wordpress-website-overnemen` (anchors `#signalen`, `#wie-heeft-wat`, `#werkwijze`, `#tarieven`, `#faq`, CTA "Vertel over je site", short label "Aanvragen") and an `nl_network_pages()` entry ("Website overnemen") for the restyled page.

## [4.15.2] - 2026-12-13

### Added

- `app/filters.php`: `webshop_nav()` entry for `nl-website-laten-maken-vaste-prijs` (anchors `#signalen`, `#tarieven`, `#waarom`, `#werkwijze`, `#faq`, CTA "Vraag een offerte aan", short label "Offerte") and an `nl_network_pages()` entry ("Website laten maken") for the restyled page.

## [4.15.1] - 2026-12-13

### Added

- `app/filters.php`: `webshop_nav()` entry for `nl-wordpress-snelheid-optimalisatie` (anchors `#signalen`, `#aanpak`, `#werkwijze`, `#tarieven`, `#faq`, CTA "Vraag een audit aan") and an `nl_network_pages()` entry ("WordPress sneller maken") for the restyled page.

### Changed

- `@imwz/wp-pattern-sentinel` 1.2.2 to 1.2.3. Sentinel no longer reports `core/html` blocks (JSON-LD, inline SVG) as "migrated by a deprecation" on WordPress 7.1, so the trailing-JSON-LD workaround in page drafts is no longer needed. `npm audit` is clean.

## [4.15.0] - 2026-12-13

### Added

- Mobile menu for the Dutch landing pages (`header-webshop` and `header-nl`). Below `lg` a hamburger next to the CTA opens a dropdown: menu items, an open "Diensten" submenu, the page anchors from `webshop_nav()`, NL/EN and a full-width contact button. Escape, a link tap or widening the window closes it. Desktop keeps the inline nav.
- Menu location `nl_mobile_navigation` ("NL Mobile Navigation"), rendered by `App\NlMobileMenuWalker`: a top-level item with children becomes the accordion, and a child's Description shows as its second line. Without an assigned menu, `nl_network_pages()` (filter `nynaeve/nl_network_pages`) supplies the fallback list.
- Partial `sections/partials/nl-mobile-menu.blade.php` and the toggle in `resources/js/app.js`.
- On phones the language pill, CTA and hamburger sit together at the right (`ml-auto` on the nav); the in-page "Diensten" anchor is skipped in the dropdown because the submenu covers it.

## [4.14.9] - 2026-12-13

### Added

- `app/filters.php`: `webshop_nav()` entries for `nl-wordpress-website-gehackt` and `nl-wordpress-website-terugzetten`. Anchors `#signalen`, `#werkwijze`, `#waarom` (`#waarom` is labelled "Bewijs" on the restore page), `#tarieven`, `#faq`; CTA "Vraag hulp aan" to `#aanvragen`, short label "Hulp" below 640px. Without an entry these pages would get the default webshop anchors, which do not exist on them.

## [4.14.8] - 2026-12-13

### Fixed

- `resources/js/blocks/service-hero/style.css`: below 640px the hero title is `min(2rem, 7vw)` with `overflow-wrap: anywhere`. "WordPress Snelheidsoptimalisatie" ran about 10% past the column at 390px on `/nl-wordpress-snelheid-optimalisatie/`.
- `header-webshop.blade.php`: the CTA no longer wraps (`whitespace-nowrap`, gap `gap-3` below `sm`), and `webshop_nav()` accepts a short third label, "Offerte" for "Vraag een offerte aan" below 640px. At 320px both that button and "Boek hulp" wrapped onto two lines.

## [4.14.7] - 2026-12-13

### Fixed

- `resources/views/sections/header-nl.blade.php`: the Dutch header button showed "Neem contact op" on two lines on phones. It now reads "Contact" below 640px and "Neem contact op" from `sm` up, with `whitespace-nowrap`; the `aria-label` keeps the full text.

## [4.14.6] - 2026-12-12

Found by a parity measurement of the live developer-hire page against its mockup (heading weight and line height were not compared before).

### Fixed

- `resources/css/webshop.css`: `h3` in `.ws-svc`, `.ws-steps`, `.ws-limit` and `.ws-plan` cards (job cards are `.ws-svc`) is weight 700 with line height 1.65 and `padding-top: 0`, as in the mockups. The theme's `core/heading` defaults (600 weight, 1.2 line height, 1rem top padding) were applied instead. `.ws-about h2` loses the same top padding. Also changes the speed page cards the same way.

## [4.14.5] - 2026-12-12

Found by comparing the live `/nl-wordpress-developer-inhuren/` page with its mockup section by section.

### Added

- `resources/css/webshop.css`: `.ws-dark--wide` modifier. The band's eyebrow and heading ignore the right padding that keeps them narrow on the other offer pages, so a long heading stays on one line. Three band icons, `ws-limit--clock`, `ws-limit--user` and `ws-limit--code`, next to the existing `--price`, `--night` and `--nosub`.

### Fixed

- `.ws-plan h3` is 1.17rem as in the mockups; it inherited the 24px theme heading size. Also applies to the speed page price cards.
- `.ws-table table` has `min-width: 34rem`, so the comparison table scrolls sideways on phones instead of breaking words mid-word.

## [4.14.4] - 2026-12-12

### Added

- `app/filters.php`: `webshop_nav()` set for `nl-wordpress-developer-inhuren` (`#aanpak` Hulp, `#klussen` Klussen, `#werkwijze` Werkwijze, `#tarieven` Tarief, `#faq` FAQ; call-to-action `#aanvragen` "Boek hulp"). Without it the page would get the €65 fix links.
- `resources/css/webshop.css`: `.ws-table` (a core table block as a navy-headed comparison table, last row highlighted) and `.ws-job` (job card on a `.ws-svc` column: light-on-navy pill, check list, stretched link). Class contract in the file header updated.
- `.ws-hero h1.ws-h1-wrap em`: a long highlighted phrase in the hero heading wraps (and repeats the underline per line) instead of being clipped by the `nowrap` the other offer pages rely on. Opt in with the heading class `ws-h1-wrap`.

## [4.14.3] - 2026-12-12

### Fixed

- `resources/css/webshop.css`: `.ws-faq + .ws-form-row` gets `margin-top: 5.5rem`. The eyebrow is the first child of its column, whose margin is zeroed, so the contact row sat 24px under the FAQ on `/nl/` and the speed page.

### Added

- `ws-night--wide` modifier in `resources/css/webshop.css`: time column 4.6rem, no wrapping, timeline line moved to match. Used for "Dag 2–4" on the speed page; `ws-night` itself is unchanged.

## [4.14.2] - 2026-12-12

### Added

- **`webshop_nav()`** in `app/filters.php`: anchor links and call-to-action of the Webshop Offer header per page slug, with the `nynaeve/webshop_nav` filter. `/nl-woocommerce-snelheidsoptimalisatie/` gets `#aanpak`, `#werkwijze`, `#prijs`, `#faq` and `#aanvragen`; every other page keeps the €65 fix set. `resources/views/sections/header-webshop.blade.php` reads it.
- **Price plans in `resources/css/webshop.css`**: `ws-plans` / `ws-plan` / `ws-plan--pop` (two cards, the popular one outlined with a pill) and `ws-amount` inside a plan.

## [4.14.1] - 2026-12-12

### Fixed

- `resources/views/sections/header-webshop.blade.php`: the logo linked to the English home. It now links to `/nl/`, a "← Alle diensten" link back to the hub was added, and an `EN` switch shows when `language_switch()` finds an English counterpart (none for pages without an hreflang group).

## [4.14.0] - 2026-12-12

### Added

- **Dutch Home page template** (`resources/views/template-dutch-home.blade.php`) for the `/nl/` Dutch hub. `is_dutch_home_template()` in `app/filters.php` adds the `page-webshop` body class and loads `webshop.css` (also wired in `resources/views/layouts/app.blade.php`), so the hub shares the cream/navy/orange system of the Webshop Offer page.
- **`resources/views/sections/header-nl.blade.php`**: Dutch in-page anchor header (Diensten, Werkwijze, Prijs, FAQ), an `EN` link to the English home and a "Neem contact op" button.
- **`language_switch()`** in `app/filters.php` and an `NL`/`EN` link in `resources/views/components/navigation.blade.php` (desktop and mobile). The English front page links to `/nl/`; other pages use the `seo-hreflang` mu-plugin groups (`imagewize_hreflang_alternates()`), and a page without a counterpart shows no switch.
- **Hub styles in `resources/css/webshop.css`**: `ws-night` (hero timeline card), `ws-svcs` / `ws-svc` (linked service cards with a stretched first link), and `ws-limit--price|night|nosub` band icons.

### Changed

- Mastodon and GitHub icons moved from the header to the footer (`resources/views/sections/footer.blade.php`).

### Fixed

- `webshop.css`: `br` tags Contact Form 7 inserts no longer open a gap above the submit button, the submit button gets a small top margin, and `.ws-form-row` keeps 6rem of space above the footer.

### Technical

- The language switch needs the `seo-hreflang.php` mu-plugin (`imagewize_hreflang_locale()` and `imagewize_hreflang_alternates()`); without it the switch falls back to the front-page `NL` link only.
- No new Vite input: the hub styles live in the existing `webshop.css`.

## [4.13.0] - 2026-12-11

### Added

- **Webshop Offer page template** (`resources/views/template-webshop-offer.blade.php`) for the Dutch WooCommerce optimalisatie landing page. Same pattern as Blueprint and Checkup: `is_webshop_offer_template()` and body class `page-webshop` in `app/filters.php`, CSS loaded only for that template in `resources/views/layouts/app.blade.php`.
- **`resources/css/webshop.css`** (new Vite input in `vite.config.js`): cream/navy/orange tokens (`--ws-*`) scoped to `body.page-webshop`, plus styling hooks for core blocks (`ws-hero`, `ws-steps`, `ws-fixes`, `ws-dark` full-width band with `ws-limit` cards, `ws-opt` order-value rows, `ws-price`, `ws-about`, `ws-note`, `ws-form`, `ws-faq`). Class contract in the file header. Body text uses the theme fonts; only JetBrains Mono 600 is declared for the badges.
- **`resources/views/sections/header-webshop.blade.php`**: Dutch in-page anchor header (Werkwijze, Fixes, Orderwaarde, Prijs, FAQ plus a CTA button). The layout picks the header per template; the footer is unchanged.

### Fixed

- **`resources/css/buttons.css`**: the CTA colour rules now also exclude `.page-webshop`, otherwise the unified blue button overrode the page's orange buttons.

### Technical

- `CLAUDE.md`: landing templates (Blueprint, Checkup, Webshop Offer) documented in one paragraph.
- Contrast checked: white on the CTA orange 4.7:1, orange text on cream 5.3:1; the bright `#f26a1b` is used for shapes only. No horizontal overflow at 390, 768, 1024 and 1440 px.
## [4.12.4] - 2026-12-09

### Fixed

- **Security**: `terser` bumped from 5.51.2 to 5.51.4 (transitive dependency of `vite` and `@roots/vite-plugin`) to resolve Dependabot alert #54, where input sourcemap `sourcesContent` leaked source code. Fixed in 5.51.3.

### Technical

- `package-lock.json` updated; `package.json` unchanged. Production build verified.

## [4.12.3] - 2026-12-09

### Fixed

- **Release**: re-release of 4.12.2. The `v4.12.2` tag was first pushed on the pre-merge commit and Packagist cached that commit, so `composer update` installed 4.12.1 code under the 4.12.2 label. The checkup spacing fix (adjacent same-tone `.cu-section` bands, `resources/css/checkup.css`) ships here, unchanged.

### Technical

- **Documentation**: `CLAUDE.md` and `AGENTS.md` now spell out the tag-after-merge order and the never-retag rule.

## [4.12.2] - 2026-12-09

### Fixed

- **Checkup template**: two `.cu-section` bands of the same tone back to back (plain+plain, deep+deep) stacked their 152px paddings into a gap of about 300px with no visible edge. The second band now drops its top padding (`resources/css/checkup.css`).

## [4.12.1] - 2026-12-07

### Fixed

- **Checkup template**: cards stretched to 100% of their column, so a column holding two stacked cards (the "What this audit tests" feature grid) pushed the second card out of the grid and the note bar below it landed on top of it. The 100% height now applies only to a card that is alone in its column.

## [4.12.0] - 2026-12-07

### Added

- **Checkup page template** (`template-checkup.blade.php`, body class `page-checkup`) and **`resources/css/checkup.css`**, a separate Vite entry loaded only on that template. Same approach as Blueprint: own navy tokens (not in `theme.json`), core blocks plus class hooks, standard header and footer. Layout follows the page mockup: 1160px wrap, mono "Fig. N" eyebrows with a leading rule, left-aligned headings, a two-up "why it matters" with an overlap diagram, a numbered 3-up feature grid, a gradient CTA panel, pill-style FAQ and a dashed custom-quote strip. Dark rules apply inside `.cu-section` only, so content not yet converted keeps its light styling. The class contract is in the file header. One `!important` (the `pricing-tiers` wrapper's `has-base-background-color`). Also hosts Min's example report (`.iw-sample-report`): headings and links inside it keep the report's own colours.

### Changed

- **`buttons.css`**: the fill-button colour rules now skip `.page-checkup` as well as `.page-blueprint`; radius and padding stay unified.

## [4.11.2] - 2026-12-03

### Security

- **`composer.lock`**: `composer update symfony/http-kernel symfony/routing --with-dependencies`. `symfony/routing` 8.1.10 → 8.1.12 (host placeholders could match the start of the path, bypassing path-based access control; alert 52, medium) and `symfony/http-kernel` 8.1.10 → 8.1.13 (inline fragments let untrusted forwarded headers set host, scheme and port; alert 53, low). Dependent Symfony packages (`http-foundation`, `error-handler`, `event-dispatcher`, `var-dumper`, polyfills) moved with them.

## [4.11.1] - 2026-12-03

### Documentation

- **`README.md`**: one line above the License section linking the Imagewize AI agent setup page for agencies.

## [4.11.0] - 2026-12-03

### Added

- **`cta` and `cta-dark` palette colours** in `theme.json` (Action `#2563eb`, Action Dark `#1d4ed8`). The service-hero button colours become theme tokens, so they are selectable in the editor and available as `--wp--preset--color--cta` / `--cta-dark`.

### Changed

- **One button standard, taken from the service hero.** `styles.elements.button` in `theme.json` is now radius `10px`, padding `0.8125rem 1.625rem`, Montserrat 600 at `0.9375rem`, white text on `cta`. It replaces the 4.10.0 values (6px, `0.875rem 1.5rem`, weight 700, size 1rem).
- **Existing content follows without re-saving.** A production audit on Dec 3, 2026 found 379 of 472 buttons with inline styles (150 on 37 of 42 pages, 229 in posts), using four radii (5px, 6px, 8px/`0.5rem`, 10px). Those inline styles and the `has-primary-background-color` preset class outrank the `theme.json` defaults, so the new `resources/css/buttons.css` adds `!important` rules scoped to `body:not(.page-blueprint)` that force the radius and padding and turn primary-filled buttons `cta` blue with a `cta-dark` hover. Buttons with a custom `has-background` colour (for example the white Upwork button on the home page), `is-style-minimal` and `has-x-small-font-size` are left alone. The `!important` rules are a stopgap: drop them once page content is re-saved without inline radius and padding.
- **`imagewize/cta-block-blue`**: the filled button is now white with `main` text and a `primary-accent` hover, and the outline button is a 2px white outline that fills white on hover. Before, a dark button and a black outline sat on the blue bar. The selectors are prefixed `body … .wp-block-buttons … .wp-element-button` so they outrank the global rule for primary-filled buttons.

### Fixed

- The block editor showed the old look on existing content (8px and 5px corners, brand-blue fills, a blue primary in the CTA bar), because `editor.css` does not include `app.css`. The button rules now live in `resources/css/buttons.css`, imported by both `app.css` and `editor.css`, so the editor matches the frontend.
- `resources/js/blocks/service-hero/style.css` used hardcoded `#2563eb` and `#1d4ed8`; it now reads the `cta` / `cta-dark` tokens with the same values as fallback. `block.json` version `1.2.3` to `1.2.4` so the one-year cached stylesheet refreshes.

### Technical

- `resources/css/blueprint.css` pins `border-radius: 6px` on its buttons so the Blueprint page keeps the shape it had under 4.10.0. Its cyan fill and outline colours are unchanged.
- Checked on `imagewize.test` after a production DB and uploads pull: computed styles on `/`, `/services/managed-wordpress-hosting/`, `/services/woocommerce/` (12 buttons, all 10px and 13px 26px), `/themes/` and the AI agent landing page, plus screenshots of the hosting and WooCommerce hero, pricing cards and CTA bars, and the `/themes/` outlines. Block editor on `/services/managed-wordpress-hosting/` and `/services/woocommerce/` (18 buttons, all 10px and 13px 26px, white primary in the CTA bar). Mobile (390px) on the home page, hosting, WooCommerce, `/themes/` and the AI agent page: no horizontal overflow, no tall wrapped buttons, one radius and padding per page. Not checked: the editor on posts, and tablet widths. No `update-compare` run. Known: the Blueprint page's outline buttons are 39px tall on mobile (padding from the outline style), under the usual 44px tap target; unchanged from before.
- Audit: `results/audits/button-audit-2026-12-03.md` in the seo-strategy repo.

## [4.10.0] - 2026-12-01

### Added

- **Button element styles in `theme.json`** (`styles.elements.button`): border radius `6px`, padding `0.875rem 1.5rem`, Montserrat (`font-family--montserrat`) 1rem, weight 700. No line height: setting it globally shortened buttons whose patterns set their own padding. Until now Nynaeve defined no button shape, so core buttons fell back to WordPress's fully rounded pill. Matches the Blueprint mockup. Fixes #181.

### Changed

- Every core Button on the site changes from a pill to 6px corners (colours and the outline variant are unchanged). `resources/css/blueprint.css` no longer carries its own button shape; it keeps the colour overrides, line-height 1 for the 44px mockup button and the full-width package buttons.

### Technical

- `update-compare` on `imagewize.test`, 4.9.0 vs this branch, 11 pages at desktop and mobile (22 shots): contact 0%, about desktop 0.01%, home desktop 0.38%, services desktop 0.42%, cases desktop 0.03%. Mobile moves where plain core buttons changed font: `cases` hero buttons wrap to three rows (page 70px taller), `about`, `home`, `services` shift by 8 to 90px. Buttons with their own pattern radius, colour and padding are unchanged. A first run with `lineHeight: 1` in `theme.json` shortened every pattern button, so line height stays inherited and is set only on the Blueprint template.

### Fixed

- Blueprint links (`resources/css/blueprint.css`): `body.page-blueprint main a` (specificity 0,1,2) lost to the theme's `:is(.e-content, .entry-content, ...) a:not(.wp-element-button)` (0,2,1), so body links, the form's privacy link and card links stayed `--color-primary` (#017cb6) on the navy. The rule is now `main a:not(.wp-element-button)` with a hover colour.


## [4.9.0] - 2026-12-01

### Added

- **Blueprint page template** (`resources/views/template-blueprint.blade.php`, `Template Name: Blueprint`). `app/filters.php` gains `is_blueprint_template()` and a `body_class` filter that adds `page-blueprint`. `resources/views/layouts/app.blade.php` includes `sections/header-blueprint.blade.php` and `sections/footer-blueprint.blade.php` only for that template and loads `blueprint.css` only there; every other page keeps the standard header and footer.
- **Blueprint header and footer** (`resources/views/sections/header-blueprint.blade.php`, `footer-blueprint.blade.php`): slim header with logo, three anchor links and one CTA; slim footer with logo, four links, copyright and the back-to-top button. Tailwind utilities only.
- **`resources/css/blueprint.css`**: a separate Vite entry (`vite.config.js`), nested under `body.page-blueprint`. Own tokens for the navy palette (not in `theme.json`), theme tokens (`base`, `main`, font sizes) elsewhere, no `!important`, no side padding (core supplies it). Styling hooks for core blocks: `bp-eyebrow`, `bp-lead`, `bp-card`, `bp-ref`, `bp-pkg`, `bp-num`, `bp-teacher`, `bp-faq` (core Details), `bp-form` (Contact Form 7). Text pairs checked for WCAG AA against `#0a2540`.
- **`imagewize/blueprint-diagram` block** (`resources/js/blocks/blueprint-diagram/`): dynamic block (`render.php`, `save` returns null). Server-rendered SVG with four inputs, a core, four outputs, STEP tags and a training band; under 760px a list replaces the SVG. All copy is block attributes with editor sidebar fields and a server-side preview.
- **Blueprint Diagram motion** (`resources/js/blocks/blueprint-diagram/view.js`, `style.css`): dashed traces flow and the ring turns (CSS); amber and green packets travel the traces, the blocks glow in turn and the core pulses (vanilla JS on `getPointAtLength`, no GSAP). Runs only while the diagram is on screen; skipped under `prefers-reduced-motion`; the SVG is complete without it. `render.php` adds the packet circles, `.hl` outlines and the core pulse rect.
- **JetBrains Mono 400 and 600** (`resources/fonts/jetbrains-mono-latin-*.woff2`, SIL OFL, Latin subset from `@fontsource/jetbrains-mono` 5.3.0).

### Technical

- Verified on `imagewize.test` (Dec 1): page renders with the Blueprint class, diagram, form and FAQPage JSON-LD; no horizontal overflow at 390, 768 and 1280px; diagram/list swap at 760px.
- Diagram motion checked in Chromium: packets follow the traces, no console errors.
- Page draft passes Sentinel (without the trailing JSON-LD `wp:html` block, the known false positive). The `pricing-tiers` wrapper must carry `has-base-background-color has-background` to validate; `blueprint.css` neutralises that white with one scoped `!important` (core applies the preset with `!important`).
- Block editor: 159 blocks on the page, 0 invalid, 0 missing, no console errors.
- `update-compare` (production-equivalent theme 4.8.4 vs this branch, local, 9 pages at desktop and mobile): 0 of 18 shots over 0.5%. Blade's compiled-view cache must be cleared (`wp acorn view:clear`) after swapping theme files, or the compare reads stale layouts.
- Matched the mockup: hero top padding, Montserrat 800 headings, 6px square-ish buttons (`blueprint.css`).

## [4.8.4] - 2026-11-30

### Fixed

- Newsletter signup endpoint (`app/newsletter.php`): the per-email (`nl_em_*`) and per-IP (`nl_ip_*`) rate-limit transients were written before the config check and the Brevo call, so a Brevo timeout, a 5xx or missing settings (503) still counted as an attempt and the retry hit the per-email transient and got `429 Too many attempts` for an hour. `nl_em_*` is now set only on a 2xx or the treated-as-success "already exists" 400; `nl_ip_*` is incremented only after the config check, so the 503 path is not counted. Brevo failure paths remain logged to `error.log` and leave the email free to retry. Fixes #177.

## [4.8.3] - 2026-11-26

### Fixed

- Feature Cards (`resources/js/blocks/feature-cards/editor.jsx`): the six icon images in the `InnerBlocks` template passed numeric `width`/`height` (`28`). Core stores `"width":28` but saves `width:28px`, so on WordPress 7.2 each new Feature Cards block reloaded with six invalid `core/image` blocks. The template now uses `'28px'` strings. Same bug as Aludra 2.44.0.

### Technical

- `Tested up to: 7.2` in `style.css` and `readme.txt` (was 6.9). Tested on `imagewize.test` with 7.2-RC3 and PHP 8.5: all 33 `imagewize/*` blocks insert, render their Inspector and stay valid after save and reload (660 blocks); Sentinel 1/1; front end of home, services, contact, two posts, an NL page and `/woocommerce-checkup/` 200 with no PHP notices; mega menu opens; a JPG uploaded through the 7.2 editor (client-side media flow) still keeps the JPG original for `og:image` with WebP full size and sub-sizes.
- Known 7.2 deprecation, not yet migrated: the `InnerBlocks` `template` prop (`service-blocks`, `service-hero`, `feature-cards`, `multi-column-content`, `faq`, `elayne-hero`) still works but warns.

## [4.8.2] - 2026-11-25

### Fixed

- Newsletter signup endpoint: a Brevo 400 such as "An active DOI template does not exist" matched the "exist" check meant for existing contacts and returned success, so the form showed "Almost done" and logged nothing. Only "already" counts as success now; other errors are logged and shown.

## [4.8.1] - 2026-11-25

### Fixed

- Newsletter Signup: the button hover used `primary-accent` (near-white) under a white label, so the text vanished. Hover now matches the core buttons (brightness 0.9, 1px lift, shadow) and is skipped while disabled. Block version `1.0.0` -> `1.0.1` to bust the asset cache.

## [4.8.0] - 2026-11-25

### Added

- Newsletter Signup block (`imagewize/newsletter-signup`, category `nynaeve/cta`): editable heading and intro, name and email fields, and a required, unchecked consent checkbox with a privacy link. A honeypot, a minimum fill time and per-IP/per-email rate limits guard against bots.
- `app/newsletter.php`: REST route `POST /wp-json/imagewize/v1/newsletter` that sends the signup to Brevo as a double opt-in request (`/v3/contacts/doubleOptinConfirmation`). Needs `BREVO_API_KEY`, `BREVO_LIST_ID`, `BREVO_DOI_TEMPLATE_ID` and optionally `BREVO_DOI_REDIRECT_URL` in the environment. Nothing is stored in WordPress.

## [4.7.2] - 2026-11-21

### Fixed

- Service Hero: a hero button that links to the aside form card (e.g. "Send me your site address" -> `#check`) now focuses the card's first field. On desktop the card is already in view, so the anchor jump barely moved and the click looked dead.

### Changed

- Service Hero block version `1.2.2` -> `1.2.3` to bust the block asset cache.

## [4.7.1] - 2026-11-21

### Fixed

- Service Hero: on mobile (900px and below) the aside form card sat flush against the trust list. The `.service-hero__content > * { margin-top: 0 !important }` flow-margin reset overrode the card's 32px top margin; the card now uses a 40px `!important` top margin.

### Changed

- Service Hero block version `1.2.1` -> `1.2.2` to bust the block CSS cache.

## [4.7.0] - 2026-11-21

### Added

- `resources/css/app.css` section 17: price accordion styles for the homepage price list. Each offer is a core/details block with the class `price-item`; the summary holds `<em>price</em><strong>name</strong><br>one-line description`. The price floats right in the serif blue, a plus/minus toggle sits at the far right, and the open panel (paragraph, list, `.price-item__more` link to the offer's page) uses muted body text. `.price-item--lead` gives the tinted lead row, meant to be open by default. Rows reset the layout block gap so they sit flush.

## [4.6.0] - 2026-11-21

### Added

- Service Hero: optional aside form card. A `core/group` with the class `service-hero__aside` floats into the hero's right column at its natural height (analogous to `service-hero__portrait`, but float-based because the left children vary in number and grid rows cannot span a variable number of implicit rows). The aside must be the first inner block, because a float only sits beside the content that follows it. Below 900px the hero content turns into a flex column and `order` moves the aside under the text, full width up to 480px. Card styling per the homepage v3 `.formcard`: white, 14px radius, large shadow, CF7 field styles scoped to `.service-hero__aside` (labels, inputs, focus ring, full-width blue submit, `.fine` and `.chat` lines, `wpcf7-not-valid-tip`, `wpcf7-response-output`), `scroll-margin-top: 96px` so `#check` jumps clear of the sticky header. Styles text inputs with `var(--wp--preset--color--main)` / `var(--wp--preset--color--main-accent)`.
- Service Hero: `.service-hero__promise` (brighter promise line with white `<strong>`) and `.service-hero__trust` (checkmark trust list, theme list bullets removed) helper classes for hero text children.
- Service Hero: `.service-hero__quote` (flex group with a 56px round photo and the quote, name on its own line in a `<span>`), replacing the plain italic quote paragraph.
- `resources/css/app.css` (new section 17 "Homepage Price List"): styles for `.price-row` rows — hairline dividers, serif blue price (with `.price-row__price` + serif font family attribute on the paragraph), muted `<small>` description, tinted `.price-row--lead` lead row. For the homepage v3 price list.

### Changed

- Service Hero block version `1.1.0` -> `1.2.1`: block styles are served raw with `?ver=<block json version>`, so the bump busts the CSS cache on release.

## [4.5.0] - 2026-11-09

### Added

- `app/setup.php`: `register_block_style('core/details', 'tech-detail')` with an `inline_style`. The "Tech detail" style gives the core Details block the look of the hand-written `<details class="imagewize-tech-detail">` "For the developers" collapsible (4px `#10b981` left border, light green tint, bold clickable summary). Code blocks inside get a white background and no right margin. `inline_style` loads on the frontend and in the editor canvas, so `editor.css` and the Vite build are unchanged. Existing posts with the inline-styled HTML version are unaffected.

## [4.4.2] - 2026-11-08

### Fixed

- `resources/css/app.css` (3.4 Mega Menu): columns 1 and 3 now span both grid rows and `.mega-grid` gets `grid-template-rows: auto 1fr`, so row 1 is only as tall as group 2 and the stacked group 3 sits directly under it. Before, group 3 started below the tallest column, leaving a large gap when group 1 or 4 was longer than group 2.
- Column dividers moved to the full-height columns (`border-right` on group 1, `border-left` on group 4) so the line no longer stops at group 2.

### Documentation

- `resources/views/components/mega-menu.blade.php`: header comment describes the positional layout (keep the shortest group third) instead of the old group names.

## [4.4.1] - 2026-11-03

### Technical

- `package-lock.json`: `tailwindcss` and `@tailwindcss/vite` 4.3.3 → 4.3.4 (patch). Transitive: `@tailwindcss/node`/`oxide` 4.3.4, `lightningcss` 1.32.0 → 1.33.0 (now one deduplicated copy shared with Vite instead of two), `magic-string` 0.30.21 → 1.4.5 (required by `@tailwindcss/node` 4.3.4). `package.json` unchanged; the existing `^` ranges already allowed 4.3.4.
- `composer.lock`: `generoi/sage-woocommerce` 1.1.6 → 1.1.7 (patch).
- No theme code, templates or block CSS changed, so no `block.json` version bumps.
- `npm run build` passes; `npm audit` and `composer audit` are clean. Not updated: `@wordpress/icons` 19 (major), `php-stubs/woocommerce-stubs` 11 (major, dev-only).

## [4.4.0] - 2026-10-30

### Added

- Service Hero (`imagewize/service-hero`): optional portrait. A `core/image` with `className: "service-hero__portrait"` placed directly inside the hero switches `.service-hero__content` to a two-column grid via `:has()`: text left, portrait right (220–320px, square crop, 16px radius, fade-up animation). At 768px and below it becomes an 88px round avatar placed above the eyebrow (`order: -1`). Heroes without a portrait keep the single-column layout. First use: the imagewize.com homepage (headline F).

### Technical

- `resources/js/blocks/service-hero/style.css`: portrait rules and the two-column grid; text children get `align-self: start` so a tall portrait does not stretch the button row.
- `resources/js/blocks/service-hero/editor.css`: the editor wraps inner blocks, so the front-end grid doesn't apply there; the portrait is capped at 200px to keep the hero editable.
- `resources/js/blocks/service-hero/block.json`: `version` 1.0.0 → 1.1.0, so the stylesheet `?ver=` changes and year-long cached CSS refreshes.
- No PHP or JS changed; no rebuild needed for the block CSS (served from `block.json` `file:` paths).
- `composer.lock`: `composer update -W` within existing constraints. Closes two Symfony advisories reported Oct 28 (`symfony/http-foundation` CVE-2026-108082, ReDoS via Cache-Control, high; `symfony/mime` CVE-2026-45070, header injection, medium) by moving Symfony 8.1.1 → 8.1.10. Also Acorn 6.2.0 → 6.3.0, illuminate/* 13.17 → 13.39, acf-composer 3.4.7, sage-woocommerce 1.1.6, blade-icons 1.10.1, blade-fontawesome 3.3.1, pint 1.32.1. `composer audit` is clean. Not updated: `php-stubs/woocommerce-stubs` (major, dev-only).
- `package-lock.json`: `@imwz/wp-pattern-sentinel` 1.2.1 → 1.2.2. `npm audit` is clean. `@wordpress/icons` 19 is available (major); not updated.
- Symfony 8.1 requires PHP 8.4.1+, so the real floor is PHP 8.4 even though `composer.json` and the `Requires PHP` header still say 8.3. Production and the Trellis VM run 8.4. This was already true before this release.

## [4.3.1] - 2026-10-28

### Fixed

- `app/setup.php`: `image_editor_output_format` now maps `image/png` to `image/webp` as well as `image/jpeg`. In 4.3.0 only JPEG was mapped, so about 180 older posts with a PNG featured image showed the full-size PNG (for example 327 KB on `/wordpress-setup-digital-ocean/`) under the title. The original-URL filter for The SEO Framework already accepted PNG, so `og:image` and `twitter:image` stay the original file.

### Technical

- Existing PNG attachments only change when regenerated: `wp media regenerate <IDs> --skip-delete --yes`. The filter also applies to every PNG upload, so transparent logos and screenshots in the library become WebP sizes too (WebP keeps transparency).

## [4.3.0] - 2026-10-28

### Added

- Featured image on single blog posts. `resources/views/partials/content-single.blade.php` renders `get_the_post_thumbnail()` between the entry meta and the content, for `post` only (pages and products don't use one). It uses the `large` size with `aspect-[2/1] object-cover` (832×416 at desktop width, about 195px on a phone), `sizes="(min-width: 1280px) 880px, 100vw"`, `loading="eager"` and `fetchpriority="high"`, because it is the LCP element.
- `app/setup.php`: `image_editor_output_format` maps `image/jpeg` to `image/webp`, and `wp_editor_set_quality` sets WebP quality to 80. A 1200×630 social graphic drops from 65 KB (JPG) to 15 KB at 1024px.

### Fixed

- `app/setup.php`: the format filter also converts the full-size file, which made `file` in the attachment metadata a `.webp` and led The SEO Framework to emit it as `og:image` and `twitter:image` (Facebook is unreliable with WebP). `the_seo_framework_generated_image_details` and `the_seo_framework_custom_image_details` now swap the URL back to `wp_get_original_image_url()` when that is a JPEG or PNG. Attachments uploaded as WebP have no `original_image` and are untouched.

### Technical

- Existing uploads need `wp media regenerate --only-missing` to get WebP sizes. The filter applies to every JPG upload, including WooCommerce product images.
- No `block.json` or stylesheet changed. Tailwind picked up `aspect-[2/1]` on `npm run build`.

## [4.2.3] - 2026-10-24

### Security

- `npm audit fix` clears all three advisories GitHub flagged (0 vulnerabilities remain): `vite` 8.2.2 → 8.3.5 (high: dev-server file exposure and cross-origin script execution advisories, plus `launch-editor` command-execution advisories), `source-map-js` 1.2.1 → 1.2.2 (high: event-loop denial of service via source-map section offsets) and `fast-uri` 3.1.7 → 3.1.9 (moderate: URI normalization and host-confusion advisories). These are build and dev-server tooling only; nothing here ships to the frontend.

### Technical

- `package-lock.json`: lockfile-only update, `package.json` ranges unchanged. `postcss` 8.5.26 → 8.5.31 and the bundler's native binaries (1.2.7 → 1.2.15) moved along as transitive updates. `npm run build` passes.

## [4.2.2] - 2026-10-16

### Documentation

- `AGENTS.md`: the "Releases & Version Bumps" section no longer tells agents to run `wp-ops release-theme`. It now says to bump the four places by hand from `~/code/nynaeve`, with Claude or Vibe writing both changelog entries from the branch diff. The "Branch per change" reason is reworded the same way. The parity check stays, and the drift note now says it came from skipping that check.
- `CLAUDE.md`: the "Git & Release Workflow" and "Version Bumps Touch Four Places" sections drop the script. The note that it no longer applies becomes a short explanation of why it was removed (imagewize/wp-ops#253): it resolved the theme inside `imagewize.com`, where Nynaeve is now a git-ignored Composer snapshot, so it generated an empty changelog.

## [4.2.1] - 2026-10-11

### Changed

- Mega menu promo card (`resources/views/components/mega-menu.blade.php`): heading "Tell us what you need. We'll tell you what it costs.", body "Describe your site or store and get a clear quote. No commitment required.", primary button "Get a Free Quote". The old copy ("Built on the Roots Stack", "Trellis / Bedrock setup") was developer jargon for a menu aimed at small-business buyers.

### Fixed

- The card's "View Pricing" button linked to `/services/roots-stack-development/`. It now links to `/services/`.

## [4.2.0] - 2026-10-07

### Technical

- Page side padding now uses WordPress core's mechanism, the same as block themes. The `content-page`, `content-front-page` and `content-single` wrappers carry `has-global-padding`, and the `app.css` rule `:where(.is-layout-constrained) > :not(.alignfull):not(.alignwide)` has been removed, along with its `imagewize-about`/`imagewize-pricing` override. That rule skipped `alignwide`/`alignfull`, so core blocks set to wide width (columns, images, tables, `<details>`) had no side padding on mobile and touched the screen edge. It also padded the children of every nested constrained group, which doubled the padding inside wide groups.
- `theme.json` `contentSize` changes from 55rem to 52rem. The visible text column was already 52rem (55rem minus the old rule's 1.5rem padding on each side), so desktop text width does not change.
- `imagewize/cta-block-blue` 1.2.0: adds `supports.layout` (constrained), so core pads its content. `blockGap` is set to 0 in `theme.json` so vertical spacing stays the same.
- `imagewize/feature-list-grid` 0.1.1, `imagewize/icon-grid` 1.0.1, `imagewize/service-blocks` 1.0.1: inner side padding applies only when the block is `alignfull`. As `alignwide` blocks they already sit inside the root padding.
- `imagewize/page-heading-blue` 1.0.1: content wrapper uses `box-sizing: content-box`, so its text column stays at content width.

### Fixed

- `imagewize/cta-block-blue` 1.2.0, `imagewize/two-column-card` 1.0.1, `imagewize/page-heading-blue` 1.0.1, `imagewize/review-profiles` 1.1.1, `imagewize/feature-list-grid` 0.1.1: removed `width: 100%` from the block root. With core's negative alignfull margins it made the block end 48px short of the right edge.
- `imagewize/content-image-text-card` 1.0.1: CSS fallback updated to the new 52rem content size.

Measured on 39 local pages and posts at 390px and 1440px, before and after. No content touches the screen edge any more, and three earlier edge defects are fixed (the WP Engine comparison table and two paragraphs on the SEO service page). No horizontal overflow. Double padding inside wide groups is gone, so text in those groups is 24px wider on each side and lines up with the rest of the page.

## [4.1.2] - 2026-10-06

### Fixed

- `resources/vendor/slick/`: restored the bundled Slick Carousel 1.8.1 files (`slick.min.js`, `slick.min.css`, `init.js`, `ajax-loader.gif`, `fonts/`). They were only ever committed in the `imagewize.com` site repo and were deleted from it when the theme moved to a Composer dependency (Aug 24, 2026), so every Composer install of the theme shipped without them. `app/setup.php` enqueues them for the `carousel` and `testimonial-grid` blocks; with both assets returning 404, `$slider.slick is not a function` was thrown and the slides rendered stacked. Production was affected from the first deploy after that move.

## [4.1.1] - 2026-10-05

### Security

- `composer.lock`: `league/flysystem` 3.35.1 to 3.36.0 and `league/flysystem-local` 3.31.0 to 3.35.3, fixing [GHSA-cxf4-7mrp-vvpr](https://github.com/advisories/GHSA-cxf4-7mrp-vvpr) (Dependabot alert #46, low). `WhitespacePathNormalizer`'s control-character check (`CorruptedPathDetected`) could be bypassed by malformed UTF-8 in a path, for every adapter. Flysystem comes in through `roots/acorn`. No `composer.json` range changes.

### Technical

- `@imwz/wp-pattern-sentinel` 1.2.0 to 1.2.1. With `--trellis`, Sentinel used to always log in as `admin`. The local `imagewize.test` database is pulled from production and has no `admin` user, so `npm run test:patterns` failed at login. 1.2.1 lets `--user` and `--pass` override the Trellis credentials, and `test:patterns` now passes `--user=jasper --pass="$WP_PASS"`. Export `WP_PASS` in your shell before running it. Left unset, Sentinel falls back to the vault's `admin_password`.

## [4.1.0] - 2026-10-05

### Added

- `imagewize/cta` `woocommerce` variant: a third button, **Run the Free Store Checkup**, linking to `/woocommerce-checkup/`. It sends visitors and internal link value from every WooCommerce post to the free checkup tool. The checkup tool had stored only 9 scans in 90 days, 5 of them internal test runs. The button is appended **last** on purpose. The block uses `templateLock: "contentOnly"`, and Gutenberg re-syncs placed instances to the template by position (`use-inner-block-template-sync.js`). Inserted mid-list, the new button would make an existing post show the services link twice when opened in the editor. Placed last, an old post gains the checkup button the next time it is opened and saved.
- The `woocommerce-de` variant is unchanged, because the checkup's on-page report is English only.

### Technical

- Added `@imwz/wp-pattern-sentinel` as a dev dependency, plus `npm run test:patterns`. It round-trips the fixtures in `tests/sentinel/` through the local editor (`imagewize.test`, Trellis credentials) and reports block-validation errors or content drift. The first fixture, `cta-woocommerce.html`, is the WooCommerce CTA as serialized in posts. `.html` fixtures need Sentinel 1.2.0 or later.

### Notes

- **Existing posts don't change on the frontend** until their stored markup is migrated: a static block's saved HTML is what renders. Append the button to placed `is-variant-woocommerce` instances on production with a scripted update (a database export first). Opening and saving a post in the editor also works, one post at a time.

## [4.0.1] - 2026-09-03

### Technical

- `package-lock.json`: routine `npm update` - `tailwindcss` and `@tailwindcss/vite` 4.3.1 to 4.3.3, `laravel-vite-plugin` 3.1.0 to 3.2.0, `vite` 8.0.16 to 8.2.2, plus transitive dependency bumps (3 added, 9 removed, 37 changed). No `package.json` range changes, no source code changes; `npm run build` verified clean.

## [4.0.0] - 2026-08-30

### BREAKING - The seven blog-post CTA blocks are removed

Deleted `resources/js/blocks/`: `cta-fse-block-theme`, `cta-performance-partnership`, `cta-sage-agency`, `cta-seo-service`, `cta-trellis-hosting`, `cta-woocommerce`, `cta-wordpress-development`. All seven are replaced by the single `imagewize/cta` block.

**Existing content is not rewritten by this release.** A post whose `post_content` still carries one of the old blocks keeps its text — WordPress renders an unregistered static block's stored HTML on the frontend regardless — but two things degrade until the markup is migrated:

- the editor shows the "your site doesn't include support for this block" placeholder instead of an editable block
- the block's stylesheet no longer loads, so the buttons lose their `1rem` gap and the outline button loses its colour, border-colour and hover rules

Migrate with one literal `search-replace` per variant (no regex needed — these are non-overlapping literal strings), after a database export and with each dry-run count verified:

```bash
wp search-replace '<!-- wp:imagewize/cta-woocommerce -->' \
  '<!-- wp:imagewize/cta {"variant":"woocommerce"} -->' \
  wp_posts --include-columns=post_content --precise --dry-run

wp search-replace '<!-- /wp:imagewize/cta-woocommerce -->' \
  '<!-- /wp:imagewize/cta -->' \
  wp_posts --include-columns=post_content --precise --dry-run

wp search-replace 'wp-block-imagewize-cta-woocommerce' \
  'wp-block-imagewize-cta is-variant-woocommerce' \
  wp_posts --include-columns=post_content --precise --dry-run
```

Posts using the older hand-authored `wp:group`/`wp:buttons` CTA patterns never carried the block wrapper, so the removed stylesheets never applied to them and they are unaffected.

### Added - Consolidated CTA block

**`resources/js/blocks/cta/`** (new block, `imagewize/cta`):
- `templates.js` — a `card()` helper holding the shared CTA structure (spacer, bordered group, heading, paragraph, four-item list, two buttons) once, plus eight variant definitions supplying only their strings. Copy is lifted verbatim from the seven `imagewize/cta-*` blocks so rendered output is unchanged
- `index.js` — `registerBlockType` plus a `registerBlockVariation` loop producing one inserter entry per variant, carrying the titles, icons, descriptions and keywords of the seven blocks it replaces. The default variant is marked `isDefault`, replacing the block's own bare inserter entry
- `editor.jsx` — `InnerBlocks` with the template selected by the `variant` attribute and `templateLock: "contentOnly"`, plus a sidebar Variant select that rebuilds the inner blocks when the variant changes
- `save.jsx` — `InnerBlocks.Content` with a `wp-block-imagewize-cta is-variant-<slug>` wrapper class
- `block.json` — `"color": false` and `"html": false`; `variant` attribute defaulting to `wordpress-development`; the existing zero top/bottom margin `style` default
- `style.css` / `editor.css` — one copy of the 29-line stylesheet that previously existed seven times, with `#10b981` promoted to `var(--nynaeve-cta-accent, #10b981)`

**New variation:** `woocommerce-de`, a German WooCommerce CTA, transcribed from the hand-authored serialization that previously had to be pasted into German posts. It also picks up the heading and paragraph typography styles that the pasted markup had lost.

### Technical

- `templateLock: "contentOnly"` freezes the block structure and hides per-block styling controls on the inner blocks while leaving their text editable, closing the path by which pasted or hand-edited markup diverged from the block template
- A placed CTA can be switched between variants from the sidebar; switching replaces the block's heading, text, list and buttons with the new variant's copy, so per-instance edits on that block are discarded (undo reverts it)
- No changes needed outside the block directory: `app/setup.php` already scans `resources/js/blocks/*/block.json`, `resources/js/editor.js` already globs `blocks/**/index.js`, and `vite.config.js` has fixed entry points
- Block count drops from 35 to 29

### Documentation

- `CLAUDE.md` — replaced the seven `cta-*` entries with `imagewize/cta`, block count 35 to 29
- `AGENTS.md` — block count 35 to 29

## [3.1.1] - 2026-08-24

### Documentation - Composer-package sync model and full block inventory

**AGENTS.md, CLAUDE.md:**
- Documented that this repo is the source of truth, published to Packagist as `imagewize/nynaeve`; `imagewize.com/site/web/app/themes/nynaeve/` is a disposable, git-ignored Composer snapshot overwritten by every `composer update` and never edited directly
- Dropped HMR instructions that assumed `npm run dev` ran against the directory WordPress actually serves — no longer true now that the repo and the served copy are separate directories
- Documented the shipping loop: branch, commit, push, PR, merge, bump + tag, Packagist picks it up, `composer update imagewize/nynaeve` on the consuming site — no rsync/mirror script
- Flagged `wp-ops/scripts/release/release-theme.sh` as no longer applicable (it resolves the theme relative to `imagewize.com`'s `site`/`demo` dirs, now disposable Composer snapshots with no git history of their own); documented the manual four-place version bump instead
- Removed the local-only, gitignored `rsync-theme.sh` helper, which synced the old direction (`imagewize.com` → this repo) and is obsolete
- Documented all 35 blocks and the namespace-vs-category distinction — block `name` uses the `imagewize` namespace, `category` uses the `nynaeve` prefix registered in `app/setup.php`

### Technical - CI workflow and Node version bumps

**.github/workflows/main.yml, .github/workflows/block-compliance.yml:**
- `actions/checkout` v4 → v7, `actions/setup-node` v4 → v7, `actions/cache` v4 → v6, clearing the Node 20 deprecation warnings GitHub was already force-running on Node 24
- `tj-actions/changed-files` stays exact-pinned (v46.0.1 → v47.0.6) rather than floating to a tag — that pin is the mitigation for the 2025 tag compromise, so it has to survive the bump
- `actions/setup-php` stays on v2 — current
- CI now builds on Node 22 — Node 20 reached end-of-life in April 2026, 22 is the current LTS; the package's `engines` floor (`>=20.0.0`) is unaffected

### Technical - composer.json description

**composer.json:**
- Expanded `description` from the one-line "Nynaeve theme based on Sage 11 by Roots" stub to describe the Sage 11 / Blade / Tailwind CSS 4 / Vite stack, the 35 custom blocks, and the quote-based WooCommerce integration — matches the fuller descriptions already in `style.css` and `readme.txt`

## [3.1.0] - 2026-08-17

### Added - Two-column single-post layout with sticky sidebar CTA

**resources/views/partials/content-single.blade.php:**
- Single posts render as a two-column grid at `xl+`: content column at the standard `55rem` `contentSize`, slim `18rem` sticky CTA card beside it
- Below `xl` the aside is dropped entirely and the post behaves exactly as before — a single full-width column matching every other page template
- `comments_template()` moved back into the content column so it aligns with the now-offset body instead of centering independently

**resources/views/partials/blog-sidebar-card.blade.php (new):**
- Sticky "Work With Me" CTA — quote button plus four service links
- Styled to match the in-content CTA groups already used across the blog (tertiary panel, primary left accent rule, Montserrat heading, rounded primary button) rather than introducing a second CTA language

**resources/views/partials/cta-blog.blade.php (removed):**
- The full-bleed end-of-post CTA introduced in the previous revision of this work is superseded by the sidebar card

### Technical - Three cascade-layer conflicts with WordPress and app.css

Tailwind utilities live in `@layer utilities`. **Unlayered** rules beat them regardless of specificity, which is what caused all three of these. Each is commented inline at the point it matters.

- **The grid cannot live on the `.wp-block-post-content` element.** WP core's `block-library/style.css` declares `.wp-block-post-content { display: flow-root }` unlayered, so `xl:grid` silently lost and the aside stacked below the post. The grid is on a plain wrapper instead, with `.wp-block-post-content` as its first child
- **The card's white button label rendered invisible** (blue on blue): `app.css`'s `:is(…, .wp-block-post-content) a:not(.wp-element-button)` was repainting it `primary`. Keeping the aside a *sibling* of `.wp-block-post-content` rather than a descendant takes it out of that selector's scope
- **The card heading rendered at article-`h2` size** — `app.css` styles bare `h2` unlayered, hence the `!` variants on that one element

**Sticky stop position:**
- The aside's `xl:mb-20` is load-bearing, not decoration. A sticky box is constrained so its *margin* box stays inside the containing block, so the margin is what stops the card short of the grid row's bottom instead of letting it ride flush into the footer. Padding on the grid wrapper cannot do this — it sits outside the tracks and never extends the grid area

**Behaviour change:** at `xl+`, `alignfull` / `alignwide` blocks inside post bodies now bleed to the `55rem` content column rather than the viewport, since that column is the layout container. Below `xl` they still go edge-to-edge. This is the normal consequence of a sidebar layout.

**Not included:** the `sidebar-primary` widget still holds the `imagewize/related-articles` block. It is unreferenced by this template and by `index.blade.php`, but removing the widget is a production data change tracked separately.

## [3.0.2] - 2026-08-16

### Fixed - Review Profiles avatars broken by Vite asset hashing

**Review Photo Rendering:**
- Fixed the three `imagewize/review-profiles` avatar images (`profile1.webp`, `profile2.webp`, `profile3.webp`) rendering as broken images on the frontend
- Root cause: `editor.jsx` imported the `.webp` files directly (`import profile1 from './assets/profile1.webp'`), so Vite hashed them into a build-time URL that got baked into saved post content — the same class of bug already fixed for icons in 2.15.3, just not caught for this block at the time

### Technical - New imagewize/review-photo block binding

**app/setup.php:**
- Registered a new `imagewize/review-photo` block bindings source, mirroring the existing `imagewize/theme-icon` source — resolves the current Vite asset URL at render time via `Vite::asset()`, so published content survives future rebuilds
- Added `window.imagewizeReviewPhotos` localization in `enqueue_block_editor_assets`, mirroring `window.imagewizeIcons`, for editor-only initial preview

**resources/images/reviews/:**
- Moved `profile1.webp`, `profile2.webp`, `profile3.webp` here from `resources/js/blocks/review-profiles/assets/` — already covered by the `assets: ['resources/images/**']` glob in `vite.config.js` (added in 2.15.3), so no build config change was needed

**resources/js/blocks/review-profiles/editor.jsx:**
- Replaced direct Vite `.webp` imports with `window.imagewizeReviewPhotos` lookups
- Each `core/image` in the InnerBlocks template now carries `metadata.bindings.url` pointing to `imagewize/review-photo`

**Note:** this fixes the block definition for all future inserts. Already-published instances (local dev DB, just refreshed from production; and production itself) still have the old hardcoded hashed `src` baked into `post_content` and need a one-time content migration — tracked separately, not part of this change.

## [3.0.1] - 2026-08-15

### Documentation - README block inventory brought up to date with 3.0.0

**README.md:**
- Block count corrected from 27 to 35 — the eight blocks added in 3.0.0 (seven `cta-*` service blocks and `quick-summary`) shipped without a README entry
- Added a **Service CTAs** section documenting `imagewize/cta-seo-service`, `imagewize/cta-fse-block-theme`, `imagewize/cta-performance-partnership`, `imagewize/cta-sage-agency`, `imagewize/cta-trellis-hosting`, `imagewize/cta-woocommerce`, and `imagewize/cta-wordpress-development`, grouped separately from the existing general-purpose CTA blocks
- Added **Quick Summary** under Content & Layout

**Notes:**
- Documentation only; no PHP, block, markup, styling, or build output changes
- The 35 count matches the block registry (`resources/js/blocks/`), which includes `imagewize/slide` — the carousel's child block, not listed individually since it is never inserted on its own

## [3.0.0] - 2026-08-15

### BREAKING - All blocks consolidated under the `imagewize` namespace

Three blocks were namespaced `nynaeve/` while the other 32 used `imagewize/`. They are renamed:

| old | new |
|---|---|
| `nynaeve/about` | `imagewize/about` |
| `nynaeve/cta-block-blue` | `imagewize/cta-block-blue` |
| `nynaeve/contact-section` | `imagewize/contact-section` |

**Why this is breaking:** a block's name determines both its comment delimiter (`<!-- wp:nynaeve/about -->`) and its generated wrapper class (`wp-block-nynaeve-about`), and both are stored in post content. Renaming without migrating content leaves blocks unregistered *and* triggers block-validation errors from the class mismatch.

**Required content migration** — run per block, after deploying:

```bash
wp search-replace 'wp:nynaeve/<block>' 'wp:imagewize/<block>' --all-tables-with-prefix --precise --skip-columns=guid
wp search-replace 'wp-block-nynaeve-<block>' 'wp-block-imagewize-<block>' --all-tables-with-prefix --precise --skip-columns=guid
```

The delimiter replacement covers both opening and closing tags. Do **not** blanket-replace the string `nynaeve/` — post content also contains `/app/themes/nynaeve/...` asset paths that must be left alone.

**Origin:** commit `0c886904` (2026-04-08), titled "Rename block category slugs from imagewize/ to nynaeve/", changed the `category` field on 26 blocks as intended but also changed the `name` field on these three. Nothing else followed: their stylesheets, style handles, and existing post content all continued to reference `imagewize/*`. The July 2026 prefix correction (`70b17e80`) documented `imagewize` as the namespace and `nynaeve` as the category/textdomain prefix; this release brings the code back in line with that.

### Block stylesheet versions bumped alongside the rename

The rename rewrites every selector in the affected blocks' stylesheets, so their `block.json` `version` is bumped in the same release. WordPress uses that field as the `?ver=` query arg on the block stylesheet URL, and Trellis serves static assets with `cache-control: max-age=31536000`. Leaving the version untouched would keep the URL byte-identical across the deploy, so returning visitors would continue serving the pre-rename CSS — which targets `.wp-block-nynaeve-*` selectors that no longer exist in the migrated markup — until their cache expired, up to a year later.

| block | version | consequence if not bumped |
|---|---|---|
| `imagewize/contact-section` | `1.0.0` → `1.1.0` | severe — the entire dark card layout lives in block CSS |
| `imagewize/cta-block-blue` | `1.0.0` → `1.1.0` | moderate — background survives via core color classes, but padding, typography and button hover are lost |
| `imagewize/case-studies` | `1.0.0` → `1.0.1` | editor-only (`editor.css` selector fix) |

`imagewize/about` needs no bump — its stylesheet was already `imagewize`-targeted and is byte-identical across the release. The seven new CTA blocks and `quick-summary` are unaffected, having never shipped a cached copy.

Note that a cold-cache check (curl, a fresh headless browser) always fetches the new stylesheet and therefore cannot surface this class of problem; only a browser that has previously visited the site will show it.

**CLAUDE.md:** documented under Block Standards — bump `version` whenever a shipped block's `style.css` or `editor.css` changes.

### Fixed - Stylesheets and selectors dead since 2026-04-08

- **`resources/js/blocks/about/style.css`** targeted `.wp-block-imagewize-about` while the block generated `.wp-block-nynaeve-about`, so the about block's entire stylesheet never applied. Now live again (verified pixel-identical on the homepage — its rules had been superseded by `app.css`)
- **`resources/css/app.css:1022`** — the `.wp-block-imagewize-about` inner-container padding reset, likewise dead, now applies
- **`resources/js/blocks/case-studies/editor.css`** — dead `.wp-block-nynaeve-case-studies` selectors corrected to `.wp-block-imagewize-case-studies` (that block was never renamed)
- **`app/filters.php`** — `imagewize-cta-block-blue-style` now matches a real handle, so the stylesheet is deferred as originally intended. `imagewize-about-style` is deliberately *not* listed: the block renders above the fold on the homepage, directly under the hero, and deferring it would cause a visible FOUC. All 15 entries audited against the block registry
- **`resources/js/app.js`**, **`contact-section`**, **`cta-block-blue`** — wrapper-class references updated to `wp-block-imagewize-*`
- **`cta-block-blue/extends/button-hover-filter.jsx`** — parent-block check updated to `imagewize/cta-block-blue`; the hover control had stopped matching since the rename

**Repaired content:** 57 posts still carried the pre-April `imagewize/about` markup and had been rendering as unregistered blocks. The rename restores them without any migration.

### Added - CTA service blocks and post summary block

**Seven CTA blocks** (`resources/js/blocks/cta-*`), one per source pattern in `seo-strategy/02-execution/pages/cta-*.html`, replacing the copy-paste HTML workflow for adding service CTAs to posts:
- `imagewize/cta-seo-service`, `imagewize/cta-fse-block-theme`, `imagewize/cta-performance-partnership`, `imagewize/cta-sage-agency`, `imagewize/cta-trellis-hosting`, `imagewize/cta-woocommerce`, `imagewize/cta-wordpress-development`
- All InnerBlocks-based (`core/spacer` → `core/group` → heading, paragraph, list, buttons), category `nynaeve/cta`, with the green `#10b981` left border and tertiary background of the source patterns
- `save.jsx` and `index.js` are identical across all seven; only copy and URLs differ

**`imagewize/quick-summary`** (`resources/js/blocks/quick-summary/`) — the highlighted "Quick Summary:" callout used at the top of long-form posts. Same green border and tertiary background, no spacer, 1rem/1.5rem padding. Category `nynaeve/content`.

### Fixed - Outline button hover contrast in CTA blocks

**All seven `cta-*` blocks:**
- The outline button's text was invisible on hover — blue on blue. `.is-style-outline` sits on the wrapper `<div class="wp-block-button">`, not the `<a>`, so the old rule set `color` on the wrapper where the anchor's inline `color:var(--wp--preset--color--primary)` overrode the inherited value
- Removed `style.color.text` from the outline button in each `editor.jsx`, eliminating the inline color, and moved the rest/hover colors onto the anchor in each `style.css` at specificity `(0,4,0)` — enough to beat the theme's `(0,3,0)` outline rules in `app.css:945-956` without `!important`
- Measured result: rest `#017cb6` on transparent, hover white on `#017cb6`

### Fixed - CTA blocks rendered wider than surrounding post content

**All seven `cta-*` block.json:**
- Removed the `"align": { "default": "wide" }` attribute. The blocks rendered at wideSize (1024px) while the post body and `quick-summary` sit at contentSize (880px), so CTAs overhung the text they follow. The source HTML patterns carry no alignment
- `supports.align` is unchanged, so wide/full remain available per instance
- Affects newly inserted blocks only; existing instances keep `alignwide` in their saved markup

## [2.15.10] - 2026-08-11

### Documentation - Packagist badges

**README.md:**
- Added Packagist badges (Total Downloads, Latest Stable Version, License) linking to `packagist.org/packages/imagewize/nynaeve`, alongside the existing Composer installation documentation

## [2.15.9] - 2026-08-10

### Security - Dependency updates

**composer.lock:**
- `guzzlehttp/guzzle` 7.15.1 → 7.15.3, resolving two Dependabot advisories: noncanonical host can bypass host-based checks (high), and noncanonical cookie domain keeps subdomain scope (medium)

**package-lock.json:**
- `nanoid` 3.3.16 → 3.3.18, resolving a high-severity advisory where custom generators could loop indefinitely when size is zero
- `fast-uri` 3.1.4 → 3.1.5, resolving a high-severity host confusion advisory via backslash authority introducer

**Notes:**
- All three packages are transitive dependencies (via `roots/acorn`/`illuminate/http` and `vite`/`@roots/vite-plugin` respectively); existing semver ranges already permitted the patched versions, so updates were scoped with `composer update guzzlehttp/guzzle --with-all-dependencies` and `npm update nanoid fast-uri` rather than a broad dependency bump
- No PHP, block, markup, styling, or build output changes

## [2.15.8] - 2026-07-25

### Documentation - Self-contained agent guidance and Git workflow rules

**CLAUDE.md:**
- Fixed four broken relative links (`docs/ACF-BLOCKS.md`, `docs/BLOCKS.md`, `docs/CONTENT-WIDTH-AND-LAYOUT.md`, `docs/PATTERN-TO-NATIVE-BLOCK.md`) — they pointed at a `docs/` folder that does not exist inside the theme
- Inlined the load-bearing essentials from those docs (layout/padding system, ACF field defaults) so the theme's guidance is self-contained for anyone using the theme outside the imagewize.com monorepo
- Added "Branch Per Change" — never commit theme work directly to `main`; `release-theme.sh` diffs the current branch against `main`, so direct-to-`main` work produces an empty release changelog
- Added "Atomic Commits" — stage files individually or in small logical groups, one logical change per commit, no AI attribution footers

**AGENTS.md:**
- Added matching branch-per-change, atomic-commit, and no-attribution rules
- Removed stale reference to a theme-level `docs/` folder

**block.json prefix corrections (CLAUDE.md + AGENTS.md):**
- Documented the three distinct prefixes that were previously conflated: namespace `imagewize` (`"name": "imagewize/my-block"`), category `nynaeve` (`"category": "nynaeve/content"`), textdomain `nynaeve`
- Fixed the documented category prefix, which incorrectly read `imagewize/*` — categories are registered as `nynaeve/*` in `app/setup.php` (`block_categories_all`), and an unregistered slug silently drops a block into the editor's generic category
- Corrected the example `block.json` accordingly

**CHANGELOG.md:**
- Removed the intro link to the project root `CHANGELOG.md` (`../../../../../CHANGELOG.md`) — it escapes the theme directory and is unreachable outside the imagewize.com monorepo
- De-linked `docs/DEV.md`, `docs/BLOCKS.md`, and `docs/WOOCOMMERCE.md` in the historical 1.20.2 entry (now plain code spans) — same missing theme-level `docs/` folder; the historical record is unchanged
- Every link in the theme's markdown now resolves within the theme itself

**Notes:**
- Documentation only; no PHP, block, markup, styling, or build output changes

## [2.15.7] - 2026-07-25

### Technical - npm dependency security updates

**Dependency Updates (dev dependencies):**
- Updated `nanoid` from 3.3.12 to 3.3.16 to address reported security advisories
- Updated `postcss` from 8.5.15 to 8.5.23, which pulls in the patched `nanoid` (`^3.3.16`)
- Updated `fast-uri` from 3.1.2 to 3.1.4

**Notes:**
- Changes are limited to `package-lock.json`; no direct dependency versions in `package.json` were changed
- All updated packages are build-time only (`dev` dependencies) and are not shipped in the compiled theme output
- No user-facing markup, styling, or behavior changes in this release

## [2.15.6] - 2026-07-23

### Security - Updated guzzlehttp/guzzle to 7.15.1

**composer.lock:**
- Upgraded `guzzlehttp/guzzle` 7.13.1 → 7.15.1, `guzzlehttp/promises` 2.5.0 → 2.5.1, `guzzlehttp/psr7` 2.12.3 → 2.13.0
- Resolves all four open Dependabot alerts on the theme repository, every one of them against guzzle: GHSA-h95v-h523-3mw8, GHSA-f283-ghqc-fg79, GHSA-wm3w-8rrp-j577 (all patched in 7.15.1) and GHSA-94pj-82f3-465w (patched in 7.14.2)
- Guzzle is a transitive dependency — required by `roots/acorn` (^7.8) and `illuminate/http` (^7.8.2), never listed directly in `composer.json`. Updated with `composer update guzzlehttp/guzzle --with-all-dependencies`, so `composer.json` is unchanged and the existing constraints already permit 7.15.1
- `composer audit` reports no remaining advisories

## [2.15.5] - 2026-07-23

### Fixed - Services mega menu opened from anywhere along the header

**resources/css/app.css:**
- Fixed the Services mega menu opening when the pointer was nowhere near "SERVICES" — hovering the bottom edge of the header anywhere across its width (to the right of Contact, beside the Mastodon/GitHub/search icons) triggered the panel
- Root cause: section 3.4 sets the mega `<li>` to `position: static` so the panel can be full-bleed against the `<nav>`, but the generic dropdown hover bridge in section 3.3 (`#menu .group.relative:has(> ul[role="menu"])::after`, `left: 0; right: 0; top: 100%`) still applied to it. With no positioned ancestor on the li, those insets resolved against the full-width `<nav>`, so the invisible 8px bridge stretched across the entire header instead of sitting under the menu item
- Section 3.3: added `:not(.mega-menu)` to the generic bridge selector
- Section 3.4: added a replacement bridge on the mega item's link wrapper (`#menu .my-menu-item.mega-menu > div::after`, with the wrapper made `position: relative`). Negative `left`/`right: -1rem` insets restore the li's `px-4` padding box, so the trigger area is exactly as wide as the visible menu item; `height: 2rem` spans the gap down to the panel
- Left the panel's own upward `::before` bridge as-is — it is full width, but harmless because `.submenu-list` is `pointer-events: none` while closed, so it only becomes a hover target once the panel is already open
- Verified with Playwright at 1024/1280/1440/1920: hovering right of Contact at every height in and below the bar leaves the panel closed; Services still opens; the pointer still travels from Services down into the panel without it closing; regular dropdowns (About/Themes/Blog/Contact) are unchanged

**docs/nynaeve/SERVICES-MEGA-MENU.md:**
- Documented the two halves of the hover bridge and why the generic bridge must exclude the mega item

## [2.15.4] - 2026-07-06

### Technical - Removed vestigial import.meta.glob call in app.js

**resources/js/app.js:**
- Removed the leftover `import.meta.glob(['../images/**', '../fonts/**'])` call at the top of the file — it stopped doing anything once Vite 8 started tree-shaking unused glob calls (see 2.15.3 below), and both paths it targeted are already handled elsewhere: images via the `assets` option in `vite.config.js`, fonts via real `url()` references in `resources/css/fonts.css` (imported into `app.css`, so they're part of the actual module graph and were never affected by the tree-shaking issue)
- No functional change — confirmed via `npm run build` that all font and image manifest entries are unaffected

## [2.15.3] - 2026-07-03

### Fixed - Theme icon binding broken by Vite asset hashing

**SVG Icon Rendering:**
- Fixed all `imagewize/theme-icon` block binding icons rendering as broken images in both the block editor and on the frontend
- Root cause: the static SVG icons in `resources/images/` were not part of the Vite build manifest, so `Vite::asset()` threw, the binding callback returned `null`, and `window.imagewizeIcons` values became empty strings

### Technical - Vite build configuration for theme icons

**vite.config.js:**
- Added `assets: ['resources/images/**']` to the `laravel()` plugin so static SVG icons referenced only via `Vite::asset()` receive manifest entries
- This is the supported mechanism for `laravel-vite-plugin` v3+ / Vite 8, replacing the old `import.meta.glob` approach

**Documentation:**
- Updated `CLAUDE.md`, `AGENTS.md`, and `docs/nynaeve/THEME-ICON-BINDING-BROKEN.md` to document that `vite.config.js` must keep the `assets` option for the theme-icon binding to work
- Added guidance: never `import` SVGs in blocks (Vite hashes them into stale URLs); always use the `imagewize/theme-icon` binding with `window.imagewizeIcons`

## [2.15.2] - 2026-06-30

### Changed

**Vibe Configuration:**
- Removed redundant `[session_logging]` block from `.vibe/config.toml` — `save_dir` was a hardcoded per-user absolute path that crashed Vibe on launch on other machines; empty `save_dir` lets Vibe derive `~/.vibe/logs/session` per-user at runtime, and the other fields were already defaults

**PHP Dependency Updates (`composer.lock`):**
- `illuminate/*` (Laravel/Acorn framework): v13.15.0 → v13.17.0
- `brick/math`: 0.14.8 → 0.18.0
- `carbonphp/carbon-doctrine-types`: 7.11.1 → 7.13.1
- `guzzlehttp/guzzle`: 2.11.0 → 2.12.3
- `guzzlehttp/promises`: v1.0.6 → v1.0.8
- `guzzlehttp/psr7`: v13.15.0 → v13.17.0
- `laravel/prompts`: v0.3.18 → v0.3.21
- `laravel/serializable-closure`: 3.34.0 → 3.35.1
- `league/flysystem`: 3.11.4 → 3.13.0
- `nesbot/carbon`: v3.2.2 → v3.3.0
- `nunomaduro/termwind`: 4.9.2 → 4.9.3
- `owenvoke/blade-fontawesome`: v8.1.0 → v8.1.1
- `phpoption/phpoption`: v3.7.0 → v3.7.1
- `vlucas/phpdotenv`: v1.29.1 → v1.29.3

## [2.15.1] - 2026-06-22

### Changed

**Mistral Vibe Configuration:**
- Migrated Vibe development instructions from `.vibe/prompts/vibe.md` to `AGENTS.md` for standardized AI agent guidance
- Updated `.vibe/config.toml` to use default CLI system prompt instead of custom vibe prompt
- Removed `.vibe/prompts/vibe.md` (content consolidated into AGENTS.md)

**AGENTS.md Enhancements:**
- Added `"example": {}` guidance for block inserter preview in `block.json` standards
- Added full-width (`alignfull`) margin reset guidance using `block.json` default attributes
- Added WooCommerce customization section documenting the quote-based system and product content color rules

## [2.15.0] - 2026-06-19

### Added

**Services Mega Menu:**
- Full-width desktop mega menu panel for the Services navigation item, activated by the `mega-menu` CSS class on any top-level menu item
- Four-column grid layout: three service-category columns with icon-enhanced links plus a featured CTA card
- Column dividers and group headings with accent bars styled in the Imagewize primary blue
- Hover bridge element ensuring the menu stays open while the cursor moves from the nav bar to the panel
- Featured CTA card with gradient background promoting Roots Stack quotes, linking to Contact and Services pages
- Mobile fallback reusing the existing checkbox accordion, so mobile navigation is unchanged

**Blade Components:**
- New `<x-mega-menu>` component rendering the desktop grid panel and mobile accordion from WordPress menu data
- New `<x-mega-icon>` component mapping per-item `icon-*` CSS classes to inline SVGs (10 icons: code, blocks, stack, support, cart, check, seo, speed, shield, server)

### Changed

**Navigation Markup:**
- Added `lg:relative` to the `<nav>` element so the mega menu panel anchors to the full header width instead of the narrow menu item
- Menu item labels now render with unescaped Blade output (`{!! !!}`) to support HTML entities in WordPress menu labels
- Top-level items with the `mega-menu` class use the new `<x-mega-menu>` component instead of the standard dropdown

### Technical

**CSS Architecture:**
- ~200 lines of desktop-only mega menu styles scoped inside `@media (min-width: 1024px)`, placed in section 3.4 of app.css
- Reuses existing `.submenu-list` reveal mechanics (opacity + pointer-events) from the base navigation styles
- Button and link color rules scoped under `#menu` to override inherited anchor styles",

## [2.14.2] - 2026-06-15

### Changed - Build tooling major version upgrades

**Vite 8 Upgrade:**
- Upgraded Vite from v7 to v8 for the theme's asset build pipeline
- Vite 8 now uses Rolldown (Rust-based bundler) in place of Rollup, replacing all `@rollup/rollup-*` native binaries with `@rolldown/binding-*` equivalents (v1.0.3)
- Faster builds and improved bundling performance via the Rust-powered toolchain

**Roots Vite Plugin:**
- Upgraded `@roots/vite-plugin` from v1.3.1 to v2.2.0 for Vite 8 compatibility
- Bumped its `@wordpress/dependency-extraction-webpack-plugin` dependency to ^6.47.0

**Laravel Vite Plugin:**
- Upgraded `laravel-vite-plugin` from v2 to v3 to align with the Vite 8 ecosystem

**Node.js Engine Requirements:**
- New native bindings require Node `^20.19.0 || >=22.12.0`

### Technical - Dependency maintenance

**Patch & Minor Bumps:**
- Tailwind CSS toolchain (`@tailwindcss/vite`, `@tailwindcss/node`, `@tailwindcss/oxide`) bumped from 4.3.0 to 4.3.1
- `@babel/runtime` updated to 7.29.7
- `@types/node` updated to 25.9.3, `@types/react` to 18.3.31, `@types/estree` to 1.0.9
- Added Rolldown WASM runtime support packages (`@emnapi/core`, `@emnapi/runtime`, `@emnapi/wasi-threads`, `@napi-rs/wasm-runtime`, `@tybys/wasm-util`, `@oxc-project/types`, `@rolldown/pluginutils`)
- Regenerated `package-lock.json` to reflect the new dependency tree

## [2.14.1] - 2026-06-13

### Changed
**Blog Index Posts Navigation:**
- Wrapped posts navigation in a responsive container aligned to the 12-column grid on desktop
- Navigation links now display in a flex row with space-between alignment and wrapping
- Styled prev/next links with smaller, bold, primary-colored text and no underline
- On large screens (1024px+), navigation is positioned within columns 3-12 of the grid for better alignment with content

## [2.14.0] - 2026-06-11

### Changed - Framework and dependency upgrades

**Roots Acorn 6 Upgrade:**
- Upgraded `roots/acorn` from 5.0.1 to ^6.0, the latest major version of the Acorn framework that powers Sage 11's Laravel integration
- Brings the underlying Illuminate (Laravel) components from v12 to v13

**Illuminate (Laravel) 13 Components:**
- Upgraded all Illuminate packages from v12.61.0 to v13.15.0 (auth, bus, cache, collections, config, console, container, contracts, cookie, database, encryption, events, filesystem, hashing, http, log, macroable, and more)
- Updated underlying Symfony component constraints to support Symfony 7.4 and 8.0

**Blade FontAwesome:**
- Upgraded `owenvoke/blade-fontawesome` from ^2.8 to ^3.2

**Guzzle HTTP Client:**
- Updated `guzzlehttp/guzzle` to 7.11.1, `guzzlehttp/promises` to 2.5.0, and `guzzlehttp/psr7` to 2.11.0

### Technical - PHP version requirement

**Minimum PHP Bumped to 8.3:**
- Raised the theme's minimum PHP requirement from `>=8.2` to `>=8.3` in `composer.json`
- Required by Acorn 6 and Illuminate 13, which both mandate PHP ^8.3
- Ensure your hosting environment runs PHP 8.3 or newer before updating

## [2.13.3] - 2026-05-29

### Security

- Updated symfony/http-kernel v7.4.6 → v7.4.13 (CVE-2026-45075: HEAD request bypass of method-based access controls)
- Updated symfony/mime v7.4.6 → v7.4.13 (CVE-2026-45070: email header injection; CVE-2026-45067: CRLF injection via Address)
- Updated symfony/routing v7.4.6 → v7.4.13 (CVE-2026-45065: UrlGenerator regex bypass → off-site URL injection)
- Updated symfony/polyfill-intl-idn v1.33.0 → v1.38.1 (CVE-2026-46644: Punycode label equivalence bypass)

### Fixed

- Fixed Laravel Pint CI failure in `functions.php`: added `use App\Providers\ThemeServiceProvider` import (ordered_imports), replaced fully-qualified class reference with short form (fully_qualified_strict_types), and resolved unary/not-operator spacing rules

### Technical

- Updated illuminate/* packages v12.53.0 → v12.61.0 (bus, cache, collections, config, console, container, contracts, cookie, database, encryption, events, filesystem, hashing, http, log, macroable, pipeline, queue, reflection, routing, session, support, testing, translation, validation, view)
- Updated guzzlehttp/guzzle 7.10.0 → 7.10.5, guzzlehttp/psr7 2.8.0 → 2.10.3, guzzlehttp/promises 2.3.0 → 2.4.1, guzzlehttp/uri-template v1.0.5 → v1.0.6
- Updated symfony/console v7.4.6 → v7.4.13, symfony/process v7.4.5 → v7.4.13, symfony/finder v7.4.6 → v7.4.8
- Updated symfony/string v8.0.6 → v8.0.13, symfony/translation v8.0.6 → v8.0.10, symfony/clock v8.0.0 → v8.0.8
- Updated symfony/service-contracts, translation-contracts, deprecation-contracts v3.6.x → v3.7.0
- Updated symfony/event-dispatcher v8.0.4 → v8.0.9, http-foundation v7.4.6 → v7.4.13, error-handler v7.4.4 → v7.4.8, var-dumper v7.4.6 → v7.4.8
- Updated symfony/polyfill-mbstring, ctype, intl-grapheme, intl-normalizer, php80/83/84/85 v1.33.0 → v1.38.1
- Updated blade-ui-kit/blade-icons 1.9.0 → 1.10.0, codeat3/blade-clarity-icons 1.10.0 → 1.11.0, khatabwedaa/blade-css-icons 1.5.0 → 1.6.0
- Updated log1x/acf-composer v3.4.4 → v3.4.6
- Updated imagewize/sage-native-block v2.1.0 → v2.1.1
- Updated laravel/pint v1.27.1 → v1.29.1, laravel/prompts v0.3.13 → v0.3.18
- Updated league/flysystem 3.32.0 → 3.34.0
- Updated nesbot/carbon 3.11.1 → 3.11.4
- Updated voku/portable-ascii 2.0.3 → 2.1.1
- Updated php-stubs/wordpress-stubs v6.9.1 → v6.9.4

## [2.13.2] - 2026-05-22

### Technical

**Tailwind CSS Upgrade:**
- Updated Tailwind CSS from 4.2.2 to 4.3.0
- Updated `@tailwindcss/node`, `@tailwindcss/oxide`, and `@tailwindcss/vite` to 4.3.0
- Updated bundled WASM runtime dependencies (`@emnapi/core`, `@emnapi/runtime`, `@emnapi/wasi-threads`, `@napi-rs/wasm-runtime`)

**Rollup Bundler Update:**
- Updated Rollup from 4.60.1 to 4.60.4 across all platform-specific native binaries (Android, Darwin, FreeBSD, Linux, OpenBSD, OpenHarmony, Windows)

**WordPress Build Packages:**
- Updated `@wordpress/dependency-extraction-webpack-plugin` from 6.43.0 to 6.46.0
- Updated `@wordpress/element` from 6.43.0 to 6.46.0
- Updated `@wordpress/escape-html` from 3.43.0 to 3.46.0
- Updated `@wordpress/primitives` from 4.43.0 to 4.46.0

**CSS & JS Toolchain:**
- Updated PostCSS from 8.5.9 to 8.5.15
- Updated Terser from 5.46.1 to 5.48.0
- Updated terser-webpack-plugin from 5.4.0 to 5.6.0 (adds optional `@minify-html/node` peer)
- Updated enhanced-resolve from 5.20.1 to 5.21.6
- Updated es-module-lexer from 2.0.0 to 2.1.0
- Updated jiti from 2.6.1 to 2.7.0
- Updated tapable from 2.3.2 to 2.3.3
- Updated loader-runner from 4.3.1 to 4.3.2
- Updated nanoid from 3.3.11 to 3.3.12
- Updated fast-uri from 3.1.0 to 3.1.2
- Updated ajv from 8.18.0 to 8.20.0

**Browser Compatibility Data:**
- Updated caniuse-lite from 1.0.30001787 to 1.0.30001793
- Updated electron-to-chromium from 1.5.335 to 1.5.361
- Updated baseline-browser-mapping from 2.10.18 to 2.10.31
- Updated node-releases from 2.0.37 to 2.0.45

**Type Definitions:**
- Updated `@types/node` from 25.6.0 to 25.9.1
- Updated `@types/react` from 18.3.28 to 18.3.29

**Removed Dependencies:**
- Removed `@types/eslint` (9.6.1) — no longer required as peer dependency
- Removed `@types/eslint-scope` (3.7.7) — no longer required as peer dependency
- Removed `mime-types` (2.1.35) — replaced by updated `mime-db` 1.54.0
- Removed `json-parse-even-better-errors` (2.3.1) — no longer required as peer dependency",

## [2.13.1] - 2026-04-28

### Changed

**Footer Layout — Max-Width Container:**
- Wrapped footer sidebar content in a `max-w-6xl mx-auto` container so footer widgets are constrained to a readable line width on wide screens
- Moved horizontal padding (`px-10`) from the `<footer>` element to the inner container, keeping background color full-width while content remains centered

**Footer Widget Columns — Responsive Reflow:**
- Added `flex-wrap: wrap` to `.content-info .wp-block-columns` so widget columns stack gracefully on narrow viewports instead of overflowing
- Set column gap to `3rem` for consistent spacing between widgets
- Set `.content-info .wp-block-column` to `flex: 1 1 180px` so each column shrinks and wraps at a sensible minimum width (180px)",

## [2.13.0] - 2026-04-25

### Added

**Transparent Sticky Navigation:**
- Pages whose first content block is a dark hero (`service-hero`, `elayne-hero`, `contact-section`) now display a fully transparent navigation bar at page top
- Navigation transitions to a semi-transparent dark background (`rgba(23,23,23,0.9)`) with a subtle top border after 80px of scroll
- Mobile dropdown remains solid dark (`#171717`) while nav is in transparent state to preserve readability
- Admin bar offset applied correctly at desktop (`top: 32px`) and reset to `top: 0` on mobile (`≤782px`) matching WordPress admin bar behaviour

### Changed

**Header Template Simplified:**
- Removed hardcoded Tailwind utility classes (`bg-neutral-900 sticky top-0 z-50`) from `header.blade.php`
- Header now carries only the `.banner` class; all positioning, background, and z-index rules are managed in `app.css`

**`overflow-x` Changed to `clip`:**
- `html, body` now use `overflow-x: clip` instead of `overflow-x: hidden`
- `clip` does not create a new scroll container, allowing `position: sticky` on the `<header>` to work correctly — the previous `hidden` value was silently breaking sticky positioning

### Technical

**Block Inventory Documentation Updated:**
- Added 12 blocks to the CLAUDE.md block inventory list, including previously undocumented blocks (`elayne-hero`, `expect-list`, `icon-grid`, `service-hero`, `service-blocks`, `case-studies`, `cta-block-blue`)
- README.md block count corrected to 27 (existing blocks were undocumented, no new blocks added); block names standardised (`Case Studies Grid`, `Image and Text Card`)

**Navigation JavaScript (`app.js`):**
- New `DOMContentLoaded` handler detects the first content block on page load
- Checks inside `.wp-block-post-content > *:first-child` first (for pages using a page-header), then falls back to `#main > *:first-child`
- Walks one level into wrapper groups to find an allowlisted block (`elayne-hero`, `service-hero`, `contact-section`)
- Scroll listener uses `{ passive: true }` for performance; fires once on load to set initial state",

## [2.12.0] - 2026-04-24

### Added

**Contact Section Block (`nynaeve/contact-section`):**
- New full-width dark contact section block combining an info column and a Contact Form 7 form card
- Intro area with eyebrow label, heading with italic accent, and subtext paragraph
- Left column displays contact details (email, response time, location) using theme SVG icons in styled icon boxes
- Animated "Available for new projects" badge with pulsing green dot (CSS keyframe animation)
- Right column renders a CF7 shortcode inside a frosted-glass card (`backdrop-filter: blur`)
- CSS Grid two-column layout for name + email fields side-by-side in the form card
- Responsive breakpoint at 860 px: single-column stacked layout with form card above info column
- Secondary breakpoint at 520 px: reduced section and card padding for small phones
- Decorative radial-gradient glow pseudo-elements (top-right and bottom-left corners)
- Block editor preview styles (`editor.css`) keep the dark background, two-column grid, and card visible in the WordPress block editor
- Block supports `wide` and `full` alignment, margin/padding spacing controls, and HTML anchors
- Default alignment set to `full` with zero top/bottom margin to allow seamless full-width placement

**Mail Icon:**
- Added `icon-mail.svg` (28×28, brand blue `#017cb6` stroke) to the theme icon library
- Registered `icon-mail.svg` in block editor assets alongside the existing contact-section icons

**Contact Form 7 Global Styles (section 16 in `app.css`):**
- Comprehensive CF7 stylesheet covering labels, text/email/tel/number/url/date/search inputs, textarea, select, checkboxes, radio buttons, submit button, spinner, validation tips, and response banners
- Submit button styled with primary brand color, hover lift effect (`translateY(-1px)`) and drop shadow
- Invalid field highlight (red border + red focus ring) and inline error tip in red
- Success response banner (green border/background) and validation/spam-error banner (orange border/background)
- Dark-background variant via `.wpcf7-on-dark` utility class: semi-transparent inputs, white text/labels, dimmed placeholders, and primary-color focus ring; applies `2rem` internal padding when wrapping a dark group column",

## [2.11.1] - 2026-04-23

### Fixed

**Single Post Entry-Meta Mobile Wrapping:**
- Restructured entry-meta into two `flex-nowrap` groups: dates (Pub./Upd.) and author+category, so each group wraps as a unit on narrow viewports
- Author name and category tag now stay on the same line on mobile instead of breaking onto separate lines
- Outer `flex-wrap` container allows the two groups to stack cleanly when the viewport is too narrow to fit both

## [2.11.0] - 2026-04-21

### Added

**Service Hero Block — Colour Scheme Styles:**
- Added four selectable colour schemes to the `imagewize/service-hero` block via WordPress block styles
- **Midnight Blue** (default): existing dark `#0e0e0e` background with dual blue radial gradient overlay
- **Forest Green**: deep `#071a0e` background with green radial gradient; green-tinted eyebrow pill, italic title accent (`#86efac`), and green CTA button (`#16a34a`)
- **Violet**: deep `#0d0714` background with violet radial gradient; violet-tinted eyebrow pill, italic title accent (`#c4b5fd`), and violet CTA button (`#7c3aed`)
- **Slate Teal**: deep navy `#05111a` background with teal radial gradient; teal-tinted eyebrow pill, italic title accent (`#5eead4`), and teal CTA button (`#0d9488`)
- All colour schemes apply coordinated hover states on CTA buttons with matching coloured box shadows
- Colour scheme selector is available directly in the block toolbar / styles panel in the editor

### Technical

**Service Hero Block Style Registration:**
- Added `registerBlockStyle` import from `@wordpress/blocks` in `editor.jsx`
- Block styles registered inline in editor context for `imagewize/service-hero`: `midnight`, `forest`, `violet`, `slate`
- Refactored base CSS to share selectors between the unstyled default and the explicit `is-style-midnight` class for forward compatibility",

## [2.10.0] - 2026-04-21

### Added
- **Category description support in page header:** Archive pages for categories, tags, and custom taxonomies now display the term description below the page title when one is set
  - `Post` view composer (`app/View/Composers/Post.php`) exposes a `description()` method that returns `category_description()` for category/tag/taxonomy archives and an empty string elsewhere
  - `page-header.blade.php` conditionally renders the description in a styled `<div>` with primary-accent text color, Open Sans font, and centered layout

## [2.9.0] - 2026-04-08

### Changed
**Block Category System:**
- Updated block category system from a single `imagewize` category to semantic subcategories prefixed with `nynaeve/`: `nynaeve/hero`, `nynaeve/features`, `nynaeve/cta`, `nynaeve/testimonials`, `nynaeve/pricing`, `nynaeve/content`, `nynaeve/media`, and `nynaeve/portfolio`
- Category slugs now use the theme name prefix (`nynaeve/`) for consistency with the theme's identity, matching the pattern used in the Elayne theme
- Improved block organization and discoverability in the WordPress block inserter

**Block Updates:**
- **About Block:** Moved to `nynaeve/content` category
- **Carousel Block:** Moved to `nynaeve/media` category and added `example` field
- **Case Studies Grid Block:** Moved to `nynaeve/portfolio` category
- **Image and Text Card Block:** Moved to `nynaeve/content` category
- **CTA Block Blue:** Moved to `nynaeve/cta` category
- **CTA Columns Block:** Moved to `nynaeve/cta` category
- **Elayne Hero Block:** Moved to `nynaeve/hero` category
- **Expect List Block:** Moved to `nynaeve/features` category
- **FAQ Section Block:** Moved to `nynaeve/content` category
- **Feature Cards Block:** Moved to `nynaeve/features` category
- **Feature List Grid Block:** Moved to `nynaeve/features` category
- **Icon Grid Block:** Moved to `nynaeve/content` category
- **Multi-Column Content Block:** Moved to `nynaeve/content` category
- **Page Heading Blue Block:** Moved to `nynaeve/hero` category
- **Pricing Tiers Block:** Moved to `nynaeve/pricing` category
- **Modern Pricing Table Block:** Moved to `nynaeve/pricing` category
- **Related Articles Block:** Moved to `nynaeve/content` category
- **Related Links Block:** Moved to `nynaeve/content` category
- **Review Profiles Block:** Moved to `nynaeve/testimonials` category
- **Service Detail Cards Block:** Moved to `nynaeve/features` category
- **Service Hero Block:** Moved to `nynaeve/hero` category
- **Service Intro Block:** Moved to `nynaeve/content` category
- **Slide Block:** Moved to `nynaeve/media` category
- **Testimonial Grid Block:** Moved to `nynaeve/testimonials` category
- **Trust Bar Block:** Moved to `nynaeve/testimonials` category
- **Two Column Card Block:** Moved to `nynaeve/content` category

**Block Compliance Fixes:**
- **Textdomain:** All 26 blocks updated from `imagewize`/`sage` → `nynaeve` (matches theme's declared `Text Domain` in `style.css`)
- **example field:** Fixed `"example": []` → `"example": {}` on `cta-block-blue`, `feature-list-grid`, `review-profiles`, `testimonial-grid`; added missing `"example": {}` to `slide`
- **Alignfull margin reset:** Added `style.default spacing margin 0/0` attribute to 9 alignfull blocks (`cta-block-blue`, `cta-columns`, `elayne-hero`, `multi-column-content`, `pricing`, `pricing-tiers`, `review-profiles`, `testimonial-grid`, `two-column-card`) to prevent the 24px WordPress layout gap
- **Hardcoded colors:** Replaced all hardcoded palette hex values with CSS custom properties in `style.css` across 11 blocks — removed hex fallbacks from `var()` calls and replaced standalone hex values (`feature-cards`, `elayne-hero`, `review-profiles`)
- **editor.jsx placeholders:** Replaced `placeholder:` keys with real `content:` values in `content-image-text-card` and `cta-columns` templates
- **core/image width/height:** Removed `width`/`height` attributes from `core/image` blocks in `expect-list`, `icon-grid`, `service-hero` to prevent block validation mismatches
- **i18n textdomain in JSX:** Fixed `__()` / `_n()` / `_x()` calls using `'imagewize'` or `'sage'` textdomain in 10 JSX files (149 occurrences) — corrected to `'nynaeve'` (theme text domain). Affected: `carousel`, `case-studies`, `content-image-text-card`, `cta-block-blue/extends/button-hover-filter`, `faq`, `pricing-tiers`, `pricing`, `related-articles`, `slide`, `testimonial-grid`

### Technical
**Documentation Updates:**
- Updated `CLAUDE.md` to reflect new textdomain (`nynaeve`) and semantic block category structure
- Updated block registration in `setup.php` to include all new subcategories with appropriate icons
- Updated compliance checker (`scripts/nynaeve/block-check/class-blockcompliancechecker.php`) and GitHub Actions workflow (`block-compliance.yml`) to enforce `nynaeve` textdomain and i18n textdomain in JSX

## [2.8.1] - 2026-04-08

### Fixed

**Dead `.wp-block-paragraph` Selectors Replaced Across Blocks:**
- Replaced non-functional `.wp-block-paragraph` class selectors with `p` element selectors in four blocks
- Ensures paragraph styles are correctly applied in the frontend where the class may not be present
- Affected blocks: `content-image-text-card`, `review-profiles`, `service-hero`, `trust-bar`

**content-image-text-card:**
- Fixed font-size (`--wp--preset--font-size--lg`) and margin reset not applying to card body paragraphs

**review-profiles:**
- Fixed `font-size: var(--wp--preset--font-size--lg)` not applying to review text paragraphs

**service-hero:**
- Fixed eyebrow pill color (`#93c5fd`), font-size (12px), and font-weight (600) not applying to eyebrow paragraphs

**trust-bar:**
- Fixed margin reset (`margin: 0`) not applying to trust item paragraphs",

## [2.8.0] - 2026-04-08

### Added

**Service Intro Block (`imagewize/service-intro`):**
- New block for introductory text sections on service pages
- White background (`#ffffff`) with `64px` vertical padding (reduced to `48px` on mobile)
- Constrained inner width of `860px` — narrower than wide-size for optimal paragraph readability
- Two-paragraph InnerBlocks template pre-filled with real service page content, `templateLock: false` allows editors to add/remove paragraphs
- Typography: `1.0625rem` font size, `1.75` line-height, `main-accent` color variable with `main` color for `<strong>` text
- Defaults to full-width alignment with zero top/bottom margin (no section gaps)
- Supports anchor, wide/full alignment, and margin/padding spacing controls
- Editor-only CSS ensures paragraphs remain block-level (`display: block`) in contenteditable context
- Static block — no frontend JavaScript

### Technical

**CLAUDE.md — `.wp-block-paragraph` Frontend Behavior (Critical Note):**
- Documented that WordPress does **not** add `.wp-block-paragraph` class to `<p>` elements on the frontend; the class only exists in the editor
- Added guidance to always target `p` element directly in `style.css` instead of `.wp-block-paragraph`
- Listed affected blocks with dead `.wp-block-paragraph` selectors: `content-image-text-card`, `review-profiles`, `service-hero`, `trust-bar`",

## [2.7.1] - 2026-04-04

### Fixed

**Block Editor Styles Restored (Tailwind Preflight Removal):**
- Replaced full `@import "tailwindcss"` with targeted imports of `tailwindcss/theme.css` and `tailwindcss/utilities.css` in `editor.css`
- Tailwind Preflight was resetting heading sizes, list bullets, and other browser defaults that the block editor relies on, breaking the editor UI
- Theme variables and utility classes remain available in the editor without the destructive CSS reset

**Safari Scrollbar Visibility Fix (Gutenberg Editor):**
- Added custom WebKit scrollbar styles to `editor.css` to fix near-invisible scrollbars in Safari
- Safari renders overlay scrollbars with a light gray thumb on white/light backgrounds, making them hard to see
- Scrollbar thumb now uses a semi-transparent dark color (`rgba(0,0,0,0.35)`) with hover state (`rgba(0,0,0,0.55)`) and rounded corners",

## [2.7.0] - 2026-04-04

### Changed

**expect-list Block — Icon Rendering:**
- Replaced inline SVG strings in `editor.jsx` with bound `imagewize/theme-icon` images
- Each item dot now uses a `core/group` container wrapping a `core/image` block with binding instead of a `core/paragraph` with raw SVG content
- Updated icon assignments: Check icon → `icon-shield.svg`, Billing icon → `icon-clock.svg`
- Updated `style.css` to target `.wp-block-image` and `.wp-block-image img` instead of `svg` directly
- Added `editor.css` rule to reset WP flow margin on dot group children

**service-hero Block — Eyebrow Redesign:**
- Changed eyebrow element from `core/paragraph` to `core/group` (flex row) containing a bound `icon-search.svg` image and a `core/paragraph`
- Inline-flex is now safely applied to a `<div>` (group) instead of a `<p>` (contenteditable), eliminating editor editing issues
- Updated `style.css` comments to reflect group-based pill container
- Updated `editor.css`: old paragraph-based eyebrows get `display:block` override for backward compatibility; new group-based eyebrows are unaffected
- Added `editor.css` rules to reset `display` and `::after` on button links so RichText remains clickable in the editor

**related-links Block — Arrow Icon Technique:**
- Replaced `display:flex` + `::before` pseudo-element arrow with `display:block` + `background-image` + left padding approach
- Padding changed from `16px 18px` to `16px 18px 16px 44px` to accommodate the background-image arrow
- Background image uses inline SVG data URI instead of CSS mask, removing the `::before` rule entirely
- Fixes editor editability: `contenteditable` `<a>` elements are no longer affected by flex + pseudo-element CSS
- Added `editor.css` comment confirming no button link overrides are needed

### Added

**New SVG Icons:**
- `icon-shield.svg` — shield/checkmark icon (blue stroke, `#2563eb`) for trust and no-lock-in messaging
- `icon-users.svg` — group/users icon (blue stroke, `#2563eb`) for team/client messaging
- `icon-clock.svg` — clock icon (blue stroke, `#2563eb`) for transparent pricing/time messaging
- `icon-search.svg` — search/magnifier icon (light blue stroke, `#93c5fd`) for SEO service eyebrow

**Icon Registration in `setup.php`:**
- Registered `icon-shield.svg`, `icon-users.svg`, `icon-clock.svg` for the trust-bar block
- Registered `icon-search.svg` for the service-hero block
- All icons exposed via `window.imagewizeIcons` for editor display and `imagewize/theme-icon` binding for frontend

### Technical

**CLAUDE.md — Documentation Condensed:**
- Removed Theme Overview section (redundant with project-level docs)
- Condensed Development Commands, Block Philosophy, Creating Blocks, Architecture, and Common Tasks sections
- Added dedicated section for flex + pseudo-element on contenteditable elements (critical editor gotcha)
- Documented `width`/`height` attribute block validation failure for `core/image` blocks
- Updated migrated blocks list to include `imagewize/trust-bar`
- Condensed WooCommerce product content color guidance with cleaner code examples",

## [2.6.0] - 2026-04-03

### Added

**Expect List Block (`imagewize/expect-list`):**
- New dark-background block for trust-building "What to Expect" sections on service pages
- Vertical list layout with icon dot (blue circle), item title, and description per row
- Pre-populated template with four items: developer-first approach, async communication, no lock-in, transparent pricing
- Full-width support with zero margin defaults; responsive padding at mobile (≤640px)

**Icon Grid Block (`imagewize/icon-grid`):**
- New responsive auto-fit grid block for SEO audit / feature checklist sections
- Eyebrow label, H2 heading, lead paragraph, and 8-item icon+text grid
- CSS `auto-fit / minmax(240px, 1fr)` layout collapses to single column on mobile
- Hover effect: subtle box-shadow and blue border-color transition on item cards
- Uses `imagewize/theme-icon` block binding for all 8 icons

**Service Detail Cards Block (`imagewize/service-blocks`):**
- New block for stacked service cards with numbered heading, description, and checklist
- Supports wide/full alignment; reusable across service pages

**Theme Icon Block Binding System (`imagewize/theme-icon`):**
- Registered new `imagewize/theme-icon` block bindings source in `app/setup.php`
- PHP callback resolves the current Vite asset URL at render time via `Vite::asset()`, eliminating broken icon URLs after rebuilds
- `window.imagewizeIcons` map injected via `enqueue_block_editor_assets` so editors see correct icons immediately after block insertion
- Covers 14 icons across icon-grid and feature-cards blocks

**New SVG Icons:**
- Added 8 new theme icons to `resources/images/icons/`: `icon-bar-chart.svg`, `icon-chat.svg`, `icon-code.svg`, `icon-copy.svg`, `icon-link.svg`, `icon-list.svg`, `icon-map.svg`, `icon-x-circle.svg`
- All icons use brand blue (`#017cb6`) stroke, 28×28 viewport

### Changed

**Feature Cards Block — Icon Binding Migration:**
- Replaced direct Vite SVG imports (`import iconFse from '...'`) with `window.imagewizeIcons` lookups
- Each `core/image` in the InnerBlocks template now carries `metadata.bindings.url` pointing to `imagewize/theme-icon`
- Fixes icon 404s that occurred after every production build due to Vite content-hash filename changes

### Technical

**Block API Version Upgrades:**
- `HeroBlock.php` and `Navigation.php` both set to `apiVersion = 3`

**block.json Cleanup — Remove Redundant `editorScript`:**
- Removed `"editorScript": "file:./index.js"` from `case-studies`, `elayne-hero`, and `feature-cards` block.json files
- Entry is auto-resolved by the block registration system; explicit declaration was redundant and potentially duplicated script loading

**CLAUDE.md Documentation:**
- Added comprehensive section on the SVG icon / block binding pattern
- Documents why direct Vite imports break on rebuild, how `imagewize/theme-icon` solves it, and step-by-step instructions for adding new icons to future blocks
- Removed `editorScript` from the block.json standards example to match updated convention",

## [2.5.1] - 2026-03-28

### Technical

**Build Tool Updates:**
- Updated `esbuild` from 0.27.3 to 0.27.4 across all platform-specific packages
- Updated `rollup` from 4.59.0 to 4.60.0 across all platform-specific packages

**CSS Framework Updates:**
- Updated `tailwindcss` and all `@tailwindcss/*` packages from 4.2.1 to 4.2.2
- Updated `lightningcss` from 1.31.1 to 1.32.0
- `@tailwindcss/vite` now supports Vite 8 in peer dependencies

**WordPress Package Updates:**
- Updated `@wordpress/dependency-extraction-webpack-plugin` from 6.40.0 to 6.42.0
- Updated `@wordpress/element` from 6.40.0 to 6.42.0
- Updated `@wordpress/escape-html` from 3.40.0 to 3.42.0
- Updated `@wordpress/primitives` from 4.40.0 to 4.42.0

**Other Dependency Updates:**
- Updated `@babel/runtime` from 7.28.6 to 7.29.2
- Updated `@roots/vite-plugin` from 1.2.3 to 1.3.1
- Updated `@types/node` from 25.3.3 to 25.5.0
- Updated `baseline-browser-mapping` from 2.10.0 to 2.10.11",

## [2.5.0] - 2026-03-23

### Added
- **Feature Cards Block** (`imagewize/feature-cards`): Six feature highlight cards with SVG icons, hover effects, and a section header. Full-width block with InnerBlocks approach

### Changed
- **sage-native-block**: Bumped package requirement from `^2.0.0` to `^2.1.0`

## [2.4.0] - 2026-03-22

### Added
- **Elayne Hero Block** (`imagewize/elayne-hero`): Full-width hero section for the Elayne theme landing page with gradient background, eyebrow text, large heading, lead paragraph, dual CTA buttons, and a three-column metrics row (100+ Block Patterns, 100% FSE Ready, PHP 8.3 Supported). Built with InnerBlocks for full editor control
- **No-Header Page Template**: Added `template-no-header.blade.php` — a page template that omits the site header, useful for standalone landing pages
- **Elayne theme documentation**: Added `docs/nynaeve/elayne-page/` with implementation guides, HTML pattern references, and the `ELAYNE-HERO-IMPLEMENTATION.md` guide
- **Elayne SVG icon assets**: Added block icons and feature icons under `resources/images/icons/elayne/` for use in the Elayne theme landing page patterns

### Changed
- **Navigation padding**: Reduced vertical padding from `py-6` to `py-1` for a more compact header
- **Page Heading Blue block**: Margin now reset via `block.json` default `style` attribute instead of CSS hack, giving users control over spacing via the editor

### Fixed
- **Elayne Hero padding**: Corrected inner padding for the hero block
- **Elayne Hero block patterns count**: Updated metrics stat from 47+ to 100+

## [2.3.5] - 2026-03-08

### Fixed
- **Code & Pre Block Styling**: Added styling for bare `<pre>` tags (legacy post content) to match WordPress `.wp-block-code` and `.wp-block-preformatted` blocks — rounded gray box, Menlo font, and `whitespace-pre-wrap` so long lines fold within the container instead of causing horizontal overflow
- **Quote Block Styling**: Added styles for `.wp-block-quote` (left border, italic) and `.wp-block-pullquote` (centered with top/bottom borders) which previously had no theme styling

## [2.3.4] - 2026-03-04

### Added
- **Mistral Vibe AI Integration**: Added `.vibe/config.toml` and `.vibe/prompts/claude.md` with project-specific instructions for working with Mistral Vibe AI agent

## [2.3.3] - 2026-03-03

### Added
- **Mistral Vibe AI Integration**: Added `.vibe/config.toml` and `.vibe/prompts/claude.md` with project-specific instructions for working with Mistral Vibe AI agent

## [2.3.2] - 2026-03-03

### Added
- **Mistral Vibe AI Integration**: Added `.vibe/prompt.md` with project-specific instructions for working with Mistral Vibe AI agent

## [2.3.1] - 2026-03-01

### Fixed
- **Search Overlay Close Button**: Moved close button outside `.search-overlay-inner` to sit directly inside `.search-overlay`, ensuring it is visible and positioned above the inner content area
- **Search Overlay Close Button Position**: Adjusted `top` offset from `-2.5rem` to `3rem` so the close button renders within the visible overlay area

## [2.3.0] - 2026-03-01

### Added
- **Navigation Search Overlay**: Added a full-screen search overlay triggered by a magnifier icon in the navigation bar
  - Search icon (SVG, stroke-width 2.5 for legibility) added to the desktop nav beside social icons, and as a standalone mobile toggle
  - Overlay covers the full viewport with a dark semi-transparent backdrop (`rgba(10,10,10,0.96)`)
  - Centered search form with an underline-style input and submit icon; uses standard WordPress `GET ?s=` search
  - Closes on backdrop click, close button (×), or `Escape` key; auto-focuses input on open; locks body scroll while open
  - Accessible: `role="dialog"`, `aria-modal`, `aria-label`, visually hidden `<label>`, and keyboard-navigable

- **Search Results Page Styling**: Redesigned the search results page for readability and visual polish
  - Results wrapped in a centred `max-w-4xl` container with consistent vertical padding
  - Each result separated by a subtle border divider
  - Titles styled with theme colour and hover transition to primary blue
  - Entry meta (date/author) rendered in muted gray; links inherit muted colour
  - Page-type badge (amber) shown for non-post results (pages, products, etc.)
  - "Read more →" link with animated arrow per result
  - Posts navigation links styled to match theme

### Fixed
- **Navigation**: Added missing `</nav>` closing tag in the navigation component template

## [2.2.3] - 2026-02-27

### Fixed
- **Page Heading Blue Block**: Added `overflow-wrap: break-word` and `word-break: break-word` to all heading levels (`h1`–`h6`) inside `.page-heading-blue__content` to prevent long words (e.g. "WooCommerce") from overflowing the container on mobile viewports

## [2.2.2] - 2026-02-26

### Added
- **Color Palette Expansion**: Added two new colors to `theme.json` and `tailwind.config.js`
  - `accent-orange` (`#f97316`) — warm orange used for vibrant sections such as client reviews; now an official design token available in the block editor color picker
  - `dark` (`#1a2332`) — dark blue-gray used for navigation dropdowns and footer; now usable anywhere via the editor palette
- Both colors are registered as WordPress preset CSS variables (`--wp--preset--color--accent-orange`, `--wp--preset--color--dark`) and as Tailwind utilities (`bg-accent-orange`, `text-dark`, etc.)

### Fixed
- **Front Page Template**: Replaced Tailwind utility `bg-orange-500` with `bg-accent-orange` in `content-front-page.blade.php` so the reviews section background resolves through the theme token rather than a raw Tailwind default

## [2.2.1] - 2026-02-26

### Fixed
- **Block Inserter Previews**: Added missing `"example": {}` property to four blocks that showed no preview when hovering their icon in the block inserter
  - `imagewize/cta-columns` — [block.json](resources/js/blocks/cta-columns/block.json)
  - `imagewize/multi-column-content` — [block.json](resources/js/blocks/multi-column-content/block.json)
  - `imagewize/two-column-card` — [block.json](resources/js/blocks/two-column-card/block.json)
  - `imagewize/page-heading-blue` — [block.json](resources/js/blocks/page-heading-blue/block.json)
  - Without this property WordPress skips the preview panel entirely; an empty object `{}` is sufficient for WordPress to render a preview using the block's default attributes

### Documentation
- **CLAUDE.md Block Standards**: Added `"example": {}` as a required field in the block.json configuration checklist, with explanation of why it is needed; also added it to the example block.json snippet

## [2.2.0] - 2026-02-25

### Added
- **Case Studies Block**: New portfolio grid block (`imagewize/case-studies`) for showcasing client work
  - Asymmetric grid layout: featured card (spanning 2 columns) + secondary cards in a 3-column grid
  - Two grid rows with configurable card arrangements (`case-studies-grid` and `case-studies-grid-2`)
  - Custom attributes: `eyebrow`, `title`, and `subtitle` fields editable via Inspector Controls
  - Per-card metadata: case number, tag/category, client name, project title, description, feature list, and CTA link
  - Frontend JavaScript (`view.js`) for hover animations and full-card click handling
    - Cards with a link (`case-link a[href]`) get a `has-link` class and are made fully clickable
    - Click handler guards against double-firing when the anchor itself is clicked
    - Cursor changes to pointer only on cards that have a link set
  - Full-width default alignment (`align: "full"`) with tertiary background
  - Supports wide/full alignment, anchor, spacing (margin, padding, blockGap), and color controls
  - Responsive styles with grid collapsing to a single column on mobile
  - **Files added**:
    - [block.json](resources/js/blocks/case-studies/block.json)
    - [index.js](resources/js/blocks/case-studies/index.js)
    - [editor.jsx](resources/js/blocks/case-studies/editor.jsx)
    - [save.jsx](resources/js/blocks/case-studies/save.jsx)
    - [style.css](resources/js/blocks/case-studies/style.css)
    - [editor.css](resources/js/blocks/case-studies/editor.css)
    - [view.js](resources/js/blocks/case-studies/view.js)

## [2.1.4] - 2026-02-24

### Fixed
- **WordPress 6.9.1 Block Style Dependency Error**: Added `should_load_separate_core_block_assets` filter to disable on-demand block asset loading for classic themes
  - WordPress 6.9 introduced on-demand block style loading; 6.9.1 added strict dependency validation that fires `_doing_it_wrong()` when `block-style-variation-styles` is registered before `global-styles` in classic themes
  - Acorn's error handler caught this as a fatal error screen on pages with block style variations (e.g. `/resources/`)
  - Follows official Sage resolution from [roots/sage#3279](https://github.com/roots/sage/pull/3279) and [core.trac.wordpress.org/ticket/61965](https://core.trac.wordpress.org/ticket/61965)
  - **Files modified**:
    - [app/setup.php](app/setup.php) — added `add_filter('should_load_separate_core_block_assets', '__return_false')`

### Changed
- **Dependencies**: Updated Composer dependencies to latest versions
  - `illuminate/*`: v12.38.1 → v12.52.0 (Laravel framework components)
  - `illuminate/reflection`: v12.52.0 (new package added)
  - `symfony/*`: v7.3.x → v7.4.x / v8.0.x (Symfony framework components)
  - `log1x/navi`: v3.1.1 → v3.1.2
  - `imagewize/sage-native-block`: v2.0.1 → v2.0.2
  - `blade-ui-kit/blade-icons`: 1.8.0 → 1.9.0
  - `nesbot/carbon`: 3.10.3 → 3.11.1
  - `laravel/pint`: v1.25.1 → v1.27.1
  - `laravel/prompts`: v0.3.7 → v0.3.13
  - `monolog/monolog`: 3.9.0 → 3.10.0
  - `php-stubs/wordpress-stubs`: v6.8.3 → v6.9.1
  - `brick/math`, `ramsey/uuid`, `vlucas/phpdotenv`, and other minor package updates

## [2.1.3] - 2026-02-23

### Changed
- **Navigation — Social Icons**: Replaced Facebook icon with Mastodon icon in the header navigation
  - Removed Facebook link (`facebook.com/imagewize`) and `x-css-facebook` icon component
  - Added Mastodon link (`mastodon.social/@jfrumau`) using `x-fab-mastodon` from `blade-fontawesome`
  - Added `rel="me"` attribute for Mastodon profile verification
  - **Files modified**:
    - [navigation.blade.php](resources/views/components/navigation.blade.php)

## [2.1.2] - 2026-02-22

### Changed
- **Entry Meta — Layout Refinement**: Improved entry meta bar layout for better responsive wrapping and visual clarity
  - Outer container now uses `flex-wrap` with `gap-x-2 gap-y-1` instead of `space-x-2 flex-nowrap` for proper multi-line reflow on narrow viewports
  - Date, bullet separator, and author are grouped in an inner `flex-nowrap` span to prevent the group from splitting mid-element
  - Category separator changed from a plain bullet (`•`) to a tag/label SVG icon for clearer visual distinction
  - Category icon and link wrapped in `flex items-center gap-x-1` for correct vertical alignment
  - **Files modified**:
    - [entry-meta.blade.php](resources/views/partials/entry-meta.blade.php)

## [2.1.1] - 2026-02-21

### Changed
- **Link Styling Refactor**: Rewrote content-area link CSS using TT25 (Twenty Twenty-Five) approach
  - Added global `@layer base` rule for `text-decoration-thickness: 1px` and `text-underline-offset: 0.15em` — utilities still win
  - Content area links (`.e-content`, `.entry-content`, `.post-content`, `.page-content`, `.prose`, `.wp-block-post-content`) now use `color: var(--color-primary)` without `!important`, letting WordPress utilities override when needed
  - Removed `text-decoration: none !important` from content links — browser default underlines are preserved
  - Removed overly broad selectors (`article .e-content a`, `.entry-summary a`, `.wp-block-group a`) that caused unintended overrides
  - Added explicit suppression of underlines for navigational/decorative contexts: `.entry-title a`, `.entry-summary a`, `#menu a`, `footer a`
  - Added `#logo a` rule to suppress underline and enforce white color against WordPress inline styles
  - Removed duplicate `footer a` and `#menu a` declarations, consolidated into single rules
  - Removed `.e-content` spacing rules (replaced by `space-y-3` utility on the content wrapper)
  - **Files modified**:
    - [app.css](resources/css/app.css) — Link styling section rewritten

- **Code Block Utilities**: Updated deprecated Tailwind utility classes
  - `break-words` → `wrap-break-word` in `code` and `pre > code` selectors
  - **Files modified**:
    - [app.css](resources/css/app.css)

- **WooCommerce Quantity Input**: Replaced deprecated `py-[13px]` and `sm:max-w-[118px]` arbitrary values with Tailwind 4 equivalents (`py-3.25`, `sm:max-w-29.5`)
  - **Files modified**:
    - [app.css](resources/css/app.css)

- **WooCommerce Gallery**: Replaced `aspect-[4/5]` with `aspect-4/5` (Tailwind 4 syntax)
  - **Files modified**:
    - [app.css](resources/css/app.css)

- **Single Post Content**: Added `space-y-3` class to `.e-content` wrapper for consistent vertical spacing between content blocks (replaces removed per-element `mb-3` rules)
  - **Files modified**:
    - [content-single.blade.php](resources/views/partials/content-single.blade.php)

- **theme.json**: Removed redundant top-level `typography.textDecoration: none` from elements — the rule is already set inside `link` element styles
  - **Files modified**:
    - [theme.json](theme.json)

### Added
- **Entry Meta — Category Display**: Single post pages now show the primary category in the entry meta bar alongside the author
  - Category link appears after author name, separated by a bullet (`•`)
  - Only rendered on single post views (`is_single()`)
  - Styled with `hover:text-indigo-600 transition-colors` for consistent interactive feedback
  - **Files modified**:
    - [entry-meta.blade.php](resources/views/partials/entry-meta.blade.php)

## [2.1.0] - 2026-02-14

### Added
- **Navigation Nested Dropdowns**: Implemented multi-level menu support for unlimited nesting depth
  - **Recursive Menu Component**: Created `menu-item.blade.php` component that recursively renders itself for nested children
  - **Mobile Accordion**: Enhanced checkbox-based accordion to support nested expansion (parent + child checkboxes both checked = both levels expand)
  - **Desktop Hover Chain**: Implemented cascading hover selectors for unlimited nesting:
    - Level 1 dropdowns: `.group:hover > .submenu-list`
    - Level 2 dropdowns: `.group:hover > .submenu-list .group:hover > .submenu-list`
    - Level 3+: `.group:hover > .submenu-list .group:hover > .submenu-list .group:hover > .submenu-list`
  - **Positioning Strategy**:
    - First-level dropdowns display **below** parent menu items
    - Second-level+ dropdowns display to the **right** of parent items
    - No gap between parent and nested dropdowns (margin-left: 0)
  - **Chevron Direction Control**: Added `data-level` attribute to chevrons for proper rotation:
    - Level 0 (top-level): rotates down (0deg) → up (180deg) on hover
    - Level 1+ (nested): always points right (-90deg rotation)
  - **Z-Index Management**: Progressive z-index values (50, 60, 70) for proper layering
  - **Overflow Visibility**: Nested dropdowns can extend outside parent containers (overflow: visible)
  - **Background & Shadow**: Ensured nested dropdowns inherit proper styling (bg-neutral-900, shadow-lg)
  - **Text Color**: Dropdown menu links display in white for dark background contrast
  - **Hover Color Changes**: Added hover color effects for dropdown menu items at different nesting levels:
    - Level 1 dropdown items: hover background color changes to `bg-neutral-800`
    - Level 2 dropdown items: hover background color changes to `bg-neutral-700`
    - Level 3+ dropdown items: hover background color changes to `bg-neutral-600`
    - Provides visual feedback and depth indication for nested menu structures
  - **Impact**: Users can now create unlimited menu nesting levels (e.g., RESOURCES → Themes → Nynaeve Theme → Sub-themes)
  - **Files modified**:
    - [menu-item.blade.php](resources/views/components/menu-item.blade.php) - New recursive component
    - [navigation.blade.php](resources/views/components/navigation.blade.php) - Simplified to use recursive component
    - [app.css](resources/css/app.css) - Enhanced CSS for nested dropdowns (lines 760-820)

### Changed
- **Navigation Architecture**: Refactored from inline menu rendering to component-based architecture
  - **Before**: Menu items rendered inline with duplicate code for each level
  - **After**: Single recursive `menu-item.blade.php` component handles all nesting levels
  - **Benefits**: Cleaner code, easier maintenance, unlimited nesting support, DRY principles
  - **Impact**: Reduced ~70 lines of duplicated code to ~72 lines of reusable component
- **Dropdown Background Colors**: Improved visual distinction between header and dropdown menus
  - **Color**: Changed from `neutral-900` (black) to custom `dropdown-bg: '#1a2332'` (dark blue-gray)
  - **Visual Polish**: Added rounded corners (`lg:rounded-sm`) and box shadows to all dropdown levels
  - **Consistency**: Ensured all dropdown items have identical solid background colors across all nesting levels
  - **Brand Connection**: Blue-gray tone provides subtle brand alignment while maintaining readability
  - **Border Removal**: Removed all borders from dropdown menu items, including active menu underlines
  - **Files modified**:
    - [tailwind.config.js](tailwind.config.js#L32) - Added `dropdown-bg` custom color
    - [menu-item.blade.php](resources/views/components/menu-item.blade.php#L65) - Changed to `lg:bg-dropdown-bg`
    - [app.css](resources/css/app.css#L790-L832) - Updated dropdown background colors, styling, and border removal

## [2.0.31] - 2026-02-14

### Changed
- **Block Margin Reset**: Added default margin reset to three custom blocks for cleaner layouts
  - **Page Heading Blue Block** (`imagewize/page-heading-blue`): Added `margin-top: 0; margin-bottom: 0;` to eliminate default WordPress block spacing
  - **Two Column Card Block** (`imagewize/two-column-card`): Added margin reset to prevent gaps between full-width sections
  - **CTA Block Blue** (`nynaeve/cta-block-blue`): Added margin reset for flush section boundaries
  - **Impact**: Blocks now sit flush against each other by default, eliminating unwanted gaps between sections
  - **User Control**: Users can still add custom margins via WordPress block editor "Dimensions" panel if needed
  - **Why this approach**: Block-level CSS provides clean defaults while preserving user customization options
  - Files modified:
    - [page-heading-blue/style.css](resources/js/blocks/page-heading-blue/style.css#L12-L14)
    - [two-column-card/style.css](resources/js/blocks/two-column-card/style.css#L6-L8)
    - [cta-block-blue/style.css](resources/js/blocks/cta-block-blue/style.css#L9-L11)

## [2.0.30] - 2026-02-12

### Fixed
- **CTA Block Blue**: Fixed critical button styling and hover effect bugs introduced in v2.0.29
  - **Root cause**: January 30 refactor removed `has-hover-background` hover styles from CSS but JavaScript still generates those classes
  - **Button text color locked**: Removed `!important` flags that prevented WordPress color picker from working
  - **Text color inheritance**: Changed forced white color to `color: inherit` allowing WordPress controls to work
  - **Missing frontend hover styles**: Re-added `.has-hover-background` styles to `style.css` (were only in `editor.css`)
  - **Custom hover colors now work**: Button hover backgrounds respect editor-configured colors on frontend
  - **Impact**: Button text colors are fully editable, custom hover effects display correctly, WordPress color controls work as expected
  - Files modified:
    - [style.css](resources/js/blocks/cta-block-blue/style.css) - Removed `!important`, restored hover styles, fixed color inheritance

### Changed
- **Pricing Block**: Converted from Columns layout to Grid layout for proper responsive behavior
  - Changed from `core/columns` to `core/group` with `layout: { type: 'grid', minimumColumnWidth: '19rem' }`
  - **Why**: Columns block goes 3→3→1 (cramped on tablets), Grid goes 3→2→1 (proper responsive breakpoints)
  - Complex pricing cards with nested content need 19rem minimum to prevent excessive whitespace on desktop
  - Automatic responsive adjustment: 3 columns (desktop) → 2 columns (tablet) → 1 column (mobile)
  - Updated CSS to support grid layout: changed selectors from `.wp-block-column` to `.is-layout-grid > .wp-block-group`
  - Added flexbox rules to ensure cards fill height and buttons stick to bottom of each card
  - Follows grid layout standards documented in `docs/elayne/GRID-LAYOUT-STANDARDS.md`
  - Files modified:
    - [editor.jsx](resources/js/blocks/pricing/editor.jsx) - Columns to Grid conversion with minimumColumnWidth
    - [style.css](resources/js/blocks/pricing/style.css) - Updated selectors for grid layout, card height management

## [2.0.29] - 2026-01-30

### Changed
- **Color System Refactor**: Migrated from Tailwind default colors to theme-only colors
  - Changed Tailwind config to replace default colors instead of extending them
  - Set `disableTailwindColors: true` in Vite config to prevent Tailwind defaults in theme.json
  - Enabled custom color picker in theme.json (`color.custom: true`)
  - **Impact**: Color picker now shows only theme colors, eliminating 140+ unused Tailwind defaults

- **CTA Block Blue**: Updated to use semantic theme colors instead of hardcoded Tailwind colors
  - Background color: `sky-600` → `primary`
  - Text color: `white` → `base`
  - Button background: `sky-700` → `primary-dark`
  - Added explicit color CSS variables to block template for better color inheritance
  - Added comprehensive text color rules to ensure all headings and paragraphs display in white
  - Simplified button hover effect using `filter: brightness(0.85)` for consistency
  - Removed custom `has-hover-background` class in favor of universal hover behavior
  - Files modified:
    - [block.json](resources/js/blocks/cta-block-blue/block.json#L39) - Default background color
    - [editor.jsx](resources/js/blocks/cta-block-blue/editor.jsx) - Template colors with CSS variables
    - [style.css](resources/js/blocks/cta-block-blue/style.css) - Text color inheritance and button hover
    - [tailwind.config.js](tailwind.config.js#L18-L33) - Color system refactor
    - [theme.json](theme.json#L57) - Enable custom color picker
    - [vite.config.js](vite.config.js#L25) - Disable Tailwind default colors

## [2.0.28] - 2026-01-23

### Fixed
- **Pricing Badge Wrap**: Prevented the "MOST POPULAR" label from splitting across lines on small screens
  - Allowed the badge/title flex group to wrap on mobile while keeping the badge text on a single line
  - Files modified:
    - [style.css](resources/js/blocks/pricing/style.css#L27)

## [2.0.27] - 2026-01-23

### Fixed
- **Navigation Alignment**: Fixed vertical alignment of logo and social icons after adding desktop chevrons
  - **Root cause**: Adding chevrons in v2.0.26 inadvertently affected vertical alignment of logo and icons
  - Logo and social icons (Facebook, GitHub) appeared lower than navigation menu items
  - **Solution**: Added `lg:mb-5` (20px bottom margin) to both logo and social icons containers
  - Bottom margin pushes elements up in flexbox with `items-center`, compensating for menu items' `py-2` padding
  - **Impact**: Logo, navigation menu items, and social icons now properly aligned at visual center
  - Files modified:
    - [navigation.blade.php](resources/views/components/navigation.blade.php#L17) - Added `lg:mb-5` to logo div
    - [navigation.blade.php](resources/views/components/navigation.blade.php#L104) - Added `lg:mb-5` to social icons div

## [2.0.26] - 2026-01-23

### Added
- **Navigation Chevrons**: Added chevron indicators to all menu items with dropdowns
  - **Desktop Navigation**: Chevrons now visible next to parent menu items (e.g., "SERVICES")
  - **Mobile Navigation**: Chevrons remain functional for accordion-style submenu toggles
  - **Visual Feedback**:
    - Chevron points down (↓) when dropdown is closed (default state)
    - Chevron rotates to point up (↑) when dropdown is open (180deg rotation)
    - Smooth 500ms transition animation on rotation
  - **Desktop Behavior**: Chevron rotates on hover, visual indicator only (`pointer-events: none`)
  - **Mobile Behavior**: Chevron is clickable/tappable to toggle submenu accordion
  - **Impact**: Significantly improved UX - users can now see which menu items have dropdowns before interacting
  - Files modified:
    - [navigation.blade.php](resources/views/components/navigation.blade.php#L56-L68) - Added chevron SVG with proper classes
    - [app.css](resources/css/app.css#L745-L772) - Added chevron rotation CSS for mobile and desktop

## [2.0.25] - 2026-01-23

### Fixed
- **404 Page Mobile Layout**: Fixed search button layout and text color visibility issues
  - **Search Form Responsive Layout**: Changed search form from horizontal to vertical layout on mobile
    - Added `flex-col sm:flex-row` classes to stack search input and button on mobile
    - Search button now appears below input field on mobile devices instead of cramped side-by-side
    - Desktop maintains original horizontal layout (side-by-side)
  - **404 Heading Color**: Fixed "404" text visibility against gradient background
    - Changed from `text-main` (white) to inline style with `var(--wp--preset--color--primary)`
    - Inline style overrides global `h1 { color: #fff; }` CSS rule
    - "404" text now displays in primary color (blue) instead of hard-to-see white
  - **Impact**: Much better mobile UX with proper search button placement, improved text readability

## [2.0.24] - 2026-01-23

### Changed
- **404 Page Redesign**: Complete visual overhaul of 404 error page ([404.blade.php](resources/views/404.blade.php))
  - **Custom Robot Illustration**: Replaced generic error message with confused robot SVG illustration
    - X-mark eyes indicating error state
    - Sad/confused mouth expression
    - Floating question marks around robot
    - Antenna, body, control panel, and arms
    - Uses theme primary color with 80% opacity
  - **Improved Layout & Typography**:
    - Friendly conversational messaging: "Oops! This page seems to have wandered off..."
    - Clear visual hierarchy with large 404 heading
    - Gradient background from tertiary to base color
  - **Enhanced Search Experience**:
    - Large, prominent search bar with visible border (border-dark)
    - Separated input and button (no overlap) using flexbox layout
    - Focus states with primary color ring
    - Better spacing and padding for improved usability
  - **Quick Navigation Cards**:
    - Three helpful links: Home, Services, Contact Us
    - SVG icons for each card with hover scale effect
    - Card hover effects: border color change to primary, shadow lift
    - Responsive grid layout (stacks on mobile)
    - Correct URLs: Services → `/#our-services`, Contact → `/contact-us/`
  - **Impact**: Much improved user experience compared to plain error page, better engagement and navigation

## [2.0.23] - 2025-12-24

### Changed
- **Security Updates**: Updated npm dependencies to address Dependabot alerts
  - **Vite**: Updated from 6.3.6 to 6.4.1 - Fixes CVE for `server.fs.deny` bypass vulnerability on Windows (Moderate severity)
  - **Esbuild**: Updated from 0.25.10 to 0.25.12 (all platform-specific binaries)
  - **Rollup**: Updated from 4.53.x to 4.54.0 (all platform-specific binaries)
  - **@roots/vite-plugin**: Updated to 1.2.3
  - **@tailwindcss/vite**: Updated to 4.1.18
  - Removed 6 obsolete packages
  - **Impact**: `npm audit` now shows 0 vulnerabilities
  - **Note**: `node-tar` alert was for a package not in dependency tree (likely removed as unused transitive dependency)

## [2.0.22] - 2025-12-06

### Added
- **Product Detail Field Groups**: New ACF fields for Features, What's Included, and Pricing Details registered in [app/setup.php](app/setup.php#L203) and rendered as accordion sections on single product pages.
- **Automation Guidance**: Added theme-specific agent docs ([AGENTS.md](AGENTS.md), [CLAUDE.md](CLAUDE.md)) covering structure, commands, block standards, and Trellis VM workflows.

### Changed
- **Single Product Layout Refresh**: Rebuilt WooCommerce single product template ([content-single-product.php](resources/views/woocommerce/content-single-product.php)) with a simplified hero (title/price/category), streamlined image rendering, short description, and ACF-driven accordion for detailed product info.
- **Product Typography Override**: Enforced dark text color for headings and paragraphs within product content areas in [resources/css/app.css](resources/css/app.css#L768) to keep product pages readable when block color classes are applied.

## [2.0.21] - 2025-12-03

### Changed
- **Documentation Cleanup**: Removed references to deleted documentation files in README.md
  - Removed references to `docs/DEV.md`, `docs/BLOCKS.md`, `docs/WOOCOMMERCE.md`, and `docs/PATTERN-TO-NATIVE-BLOCK.md`
  - Documentation section now only lists existing files: CLAUDE.md and CHANGELOG.md
  - Simplified documentation structure for clearer navigation

## [2.0.20] - 2025-12-03

### Changed
- **WordPress Compatibility**: Updated "Tested up to" from 6.6 to 6.9 in [style.css](style.css#L11)
  - Main site upgraded to WordPress 6.9
  - Theme verified compatible with WordPress 6.9

## [2.0.19] - 2025-12-03

### Changed
- **Feature List Grid Block**: Reduced vertical padding for better page spacing
  - Changed `padding` from `5rem 0` (80px) to `2rem 0` (32px) in [style.css](resources/js/blocks/feature-list-grid/style.css#L6)
  - **Impact**: Improves page flow and reduces excessive whitespace between sections
  - Resources page reduced from 7,385px to ~6,800px height (~8% shorter)
  - More professional, scannable layout with balanced spacing

## [2.0.18] - 2025-11-26

### Fixed
- **Button Hover Filter**: Fixed React warning "Cannot update component during render"
  - **Root cause**: `setAttributes()` was being called directly during render phase (line 70-74)
  - Wrapped state update in `useEffect` hook to comply with React rules
  - **Impact**: Eliminates console warnings and prevents potential editor instability
  - Fixed in [button-hover-filter.jsx](resources/js/blocks/cta-block-blue/extends/button-hover-filter.jsx#L71-L78)
  - **Note**: This was causing carousel images to appear broken in editor after rebuild

### Changed
- **Carousel Block**: Added Adaptive Height feature for better slide height handling
  - Added `adaptiveHeight` attribute to [block.json](resources/js/blocks/carousel/block.json#L99-L102)
  - Added "Adaptive Height" toggle control in block editor settings panel
  - Slick Slider now automatically adjusts carousel height to match current slide
  - Useful for slides with varying content amounts or different image aspect ratios
  - Updated [editor.jsx](resources/js/blocks/carousel/editor.jsx#L226-L231) with new control
  - Updated [save.jsx](resources/js/blocks/carousel/save.jsx#L37) to pass setting to Slick
  - Synced improvement from Moiraine demo blocks implementation

## [2.0.17] - 2025-11-24

### Fixed
- **Speed Optimization: Hero Image Eager Loading** ([HeroBlock.php:181-198](app/Blocks/HeroBlock.php#L181-L198))
  - Changed hero desktop image from `loading="lazy"` to `loading="eager"`
  - Added `fetchpriority="high"` attribute to prioritize LCP image download
  - **Root cause**: Lazy loading the LCP (Largest Contentful Paint) image caused 2,360ms "Resource load delay"
  - Browser was waiting to determine if image was in viewport before loading
  - **Impact**: ~2+ seconds LCP improvement expected

### Added
- **Speed Optimization: Font Preloading** ([setup.php:400-436](app/setup.php#L400-L436))
  - Added preload hints for Open Sans regular (400) and semibold (600) fonts
  - Fonts are preloaded early in `<head>` before CSS parsing begins
  - Uses Vite manifest to resolve hashed font filenames
  - **Root cause**: CLS (Cumulative Layout Shift) of 0.602 caused by late font loading
  - When Open Sans loaded after initial render, text reflowed and shifted layout
  - **Impact**: CLS reduction expected (target < 0.1)

### Documentation
- Updated `docs/nynaeve/SPEED-TWEAKS.md` with new optimizations 8, 9, and 10

## [2.0.16] - 2025-11-24

### Added
- **Speed Optimization: Expanded Async CSS Loading** ([filters.php:85-129](app/filters.php#L85-L129))
  - Added WordPress core `wp-block-library` (15.7 KiB) to async loading
  - Added all 15 custom Imagewize block styles to async loading
  - Fixed `brands-styles` handle (was incorrectly `wc-brands-styles`)
  - **Impact**: ~300-400ms render-blocking time savings

### Fixed
- **WooCommerce Shop Grid Layout**: Fixed critical bug where shop page showed 2 columns instead of 4
  - **Root cause**: `woocommerce-smallscreen` CSS has `media='only screen and (max-width: 768px)'`
  - Using `preg_replace` to change ANY media query to `print` then swap to `all` broke responsive behavior
  - Mobile-only styles (2-column grid) were applying at ALL viewport sizes
  - **Solution**: Excluded `woocommerce-smallscreen` from async list, reverted to `str_replace` targeting only `media='all'`
  - **Lesson**: Never async-load stylesheets with specific media queries - it destroys their responsive behavior

### Documentation
- Updated `docs/nynaeve/SPEED-TWEAKS.md` with Phase 1 expansion details and critical warning about media queries

## [2.0.15] - 2025-11-24

### Added
- **Speed Optimization: Responsive Hero Images** ([HeroBlock.php:181-196](app/Blocks/HeroBlock.php#L181-L196), [setup.php:149-151](app/setup.php#L149-L151))
  - Added custom image sizes `hero-desktop` (600×348) and `hero-desktop-2x` (1200×696) for hero block
  - Hero block now uses `wp_get_attachment_image()` with automatic srcset generation
  - Browser loads appropriately sized image based on display and viewport
  - **Impact**: ~50 KiB savings on standard displays, ~20 KiB on retina (from 69.8 KiB original)
  - **Note**: Run `wp media regenerate --only-missing` after deploying to create new sizes

### Changed
- Updated `hero-block.blade.php` to use responsive `$desktop_image_html` with URL fallback for preview mode

### Documentation
- Updated `docs/nynaeve/SPEED-TWEAKS.md` with Optimization 7 implementation details

## [2.0.14] - 2025-11-24

### Added
- **Speed Optimization: Async CSS Loading** ([filters.php:77-110](app/filters.php#L77-L110))
  - Makes non-critical stylesheets non-render-blocking using `media='print' onload` technique
  - Applies to classic WooCommerce styles, WooCommerce Blocks styles, and Slick carousel CSS
  - **Impact**: Unblocks render on pages that use these styles
  - Browser loads CSS without blocking first paint, then swaps to `media='all'` on load

### Documentation
- Created `docs/nynaeve/SPEED-TWEAKS.md` - Comprehensive speed optimization guide with 6 optimization strategies

## [2.0.13] - 2025-11-24

### Removed
- **WooCommerce Query Filter**: Removed the `query` filter entirely from `setup.php`
  - Filter was added to suppress harmless "Duplicate key" warnings in debug.log
  - Risk of bugs outweighs benefit of suppressing minor log noise
  - WooCommerce handles duplicate key errors gracefully without intervention

## [2.0.12] - 2025-11-24

### Fixed
- **Infinite Recursion Bug**: Fixed critical error caused by `query` filter in `setup.php`
  - **Root cause**: Filter called `$wpdb->query()` which triggered the same filter again, causing infinite recursion
  - **Error**: "Maximum call stack size reached. Infinite recursion?" in `class-wpdb.php`
  - **Solution**: Simplified filter to just return empty string for WooCommerce duplicate key queries
  - WooCommerce handles missing indexes gracefully, so queries don't need to be executed at all
  - Prevents stack overflow on all page loads

## [2.0.11] - 2025-11-22

### Fixed
- **REST API Cleanup**: Removed duplicate checkout route registration in `setup.php`
  - Deleted redundant `rest_api_init` hook (lines 424-443) that registered `/wc/store/v1/checkout` unconditionally
  - Quote mode checkout interception now only registered inside WooCommerce block when quote mode is active
  - Prevents potential REST API conflicts and reduces unnecessary hook registrations

## [2.0.10] - 2025-11-13

### Fixed
- **Navigation Menu**: Fixed Safari-specific rendering issue where menu items with submenus displayed double/triple underlines
  - **Root cause**: Conflicting `::after` pseudo-elements on menu items with children
    - Active indicator underline used `::after` (from Blade template)
    - Invisible hover bridge for dropdowns also used `::after` (from app.css line 212)
    - Both pseudo-elements competed, causing visual artifacts in Safari
  - **Solution**: Changed active indicator from `::after` to `::before` pseudo-element
  - Updated [navigation.blade.php](resources/views/components/navigation.blade.php) lines 32-34:
    - Changed all `lg:after:*` classes to `lg:before:*`
    - Added `lg:before:z-[48]` for proper stacking below hover bridge (z-index 49)
  - **Result**: Clean separation of concerns:
    - `::before` = Active page underline indicator (visible, neutral-600 background)
    - `::after` = Invisible hover bridge for dropdown menus (transparent)
  - Tested across Chrome, Firefox, and Safari - consistent rendering on all browsers

- **Navigation Text Wrapping**: Fixed Safari wrapping menu item text to multiple lines
  - Added `whitespace-nowrap` to navigation links (line 52)
  - Added `whitespace-nowrap` to flex container wrapper (line 43)
  - Prevents text from breaking into multiple lines in Safari's flex layout rendering
  - Menu items now display on single line consistently across all browsers

## [2.0.9] - 2025-11-13

### Changes

- Updated composer packages including security patches for several packages:
  - dragonmantank/cron-expression (v3.4.0 => v3.6.0)
  - illuminate/bus (v12.34.0 => v12.38.1)
  - illuminate/cache (v12.34.0 => v12.38.1)
  - illuminate/collections (v12.34.0 => v12.38.1)
  - illuminate/conditionable (v12.34.0 => v12.38.1)
  - illuminate/config (v12.34.0 => v12.38.1)
  - illuminate/console (v12.34.0 => v12.38.1)
  - illuminate/container (v12.34.0 => v12.38.1)
  - illuminate/contracts (v12.34.0 => v12.38.1)
  - illuminate/cookie (v12.34.0 => v12.38.1)
  - illuminate/database (v12.34.0 => v12.38.1)
  - illuminate/encryption (v12.34.0 => v12.38.1)
  - illuminate/events (v12.34.0 => v12.38.1)
  - illuminate/filesystem (v12.34.0 => v12.38.1)
  - illuminate/hashing (v12.34.0 => v12.38.1)
  - illuminate/http (v12.34.0 => v12.38.1)
  - illuminate/log (v12.34.0 => v12.38.1)
  - illuminate/macroable (v12.34.0 => v12.38.1)
  - illuminate/pipeline (v12.34.0 => v12.38.1)
  - illuminate/queue (v12.34.0 => v12.38.1)
  - illuminate/routing (v12.34.0 => v12.38.1)
  - illuminate/session (v12.34.0 => v12.38.1)
  - illuminate/support (v12.34.0 => v12.38.1)
  - illuminate/testing (v12.34.0 => v12.38.1)
  - illuminate/translation (v12.34.0 => v12.38.1)
  - illuminate/validation (v12.34.0 => v12.38.1)
  - illuminate/view (v12.34.0 => v12.38.1)
  - league/flysystem (3.30.0 => 3.30.2)
  - league/flysystem-local (3.30.0 => 3.30.2)
  - nunomaduro/termwind (v2.3.1 => v2.3.2)
  - php-stubs/wordpress-stubs (v6.8.2 => v6.8.3)
  - symfony/console (v7.3.4 => v7.3.6)
  - symfony/error-handler (v7.3.4 => v7.3.6)
  - symfony/finder (v7.3.2 => v7.3.5)
  - symfony/http-foundation (v7.3.4 => v7.3.7)
  - symfony/http-kernel (v7.3.4 => v7.3.7)
  - symfony/routing (v7.3.4 => v7.3.6)
  - symfony/service-contracts (v3.6.0 => v3.6.1)
  - symfony/translation-contracts (v3.6.0 => v3.6.1)
  - symfony/var-dumper (v7.3.4 => v7.3.5)

## [2.0.8] - 2025-10-29

### Changed
- **CTA Columns Block**: Major visual redesign with asymmetric card styling for better contrast and engagement
  - **Left Card**: Retained dark blue (`primary`) background with bright accent button (`primary-accent` background, `main` text)
  - **Right Card**: Changed to white (`base`) background with dark text and dark blue button (`primary` background, `base` text)
  - **Typography Improvements**:
    - Increased heading size from `2-xl` to `3-xl` for stronger visual impact
    - Tightened heading line-height from `1.3` to `1.2` for better hierarchy
    - Removed separator lines that were interrupting content flow
    - Increased spacing between heading and description (1rem → 1.5rem)
  - **Button Enhancements**:
    - Larger buttons with increased padding (1rem vertical, 2rem horizontal)
    - Increased font size to `lg` with font-weight `600` for better readability
    - Added distinct button classes (`cta-columns__buttons--accent`, `cta-columns__buttons--dark`) for targeted styling
  - **Visual Polish**:
    - Added subtle card shadows (0 4px 6px) for depth and elevation
    - Card hover effect: lifts 4px with enhanced shadow for interactivity
    - Button hover effects: lifts 2px with deeper shadow and brightness filter
    - Accent button brightens 10% on hover, dark button darkens 10%
    - Smooth 0.3s transitions on all interactive elements
  - **Responsive Optimizations**:
    - Scaled down button padding on mobile for better fit
    - Maintained readability and touch targets at all screen sizes
  - Files updated:
    - [editor.jsx](resources/js/blocks/cta-columns/editor.jsx) - Template structure with differentiated cards
    - [style.css](resources/js/blocks/cta-columns/style.css) - Enhanced hover effects and visual polish
    - [editor.css](resources/js/blocks/cta-columns/editor.css) - Editor preview styling
  - **Impact**: Creates strong visual contrast between CTAs, improves button visibility, adds professional interactive feedback

## [2.0.7] - 2025-10-28

### Fixed
- **Button Filter Registration**: Fixed button filter not actually registering with WordPress
  - Added missing `addFilter()` call in [button.filter.js](resources/js/filters/button.filter.js)
  - Filter was exporting `hook`, `name`, and `callback` but never calling `addFilter()` to register
  - Custom button styles now properly appear in block editor style picker
  - **Impact**: "Minimal" button style now visible in all button blocks, including Callandor patterns

### Changed
- **Button Style Simplification**: Removed redundant button styles and renamed "Secondary Button"
  - **Removed**: "Light Button" and "Dark Button" styles (redundant with WordPress "Fill" style + color picker)
  - **Renamed**: "Secondary Button" → "Minimal" for clearer naming
  - CSS class: `is-style-secondary-button` → `is-style-minimal`
  - Updated [button.filter.js](resources/js/filters/button.filter.js) to only register "Minimal" style
  - Updated [app.css](resources/css/app.css) button styles (lines 623-657)
  - Removed 48 lines of redundant CSS for light/dark button styles
  - **Impact**: Cleaner button style picker with 3 total options (Fill, Outline, Minimal)

### Technical Details
- **Button Styles Available**:
  - **Fill** (WordPress core): Solid background, user-controlled colors, brightness hover effect
  - **Outline** (WordPress core): Transparent background, 2px border, fills on hover
  - **Minimal** (Nynaeve custom): Transparent background, 1px light border, x-small size, fills on hover
- **Migration**: No database migration needed - old style classes (`is-style-secondary-button`, `is-style-button-light`, `is-style-button-dark`) were not used in any published content
- **Testing**: Theme assets rebuilt successfully (`npm run build`)

## [2.0.6] - 2025-10-27

### Fixed
- **Button Filter Conflicts**: Fixed button filters interfering with WooCommerce and third-party patterns
  - **button.filter.js** ([resources/js/filters/button.filter.js](resources/js/filters/button.filter.js)):
    - Changed from replacing ALL WordPress core button styles to extending them
    - Now preserves WordPress core styles (fill, outline) while adding 3 custom Nynaeve styles
    - Filters duplicate custom styles to prevent conflicts
    - **Impact**: WooCommerce patterns and other plugin buttons now work correctly without losing their intended appearance

  - **button-hover-filter.jsx** ([resources/js/blocks/cta-block-blue/extends/button-hover-filter.jsx](resources/js/blocks/cta-block-blue/extends/button-hover-filter.jsx)):
    - Changed from applying hover colors to ALL buttons globally to CTA block buttons only
    - Added `isNynaeveButton` flag to track which buttons are customized
    - Changed `hoverBackgroundColor` default from `#075985` (sky-700) to empty string
    - Only applies hover background when button is explicitly inside CTA block
    - Only modifies saved HTML when `isNynaeveButton` flag is set
    - **Impact**: Eliminates attribute pollution on non-CTA buttons, prevents unexpected hover colors on third-party patterns

  - **Button CSS Hover Effects** ([resources/css/app.css](resources/css/app.css) lines 613-643):
    - Removed universal `.wp-block-button .wp-block-button__link:hover` selector that affected ALL buttons
    - Added scoped hover effects targeting specific button styles only:
      - `.is-style-fill` and unstyled buttons get brightness filter + lift effect
      - Nynaeve custom styles (secondary-button, button-light, button-dark) get lift effect only
      - Outline style gets lift effect + background color transition
    - **Impact**: WooCommerce and third-party pattern buttons no longer get unexpected hover animations

### Changed
- **Button Style System**: Updated from replacement-based to extension-based architecture
  - WordPress core button styles now preserved alongside Nynaeve custom styles
  - Button style picker shows both core and custom options
  - Better compatibility with third-party plugins and themes

### Technical Details
- **Root Cause Analysis**: Button filters were causing three types of conflicts:
  1. Complete style replacement removed WordPress core button styles
  2. Global attribute addition applied hover colors to all buttons (including WooCommerce)
  3. Universal CSS hover effects interfered with pattern-specific button designs
- **Solution Architecture**:
  - Extend core styles instead of replacing them
  - Scope custom attributes to specific block contexts (CTA blocks)
  - Use specific CSS selectors instead of universal ones
  - Flag buttons that receive customization with `isNynaeveButton` attribute
- **Testing**: Theme assets rebuilt successfully with all fixes (`npm run build`)

## [2.0.5] - 2025-10-24

### Added
- **Mobile Navigation Accordion**: Implemented smooth accordion-style mobile navigation with chevron icons
  - Added chevron icons next to parent menu items with children (mobile only)
  - Chevron positioned directly next to parent link text for intuitive UX
  - Chevron points down when closed, rotates up (180°) when open
  - Smooth CSS Grid animation for submenu expansion (500ms ease-in-out)
  - Parent link remains clickable for navigation, chevron toggles submenu
  - Desktop behavior unchanged (hover-based dropdown)
  - CSS-only solution using checkbox technique - no JavaScript required
  - Inspired by AllInQ Digital mobile navigation UX patterns

### Changed
- **Navigation Component** ([navigation.blade.php](resources/views/components/navigation.blade.php)):
  - Added unique checkbox IDs for each parent menu item (`.submenu-toggle-checkbox`)
  - Wrapped parent link and chevron in flex container with `gap-1` spacing
  - Added `.submenu-chevron` label with SVG chevron icon (lg:hidden for mobile only)
  - Updated submenu list with `.submenu-list` class and CSS Grid animation
  - Changed animation from `grid-rows-[0fr]` to `grid-rows-[1fr]` on expansion

- **Theme Stylesheet** ([app.css](resources/css/app.css)):
  - Added Section 12: "Mobile Navigation Accordion" (lines 755-787)
  - Chevron rotation CSS: `.submenu-toggle-checkbox:checked ~ div .submenu-chevron svg { transform: rotate(180deg); }`
  - Submenu expansion CSS: `.submenu-toggle-checkbox:checked ~ .submenu-list { grid-template-rows: 1fr; }`
  - Desktop hover behavior: opacity-based fade with pointer-events control
  - All animations use 500ms duration with ease-in-out timing

### Technical Details
- **Animation approach**: CSS Grid `grid-template-rows` transition (smoother than max-height)
- **Chevron behavior**: SVG rotates 180° via CSS transform on checkbox state
- **Sibling selectors**: Uses `~` general sibling combinator for checkbox → SVG targeting
- **Desktop compatibility**: Media query ensures mobile-only chevron display
- **Accessibility**: ARIA labels on chevron toggle buttons, proper role attributes maintained

## [2.0.4] - 2025-10-22

### Fixed
- **Pricing Block**: Added override to prevent double padding from WordPress group wrapper
  - **Root cause**: Pricing Block uses nested `core/group` (line 25 in editor.jsx) which creates `.wp-block-group__inner-container`
  - WordPress core adds padding to this container, conflicting with column padding and universal rule
  - **Solution**: Added `.wp-block-imagewize-pricing` to the override selector in `app.css` (lines 727-731)
  - **Result**: Pricing table columns now have correct padding without extra spacing

### Changed
- **app.css**: Updated override comment to document both About Block and Pricing Block (lines 723-725)

## [2.0.3] - 2025-10-22

### Fixed
- **Layout System - Hybrid Approach**: Implemented final padding solution combining universal + block-specific CSS
  - **Re-enabled universal padding rule** for standalone content (paragraphs, images, headings added directly to pages)
  - **Added override for About Block** to prevent double padding from `.wp-block-group__inner-container` wrapper
  - **Root cause**: About Block uses WordPress's group pattern which inherits core padding, causing conflict with universal rule
  - **Solution**: Universal padding in `app.css` (lines 695-698) catches standalone content, override in `app.css` (lines 710-713) prevents double padding on About Block
  - **Result**: Standalone content has proper padding on mobile, blocks with wrappers work correctly, no double padding

- **Review Profiles Block**: Fixed mobile layout width constraint
  - Changed mobile `max-width` from `70vw` to `100%` in `style.css` (line 58)
  - **Root cause**: `70vw` constraint made review columns appear narrow and squashed on mobile
  - **Result**: Review profiles now use full available width on mobile for better readability

- **Navigation**: Fixed dropdown menu positioning and hover state
  - Added `lg:mt-2` margin to dropdown in `navigation.blade.php` to prevent overlap with logo
  - Added pseudo-element bridge (`:after`) in `app.css` (lines 212-221) to fill gap and maintain hover state
  - **Root cause**: Gap between parent menu item and dropdown broke hover state when moving mouse to dropdown
  - **Solution**: Invisible 0.5rem pseudo-element bridge fills the gap, keeping hover active
  - Dropdown menu now properly clears logo area without breaking functionality

### Changed
- **Padding Strategy**: Moved from "blocks-only" to hybrid universal + block-specific approach
  - Universal rule handles standalone content across all pages
  - Block-specific CSS handles blocks with custom wrappers (Page Heading Blue, Multi-Column Content, etc.)
  - About Block gets special override treatment due to WordPress group wrapper pattern

### Documentation
- **CONTENT-WIDTH-AND-LAYOUT.md**: Updated to document three-pronged hybrid solution
  - Added explanation of WordPress group wrapper conflict (About Block)
  - Updated solution approach from two-pronged to three-pronged
  - Added override pattern for blocks using `.wp-block-group__inner-container`
- **app.css**: Enhanced comments explaining universal padding rule and About Block override

## [2.0.2] - 2025-10-22

### Changed
- **Layout System - FINAL SOLUTION**: Block-Specific Padding (Option 3)
  - Removed all universal padding rules from `app.css` that were causing conflicts
  - Each block now handles its own horizontal padding in its own CSS file
  - **Why this approach**: Blocks use three incompatible patterns that can't be solved with universal CSS selectors
  - **Result**: Clean, predictable, no conflicts, full-width backgrounds work correctly

- **CTA Columns Block**: Changed default alignment from "wide" to "full" + added block-specific padding
  - Updated `block.json` default alignment: `"wide"` → `"full"`
  - Added `.wp-block-imagewize-cta-columns.alignfull > *` padding rule in block's `style.css`
  - Ensures blue background extends edge-to-edge while content has proper padding

- **Multi-Column-Content Block**: Added block-specific padding
  - Added `.wp-block-imagewize-multi-column-content.alignfull > *` padding rule in block's `style.css`
  - Prevents content from touching viewport edges on mobile

- **Page Heading Blue Block**: Added padding to content wrapper
  - Added padding to `.page-heading-blue__content` in block's `style.css`
  - Full-width blue gradient background works correctly while content is properly padded

### Fixed
- **Layout System**: Resolved ALL padding regression issues (v2.0.0, v2.0.1, v2.0.2 attempts)
  - **Root cause**: Blocks use three incompatible patterns (custom wrappers, direct core blocks, InnerBlocks)
  - **Failed approaches tried**:
    - v2.0.0: Universal padding → `.alignfull` content touched edges
    - v2.0.1: `.alignfull > *` rule → triple-padding on Review Profiles/About
    - v2.0.2a: `[class*="__content"]` selector → missed CTA Columns/Multi-Column-Content
    - v2.0.2b: Inline padding on wrapper → broke full-width backgrounds (Page Heading Blue, About, Review Profiles)
  - **Final solution (Option 3)**: Block-specific padding in each block's CSS
  - **Why this works**: Each block controls its own padding, no universal rules to conflict
  - No more edge-touching, no more triple-padding, full-width backgrounds work perfectly

### Removed
- **CSS Rules**: Removed ALL universal padding selectors from `app.css`
  - Removed: `.alignwide > [class*="__content"]` and similar complex selectors
  - Removed: `.alignfull > [class*="__content"]` and similar complex selectors
  - Kept only: `:where(.is-layout-constrained) > :not(.alignfull):not(.alignwide)` for standalone blocks
  - Much simpler theme CSS, each block is self-contained

### Documentation
- **app.css Section 11**: Updated to explain block-specific padding approach
  - Clear documentation that blocks handle their own padding
  - Lists which blocks need padding and where it's defined
  - Reference to `docs/CONTENT-WIDTH-AND-LAYOUT.md`
- **CONTENT-WIDTH-AND-LAYOUT.md**: Comprehensive analysis and solution options
  - Documents all failed approaches and why they failed
  - Explains three incompatible block patterns
  - Research on Twenty Twenty-Five and Ollie themes
  - Four solution options with full pros/cons analysis
  - Recommendation for Option 3 (block-specific padding) for hybrid themes
## [2.0.1] - 2025-10-22

### Added
- **Layout System Enhancement**: Added universal padding rule for content inside `.alignfull` blocks
  - New CSS rule: `:where(.is-layout-constrained) > .alignfull > *` adds horizontal padding to direct children of full-width blocks
  - Solves edge-to-edge text issue in blocks with custom inner wrappers without requiring block-level CSS changes
  - WordPress core blocks (columns, groups) automatically override with their own padding (higher specificity)
  - Custom wrappers (e.g., `.page-heading-blue__content`) now receive proper horizontal padding from theme
  - Uses `:where()` for zero specificity - allows blocks to override if needed
  - Single 20-line CSS solution that works for all current and future blocks with custom inner wrappers
  - Maintains "WordPress handles padding" philosophy - no block-specific CSS needed

### Fixed
- **Block Padding Issues**: Removed excessive horizontal padding from 10 blocks causing double/triple padding on mobile
  - **About Block** (`imagewize/about`): Removed all horizontal padding from mobile styles (lines 27-61)
  - **Page Heading Blue** (`imagewize/page-heading-blue`): Removed manual padding from `.page-heading-blue__content` wrapper
  - **Review Profiles** (`imagewize/review-profiles`): Removed `calc()` padding from `.alignfull`
  - **Testimonial Grid** (`imagewize/testimonial-grid`): Changed from `padding: 3rem 1rem` to `padding: 3rem 0` on mobile
  - **Two Column Card** (`imagewize/two-column-card`): Changed from `padding: 5rem 1.25rem` to `padding: 5rem 0`
  - **CTA Columns** (`imagewize/cta-columns`): Changed from `padding: 5rem 1.25rem` to `padding: 5rem 0`
  - **Multi Column Content** (`imagewize/multi-column-content`): Changed from `padding: 5rem 1.25rem` to `padding: 5rem 0`
  - **Feature List Grid** (`imagewize/feature-list-grid`): Changed from `padding: 5rem 1.25rem` to `padding: 5rem 0`
  - **FAQ** (`imagewize/faq`): Changed from `padding: 4rem 2rem` to `padding: 4rem 0`
  - **Pricing Tiers** (`imagewize/pricing-tiers`): No changes needed (already correct)
  - All blocks now use vertical-only padding, letting WordPress layout system handle horizontal spacing
  - Fixes issue where theme padding + block padding created 2-3 layers of spacing (up to 4rem/64px per side)
  - Tested with Playwright screenshots on production homepage - padding now consistent across all blocks

### Changed
- **Block Padding Pattern**: All blocks now follow "vertical padding only" pattern
  - WordPress handles horizontal padding via `theme.json` root padding + `useRootPaddingAwareAlignments: true`
  - Theme CSS provides padding via two complementary rules:
    - `:where(.is-layout-constrained) > :not(.alignfull):not(.alignwide)` - for standalone blocks
    - `:where(.is-layout-constrained) > .alignfull > *` - for content inside full-width blocks
  - Blocks only add vertical padding (top/bottom) and internal component padding
  - Mobile: ~1-1.5rem horizontal padding (theme-controlled)
  - Desktop: ~2-3rem horizontal padding (theme-controlled)
  - System works efficiently with just 40 lines of CSS for entire theme

### Documentation
- **CLAUDE.md**: Added "Block Padding Best Practices" section with correct patterns and examples
- **CONTENT-WIDTH-AND-LAYOUT.md**: Updated "Discovered Issue" section with complete fix details and testing results (lines 782-1017)
  - Documented all affected blocks with root causes and solutions
  - Added "Golden Rule" and correct CSS patterns for full-width blocks
  - Added testing checklist and expected results
- **BLOCKS.md**: Updated block count to reflect all 17 custom blocks in the theme
- **README.md**: Updated custom blocks count to 17 blocks (was showing 15+)
- **DEV.md**: Enhanced layout system documentation with inner wrapper padding explanation

## [2.0.0] - 2025-10-21

### Added
- **Review Profiles Block**: Migrated from standalone plugin to Sage Native Block (`imagewize/review-profiles`)
  - Renamed from "Reviews Block" to "Review Profiles" to distinguish from existing Testimonial Grid block
  - Three-column layout with circular profile images (95px diameter)
  - InnerBlocks structure using Group + Columns for proper horizontal layout
  - Full-width alignment by default with orange background (#f97316)
  - White text for high contrast on orange background
  - Constrained content layout (wide width) for optimal readability
  - Responsive design: columns stack on mobile with proper spacing (max 70vw)
  - Three default profile images included (profile1-3.webp) in block assets
  - Default customer review content for immediate preview
  - Location: `resources/js/blocks/review-profiles/`
  - Category: "Imagewize" for consistent block organization
  - Replaces `imagewize/reviews-block` Composer plugin (v1.1.0)
- **About Block**: Migrated from standalone plugin to Sage Native Block (`imagewize/about`)
  - Two-column layout (20% profile image / 80% text content) with full-width gray background
  - InnerBlocks structure using Group + Columns for proper horizontal layout
  - Rounded profile image with customizable 8px border
  - Full-width alignment by default with gray background (#ebeced)
  - Constrained content layout for optimal readability
  - Responsive design: columns stack on mobile with centered headings
  - Custom "rounded" image style registration for circular profile images
  - All typography editable via block toolbar (Open Sans font family)
  - Template with default about content for immediate preview
  - Location: `resources/js/blocks/about/`
  - Category: "Imagewize" for consistent block organization
  - Replaces `imagewize/about-block` Composer plugin

### Removed
- **Review Profiles Block Plugin**: Removed `imagewize/reviews-block` Composer plugin dependency
  - Block functionality now integrated into theme as "Review Profiles"
  - Simplifies dependency management
  - Improves performance with consolidated asset loading
- **About Block Plugin**: Removed `imagewize/about-block` Composer plugin dependency
  - Block functionality now integrated into theme
  - Simplifies dependency management
  - Improves performance with consolidated asset loading

### Fixed
- **CTA Blue Block**: Fixed editor width issue where block extended behind sidebar
  - Changed from `width: 100vw` with negative margins to `width: 100%`
  - Block now properly respects editor canvas boundaries
  - Uses WordPress's native `align: "full"` support instead of viewport-based CSS hacks
  - Documented proper full-width block styling pattern in `docs/DEV.md`

### Changed
- **Layout System**: Migrated to WordPress-native layout system (Twenty Twenty-Five approach)
  - Removed custom `.alignfull` padding CSS - WordPress core now handles all layout automatically
  - Added `useRootPaddingAwareAlignments: true` in `theme.json`
  - Added root-level padding via `styles.spacing.padding` in `theme.json`
  - Added spacing scale presets (20, 40, 50, 60) with responsive `clamp()` values
  - Updated `content-page.blade.php` to wrap `the_content()` with `.wp-block-post-content.alignfull.is-layout-constrained`
  - Updated `content-front-page.blade.php` with same layout wrapper
  - Regular blocks now automatically center at `contentSize` (55rem/880px)
  - `.alignwide` blocks automatically center at `wideSize` (64rem/1024px)
  - `.alignfull` blocks extend beyond root padding to full viewport width
  - Proper mobile/desktop spacing on all devices without custom CSS
  - Fixes mobile edge-touching and desktop full-width content issues
- **Block Alignment Defaults**: Updated default alignment from "wide" to "full" for blocks with backgrounds
  - Two Column Card block (`imagewize/two-column-card`) - Ensures card backgrounds extend full width
  - Multi-Column Content block (`imagewize/multi-column-content`) - Ensures section backgrounds extend full width
  - Testimonial Grid block (`imagewize/testimonial-grid`) - Ensures testimonial backgrounds extend full width
  - Prevents background display issues with new WordPress-native layout system
  - Blocks still support "wide" alignment option via toolbar when needed

### Added
- **Documentation**: Created comprehensive layout system documentation
  - `docs/CONTENT-WIDTH-AND-LAYOUT.md` - Complete guide to WordPress-native layout system
  - Detailed comparison of 4 different layout approaches
  - Analysis of Twenty Twenty-Five theme implementation
  - Step-by-step implementation guide
  - Testing checklist and reference materials
- **Documentation**: Added full-width block styling guidelines to `docs/DEV.md`
  - New "Full-Width Block Styling" section with correct vs incorrect approaches
  - Explains why viewport-based CSS breaks in WordPress editor
  - Best practices for implementing `align: "full"` blocks
  - Cross-referenced from `CLAUDE.md` for better discoverability

### Added
- **Layout System Fix**: Added padding for standalone blocks in `.is-layout-constrained`
  - WordPress core only provides max-width and centering, not padding
  - Added `:where(.is-layout-constrained) > :not(.alignfull):not(.alignwide)` CSS rule with horizontal padding
  - Uses `:where()` for zero specificity - allows user-defined padding to override
  - Uses `:not()` selectors to exclude `.alignfull` and `.alignwide` blocks from padding (they manage their own)
  - Prevents standalone paragraphs, headings, lists, and images from touching viewport edges on mobile
  - Completes the WordPress-native layout implementation
  - Cleaner approach than Twenty Twenty-Five's double-wrapper pattern

### Updated
- **Documentation**: Updated all theme documentation with new layout approach
  - `CLAUDE.md` - Updated page template layout conventions section
  - `.github/copilot-instructions.md` - Updated layout conventions with WordPress-native approach
  - `docs/DEV.md` - Updated layout section with theme.json settings explanation
  - Added references to comprehensive documentation in all files

## [1.23.0] - 2025-10-20

### Changed
- **CTA Columns Block**: Major visual redesign following Ollie/Moiraine patterns (`imagewize/cta-columns`)
  - Changed card backgrounds from white to primary blue for maximum visual impact
  - Updated typography to white headings and light text for dark backgrounds
  - Changed buttons to white background with blue text for better contrast
  - Removed card borders (not needed with strong background colors)
  - Added decorative separator lines between heading and description
  - Increased card padding from 2.8125rem to 3rem for more generous spacing
  - Increased heading size from xl to 2-xl and weight to 700 for better readability
  - Increased body text size from base to lg for improved legibility
  - Increased gap between cards from 1.875rem to 2rem
  - Added new "Light Gray" section background variant
  - Updated InspectorControls with clearer descriptions
  - Updated default content with realistic CTA examples:
    - Card 1: "Get Your Free Speed Audit" with "Get Free Audit" button
    - Card 2: "Talk to a Speed Expert" with "Schedule Call" button
  - Complete design analysis in `docs/blocks/CTA-COLUMNS-CARD.md`

## [1.22.0] - 2025-10-19

### Added
- **CTA Columns Block**: New dedicated dual call-to-action block (`imagewize/cta-columns`)
  - Simplified version of multi-column-content focused solely on CTA cards
  - Two side-by-side cards with headings, descriptions, and buttons
  - Optional section heading and description
  - Responsive design (stacks on mobile, side-by-side on desktop)
  - InspectorControls for easy background color switching
  - Reusable across service pages for consistent CTAs
  - Clean, focused template without statistics or benefits sections
  - Complete documentation in `docs/CTA-COLUMNS-BLOCK-PLAN.md`

## [1.21.1] - 2025-10-19

### Changed
- **Git Ignore**: Added `create-pr.sh` to `.gitignore` to exclude PR creation script from version control

## [1.21.0] - 2025-10-18

### Added
- **Feature List Grid Block**: New grid layout block for feature showcases (`imagewize/feature-list-grid`)
  - Responsive grid layout with configurable columns (2-4 columns)
  - InnerBlocks structure using native WordPress blocks (Heading, Paragraph, Image)
  - Template with default feature content for immediate preview
  - Automatic responsive stacking on mobile devices
  - Icon/image support for visual feature representation
  - Full control via native block toolbar
  - Supports wide and full width alignments
  - Tertiary background with constrained content width
- **Testimonial Grid Block**: Professional testimonial slider/grid (`imagewize/testimonial-grid`)
  - Slick Carousel integration for smooth testimonial rotation
  - Configurable layout: grid or slider mode
  - Individual testimonial cards with quote styling
  - Author information with optional company/role
  - Custom arrow navigation with SVG icons (arrow-left.svg, arrow-right.svg)
  - Dot navigation with customizable positioning
  - Autoplay, infinite loop, and speed controls
  - Responsive breakpoints for mobile optimization
  - Full-width background support with content constraints
  - InnerBlocks approach for flexible testimonial management
- **Custom Arrow SVG Assets**: Added professional arrow graphics for sliders
  - `resources/images/arrow-left.svg` - Left navigation arrow
  - `resources/images/arrow-right.svg` - Right navigation arrow
  - Consistent styling with theme design system
  - Used in Testimonial Grid block navigation
- **Comprehensive Documentation Updates**:
  - Created `docs/PAGE-STYLE-GUIDE.md` (1,083 lines) - Complete visual design guide
  - Created `docs/blocks/TESTIMONIALS-BLOCK.md` - Testimonial Grid implementation guide
  - Reorganized block documentation into `docs/blocks/` subdirectory
  - Added GitHub Copilot instructions (`.github/copilot-instructions.md`)
- **Sage Native Block Configuration**: New config file for block scaffolding
  - `config/sage-native-block.php` (145 lines) - Block generation templates and settings
  - Template system for rapid block development
  - Category and namespace configuration

### Changed
- **Documentation Restructure**: Organized block documentation for better discoverability
  - Moved all block-specific docs to `docs/blocks/` subdirectory
  - `CAROUSEL-PATCH.md` → `docs/blocks/CAROUSEL-PATCH.md`
  - `MULTI-COLUMN-CONTENT-BLOCK.md` → `docs/blocks/MULTI-COLUMN-CONTENT-BLOCK.md`
  - `MULTI-COLUMN-PRICING-TABLE.md` → `docs/blocks/MULTI-COLUMN-PRICING-TABLE.md`
  - `PAGE-HEADING-BLUE-BLOCK.md` → `docs/blocks/PAGE-HEADING-BLUE-BLOCK.md`
  - `TWO-COLUMN-CARD.md` → `docs/blocks/TWO-COLUMN-CARD.md`
  - Maintained backward compatibility with clear directory structure
- **Block Configuration Updates**: Updated category in existing blocks
  - Multi-Column Content block: Updated `block.json` category to "imagewize"
  - Page Heading Blue block: Updated `block.json` category to "imagewize"
  - Two Column Card block: Updated `block.json` category to "imagewize"
- **Testimonial Slider Improvements**: Multiple iterations of styling and functionality
  - Slick slider dots positioning optimized for mobile and desktop
  - Card spacing improvements for better visual hierarchy
  - Arrow button styling with circular backgrounds and hover effects
  - Full-width background implementation with proper content constraints
  - Navigation arrows with SVG graphics and positioned cut-outs
  - Mobile-specific dots positioning patch
  - Improved contrast and readability for testimonial content
- **Navigation Component**: Fixed navigation menu implementation
  - Resolved navigation rendering issues
  - Improved mobile responsiveness
  - Enhanced accessibility and keyboard navigation
- **Typography Improvements**: Enhanced heading hierarchy for better visual structure
  - H2: Increased from `xl (1.25rem)` to `3xl (1.875rem)` - 50% larger
  - H3: Increased from `lg (1.125rem)` to `2xl (1.5rem)` - 33% larger
  - H2 line-height: Improved from `1.2` to `1.3` for better readability
  - H3 line-height: Improved from `1.3` to `1.4` for better readability
- **Text Color Contrast**: Improved paragraph and list readability
  - Paragraphs: Changed from `secondary (#98999a)` to `main-accent (#465166)` - darker, more readable
  - List items: Changed from `secondary (#98999a)` to `main-accent (#465166)` - matches paragraph color
  - Content paragraphs (`.e-content p`): Updated to use `main-accent` for consistency
  - All changes improve contrast ratio against white/light backgrounds
- **Theme Branding**: Updated references from "Imagewize" to "Imagewize" throughout
  - Consistent brand name usage across documentation and code
- **Composer Dependencies**: Updated package versions
  - 12 lines changed in composer.lock reflecting dependency updates
- **CLAUDE.md Updates**: Enhanced documentation for better AI assistance
  - Updated block development guidelines
  - Added new block examples and usage patterns
  - Improved command reference and workflows
- **README.md**: Updated theme description and feature highlights

### Fixed
- **Testimonial Slider Issues**: Resolved multiple slider rendering and styling problems
  - Fixed arrow button positioning and visibility
  - Corrected dot navigation alignment on mobile devices
  - Fixed background color not extending full width
  - Resolved card spacing inconsistencies
  - Fixed responsive breakpoint issues
- **Navigation Component**: Resolved navigation menu rendering bugs
  - Fixed mobile menu toggle functionality
  - Corrected menu item alignment and spacing

### Impact
- **Two new production-ready custom blocks** for enhanced content layouts
- **Improved documentation structure** for easier navigation and maintenance
- **Better visual hierarchy** across all pages with typography improvements
- **Enhanced testimonial presentation** with professional slider implementation
- **Streamlined block development** with new configuration system
- Section headings now have significantly stronger visual hierarchy
- Body text is more readable with improved color contrast
- More professional, modern appearance across all pages
- Comprehensive style guide enables consistent design implementation

## [1.20.2] - 2025-10-16

### Changed
- **Documentation Restructure**: Reorganized README.md and created dedicated documentation files
  - README.md now concise and user-focused (~90 lines, down from 330+)
  - Created `docs/DEV.md` - Complete developer guide with commands, architecture, and workflows
  - Created `docs/BLOCKS.md` - Comprehensive block library with usage examples for all 10 custom blocks
  - Created `docs/WOOCOMMERCE.md` - WooCommerce integration guide covering Quote/Standard/Catalog modes
  - Documentation structure inspired by Ollie theme for improved discoverability and user experience
  - All detailed technical information preserved in well-organized, dedicated documentation files

## [1.20.1] - 2025-10-16

### Changed
- **Sage Native Block Package**: Upgraded from v1.0.0-beta.1 to v2.0.0
  - **Change**: Command changed from `wp acorn sage-native-block:add-setup` to `wp acorn sage-native-block:create`
  - Interactive template selection system with hierarchical categories
  - Four template types: Basic Block, Generic Templates, Theme-Specific Templates (Nynaeve), Custom Templates
  - Generic templates include: InnerBlocks container, two-column layouts, statistics sections, CTAs
  - Custom template support via `block-templates/` directory (auto-detected, no configuration needed)
  - UX improvements for faster block scaffolding (80% faster than manual creation)
- **Dependency Updates**: Updated 69 Composer packages
  - Laravel/Illuminate packages: v12.11.0 → v12.34.0 (23 packages)
  - Symfony components: v7.2.x → v7.3.x (20 packages)
  - Added PHP 8.4 and 8.5 polyfills (symfony/polyfill-php84, symfony/polyfill-php85)
  - Guzzle HTTP client: 7.9.3 → 7.10.0
  - Laravel Pint: v1.22.0 → v1.25.1
  - ACF Composer: v3.4.3 → v3.4.4
  - WordPress stubs: v6.8.0 → v6.8.2
  - WooCommerce stubs: v9.8.2 → v9.9.5
  - Carbon date library: 3.9.0 → 3.10.3
  - Brick Math: 0.12.3 → 0.14.0

## [1.20.0] - 2025-10-15

### Added
- **Multi-Column Content Block**: Statistics and CTA section (`imagewize/multi-column-content`)
  - Six-section layout: main heading, statistics (2 cols), center heading, subheading, CTAs (2 cols), benefits (3 cols)
  - Individual white card backgrounds for statistics and CTA columns with borders and rounded corners
  - InnerBlocks approach using native WordPress blocks (Columns, Heading, Paragraph, Button)
  - Checkmark icons for benefits section using theme SVG via CSS pseudo-elements
  - All typography editable via block toolbar with theme.json integration
  - Responsive design: columns stack on mobile (≤782px)
  - Tertiary background with constrained content width (1040px max-width)
  - Template with default maintenance service content
- **Universal Button Hover State**: Added theme-wide button hover effects
  - Applies to all button styles including `is-style-fill` and default buttons
  - Effects: darkens button (brightness filter), subtle lift (translateY), shadow depth
  - Smooth 200ms transition for professional interaction feedback
- Documentation: `docs/MULTI-COLUMN-CONTENT-BLOCK.md` - Complete 787+ line implementation guide
- **CLAUDE.md Updates**: Added button styling best practices for InnerBlocks
  - Documented that WordPress doesn't reliably apply className to individual button links
  - Added correct approach using className on buttons container with child selectors

### Changed
- Multi-Column Content block structure updated to use individual column cards instead of Group wrappers
- Button styling approach revised to target containers rather than individual buttons

## [1.19.0] - 2025-10-13

### Added
- **Two Column Card Block**: Professional card grid layout (`imagewize/two-column-card`)
  - Main section heading (H3) above responsive card grid
  - Two-column layout using WordPress native Columns block (50/50 split)
  - InnerBlocks structure with core WordPress blocks (Group, Heading, Paragraph)
  - Automatic responsive stacking: 2 columns on desktop → 1 column on mobile at 782px breakpoint
  - Elegant card styling: white background, light borders, decorative heading underlines
  - Template with 4 default cards (2 per column) with real, publishable content
  - All typography editable via block toolbar (font family, size, color, weight, alignment)
  - Tint background (#f5f5f6) with constrained content width (65rem/1040px)
  - Card styling: 45px×40px padding, 8px border-radius, 1px border
  - Decorative heading underline: 50px × 2px, border-dark color
  - Template unlocked for adding/removing cards as needed
  - Supports anchor ID, margin, padding, and background color controls
  - Wide alignment by default with full alignment option
  - Responsive padding: 60px desktop → 40px mobile
  - Typography: Montserrat headings (3xl main, xl cards), Open Sans paragraphs (base)
  - Color palette: tertiary background, base cards, contrast headings, base-accent text
- **Custom Block Category**: Registered "Imagewize" block category in WordPress editor
  - All custom blocks now appear under dedicated category
  - Implemented via `block_categories_all` filter in `app/setup.php`
- Documentation: `docs/TWO-COLUMN-CARD.md` - Complete implementation guide for Two Column Card block
  - Comprehensive 750+ line guide covering implementation, usage, and best practices
  - InnerBlocks architecture with WordPress Columns block approach
  - Block toolbar editing instructions for all typography controls
  - Card management guide (add/remove/duplicate)
  - Responsive design specifications and testing checklist
  - Troubleshooting section and related documentation links
- Documentation: `docs/two-column-cards.html` - Standalone HTML prototype for design reference

### Changed
- **CLAUDE.md Updates**:
  - Added "Block Standards" section with block.json requirements
  - Emphasized use of `"category": "imagewize"` for all custom blocks
  - Emphasized use of `"textdomain": "imagewize"` (NOT "sage") for translation consistency
  - Added example block.json configuration with proper category and textdomain
  - Updated block development guidelines with category registration context
- **Page Heading Blue Block**: Updated heading level from H2 to H3 in documentation
  - Maintains proper heading hierarchy (H2 for main sections, H3 for subsections)
  - Updated `docs/PAGE-HEADING-BLUE-BLOCK.md` template example

## [1.18.2] - 2025-10-11

### Fixed
- **Security**: Fixed moderate severity vulnerability in @babel/runtime (inefficient RegExp complexity)
  - Added npm overrides to force @babel/runtime ^7.26.10 for all dependencies
  - Resolves CVE affecting @wordpress/icons, @wordpress/element, @wordpress/primitives, @wordpress/escape-html
  - Updated all devDependencies to latest compatible versions via npm update

### Changed
- Updated package dependencies: @roots/vite-plugin (1.0.3→1.2.1), @tailwindcss/vite (4.0.14→4.1.14), tailwindcss (4.0.14→4.1.14), laravel-vite-plugin (1.2.0→1.3.0)

## [1.18.1] - 2025-10-11

### Changed
- **README.md Updates**:
  - Updated custom blocks count from 7 to 8 blocks
  - Added new "Hero & Banner Blocks" section featuring Page Heading Blue block
  - Added Page Heading Blue documentation link to Quick Start table
  - Added usage example for Page Heading Blue block with step-by-step guide

## [1.18.0] - 2025-10-11

### Added
- **Page Heading Blue Block**: New full-width gradient banner block (`imagewize/page-heading-blue`)
  - Blue gradient background using theme colors (primary to primary-dark)
  - Subtle radial gradient pattern overlay with primary-accent color
  - InnerBlocks structure with core WordPress blocks (Paragraph, Heading)
  - Template lock maintains consistent structure while allowing full content editing
  - Default content: tagline (Montserrat, uppercase), H2 heading (Montserrat, 5xl), intro paragraph (Open Sans)
  - Full-width alignment (alignfull) with content constrained to 55rem
  - All typography editable via block toolbar using theme.json values
  - Responsive padding: 5rem desktop → 4rem tablet → 3rem mobile
  - Supports anchor ID and margin controls
- Documentation: `docs/PAGE-HEADING-BLUE-BLOCK.md` - Complete implementation guide for Page Heading Blue block

### Changed
- **CLAUDE.md Updates**:
  - Enhanced InnerBlocks template guidance with real content vs placeholder examples
  - Added section emphasizing use of real, publishable content in block templates
  - Updated example code to show actual content instead of generic placeholders
  - Clarified frontend testing benefits of using real content from the start

## [1.17.1] - 2025-10-03

### Added
- **Theme Logo**: New flower icon (Nynaeve logo) in multiple color variants
  - `resources/images/nynaeve-logo-primary.svg` - Primary blue (#017cb6)
  - `resources/images/nynaeve-logo-white.svg` - White (#ffffff) for dark backgrounds
  - `resources/images/nynaeve-logo-dark.svg` - Dark (#171b23) for light backgrounds
  - `resources/images/nynaeve-logo-outline.svg` - Outline version in primary blue
  - Adapted from Remix Icon's `ri-flower-fill` with theme color palette

### Changed
- **README.md**: Complete rewrite following Ollie theme structure
  - User-focused content showcasing custom blocks and features
  - Centered logo with theme branding
  - Clear sections: What We Do, Custom Blocks Library, Installation, Usage Examples
  - Developer documentation with practical commands and workflows
  - Proper design credits for Remix Icon flower logo and Joshua Ng laptop photo
  - No emoticons - professional appearance

## [1.17.0] - 2025-10-03

### Added
- **Pricing Tiers Block**: Three-column pricing comparison table (`imagewize/pricing-tiers`)
  - Professional pricing table with visual hierarchy for featured tier
  - Three-column layout: Basic (white) → Featured (primary-accent blue) → Premium (white)
  - Featured center column with subtle blue background (#e6f4fb) and primary border emphasis
  - Professional checkmark SVG icons adapted from Moiraine (primary blue #017cb6)
  - Hover effects: columns lift on hover with enhanced shadow
  - Featured column slightly elevated by default to draw attention
  - InnerBlocks structure using core WordPress blocks (columns, headings, paragraphs, images, buttons)
  - Full user control via native block toolbar and inspector
  - Responsive design: stacks vertically on mobile devices
  - Supports wide and full width alignments
  - Optional "Most Popular" badge styling for featured tier
  - Dotted separator lines between features for visual organization
  - Full-width buttons within each pricing tier
  - Checkmark assets: `resources/images/checkmark.svg` (primary blue variant)
- Documentation: `docs/MULTI-COLUMN-PRICING-TABLE.md` - Complete implementation guide for pricing tiers block

### Changed
- Enhanced pricing block collection with multi-tier comparison option
- Color palette effectively utilized: primary-accent background for subtle featured tier emphasis
- Visual hierarchy improved from high-contrast (white/black) to subtle professional styling

## [1.16.0] - 2025-10-02

### Added
- **Carousel Block**: Converted `imagewize/carousel-block` plugin to Sage Native Blocks
  - Two-block system: `imagewize/carousel` (parent) and `imagewize/slide` (child)
  - 18 configurable attributes: slides to show/scroll, arrows, dots, autoplay, speed, responsive breakpoints
  - Arrow and dot color customization with hover states
  - RTL support and infinite loop options
  - Slick Carousel library (v1.8.1) integrated into theme at `resources/vendor/slick/`
  - Custom render callback in `app/setup.php` to enqueue Slick assets on demand
  - InnerBlocks support in slide blocks for flexible content
  - Editor styles with horizontal scroll preview
  - Supports wide and full width alignments
- Documentation: `docs/CAROUSEL-PATCH.md` - Database migration guide for carousel block conversion
- Installed `classnames` npm package for block styling utilities

### Changed
- **Database Migration**: Updated 1,038 carousel block instances from `cb/carousel` to `imagewize/carousel`
  - Migrated block names, CSS classes, and all attributes
  - Preserved all block settings and configurations
  - 107MB database backup created before migration
- Removed `imagewize/carousel-block` plugin dependency via Composer
- Updated CLAUDE.md with Trellis VM database operation notes for local MariaDB conflicts

### Technical Details
- Block names: `cb/carousel` → `imagewize/carousel`, `cb/slide` → `imagewize/slide`
- CSS classes: `wp-block-cb-carousel` → `wp-block-imagewize-carousel`
- Database replacements: ~4,150 total updates across wp_posts table
- Slick library enqueued only when carousel block is present on page

## [1.15.2] - 2025-10-02

### Fixed
- **Tailwind Text Color Conflicts**: Resolved conflicts between Tailwind's default `text-gray-*` utilities and custom color variables
  - Replaced `@apply text-gray-900` with explicit `color: var(--color-main)` in form inputs, product details, and comment forms
  - Replaced `@apply text-gray-500` with `color: var(--color-main-accent)` in product short descriptions
  - Replaced `placeholder:text-gray-900` with explicit `::placeholder` selector using `color: var(--color-main)`
  - Updated paragraph styling in `.e-content` to use `color: var(--color-secondary)` instead of `@apply text-secondary`
  - Ensures consistent color rendering by avoiding conflicts between Tailwind utilities and CSS custom properties

## [1.15.1] - 2025-10-01

### Changed
- **Color Palette Refactor**: Updated Tailwind color system to use semantic naming
  - Replaced descriptive color names (ash-gray, sky-blue, etc.) with semantic names (primary, secondary, main, etc.)
  - New colors: `primary`, `primary-accent`, `primary-dark`, `main`, `main-accent`, `base`, `secondary`, `tertiary`, `border-light`, `border-dark`
  - Improved color system clarity and maintainability matching theme.json structure
  - Updated CLAUDE.md documentation with complete color palette reference
- **Navigation Styling**: All header navigation menu items now display in uppercase for improved visual hierarchy

## [1.15.0] - 2025-09-30

### Added
- **Content Image Text Card Block**: Converted from Moiraine pattern to Sage Native Block
  - Initially implemented as ACF Composer block, then converted to React/JavaScript native block
  - **ARCHITECTURE UPGRADE**: Converted from custom controls to InnerBlocks approach for better UX
  - Features: Native WordPress blocks (Image, Heading, Paragraph, Button) within card container
  - **Clean Sidebar**: No inspector controls - all editing done directly in editor with native block toolbars
  - **Modular Design**: Each component (image, heading, paragraph, buttons) maintains its own WordPress settings
  - Template structure with predefined layout: Image → Content Group → Button Group
  - Template lock maintains structure while allowing full content editing
  - **Flexible button styling** - users select styles via block toolbar (no hardcoded classes)
  - Supports color, spacing, and alignment controls (wide, full) via WordPress native systems
  - Default placeholder content for immediate preview
- **Button Style Variants System**: Added comprehensive button styling matching Moiraine patterns
  - **Button Filter**: Enhanced WordPress button block with 5 style variants (Default, Outline, Secondary, Light, Dark)
  - **CSS Styling**: Complete button variant system with hover states and x-small font size support
  - **Theme-wide Integration**: Button styles available across all WordPress button blocks
  - **Moiraine Compatibility**: Button sizes and styling match original Moiraine patterns exactly
  - **Namespace Consistency**: Updated filter name from 'sage/button' to 'imagewize/button'
- Documentation: `docs/PATTERN-TO-NATIVE-BLOCK.md` - Guide for converting patterns to native blocks
  - **NEW SECTION**: InnerBlocks vs Custom Controls architecture guidance
  - Comprehensive comparison of approaches with implementation examples
  - Updated conversion checklist with decision framework
  - CSS best practices for styling native WordPress blocks
  - Button styling via WordPress filters and user-selectable style variants
  - **Documentation Improvements**: Updated sample code to use generic 'placeholder.jpg' instead of specific laptop image
- Enhanced CLAUDE.md with block development workflow and Trellis VM instructions
- Created `/archive` directory with archived ACF Composer version of the block

### Changed
- Block architecture: ACF Composer → Custom Controls → **InnerBlocks (PREFERRED)** for maximum flexibility and native UX
- **Content Image Text Card Block Implementation**:
  - Removed all custom attributes except `className` from `block.json`
  - Replaced custom RichText and MediaUpload controls with native WordPress blocks
  - Simplified `save.jsx` to only render `<InnerBlocks.Content />`
  - Updated CSS to target native WordPress blocks (`.wp-block-image`, `.wp-block-heading`, etc.)
  - Editor now uses template-based structure with `templateLock: "all"`
  - **Removed hardcoded button classes from template** - buttons now use default WordPress styling
  - **Users can now select button styles via block toolbar** - full flexibility without code changes
  - **Users can change button font sizes via inspector panel** - native WordPress typography controls
- **CSS Structure**: Updated main stylesheet table of contents to include new Button Style Variants section
- **Button Styling**: Added border reset (`.wp-block-button .wp-block-button__link { border: none; }`) to prevent double borders from WordPress default styles
- Enhanced documentation with Trellis VM development notes and best practices
- **CLAUDE.md Updates**:
  - Added comprehensive Table of Contents for easier navigation
  - Added "Block Development Philosophy" section emphasizing InnerBlocks approach and user control
  - Reorganized block types by priority: InnerBlocks (MOST PREFERRED) → Custom Controls (Use Sparingly) → ACF Composer (Special Cases Only)
  - Added code examples showing InnerBlocks template structure without hardcoded classes
  - Clarified when to use ACF Composer blocks (rigid editing, repeaters, CSS reordering)
  - Added button filter documentation and available style variants
  - Removed duplicate "Block Development" section and consolidated content
  - Updated "Common Tasks" to emphasize InnerBlocks workflow
- **Documentation Updates**:
  - Added InnerBlocks architecture section with benefits and implementation examples
  - Updated conversion checklist with two clear paths: InnerBlocks vs Custom Controls
  - Enhanced CSS guidelines for styling native blocks within containers
  - Three-way comparison table: ACF Composer vs Custom Controls vs InnerBlocks

### Fixed
- Block textdomain from 'sage' to 'imagewize' for proper translations
- Missing `className` attribute and placeholder image display issues
- Button rendering when URLs are empty (now defaults to '#')
- Missing `@wordpress/icons` dependency
- **InnerBlocks Implementation**: Eliminated need for custom fallback values and complex attribute management
- **Editor Experience**: Simplified block editing with native WordPress controls instead of sidebar inspector panels
- **Button Sizing**: Fixed button sizing inconsistency with Moiraine patterns by implementing proper style variants and x-small font classes

## [1.14.0] - 2025-09-30

### Changed
- **BREAKING**: Removed Tailwind container wrapper from page templates to adopt WordPress native layout system
- Page templates now let WordPress blocks self-manage layout via `is-layout-constrained` classes
- Removed custom `.alignfull` CSS - WordPress core now handles full-width blocks natively
- Updated `page.blade.php` to remove `container mx-auto px-4 max-w-contentSize` wrapper
- Updated `content-page.blade.php` to remove `.page-container` wrapper
- Removed `.page-container` references from link styling CSS

### Fixed
- Fixed `.alignfull` blocks not spanning full viewport width on pages with WordPress constrained layouts
- Eliminated horizontal scrollbar issues by adopting WordPress's native block layout system
- Full-width blocks now work correctly without custom viewport-width CSS hacks

### Technical Details
- WordPress blocks with `is-layout-constrained` automatically center at `contentSize` (880px from theme.json)
- `.alignfull` blocks automatically span full viewport via WordPress core CSS
- No more double-wrapping (Tailwind container + WordPress layout)
- Aligns with modern block themes like Ollie that don't wrap post content in theme containers

## [1.13.5] - 2025-09-30

### Fixed
- Fixed horizontal scrollbar issue caused by alignfull blocks and Slick carousel using 100vw which includes scrollbar width
- Improved alignfull CSS to use percentage-based margins (-50%) instead of viewport-based (-50vw) to avoid scrollbar width issues
- Added max-width: 100vw constraint to alignfull blocks for proper self-containment
- Added overflow-x: hidden to html/body specifically for Slick carousel infinite scroll track

## [1.13.4] - 2025-09-29

### Fixed
- Implemented WordPress-native spacing for alignfull elements using padding-inline and WordPress spacing variables - ensures proper mobile readability while following WordPress standards and avoiding conflicts with constrained layouts
- Removed problematic CSS rules that were hiding content with legacy color classes using display: none - content with old color classes now falls back to default styling instead of disappearing

## [1.13.3] - 2025-09-29

### Fixed
- Fixed alignfull elements not breaking out of Tailwind container constraints - full-width blocks now properly span the entire viewport width

## [1.13.2] - 2025-09-28

### Fixed
- Fixed anchor link navigation for child menu items - submenu items with anchor links (like #reviews under Clients) now properly navigate to homepage anchors from sub-pages

## [1.13.1] - 2025-07-29

### Fixed
- Removed hard redirects from quote mode to allow users to view all WooCommerce pages with quote buttons
- Fixed quote button text color to display white (#fff) instead of blue, matching add-to-cart button styling

### Changed
- Quote mode now allows cart, checkout, and account pages to load while maintaining disabled purchasing functionality

## [1.13.0] - 2025-07-29

### Added
- WooCommerce mode options in Theme Options page with three modes:
  - Quote Mode: Hide prices and add-to-cart, show "Request Quote" button (default)
  - Standard Mode: Normal WooCommerce functionality with cart and checkout
  - Catalog Mode: Show prices but hide add-to-cart buttons
- ACF Composer field group for theme options configuration
- Theme Options page in WordPress admin for configurable WooCommerce behavior

### Changed
- WooCommerce customizations now conditional based on selected mode instead of hardcoded
- Updated CLAUDE.md with Trellis VM usage instructions for Acorn commands
- Enhanced documentation for ACF Composer vs ACF UI workflows

## [1.12.0] - 2025-07-29

### Added
- CLAUDE.md file with comprehensive theme-specific development guidance for AI assistance
- Documentation for imagewize/sage-native-block package usage and block development workflow
- Developer onboarding instructions and code quality guidelines

## [1.11.0] - 2025-07-25

### Added
- Smart tag filtering system for related-articles block with specificity scoring
- Configuration options for tag filtering (`maxCommonThreshold`, `maxTagsToUse`)
- Container query support for related-articles block responsiveness
- Debug logging for tag selection process
- Title alignment controls (left/center/right) for related-articles block
- Header level options (H1-H5) for related-articles block title
- Spacing controls (margin/padding) for related-articles block

### Changed
- Added `content` and `sidebar` classes to content-single.blade.php for better CSS targeting and layout clarity
- Improved related-articles block responsiveness to properly fit within content and sidebar containers
- Updated related-articles grid to use container queries for better responsive behavior
- Reduced grid gap from 2rem to 1.5rem for better spacing on smaller containers
- Added fallback styles for browsers without container query support
- Increased main container width from `max-w-5xl` to `max-w-7xl` for wider layout on large screens
- Changed grid layout from 3-column (2:1 ratio) to 4-column (2:2 ratio) giving sidebar equal width to content
- Sidebar now spans 2 columns instead of 1, allowing related articles to display in 2 columns
- Related-articles block now prioritizes specific tags over common ones for more relevant results
- Removed hardcoded center alignment from related-articles title to allow user customization
- Related-articles block now defaults to zero top padding for better spacing control

### Fixed
- Fixed related-articles block ignoring parent container constraints when resizing browser window
- Related articles now properly adapt column count based on available container width rather than viewport width
- Improved tag-based article matching to avoid overly generic results
