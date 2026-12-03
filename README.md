<div align="center">
  <img src="resources/images/nynaeve-logo-primary.svg" alt="Nynaeve Theme" width="120" height="120">

  # Nynaeve
</div>
<div align="center">

[![Total Downloads](https://img.shields.io/packagist/dt/imagewize/nynaeve.svg)](https://packagist.org/packages/imagewize/nynaeve)
[![Latest Stable Version](https://img.shields.io/packagist/v/imagewize/nynaeve.svg)](https://packagist.org/packages/imagewize/nynaeve)
[![License](https://img.shields.io/packagist/l/imagewize/nynaeve.svg)](https://packagist.org/packages/imagewize/nynaeve)

</div>
<div align="center">

Design better, build faster, deliver results. Nynaeve is a WordPress theme built on Roots Sage 11 and Acorn, with a library of custom Gutenberg blocks.

</div>

> **Lineage:** Nynaeve is part of Imagewize's block theme family, alongside [Elayne](https://github.com/imagewize/elayne), the minimal starter theme [Aviendha](https://github.com/imagewize/aviendha), and [Ixian](https://github.com/imagewize/ixian) (built on Aviendha). Nynaeve is the hybrid of the family: a Sage 11 + Acorn theme at its base, with its own 29 custom Gutenberg blocks registered directly rather than composed from the shared [Aludra](https://github.com/imagewize/aludra) block library the way Aviendha, Ixian, and (optionally) Elayne do. Several of Aludra's blocks were in fact ported from Nynaeve's own block library and generalized for theme neutrality.

## What it is

A [Roots Sage 11](https://roots.io/sage/) theme: Acorn (Laravel for WordPress), Blade templates, Vite, Tailwind CSS 4, and custom blocks built with `imagewize/sage-native-block`. It is a standard Sage theme, so it runs on any WordPress setup that can build a Sage theme. We run it on the full Roots stack ([Trellis](https://roots.io/trellis/) + [Bedrock](https://roots.io/bedrock/) + Sage); you don't have to.

## Features

- **29 custom blocks** built on InnerBlocks and native WordPress tools: heroes, CTAs, feature and service layouts, pricing, FAQ, carousel, testimonials, case study grids, related articles
- **Blade templates** and Acorn services, with Vite HMR for development
- **Tailwind CSS 4** design tokens, no hardcoded block styles; styling comes from the block toolbar
- **WooCommerce ready**: quote mode, catalog mode or standard e-commerce

Block names use the `imagewize/` namespace (`imagewize/cta`, `imagewize/faq`, ...). Each block lives in `resources/js/blocks/`.

## Requirements

- WordPress 6.6+
- PHP 8.3+
- Node.js 20+
- Composer

## Install

**Any WordPress site**: clone into `wp-content/themes/`, build, activate.

```bash
git clone git@github.com:imagewize/nynaeve.git
cd nynaeve
composer install && npm install && npm run build
```

Then activate it under **Appearance → Themes**.

**Bedrock site**: the theme is on [Packagist](https://packagist.org/packages/imagewize/nynaeve).

```bash
composer require imagewize/nynaeve
```

This places it in `web/app/themes/nynaeve`; run `npm install && npm run build` there. For theme development work in a clone of this repo, not the Composer copy (`composer update` wipes that directory).

## Development

```bash
npm run dev     # Vite with HMR
npm run build   # production build
```

## Documentation

| Resource | Description |
| --- | --- |
| [CLAUDE.md](CLAUDE.md) | Conventions and project context |
| [CHANGELOG.md](CHANGELOG.md) | Version history |

Want an AI agent workflow for building block themes like this at your agency? [Imagewize sets it up at a fixed price](https://imagewize.com/ai-agent-setup-wordpress-agencies/).

## License

MIT

## Credits

[Sage](https://roots.io/sage/) by Roots, [Tailwind CSS](https://tailwindcss.com/), [Laravel](https://laravel.com/), [Vite](https://vitejs.dev/). Flower icon adapted from [Remix Icon](https://remixicon.com/) (Apache 2.0).
