@props(['item'])

{{--
  Mega menu: an alternate renderer for ONE flagged top-level menu item
  (CSS class `mega-menu`). All link data still lives in the WordPress menu and
  is edited in nav-menus.php — this only changes how it is displayed.

  Desktop only (lg and up); mobile-menu.blade.php renders the same children below lg.
  Root reuses `.submenu-list`: `.group:hover > .submenu-list` reveals it, plus the
  hover bridge.

  Labelled columns with icons, descriptions and a hardcoded CTA: a card in
  column 4, or a strip below the columns when a fifth group fills column 4.

  Column layout (see app.css "3.4 Mega Menu") is positional: group 1 fills
  column 1, groups 2 and 3 stack in column 2, group 4 fills column 3, an optional
  group 5 fills column 4. Keep the shortest group third. imagewize.com order
  (Dec 2026): Fix or take over · Webshops · Hosting & search · New site or
  theme · AI.
--}}

@php($groups = is_array($item->children) ? $item->children : [])
@php($hasFifthGroup = count($groups) > 4)

<ul class="submenu-list mega-menu-panel text-sm text-white"
    role="menu"
    aria-label="{{ $item->label }} submenu">
    <div>

        {{-- ===== Desktop grid panel ===== --}}
        <div class="mega-inner">
            <div class="mega-grid">
                @foreach ($groups as $group)
                    <div class="mega-group">
                        <p class="mega-heading"><span class="bar"></span>{!! $group->label !!}</p>
                        @if (is_array($group->children) && count($group->children))
                            <ul class="mega-list">
                                @foreach ($group->children as $link)
                                    <li>
                                        <a href="{{ $link->url }}" class="mega-link" role="menuitem"
                                           @if ($link->target) target="{{ $link->target }}" @endif>
                                            <span class="ic"><x-mega-icon :classes="$link->classes ?? ''" /></span>
                                            <span class="txt">
                                                <span class="name">{!! $link->label !!}</span>
                                                @if (!empty($link->description))
                                                    <span class="desc">{!! $link->description !!}</span>
                                                @endif
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endforeach

                {{-- Four groups or fewer: featured CTA card in column 4. Hardcoded by design (a WP menu can't hold rich card copy). --}}
                @unless ($hasFifthGroup)
                    <div class="mega-feature">
                        <p class="eyebrow">Not sure where to start?</p>
                        <h3>Tell us what you need. We'll tell you what it costs.</h3>
                        <p>Describe your site or store and get a clear quote. No commitment required.</p>
                        <div class="mega-cta-row">
                            <a href="{{ home_url('/contact/') }}" class="btn btn-primary">Get a Free Quote</a>
                            <a href="{{ home_url('/services/') }}" class="btn btn-ghost">View Pricing</a>
                        </div>
                    </div>
                @endunless
            </div>

            {{-- Five groups: the fifth fills column 4, the CTA becomes a strip below. --}}
            @if ($hasFifthGroup)
                <div class="mega-strip">
                    <p>Not sure where to start? Describe your site or store and get a clear quote.</p>
                    <a href="{{ home_url('/contact/') }}" class="btn btn-primary">Get a Free Quote</a>
                </div>
            @endif
        </div>

    </div>
</ul>
