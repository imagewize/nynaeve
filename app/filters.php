<?php

/**
 * Theme filters.
 */

namespace App;

/**
 * Customize excerpt length
 */
add_filter('excerpt_length', function () {
    return 25; // Adjust this number to control the word count
});

/**
 * Add "..." to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return '...';
});

/**
 * Remove the default widgets editor depenedencies check.
 *
 * @return void
 */
remove_filter('admin_head', 'wp_check_widget_editor_deps');

/**
 * Set ACF JSON Save Path Location
 *
 * @param  string  $path  The default path
 * @return string
 */
function my_acf_json_save_point($path)
{
    // Get current field group being saved
    $field_group = false;
    if (! empty($_POST['acf_field_group'])) {
        $field_group = $_POST['acf_field_group'];
    }

    // Default path
    $custom_path = get_stylesheet_directory().'/resources/acf-json';

    if ($field_group && isset($field_group['title'])) {
        if ($field_group['title'] === 'Homepage Builder') {
            $custom_path = get_stylesheet_directory().'/resources/acf-json/homepage-builder';
        }
    }

    // Create directory if it doesn't exist
    if (! file_exists($custom_path)) {
        wp_mkdir_p($custom_path);
    }

    return $custom_path;
}
/**
 * Set ACF JSON Load Path Location
 *
 * @param  array  $paths  The default paths
 * @return array
 */
add_filter('acf/settings/save_json', __NAMESPACE__.'\\my_acf_json_save_point');

/**
 * Remove the required fields legend from Gravity Forms
 *
 * @return string Empty string to remove the legend
 */
add_filter('gform_required_legend', '__return_empty_string');

/**
 * Make non-critical stylesheets non-render-blocking
 * Uses the "print media" technique to load CSS asynchronously
 *
 * @param  string  $html  The link tag HTML
 * @param  string  $handle  The stylesheet handle
 * @return string Modified HTML
 */
add_filter('style_loader_tag', function ($html, $handle) {
    // List of non-critical stylesheets to load asynchronously
    // NOTE: Do NOT include stylesheets with specific media queries (like woocommerce-smallscreen)
    // as the async technique would break their responsive behavior
    $async_styles = [
        // Classic WooCommerce styles
        'woocommerce-layout',
        // 'woocommerce-smallscreen', // EXCLUDED: Has media query for max-width:768px - must preserve!
        'woocommerce-general',
        'brands-styles', // WooCommerce Brands plugin
        // WooCommerce Blocks styles
        'wc-blocks-style',
        'wc-blocks-vendors-style',
        // NOTE: wp-block-library is deliberately absent. Columns, buttons and other
        // core layouts depend on it; async loading painted the homepage hero
        // stacked and then rearranged it (CLS up to 1.7, Dec 28 2026).
        // Custom block styles (below-the-fold on homepage)
        'imagewize-feature-list-grid-style',
        'imagewize-testimonial-grid-style',
        'imagewize-carousel-style',
        'imagewize-content-image-text-card-style',
        'imagewize-related-articles-style',
        'imagewize-pricing-style',
        'imagewize-pricing-tiers-style',
        'imagewize-faq-style',
        'imagewize-cta-columns-style',
        'imagewize-cta-block-blue-style',
        // NOTE: imagewize/about is deliberately absent. It renders above the fold on
        // the homepage, directly under the hero, so deferring its stylesheet would
        // cause a visible FOUC.
        'imagewize-review-profiles-style',
        'imagewize-two-column-card-style',
        'imagewize-multi-column-content-style',
        'imagewize-page-heading-blue-style',
        // Below-the-fold section blocks. The homepage renders ~12 of these as
        // separate render-blocking files; async them to shorten the mobile
        // request chain (PSI read Dec 28 2026). Hero blocks stay blocking.
        'imagewize-icon-grid-style',
        'imagewize-service-blocks-style',
        'imagewize-service-intro-style',
        'imagewize-expect-list-style',
        'imagewize-case-studies-style',
        'imagewize-contact-section-style',
        'imagewize-blueprint-diagram-style',
        'imagewize-related-links-style',
        'imagewize-newsletter-signup-style',
        'imagewize-feature-cards-style',
        'imagewize-slide-style',
        'imagewize-site-analyzer-style',
        // NOTE: imagewize-quick-summary-style stays render-blocking: the summary
        // box sits near the top of posts, async would flash/shift it.
    ];

    if (in_array($handle, $async_styles, true)) {
        // Change media to print, swap to all on load
        // Only target media='all' to preserve specific media queries
        $html = str_replace(
            "media='all'",
            "media='print' onload=\"this.media='all'\"",
            $html
        );
    }

    return $html;
}, 10, 2);

