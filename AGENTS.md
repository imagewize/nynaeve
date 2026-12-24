# Repository Guidelines

## Project Structure & Module Organization
- **This repo (`~/code/nynaeve`) is the source of truth.** It is published to
  Packagist as `imagewize/nynaeve` and consumed by `~/code/imagewize.com/site`
  as a pinned Composer dependency. `site/web/app/themes/nynaeve/` there is a
  git-ignored, Composer-managed snapshot — disposable, overwritten by every
  `composer update`. Never edit that copy; edit here.
- `app/`: PHP (Blocks, Providers, View Composers); `config/`: Sage/Acorn config.
- `resources/`: Tailwind (`css/`), JS (`js/`), Blade views (`views/`), native blocks (`js/blocks/`); block styles live with each block.
- Built assets in `public/build/` (Vite); static assets in `resources/images/`.
- Utilities in `scripts/`; `archive/` is deprecated/read-only. Theme guidance lives in `CLAUDE.md` (self-contained — no external docs folder ships with the theme).

## Build, Test, and Development Commands
- Install deps: `composer install && npm install` (run directly here — this repo *is* the theme root now, no `cd site/...` needed).
- Production build: `npm run build`.
- Quality: `composer test` (phpcs, if configured); `composer pint` or `npm run pint` for formatting.
- Visual/E2E: `npm run pw`.
- **No live HMR against `imagewize.test` from this repo.** `npm run dev` here writes its `hot` file into *this* checkout, not into the Composer-managed copy WordPress actually serves — Vite HMR only works when run inside the exact directory being served.

## Shipping a change to imagewize.com

This is a plain Composer package now (`imagewize/nynaeve` on Packagist) — no
rsync/mirror scripts, no manual copying. The whole loop is: branch here,
land it, tag it, `composer update` it in on the consuming side.

```bash
# 1. Here, in ~/code/nynaeve
git checkout main && git pull
git checkout -b fix/service-hero-mobile-padding
# ... edit, commit, push, open a PR, merge to main ...

# 2. Release: bump version (see Git & Release Workflow below), tag, push
git tag v3.2.0 && git push origin v3.2.0
# Packagist picks up the new tag within about a minute

# 3. In ~/code/imagewize.com/site, pull the new release in
composer update imagewize/nynaeve
# commit the resulting composer.lock change there, then deploy as usual
```

- **Keep this repo's `composer.lock` aligned with the site's.** The theme boots
  its own `vendor/autoload.php` (`functions.php:18`), installed from this lock
  by the deploy hook — if the site's lock moves ahead on shared packages
  (`illuminate/*`, `roots/acorn`, `symfony/*`, …), the two autoloaders load
  mismatched classes and the front end 500s (`EncodedHtmlString::encode()`
  undefined). After any site-side `composer update` of those packages, run
  `composer update` here and release first. Details in CLAUDE.md, "Keep
  `composer.lock` Aligned With the Site".

