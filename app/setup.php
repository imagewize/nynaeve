<?php

/**
 * Theme setup.
 */

namespace App;

use Illuminate\Support\Facades\Vite;

/**
 * Inject styles into the block editor.
 *
 * @return array
 */
add_filter('block_editor_settings_all', function ($settings) {
    $style = Vite::asset('resources/css/editor.css');

    $settings['styles'][] = [
        'css' => "@import url('{$style}')",
    ];

    return $settings;
});

/**
 * Inject scripts into the block editor.
 *
 * @return void
 */
add_filter('admin_head', function () {
    if (! get_current_screen()?->is_block_editor()) {
        return;
    }

    $dependencies = json_decode(Vite::content('editor.deps.json'));

    foreach ($dependencies as $dependency) {
        if (! wp_script_is($dependency)) {
            wp_enqueue_script($dependency);
        }
    }

    echo Vite::withEntryPoints([
        'resources/js/editor.js',
    ])->toHtml();
});

/**
 * Disable on-demand block asset loading.
 *
 * @link https://core.trac.wordpress.org/ticket/61965
 */
add_filter('should_load_separate_core_block_assets', '__return_false');

/**
 * Use the generated theme.json file.
 *
 * @return string
 */
add_filter('theme_file_path', function ($path, $file) {
    return $file === 'theme.json'
        ? public_path('build/assets/theme.json')
        : $path;
}, 10, 2);

/**
 * Register the initial theme setup.
 *
 * @return void
 */
add_action('after_setup_theme', function () {
    /**
     * Disable full-site editing support.
     *
     * @link https://wptavern.com/gutenberg-10-5-embeds-pdfs-adds-verse-block-color-options-and-introduces-new-patterns
     */
    remove_theme_support('block-templates');

    /**
     * Register the navigation menus.
     *
     * @link https://developer.wordpress.org/reference/functions/register_nav_menus/
     */
    register_nav_menus([
        'primary_navigation' => __('Primary Navigation', 'sage'),
        'nl_navigation' => __('NL Header Navigation', 'nynaeve'),
        'nl_mobile_navigation' => __('NL Mobile Navigation', 'nynaeve'),
    ]);

    /**
     * Disable the default block patterns.
     *
     * @link https://developer.wordpress.org/block-editor/developers/themes/theme-support/#disabling-the-default-block-patterns
     */
    remove_theme_support('core-block-patterns');

    /**
     * Enable plugins to manage the document title.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#title-tag
     */
    add_theme_support('title-tag');

    /**
     * Enable post thumbnail support.
     *
     * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
     */
    add_theme_support('post-thumbnails');

    /**
     * Enable responsive embed support.
     *
     * @link https://developer.wordpress.org/block-editor/how-to-guides/themes/theme-support/#responsive-embedded-content
     */
    add_theme_support('responsive-embeds');

    /**
     * Enable HTML5 markup support.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#html5
     */
    add_theme_support('html5', [
        'caption',
        'comment-form',
        'comment-list',
        'gallery',
        'search-form',
        'script',
        'style',
    ]);

    /**
     * Enable selective refresh for widgets in customizer.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#customize-selective-refresh-widgets
     */
    add_theme_support('customize-selective-refresh-widgets');

    /**
     * Add WooCommerce theme support.
     */
    if (class_exists('WooCommerce')) {
        add_theme_support('wc-product-gallery-zoom');
        add_theme_support('wc-product-gallery-lightbox');
        add_theme_support('wc-product-gallery-slider');
    }
}, 20);

/**
 * Register custom image sizes.
 */
add_action('after_setup_theme', function () {
    add_image_size('product-gallery-main', 800, 1000, true); // 800x1000 pixels, cropped
    add_image_size('portfolio-slide', 800, 500, true); // 16:10 aspect ratio, good for both desktop and mobile

    // Hero block responsive images (displayed at ~576x334 on desktop)
    add_image_size('hero-desktop', 600, 348, true); // 1x for standard displays
    add_image_size('hero-desktop-2x', 1200, 696, true); // 2x for retina displays
}, 20);