/**
 * Blueprint landing template: true when the Blueprint page template is active.
 */
function is_blueprint_template(): bool
{
    return is_page() && str_contains((string) get_page_template_slug(), 'template-blueprint');
}

/**
 * Add the scoping class used by the Blueprint styles.
 */
add_filter('body_class', function (array $classes) {
    if (is_blueprint_template()) {
        $classes[] = 'page-blueprint';
    }

    return $classes;
});

/**
 * Checkup landing template: true when the Checkup page template is active.
 */
function is_checkup_template(): bool
{
    return is_page() && str_contains((string) get_page_template_slug(), 'template-checkup');
}

/**
 * Add the scoping class used by the Checkup styles.
 */
add_filter('body_class', function (array $classes) {
    if (is_checkup_template()) {
        $classes[] = 'page-checkup';
    }

    return $classes;
});

/**
 * Checkup template: the page is navy, so the Min auditor paints its scan reports
 * dark too (it otherwise renders a light report panel).
 */
add_filter('min_report_theme', fn () => is_checkup_template() ? 'dark' : 'light');

/**
 * Webshop Offer landing template: true when the Webshop Offer page template is active.
 */
function is_webshop_offer_template(): bool
{
    return is_page() && str_contains((string) get_page_template_slug(), 'template-webshop-offer');
}

/**
 * In-page anchor nav and CTA of the Webshop Offer header, per page slug. Each offer
 * page has its own section ids, so a shared list would leave dead anchors. Pages
 * not listed get the €65 fix page set; the page's own `_nl_nav_links` / `_nl_nav_cta` meta overrides both. A CTA may carry a third, shorter label shown
 * below 640px. Filter: `nynaeve/webshop_nav`.
 *
 * @return array{links: array<int, array{0: string, 1: string}>, cta: array{0: string, 1: string, 2?: string}}
 */
