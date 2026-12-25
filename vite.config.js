import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin'
import { wordpressPlugin, wordpressThemeJson } from '@roots/vite-plugin';

export default defineConfig({
  // Relative, so fonts and images resolve on Bedrock (/app/themes) and on a
  // regular WordPress install (/wp-content/themes).
  base: './',
  plugins: [
    tailwindcss(),
    laravel({
      input: [
        'resources/css/app.css',
        'resources/css/blueprint.css',
        'resources/css/checkup.css',
        'resources/css/christmas.css',
        'resources/css/webshop.css',
        'resources/js/app.js',
        'resources/css/editor.css',
        'resources/js/editor.js',
      ],
      // Make static SVG icons (referenced only via Vite::asset() in the
      // imagewize/theme-icon block binding) part of the build so they get
      // manifest entries. Without this, Vite::asset() throws and icons render
      // as broken images. See docs/nynaeve/THEME-ICON-BINDING-BROKEN.md.
      assets: ['resources/images/**'],
      refresh: true,
    }),

    wordpressPlugin(),

    // Generate the theme.json file in the public/build/assets directory
    // based on the Tailwind config and the theme.json file from base theme folder
    wordpressThemeJson({
      disableTailwindColors: true, // Use only theme.json colors, not all Tailwind defaults
      disableTailwindFonts: false,
      disableTailwindFontSizes: false,
    }),
  ],
  resolve: {
    alias: {
      '@scripts': '/resources/js',
      '@styles': '/resources/css',
      '@fonts': '/resources/fonts',
      '@images': '/resources/images',
    },
  },
})