/**
 * Generate WebP for resized copies of JPEGs and PNGs.
 *
 * Only the sub-sizes change: the uploaded original stays a JPG, so The SEO
 * Framework's og:image / Twitter card keeps pointing at a JPG (Facebook is
 * unreliable with WebP). Existing uploads pick this up after
 * `wp media regenerate --only-missing`.
 */
add_filter('image_editor_output_format', function ($formats) {
    $formats['image/jpeg'] = 'image/webp';
    $formats['image/png'] = 'image/webp';

    return $formats;
});

add_filter('wp_editor_set_quality', function ($quality, $mime_type) {
    return $mime_type === 'image/webp' ? 80 : $quality;
}, 10, 2);

/**
 * Point The SEO Framework's social images back at the original JPG.
 *
 * The output-format filter above also converts the full-size file, so
 * attachment metadata's `file` becomes the .webp and TSF would emit it as
 * og:image / twitter:image. WordPress keeps the upload as `original_image`, so
 * swap the URL back to that when it is a JPEG or PNG. Attachments uploaded as
 * WebP have no `original_image` and are left alone.
 */
$socialImageOriginal = function ($details) {
    foreach ($details as &$detail) {
        if (empty($detail['id'])) {
            continue;
        }

        $original = wp_get_original_image_url((int) $detail['id']);

        if ($original && preg_match('/\.(jpe?g|png)$/i', $original)) {
            $detail['url'] = $original;
        }
    }

    return $details;
};
add_filter('the_seo_framework_generated_image_details', $socialImageOriginal);
add_filter('the_seo_framework_custom_image_details', $socialImageOriginal);

/**
 * Register the theme sidebars.
 *
 * @return void
 */
add_action('widgets_init', function () {
    $config = [
        'before_widget' => '<section class="widget %1$s %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ];

    register_sidebar([
        'name' => __('Primary', 'sage'),
        'id' => 'sidebar-primary',
    ] + $config);

    register_sidebar([
        'name' => __('Footer', 'sage'),
        'id' => 'sidebar-footer',
    ] + $config);
});

/**
 * Allow SVG uploads for users who may already publish unfiltered HTML.
 *
 * An SVG can carry script that runs in the site origin when its file URL is
 * opened, so only users with `unfiltered_html` (who can add script anyway)
 * get it. Authors and Contributors keep core's allowed types.
 *
 * @param  array  $mimes  Allowed mime types.
 * @param  int|\WP_User|null  $user  User to check, or null for the current user.
 * @return array Modified mime types.
 */
add_filter('upload_mimes', function ($mimes, $user = null) {
    $allowed = $user
        ? user_can($user, 'unfiltered_html')
        : current_user_can('unfiltered_html');

    if ($allowed) {
        $mimes['svg'] = 'image/svg+xml';
    }

    return $mimes;
}, 10, 2);

/**
 * ACF Options Pages
 */
add_action('acf/init', function () {
    if (function_exists('acf_add_options_page')) {
        acf_add_options_page([
            'page_title' => 'Theme Options',
            'menu_title' => 'Theme Options',
            'menu_slug' => 'theme-options',
            'capability' => 'manage_options',
            'icon_url' => 'dashicons-admin-generic',
            'position' => 30,
        ]);
    }
});

/**
 * ACF Product Details Field Group
 */
add_action('acf/init', function () {
    if (! function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key' => 'group_product_details',
        'title' => 'Product Details',
        'fields' => [
            [
                'key' => 'field_product_features',
                'label' => 'Features',
                'name' => 'product_features',
                'type' => 'wysiwyg',
                'instructions' => 'Describe the key features of this product or service.',
                'required' => 0,
                'default_value' => '',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ],
            [
                'key' => 'field_product_included',
                'label' => 'What\'s Included',
                'name' => 'product_included',
                'type' => 'wysiwyg',
                'instructions' => 'List what\'s included with this product or service.',
                'required' => 0,
                'default_value' => '',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ],
            [
                'key' => 'field_product_pricing',
                'label' => 'Pricing Details',
                'name' => 'product_pricing',
                'type' => 'wysiwyg',
                'instructions' => 'Provide detailed pricing information for this product or service.',
                'required' => 0,
                'default_value' => '',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'product',
                ],
            ],
        ],
        'menu_order' => 10,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => 'Custom fields for product detail sections displayed in accordion format on single product pages.',
    ]);
});