function webshop_nav(): array
{
    $sets = [
        'nl-woocommerce-snelheidsoptimalisatie' => [
            'links' => [['#aanpak', 'Aanpak'], ['#werkwijze', 'Werkwijze'], ['#prijs', 'Prijs'], ['#faq', 'FAQ']],
            'cta' => ['#aanvragen', 'Vraag een offerte aan', 'Offerte'],
        ],
        'nl-wordpress-snelheid-optimalisatie' => [
            'links' => [['#signalen', 'Signalen'], ['#aanpak', 'Aanpak'], ['#werkwijze', 'Werkwijze'], ['#tarieven', 'Tarief'], ['#faq', 'FAQ']],
            'cta' => ['#aanvragen', 'Vraag een audit aan', 'Audit'],
        ],
        'nl-wordpress-developer-inhuren' => [
            'links' => [['#aanpak', 'Hulp'], ['#klussen', 'Klussen'], ['#werkwijze', 'Werkwijze'], ['#tarieven', 'Tarief'], ['#faq', 'FAQ']],
            'cta' => ['#aanvragen', 'Boek hulp'],
        ],
        'nl-wordpress-website-terugzetten' => [
            'links' => [['#signalen', 'Signalen'], ['#werkwijze', 'Werkwijze'], ['#waarom', 'Bewijs'], ['#tarieven', 'Tarief'], ['#faq', 'FAQ']],
            'cta' => ['#aanvragen', 'Vraag hulp aan', 'Hulp'],
        ],
        'nl-wordpress-website-gehackt' => [
            'links' => [['#signalen', 'Signalen'], ['#werkwijze', 'Werkwijze'], ['#waarom', 'Waarom'], ['#tarieven', 'Tarief'], ['#faq', 'FAQ']],
            'cta' => ['#aanvragen', 'Vraag hulp aan', 'Hulp'],
        ],
        'nl-wordpress-website-overnemen' => [
            'links' => [['#signalen', 'Signalen'], ['#wie-heeft-wat', 'Eigendom'], ['#werkwijze', 'Werkwijze'], ['#tarieven', 'Tarief'], ['#faq', 'FAQ']],
            'cta' => ['#aanvragen', 'Vertel over je site', 'Aanvragen'],
        ],
        'nl-website-laten-maken-vaste-prijs' => [
            'links' => [['#signalen', 'Voor wie'], ['#tarieven', 'Prijzen'], ['#waarom', 'Voorbeeld'], ['#werkwijze', 'Werkwijze'], ['#faq', 'FAQ']],
            'cta' => ['#aanvragen', 'Vraag een offerte aan', 'Offerte'],
        ],
    ];

    $default = [
        'links' => [['#werkwijze', 'Werkwijze'], ['#fixes', 'Fixes'], ['#orderwaarde', 'Orderwaarde'], ['#prijs', 'Prijs'], ['#faq', 'FAQ']],
        'cta' => ['#aanvragen', 'Vraag je fix aan'],
    ];

    $slug = is_page() ? (string) get_post_field('post_name', get_queried_object_id()) : '';
    $nav = $sets[$slug] ?? $default;

    // Per-page meta (Page > "Dutch header nav" box) wins over the slug map; each half falls back on its own.
    if (is_page()) {
        $links = parse_nl_nav_links((string) get_post_meta(get_queried_object_id(), NL_NAV_LINKS_META, true));
        $cta = parse_nl_nav_cta((string) get_post_meta(get_queried_object_id(), NL_NAV_CTA_META, true));
        $nav = ['links' => $links ?: $nav['links'], 'cta' => $cta ?: $nav['cta']];
    }

    return apply_filters('nynaeve/webshop_nav', $nav, $slug);
}

const NL_NAV_LINKS_META = '_nl_nav_links';
const NL_NAV_CTA_META = '_nl_nav_cta';

/**
 * Parse the `_nl_nav_links` meta: one `#anchor|Label` per line. Anything that is not an in-page anchor is dropped.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function parse_nl_nav_links(string $raw): array
{
    $links = [];

    foreach (preg_split('/\R/', $raw) ?: [] as $line) {
        [$href, $label] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');

        if (preg_match('/^#[A-Za-z0-9_-]+$/', $href) && $label !== '') {
            $links[] = [$href, sanitize_text_field($label)];
        }
    }

    return $links;
}

/**
 * Parse the `_nl_nav_cta` meta: `#anchor|Label` or `#anchor|Label|Short label` (short label shows below 640px).
 *
 * @return array{0: string, 1: string, 2?: string}|null
 */
function parse_nl_nav_cta(string $raw): ?array
{
    $parts = array_map('trim', explode('|', trim($raw), 3));

    if (! preg_match('/^#[A-Za-z0-9_-]+$/', $parts[0]) || ($parts[1] ?? '') === '') {
        return null;
    }

    $cta = [$parts[0], sanitize_text_field($parts[1])];

    if (($parts[2] ?? '') !== '') {
        $cta[] = sanitize_text_field($parts[2]);
    }

    return $cta;
}

/**
 * "Dutch header nav" box on pages: lets the header anchors and CTA be set per page, no theme release needed.
 */
