@props(['items'])

{{--
  Mobile menu (below lg). Desktop uses <x-menu-item> and <x-mega-menu>.

  No JavaScript: the panel and its groups are <details>, so keyboard use and the
  expanded/collapsed state come from the browser. The shared `name` keeps one
  group open at a time. Styles: app.css "3.5 Mobile Menu".

  Everything comes from the WordPress menu, except the Pricing link and the button:
    - children of the `mega-menu` item become groups at the first level
    - another top-level item with children becomes a group of its own
    - everything else is listed below the groups; the contact page is left out,
      because the button already goes there
  A group shows one level of links.
--}}

@php
    $hasChildren = fn ($item) => is_array($item->children) && count($item->children) > 0;
    $path = fn ($url) => untrailingslashit((string) strtok((string) $url, '#?'));
    $contactUrl = home_url('/contact/');
    $pricingUrl = home_url('/pricing/');

    $entries = collect($items)->flatMap(
        fn ($item) => str_contains($item->classes ?? '', 'mega-menu') && $hasChildren($item) ? array_values($item->children) : [$item]
    );
    $groups = $entries->filter($hasChildren)->values();
    $links = $entries->reject($hasChildren)
        ->reject(fn ($item) => $path($item->url) === $path($contactUrl))
        ->map(fn ($item) => ['url' => $item->url, 'label' => $item->label, 'active' => $item->active, 'target' => $item->target])
        ->values();

    if (! $links->contains(fn ($link) => $path($link['url']) === $path($pricingUrl))) {
        $links->splice(1, 0, [['url' => $pricingUrl, 'label' => 'Pricing', 'active' => is_page('pricing'), 'target' => '']]);
    }
@endphp

<details class="mobile-menu lg:hidden">
    <summary class="mobile-menu-toggle" aria-label="Menu">
        <svg class="open-icon" width="20" height="20" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z"/></svg>
        <svg class="close-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19"/></svg>
    </summary>

    <div class="mobile-menu-panel">
        <div class="mobile-menu-body">
            @foreach ($groups as $group)
                <details class="mobile-menu-group" name="mobile-menu-group" @if ($loop->first) open @endif>
                    <summary>{!! $group->label !!}</summary>
                    <ul>
                        @foreach ($group->children as $link)
                            <li>
                                <a href="{{ $link->url }}" class="mobile-menu-link"
                                   @if ($link->target) target="{{ $link->target }}" @endif
                                   @if ($link->active) aria-current="page" @endif>
                                    <span class="ic"><x-mega-icon :classes="$link->classes ?? ''" /></span>
                                    <span>
                                        <span class="name">{!! $link->label !!}</span>
                                        @if (!empty($link->description))
                                            <span class="desc">{!! $link->description !!}</span>
                                        @endif
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </details>
            @endforeach

            <ul class="mobile-menu-links">
                @foreach ($links as $link)
                    <li>
                        <a href="{{ $link['url'] }}"
                           @if ($link['target']) target="{{ $link['target'] }}" @endif
                           @if ($link['active']) aria-current="page" @endif>{!! $link['label'] !!}</a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="mobile-menu-foot">
            <a href="{{ $contactUrl }}">Get a Free Quote</a>
            <p>Not sure where to start? Describe your site or store.</p>
        </div>
    </div>
</details>