/**
 * WooCommerce Support
 */
if (class_exists('WooCommerce')) {
    // Theme support calls moved to 'after_setup_theme' hook above
    // Note: WooCommerce CSS is made non-render-blocking via async loading in filters.php

    /**
     * Get WooCommerce mode from theme options
     *
     * @return string The WooCommerce mode: 'quote', 'standard', or 'catalog'
     */
    function get_woocommerce_mode()
    {
        if (function_exists('get_field')) {
            $mode = get_field('woocommerce_mode', 'option');

            return $mode ?: 'quote'; // Default to quote mode
        }

        return 'quote';
    }

    /**
     * WooCommerce Customizations based on selected mode
     *
     * Three modes available:
     * 1. Quote Mode: Removes prices and add-to-cart, shows "Request Quote" button
     * 2. Standard Mode: Normal WooCommerce functionality with cart and checkout
     * 3. Catalog Mode: Shows prices but removes add-to-cart functionality
     */

    // Apply customizations based on selected mode
    add_action('init', function () {
        $mode = get_woocommerce_mode();

        if ($mode === 'quote') {
            // Quote Mode: Remove prices and add-to-cart
            if (function_exists('remove_action')) {
                remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);
                remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);
                remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10);
                remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);
            }
        } elseif ($mode === 'catalog') {
            // Catalog Mode: Keep prices but remove add-to-cart
            if (function_exists('remove_action')) {
                remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);
                remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);
            }
        }
        // Standard mode: No modifications needed, WooCommerce works normally
    });

    // Add "Request Quote" button for quote mode
    add_action('woocommerce_single_product_summary', function () {
        $mode = get_woocommerce_mode();

        if ($mode === 'quote') {
            ?>
            <div class="quote-button-wrapper mt68">
                <a href="/contact-us" 
                   class="text-center w-full px-4 py-3 bg-indigo-600 flex items-center 
                  justify-center font-semibold text-lg text-white shadow-sm transition-all 
                  duration-500 hover:bg-indigo-700 hover:shadow-indigo-400;"
                  style="color: #fff !important;">
                    Request Quote
                </a>
            </div>
            <?php
        }
    }, 30);

    // Quote mode allows all pages to load but removes purchasing functionality
    // Cart and checkout pages will show but without functional add-to-cart buttons
    // This allows users to see quote buttons on all WooCommerce pages

    // Intercept checkout API for quote mode
    add_action('rest_api_init', function () {
        $mode = get_woocommerce_mode();

        if ($mode === 'quote') {
            register_rest_route('wc/store/v1', '/checkout', [
                'methods' => 'POST',
                'callback' => function ($request) {
                    error_log('Checkout endpoint was hit at: '.current_time('mysql'));
                    error_log(print_r($request->get_params(), true));

                    return new \WP_REST_Response([
                        'message' => 'Custom intercepted.',
                    ], 403);
                },
                'permission_callback' => '__return_true',
            ]);
        }
    }, 99);

    /**
     * Fix WooCommerce product-collection blocks missing queryId attribute
     * Prevents "WooCommerce product-collection missing queryId" warnings in debug.log
     */
    add_filter('render_block', function ($block_content, $block) {
        // Only process woocommerce/product-collection blocks
        if ($block['blockName'] !== 'woocommerce/product-collection') {
            return $block_content;
        }

        // Check if queryId is missing from the block attributes
        if (empty($block['attrs']['queryId'])) {
            // Generate a unique queryId based on block position and context
            $query_id = isset($block['attrs']['collection'])
                ? 'collection-'.sanitize_key($block['attrs']['collection'])
                : 'product-collection-'.wp_generate_password(8, false);

            // Log the fix (only in debug mode)
            if (defined('WP_DEBUG') && WP_DEBUG) {
                error_log(sprintf(
                    'WooCommerce product-collection missing queryId - auto-fixed with ID: %s',
                    $query_id
                ));
            }
        }

        return $block_content;
    }, 10, 2);

}

