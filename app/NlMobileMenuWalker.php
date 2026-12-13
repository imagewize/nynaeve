<?php

namespace App;

/**
 * Renders the "NL Mobile Navigation" menu for the Dutch landing pages.
 *
 * Top-level items are plain links; a top-level item with children becomes an
 * open-by-default <details> accordion. Child item descriptions (the optional
 * "Description" field in Appearance > Menus) show as a second line.
 */
class NlMobileMenuWalker extends \Walker_Nav_Menu
{
    private const LINK = 'flex min-h-12 items-center border-b border-(--ws-line) px-1 font-montserrat font-semibold text-(--ws-navy) no-underline';

    public function start_lvl(&$output, $depth = 0, $args = null)
    {
        $output .= '<div class="my-2 rounded-2xl border border-(--ws-line) bg-white px-3.5 py-1">';
    }

    public function end_lvl(&$output, $depth = 0, $args = null)
    {
        $output .= '</div></details>';
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $title = esc_html($item->title);
        $url = esc_url($item->url);
        $current = in_array('current-menu-item', (array) $item->classes, true);
        $hasChildren = in_array('menu-item-has-children', (array) $item->classes, true);

        if ($depth === 0 && $hasChildren) {
            $output .= '<details class="group" open><summary class="'.self::LINK.' cursor-pointer list-none justify-between [&::-webkit-details-marker]:hidden">'.$title
                .'<span class="mr-1 size-2 rotate-45 border-r-2 border-b-2 border-(--ws-muted) transition-transform group-open:-rotate-135" aria-hidden="true"></span></summary>';

            return;
        }

        if ($depth === 0) {
            $output .= '<a class="'.self::LINK.'" href="'.$url.'">'.$title.'</a>';

            return;
        }

        $tone = $current ? 'font-bold text-(--ws-cta)' : 'text-(--ws-ink)';
        $output .= '<a class="flex min-h-11.5 flex-col justify-center border-b border-(--ws-line) py-2 no-underline last:border-b-0 '.$tone.'" href="'.$url.'"'
            .($current ? ' aria-current="page"' : '').'><span>'.$title.'</span>'
            .($item->description ? '<span class="text-xs font-normal text-(--ws-muted)">'.esc_html($item->description).'</span>' : '')
            .'</a>';
    }

    public function end_el(&$output, $item, $depth = 0, $args = null)
    {
    }
}