add_action('add_meta_boxes_page', function () {
    add_meta_box('nl-header-nav', __('Dutch header nav', 'nynaeve'), function (\WP_Post $post) {
        wp_nonce_field('nl_header_nav', 'nl_header_nav_nonce');
        echo '<p><label for="nl-nav-links"><strong>'.esc_html__('Anchors (one per line: #anchor|Label)', 'nynaeve').'</strong></label></p>';
        echo '<textarea id="nl-nav-links" name="nl_nav_links" rows="6" class="widefat code">'.esc_textarea((string) get_post_meta($post->ID, NL_NAV_LINKS_META, true)).'</textarea>';
        echo '<p><label for="nl-nav-cta"><strong>'.esc_html__('CTA (#anchor|Label or #anchor|Label|Short label)', 'nynaeve').'</strong></label></p>';
        echo '<input type="text" id="nl-nav-cta" name="nl_nav_cta" class="widefat code" value="'.esc_attr((string) get_post_meta($post->ID, NL_NAV_CTA_META, true)).'">';
        echo '<p class="description">'.esc_html__('Used on pages with the Webshop Offer template. Empty fields fall back to the theme defaults.', 'nynaeve').'</p>';
    }, 'page', 'side');
});

add_action('save_post_page', function (int $postId) {
    if (! isset($_POST['nl_header_nav_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nl_header_nav_nonce'])), 'nl_header_nav')
        || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || ! current_user_can('edit_post', $postId)) {
        return;
    }

    foreach ([NL_NAV_LINKS_META => 'nl_nav_links', NL_NAV_CTA_META => 'nl_nav_cta'] as $meta => $field) {
        $value = trim((string) wp_unslash($_POST[$field] ?? ''));
        $value === '' ? delete_post_meta($postId, $meta) : update_post_meta($postId, $meta, sanitize_textarea_field($value));
    }
});

/**
 * The Dutch landing pages shown in the mobile menu submenu (slug => [label, description]).
 *
 * @return array<string, array{0: string, 1: string}>
 */
function nl_network_pages(): array
{
    return apply_filters('nynaeve/nl_network_pages', [
        'nl-woocommerce-snelheidsoptimalisatie' => ['WooCommerce sneller maken', 'Vaste prijs, rapport voor én na'],
        'nl-woocommerce-webshop-optimalisatie' => ['Webshop optimalisatie', 'Checkout, iDEAL, plugins'],
        'nl-wordpress-snelheid-optimalisatie' => ['WordPress sneller maken', 'Meting voor én na'],
        'nl-wordpress-website-terugzetten' => ['Website terugzetten', 'Kapot na een update of storing'],
        'nl-wordpress-website-gehackt' => ['Website gehackt', 'Opschonen en weer online'],
        'nl-wordpress-website-overnemen' => ['Website overnemen', 'Webbouwer weg of onbereikbaar'],
        'nl-website-laten-maken-vaste-prijs' => ['Website laten maken', 'Zes pagina’s, vaste prijs'],
        'nl-wordpress-developer-inhuren' => ['WordPress developer inhuren', 'Klussen per uur'],
        'nl-woocommerce-specialist-inhuren' => ['WooCommerce specialist inhuren', 'Hulp bij je webshop'],
    ]);
}

/**
 * Add the scoping class used by the Webshop Offer styles.
 */
add_filter('body_class', function (array $classes) {
    if (is_webshop_offer_template() || is_dutch_home_template() || is_services_home_template()) {
        $classes[] = 'page-webshop';
    }

    if (is_services_home_template()) {
        $classes[] = 'page-services-home';
    }

    return $classes;
});

/**
 * Dutch Home template: true when the Dutch Home page template is active (uses the Dutch anchor header).
 */
function is_dutch_home_template(): bool
{
    return is_page() && str_contains((string) get_page_template_slug(), 'template-dutch-home');
}

/**
 * Services Home template: the English home laid out like the Dutch hub. Loads webshop.css, keeps the main header.
 */
function is_services_home_template(): bool
{
    return is_page() && str_contains((string) get_page_template_slug(), 'template-services-home');
}

/**
 * Language switch for the header: ['label' => 'NL'|'EN', 'url' => ..., 'lang' => 'nl'|'en'] or null.
 * The English front page links to the Dutch hub (/nl/); a Dutch page links to its English
 * counterpart; other pages use the hreflang group from the seo-hreflang mu-plugin. No
 * counterpart means no switch, so the link never lands on the wrong page.
 */