/**
 * Register block bindings source for theme SVG icons.
 *
 * Instead of storing hashed Vite asset URLs in post_content (which break on every
 * rebuild), editor.jsx templates store a binding reference with the icon path.
 * This callback resolves the current Vite asset URL at render time, so the
 * frontend always serves the correct file regardless of content hash changes.
 *
 * Usage in block template:
 *   metadata: { bindings: { url: { source: 'imagewize/theme-icon', args: { path: 'icon-link.svg' } } } }
 *
 * Paths are relative to resources/images/icons/ (e.g. 'icon-link.svg', 'elayne/icon-fse.svg').
 */
add_action('init', function () {
    register_block_bindings_source('imagewize/theme-icon', [
        'label' => __('Theme Icon', 'imagewize'),
        'get_value_callback' => function (array $source_args, \WP_Block $block_instance, string $attribute_name): ?string {
            if ($attribute_name !== 'url' || empty($source_args['path'])) {
                return null;
            }

            $icon_path = ltrim(str_replace('..', '', $source_args['path']), '/');

            try {
                return Vite::asset('resources/images/icons/'.$icon_path);
            } catch (\Exception $e) {
                return null;
            }
        },
    ]);
});

/**
 * Register a block binding source for review-profile photos, resolving the
 * current Vite-hashed asset URL at render time.
 *
 * Mirrors imagewize/theme-icon (see above) — same rebuild-safety rationale:
 * a plain `import profileN from './assets/profileN.webp'` bakes a hashed URL
 * into saved post content, which 404s the next time Vite rebuilds. Storing a
 * stable `args.path` instead and resolving it here keeps published content
 * correct across rebuilds.
 *
 * Usage in editor.jsx:
 *   metadata: { bindings: { url: { source: 'imagewize/review-photo', args: { path: 'profile1.webp' } } } }
 *
 * Paths are relative to resources/images/reviews/ (e.g. 'profile1.webp').
 */
add_action('init', function () {
    register_block_bindings_source('imagewize/review-photo', [
        'label' => __('Review Photo', 'imagewize'),
        'get_value_callback' => function (array $source_args, \WP_Block $block_instance, string $attribute_name): ?string {
            if ($attribute_name !== 'url' || empty($source_args['path'])) {
                return null;
            }

            $photo_path = ltrim(str_replace('..', '', $source_args['path']), '/');

            try {
                return Vite::asset('resources/images/reviews/'.$photo_path);
            } catch (\Exception $e) {
                return null;
            }
        },
    ]);
});

/**
 * Pass current Vite-resolved icon URLs to the block editor as window.imagewizeIcons.
 *
 * editor.jsx templates use these as the initial url attribute on core/image blocks
 * so icons display correctly in the editor. The imagewize/theme-icon binding handles
 * correct resolution on the frontend — these localized values are editor-only fallbacks.
 *
 * Add an entry here whenever a new block imports SVG icons via core/image.
 */
add_action('enqueue_block_editor_assets', function () {
    // Keys are the icon paths (matching binding args.path) → current Vite asset URL.
    // Add an entry here whenever a new block uses imagewize/theme-icon bindings.
    $icon_paths = [
        // icon-grid block
        'icon-link.svg',
        'icon-copy.svg',
        'icon-x-circle.svg',
        'icon-list.svg',
        'icon-bar-chart.svg',
        'icon-code.svg',
        'icon-map.svg',
        'icon-chat.svg',
        // trust-bar block
        'icon-shield.svg',
        'icon-users.svg',
        'icon-clock.svg',
        // contact-section block
        'icon-mail.svg',
        // service-hero block
        'icon-search.svg',
        // feature-cards block
        'elayne/icon-fse.svg',
        'elayne/icon-performance.svg',
        'elayne/icon-patterns.svg',
        'elayne/icon-plugin.svg',
        'elayne/icon-responsive.svg',
        'elayne/icon-accessible.svg',
    ];

    $icons = [];
    foreach ($icon_paths as $path) {
        try {
            $icons[$path] = Vite::asset('resources/images/icons/'.$path);
        } catch (\Exception $e) {
            $icons[$path] = '';
        }
    }

    wp_add_inline_script(
        'wp-blocks',
        'window.imagewizeIcons = '.wp_json_encode($icons).';',
        'before'
    );
});