## Coding Style & Block Standards
- PHP: PSR-4 under `App\\`, prefer strict types; format with Pint.
- JS/React: ES modules, functional components; block dirs kebab-case (`cta-block-blue`), components PascalCase.
- Blocks: InnerBlocks-first; use real content (no placeholders); no horizontal padding (theme handles spacing); keep styling on containers, not core child blocks.
- `block.json`: three prefixes, don't mix them — namespace `imagewize` (`"name": "imagewize/my-block"`), category `nynaeve` (`"category": "nynaeve/content"` — slugs registered in `app/setup.php`; an unregistered slug drops the block into the generic category), textdomain `nynaeve` (the theme Text Domain, NOT `imagewize` or `sage`); default align `wide`; button styles via `core/buttons` container class (not individual buttons); add `"example": {}` for an inserter preview.
- ⚠️ In **content markup** the block is always `<!-- wp:imagewize/x -->`. All 29 blocks use the `imagewize` namespace; `nynaeve` is a *category* prefix only and never appears in serialized content. `wp:nynaeve/x` is always a bug — it renders as an unsupported-block placeholder. (Found Aug 2026: bad docs propagated `wp:nynaeve/cta-block-blue` across a whole content repo.) Verify a slug with `grep '"name"' resources/js/blocks/*/block.json`.
- **Section width:** `imagewize/*` section blocks default to `alignfull` and only break out to full viewport width as **direct children of the post-content wrapper**. An `alignfull` block wrapped in a `core/group` stays at the group's width (measured: `margin-left: -24px` direct, `0px` nested). Never widen a section by setting `layout.contentSize`/`wideSize` on a group; use the `theme.json` defaults (`contentSize` 52rem, `wideSize` 64rem) and change those globally. If a band renders capped at 52rem, check the stored structure: `wp eval 'foreach (parse_blocks(get_post(ID)->post_content) as $b) { echo $b["blockName"] . PHP_EOL; }'`.
- **`imagewize/pricing-tiers`:** the default 52rem is too narrow for three cards. Put `"align":"wide"` (+ class `alignwide`) on the inner `wp:columns` row and give its parent group explicit side padding `var:preset|spacing|40`; nested `has-global-padding` groups reset to 0, so without it the cards touch the screen edges on mobile (verified: 321px cards at 1440px, 16px gutters at 390px and 768px).
- **`imagewize/about` with a custom text color:** put the hex in the block comment (`{"textColor":"#465166"}`) and the class `has-465166-color`, or Sentinel reports block validation failure.
- **Contrast on tinted backgrounds:** use `main`/`main-accent` for text. `secondary` (#98999a) on `border-light` (#ebeced) is ~2.4:1 and fails WCAG AA.
- Full-width (`alignfull`) blocks: set a default margin reset in `block.json` attributes (`"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}`) — NOT a CSS override — so the constrained-layout `margin-block-start` gap is removed while users keep spacing control. Applies only to newly inserted blocks; existing ones must be updated manually.
- Blade views in `resources/views`; reuse via `partials/` and `sections/`. CSS is Tailwind-first, custom in `resources/css` or block `style.css`.
- SVG icons in blocks: never `import` SVGs (Vite hashes them → stale URLs). Use the `imagewize/theme-icon` binding + `window.imagewizeIcons` (both from `app/setup.php`). `vite.config.js` MUST keep `assets: ['resources/images/**']` on the `laravel()` plugin so `Vite::asset()` can resolve the icons — without it every icon renders broken in editor and frontend. See CLAUDE.md "SVG Icons in Block Templates". Exception: the hashed URL saved as the fallback inside a `metadata.bindings` entry is rewritten by the binding at render; only hand-added hashed URLs in content are a bug.

### WooCommerce Customization
- Quote-based system (no cart/checkout); custom templates in `resources/views/woocommerce/`; "Request Quote" buttons replace add-to-cart.
- **Product content — do NOT add color classes** (`textColor`, `has-*-color`, `has-text-color`). `app.css` controls all product-page colors; hardcoded classes override CSS and break the design system. Use only typography/spacing attributes (`fontFamily`, `fontSize`, `fontWeight`).

## Block Development Workflow (Trellis VM)
- DB lives in Trellis VM (local MySQL on 3306 conflicts). Run `trellis vm shell --workdir /srv/www/imagewize.com/current` and use `--path=web/wp`.
- Create native block: `wp acorn sage-native-block:create`; ACF block: `wp acorn acf:block MyBlock`.
- Blocks auto-register via ThemeServiceProvider; store under `resources/js/blocks/{block-name}/` with container-only CSS.

## Testing Guidelines
- Before commits: `composer test`, `composer pint`/`npm run pint`.
- For block/JS edits: `npm run build` once to confirm clean Vite output; use real content to catch layout issues.
- Playwright: `npm run pw` or scoped (e.g., `npm run pw:mobile`).
- Sentinel (`npm run test:patterns`, or `node_modules/.bin/sentinel` on a draft `.html`): needs a local `admin` user and no 2FA. Run `~/code/seo-strategy/tools/scripts/sentinel-local-admin.sh` (creates `admin`, saves the password to `~/.config/wp-sentinel/imagewize.com-local.pass`, skips the admin-email screen, deactivates `wp-2fa`), then pass `--user=admin --pass="$(cat ~/.config/wp-sentinel/imagewize.com-local.pass)"`. "Login rejected: unexpected URL after submit" with a correct password means the WP 2FA screen is back (a `db_pull` reactivates it): `wp plugin deactivate wp-2fa` in the VM, local only. If Playwright says the browser is missing: `npx playwright install chromium-headless-shell`. Run from a scratch directory (it writes a log file into the cwd).

## Commit & Pull Request Guidelines
- **Branch per change**: never commit theme work directly to `main`. Every update (feature, fix, docs, dep bump) branches off `main` and lands via PR — the release changelog is written from the branch diff against `main`, so direct-to-`main` work leaves nothing to summarize.
- **Atomic commits**: stage files individually or in small logical groups (`git add` per file/group) and commit each with a specific message — never stage unrelated files together (e.g. commit documentation separately from block code).
- **No AI attribution**: no `🤖 Generated with Claude Code` or `Co-Authored-By:` footers — keep history attribution-free.
- Branch names must NEVER match a release tag. Releases are tagged `vX.Y.Z`, so a branch named `v2.15.7` collides with the `v2.15.7` tag and makes every ref ambiguous (`git checkout`/`log`/`push v2.15.7` resolves unpredictably). Use `release/2.15.7` or a descriptive name (`npm-security-updates`) instead. Existing `v2.15.x` branches predate this rule — don't copy them.
- Commits: short Title-Case (e.g., `Nynaeve Documentation Update`); scope narrowly.
- PRs: include purpose, affected theme paths, manual test commands, linked issues/trellis tickets; add screenshots/GIFs for UI/block changes.

## Releases & Version Bumps
- A version bump touches **four** places, all together: `style.css` `Version:`; `readme.txt` `Stable tag:`; a new `= X.Y.Z - MM/DD/YY =` block atop `== Changelog ==` in `readme.txt` (concise, WP.org style, lines prefixed `FEATURE:`/`FIXED:`/`SECURITY:`/`TECHNICAL:`/`DOCUMENTATION:`/`BREAKING:`); and a new `## [X.Y.Z] - YYYY-MM-DD` section atop `CHANGELOG.md` (detailed Keep-a-Changelog style, naming files touched). Note the two changelogs use different date formats and different levels of detail.
- Bump all four by hand, from the repo root (`~/code/nynaeve`). Claude or Vibe can write both changelog entries from the branch diff against `main`. The old `wp-ops release-theme` script is gone: it resolved the theme inside `imagewize.com`, where Nynaeve is now a git-ignored Composer snapshot.
- Verify parity before committing: `diff <(grep -o '^## \[[0-9.]*\]' CHANGELOG.md | tr -d '#[] ' | sort -V) <(grep -o '^= [0-9.]* ' readme.txt | tr -d '= ' | sort -V)`.
- Real drift this check prevents: `readme.txt`'s `Stable tag` sat at `2.15.8` through the whole 3.0.x line, and 2.15.9/2.15.10/3.0.0/3.0.1/3.0.2 were missing from its changelog — bumped by hand without running the parity check. In sync from 2.3.0 forward; pre-2.3.0 entries live only in `CHANGELOG.md` and are deliberately not back-filled.
- Theme version ≠ block stylesheet version. Bumping the theme does not refresh a block's cached CSS — bump `block.json` `version` whenever a shipped block's `style.css`/`editor.css` changes (Trellis serves static assets with a one-year cache).

## Security & Configuration Tips
- Never commit `.env`, vault files, or generated credentials; use `.env.example`.
- Work from Trellis VM for any `wp`/`wp acorn` tasks (DB lives there; host MySQL on 3306 conflicts). Theme path in VM: `/srv/www/imagewize.com/current/web/app/themes/nynaeve`; demo: `/srv/www/demo.imagewize.com/current`.
- Flush caches with `wp cache flush` if changes look stale; prefer repo Playwright script for screenshots.

## Tagging a release (CRITICAL)
- Order: branch, bump the four places, PR, CI green, merge, **verify the merge** (`gh pr view <n> --json state` prints `MERGED`, `git pull`, `style.css` shows the new version), then tag, push the tag, `gh release create --generate-notes` (a release always lists the PRs it includes). Never chain merge and tag in one command: if the merge fails the tag lands on the pre-merge commit.
- Packagist never forgets a tag it has seen. Deleting or moving a tag on GitHub does not update it, so `composer update` pins the stale commit (v4.12.2, Dec 9, 2026). If a tag lands wrong, don't retag: release the next patch.
- Before `composer update` in the site, check Packagist's `source.reference` for the tag equals `git rev-parse --short vX.Y.Z`. Full procedure in `CLAUDE.md`, "Tag Only After the Merge".