function language_switch(): ?array
{
    if (is_front_page()) {
        return ['label' => 'NL', 'url' => home_url('/nl/'), 'lang' => 'nl'];
    }

    if (! is_singular() || ! function_exists('imagewize_hreflang_alternates')) {
        return null;
    }

    $id = get_queried_object_id();
    $locale = function_exists('imagewize_hreflang_locale') ? imagewize_hreflang_locale($id) : null;
    $alternates = imagewize_hreflang_alternates($id);

    if ($locale && str_starts_with($locale, 'nl')) {
        $url = $alternates['en'] ?? (get_page_template_slug($id) === 'template-dutch-home.blade.php' ? home_url('/') : null);

        return $url ? ['label' => 'EN', 'url' => $url, 'lang' => 'en'] : null;
    }

    return isset($alternates['nl-NL']) ? ['label' => 'NL', 'url' => $alternates['nl-NL'], 'lang' => 'nl'] : null;
}

/**
 * Christmas home templates (EN and NL): true when either seasonal template is active.
 */
function is_christmas_template(): bool
{
    return is_page() && str_contains((string) get_page_template_slug(), 'template-christmas');
}

function is_christmas_nl_template(): bool
{
    return is_page() && str_contains((string) get_page_template_slug(), 'template-christmas-nl');
}

/**
 * Add the scoping class used by the Christmas styles.
 */
add_filter('body_class', function (array $classes) {
    if (is_christmas_template()) {
        $classes[] = 'page-christmas';
    }

    return $classes;
});

/**
 * Christmas templates: inject the decoration (snow, garland, sleigh, snow drift) into the
 * .xm-hero and .xm-close groups. It is not saved in the page, so it disappears when the page
 * goes back to a normal template and cannot be broken by editing the content.
 */
add_filter('render_block_core/group', function (string $html, array $block) {
    if (! is_christmas_template()) {
        return $html;
    }

    $classes = ' '.($block['attrs']['className'] ?? '').' ';
    $part = str_contains($classes, ' xm-hero ') ? 'hero' : (str_contains($classes, ' xm-close ') ? 'close' : null);

    if ($part === null) {
        return $html;
    }

    $decor = \Roots\view('partials.christmas-decor', ['part' => $part])->render();

    // After the opening tag of the group, so the decoration sits behind the content (z-index in CSS).
    return preg_replace('/^(\s*<div[^>]*>)/', '$1'.addcslashes($decor, '\\$'), $html, 1) ?? $html;
}, 10, 2);

/**
 * Serve team avatars from the media library instead of Gravatar, which some
 * countries (Thailand) block, leaving a broken image. Users without a mapped
 * or uploaded photo keep their Gravatar. Filter: `nynaeve/local_avatars`
 * (user nicename => attachment slug).
 */
add_filter('pre_get_avatar_data', function (array $args, $idOrEmail): array {
    if (! empty($args['force_default'])) {
        return $args;
    }

    $user = match (true) {
        $idOrEmail instanceof \WP_User => $idOrEmail,
        $idOrEmail instanceof \WP_Post => get_userdata((int) $idOrEmail->post_author),
        $idOrEmail instanceof \WP_Comment => $idOrEmail->user_id
            ? get_userdata((int) $idOrEmail->user_id)
            : get_user_by('email', $idOrEmail->comment_author_email),
        is_numeric($idOrEmail) => get_userdata((int) $idOrEmail),
        is_string($idOrEmail) && is_email($idOrEmail) => get_user_by('email', $idOrEmail),
        default => false,
    };

    $avatars = apply_filters('nynaeve/local_avatars', ['jasper' => 'jasper-frumau-imagewize-square']);
    $slug = $user ? ($avatars[$user->user_nicename] ?? null) : null;
    // Not get_page_by_path(): it misses attachments that were uploaded to a post.
    $ids = $slug ? get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'name' => $slug, 'numberposts' => 1, 'fields' => 'ids']) : [];
    $size = (int) $args['size'];
    $url = $ids ? wp_get_attachment_image_url($ids[0], [$size, $size]) : false;

    if ($url) {
        $args['url'] = $url;
        $args['found_avatar'] = true;
    }

    return $args;
}, 10, 2);
