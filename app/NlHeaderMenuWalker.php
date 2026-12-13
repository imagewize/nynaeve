<?php

namespace App;

/**
 * Renders the "NL Header Navigation" menu as plain desktop links (lg and up) in the Dutch landing page header.
 * Site-wide links live here; per-page anchors come from the page's `_nl_nav_links` meta (see `webshop_nav()`).
 */
class NlHeaderMenuWalker extends \Walker_Nav_Menu
{
    public function start_lvl(&$output, $depth = 0, $args = null) {}

    public function end_lvl(&$output, $depth = 0, $args = null) {}

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $current = in_array('current-menu-item', (array) $item->classes, true);

        $output .= '<a class="hidden py-3 text-sm font-medium no-underline hover:text-(--ws-navy) lg:inline-block '
            .($current ? 'text-(--ws-navy)' : 'text-(--ws-muted)').'" href="'.esc_url($item->url).'"'
            .($current ? ' aria-current="page"' : '').'>'.esc_html($item->title).'</a>';
    }

    public function end_el(&$output, $item, $depth = 0, $args = null) {}
}