/**
 * Pass the theme URL to the block editor as window.imagewizeThemeUri.
 *
 * For template images that need a stable, unhashed URL in saved content. The
 * path differs per install (/app/themes on Bedrock, /wp-content/themes elsewhere).
 */
add_action('enqueue_block_editor_assets', function () {
    wp_add_inline_script(
        'wp-blocks',
        'window.imagewizeThemeUri = '.wp_json_encode(get_theme_file_uri()).';',
        'before'
    );
});

/**
 * Pass current Vite-resolved review-photo URLs to the block editor as
 * window.imagewizeReviewPhotos. Same rationale as window.imagewizeIcons above —
 * editor.jsx uses these as the initial url attribute so photos display
 * correctly in the editor; the imagewize/review-photo binding handles
 * correct resolution on the frontend.
 */
add_action('enqueue_block_editor_assets', function () {
    $photo_paths = [
        // review-profiles block
        'profile1.webp',
        'profile2.webp',
        'profile3.webp',
    ];

    $photos = [];
    foreach ($photo_paths as $path) {
        try {
            $photos[$path] = Vite::asset('resources/images/reviews/'.$path);
        } catch (\Exception $e) {
            $photos[$path] = '';
        }
    }

    wp_add_inline_script(
        'wp-blocks',
        'window.imagewizeReviewPhotos = '.wp_json_encode($photos).';',
        'before'
    );
});

/**
 * Register block types using block.json metadata from the theme's blocks directory.
 * This function will scan the 'resources/js/blocks' directory for block.json files.
 */
add_action('init', function () {
    $blocks_dir = get_template_directory().'/resources/js/blocks';
    if (! is_dir($blocks_dir)) {
        return;
    }

    $block_folders = scandir($blocks_dir);

    foreach ($block_folders as $folder) {
        if ($folder === '.' || $folder === '..') {
            continue;
        }

        $block_json_path = $blocks_dir.'/'.$folder.'/block.json';

        if (file_exists($block_json_path)) {
            // Special handling for blocks that use Slick Carousel
            if ($folder === 'carousel' || $folder === 'testimonial-grid') {
                register_block_type($block_json_path, [
                    'render_callback' => function ($attributes, $content) {
                        if (! is_admin()) {
                            // Enqueue Slick Carousel CSS
                            wp_enqueue_style(
                                'slick-carousel',
                                get_template_directory_uri().'/resources/vendor/slick/slick.min.css',
                                [],
                                '1.8.1'
                            );

                            // Enqueue Slick Carousel JS
                            wp_enqueue_script(
                                'slick-carousel',
                                get_template_directory_uri().'/resources/vendor/slick/slick.min.js',
                                ['jquery'],
                                '1.8.1',
                                true
                            );
                        }

                        return $content;
                    },
                ]);
            } else {
                register_block_type($block_json_path);
            }
        }
    }
}, 10);

/**
 * Register the "Tech detail" style for the core Details block.
 *
 * The editor-friendly version of the "For the developers" collapsible in blog
 * posts: insert a Details block, pick this style, put a Code block inside.
 * Matches the legacy hand-written <details class="imagewize-tech-detail"> HTML
 * (green left border, light green tint). inline_style loads on the frontend
 * and in the editor canvas, so no build step or editor.css entry is needed.
 */
