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

**A Roots Sage 11 theme with 31 custom Gutenberg blocks, Blade templates and Tailwind CSS 4.**<br>
It runs [imagewize.com](https://imagewize.com) in production.

</div>

## Why Nynaeve

- **Blocks editors can't break.** 31 custom blocks, nearly all built on InnerBlocks, so the text, images and buttons inside them are core blocks your editors already know. Layout-critical blocks such as the CTA lock their structure and leave the copy editable.
- **A modern PHP stack.** Sage 11 and Acorn bring Laravel's Blade templates, service providers and Composer packages to WordPress.
- **Fast builds, fast pages.** Vite with hot module reload in development, Tailwind CSS 4 in production, and output tuned for Core Web Vitals.
- **WooCommerce in three modes.** Quote mode (no prices, a "Request Quote" button), catalog mode (prices without a cart) or a standard shop.

## The blocks

All blocks use the `imagewize/` namespace and live in [`resources/js/blocks/`](resources/js/blocks).

| Group | Blocks |
| --- | --- |
| Heroes and headers | Elayne Hero, Service Hero, Page Heading Blue |
| Content and layout | About, Image and Text Card, Multi-Column Content, Two Column Card, Feature List Grid, Feature Cards, Icon Grid, Service Intro, Service Detail Cards, Expect List, Related Links, Quick Summary, Blueprint Diagram |
| Calls to action | CTA (eight service variations), CTA Block Blue, CTA Columns, Contact Section, Newsletter Signup |
| Social proof | Case Studies Grid, Review Profiles, Testimonial Grid, Trust Bar |
| Pricing | Modern Pricing Table, Pricing Tiers |
| Interactive | Carousel (with Slide), FAQ Section, Related Articles |

## Requirements

- WordPress 6.6+ (tested up to 7.2)
- PHP 8.4+
- Composer and Node.js 20+ to build the assets
- Optional: ACF Pro, for the theme options page (WooCommerce mode) and the two ACF blocks. Without it, WooCommerce runs in quote mode.

## Installation

Nynaeve is a regular Sage theme. It doesn't need Bedrock or Trellis, although we run it on the full Roots stack ourselves.

### Any WordPress site

Clone it into your themes folder and build it:

```bash
cd wp-content/themes
git clone https://github.com/imagewize/nynaeve.git
cd nynaeve
composer install
npm install && npm run build
```

Then activate **Nynaeve** under **Appearance → Themes**.

### With Composer

If your site manages WordPress with Composer (Bedrock, for example), install the theme from [Packagist](https://packagist.org/packages/imagewize/nynaeve):

```bash
composer require imagewize/nynaeve
```

Composer puts it in your themes folder (`web/app/themes/nynaeve` on Bedrock). Run `npm install && npm run build` inside that folder, then activate the theme.

## Development

Work in a clone of this repository, not in a Composer-installed copy: `composer update` replaces that folder.

```bash
npm run dev     # Vite dev server with hot reload
npm run build   # production assets in public/build
```

New blocks are scaffolded with [`imagewize/sage-native-block`](https://github.com/imagewize/sage-native-block). [CLAUDE.md](CLAUDE.md) has the block conventions, and [CHANGELOG.md](CHANGELOG.md) has the version history.

## The theme family

Nynaeve is one of Imagewize's WordPress themes. The others are [Elayne](https://github.com/imagewize/elayne), the starter theme [Aviendha](https://github.com/imagewize/aviendha) and [Ixian](https://github.com/imagewize/ixian), which is built on Aviendha. Those three are block themes that take their blocks from the shared [Aludra](https://github.com/imagewize/aludra) library (optional in Elayne). Nynaeve registers its own blocks, and several of Aludra's blocks started out here.

Want an AI agent workflow for building block themes like this at your agency? [Imagewize sets it up at a fixed price](https://imagewize.com/ai-agent-setup-wordpress-agencies/).

## Credits

Built on [Sage](https://roots.io/sage/) by Roots, with [Tailwind CSS](https://tailwindcss.com/), [Laravel Blade](https://laravel.com/docs/blade) and [Vite](https://vitejs.dev/). The flower icon is adapted from [Remix Icon](https://remixicon.com/) (Apache 2.0).