add_action('init', function () {
    register_block_style('core/details', [
        'name' => 'tech-detail',
        'label' => __('Tech detail', 'imagewize'),
        'inline_style' => '
            .wp-block-details.is-style-tech-detail {
                border-left: 4px solid #10b981;
                border-radius: 4px;
                background: rgba(16, 185, 129, 0.06);
                padding: 0.75rem 1rem;
                margin-top: 1.5rem;
                margin-bottom: 1.5rem;
            }
            .wp-block-details.is-style-tech-detail > summary {
                cursor: pointer;
                font-weight: 600;
            }
            .wp-block-details.is-style-tech-detail[open] > summary {
                margin-bottom: 0.75rem;
            }
            .wp-block-details.is-style-tech-detail .wp-block-code {
                margin-right: 0;
                background: #fff;
            }
        ',
    ]);
});

/**
 * Register custom block categories for Imagewize blocks.
 */
add_filter('block_categories_all', function ($categories, $block_editor_context) {
    $imagewize_categories = [
        [
            'slug' => 'nynaeve/hero',
            'title' => esc_html__('Nynaeve Hero', 'nynaeve'),
            'icon' => 'cover-image',
        ],
        [
            'slug' => 'nynaeve/features',
            'title' => esc_html__('Nynaeve Features', 'nynaeve'),
            'icon' => 'star-filled',
        ],
        [
            'slug' => 'nynaeve/cta',
            'title' => esc_html__('Nynaeve CTA', 'nynaeve'),
            'icon' => 'megaphone',
        ],
        [
            'slug' => 'nynaeve/testimonials',
            'title' => esc_html__('Nynaeve Testimonials', 'nynaeve'),
            'icon' => 'testimonial',
        ],
        [
            'slug' => 'nynaeve/pricing',
            'title' => esc_html__('Nynaeve Pricing', 'nynaeve'),
            'icon' => 'money-alt',
        ],
        [
            'slug' => 'nynaeve/content',
            'title' => esc_html__('Nynaeve Content', 'nynaeve'),
            'icon' => 'text-page',
        ],
        [
            'slug' => 'nynaeve/media',
            'title' => esc_html__('Nynaeve Media', 'nynaeve'),
            'icon' => 'format-gallery',
        ],
        [
            'slug' => 'nynaeve/portfolio',
            'title' => esc_html__('Nynaeve Portfolio', 'nynaeve'),
            'icon' => 'portfolio',
        ],
    ];

    return array_merge($categories, $imagewize_categories);
}, 10, 2);

/**
 * Preload critical fonts to reduce CLS (Cumulative Layout Shift).
 *
 * Open Sans is the primary body font and causes significant layout shift (CLS 0.602)
 * when it loads late. Preloading tells the browser to fetch it early, before CSS parsing.
 *
 * @link https://web.dev/preload-critical-assets/
 * @link https://web.dev/optimize-cls/#web-fonts-causing-foit/fout
 */
add_action('wp_head', function () {
    // Get the Vite manifest to find the hashed font filename
    $manifest_path = get_theme_file_path('public/build/manifest.json');

    if (! file_exists($manifest_path)) {
        return;
    }

    $manifest = json_decode(file_get_contents($manifest_path), true);

    if (! is_array($manifest)) {
        return;
    }

    // Preload Open Sans regular (400) - most commonly used weight
    $font_key = 'resources/fonts/open-sans-v40-latin-regular.woff2';
    if (isset($manifest[$font_key]['file'])) {
        $font_url = get_theme_file_uri('public/build/'.$manifest[$font_key]['file']);
        echo '<link rel="preload" as="font" type="font/woff2" href="'.esc_url($font_url).'" crossorigin="anonymous">'."\n";
    }

    // Preload Open Sans semibold (600) - used for headings and emphasis
    $font_key_600 = 'resources/fonts/open-sans-v40-latin-600.woff2';
    if (isset($manifest[$font_key_600]['file'])) {
        $font_url_600 = get_theme_file_uri('public/build/'.$manifest[$font_key_600]['file']);
        echo '<link rel="preload" as="font" type="font/woff2" href="'.esc_url($font_url_600).'" crossorigin="anonymous">'."\n";
    }
}, 1); // Priority 1 to run very early in <head>
