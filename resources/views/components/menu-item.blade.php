@props(['item', 'level' => 0])

{{-- Desktop menu item (lg and up). Mobile: mobile-menu.blade.php. --}}

@php
    $hasChildren = is_array($item->children) && count($item->children) > 0;
    $isTopLevel = $level === 0;
    $isSecondLevel = $level === 1;
    $children = $hasChildren ? $item->children : [];
    $isMega = $isTopLevel && str_contains($item->classes ?? '', 'mega-menu');
@endphp

<li class="group my-menu-item relative
    {{ $item->classes ?? '' }}
    {{ $item->active && !str_contains($item->url, '#') ? 'active
    text-white lg:before:absolute lg:before:left-1/2 lg:before:bottom-0 lg:before:w-10 lg:before:h-0.75
    lg:before:-ml-5.25 lg:before:bg-neutral-600 lg:before:content-[""] lg:before:block
    lg:before:transition-all lg:before:duration-300 lg:before:ease-in-out lg:before:z-48' : '' }}
    lg:block py-2 px-4 no-underline font-open-sans"
    role="none">
    
    <!-- Wrapper for parent link and chevron -->
    <div class="flex items-center gap-1 whitespace-nowrap">
        <a href="{{ str_contains($item->url, '#') && !Str::startsWith($item->url, home_url()) ? esc_url(home_url('/')) . ltrim($item->url, '/') : $item->url }}"
           role="menuitem"
           @if ($hasChildren)
             aria-haspopup="true"
           @endif
           class="inline-block no-underline uppercase whitespace-nowrap
           {{ $level === 0 ? 'text-white hover:text-white' : 'text-secondary' }}
           {{ $level === 1 ? 'hover:text-primary' : '' }}
           {{ $level === 2 ? 'hover:text-primary-dark' : '' }}
           {{ $level >= 3 ? 'hover:text-main' : '' }}">
            {!! $item->label !!}
        </a>

        @if ($hasChildren)
            <!-- Chevron indicator for parent menu items -->
            <span class="submenu-chevron p-1 pointer-events-none" data-level="{{ $level }}">
                <svg class="w-4 h-4 fill-current text-white transition-transform duration-500 ease-in-out"
                     xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 20 20"
                     aria-hidden="true">
                    <path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                </svg>
            </span>
        @endif
    </div>

    @if ($hasChildren)
        @if ($isMega)
            <!-- Mega menu: alternate renderer for the flagged top-level item -->
            <x-mega-menu :item="$item" />
        @else
            <!-- Child menu items start -->
            <ul class="submenu-list text-sm text-white
            lg:absolute lg:min-w-50 lg:bg-dropdown-bg lg:shadow-lg lg:rounded-sm"
                role="menu"
                aria-label="{{ $item->label }} submenu">
                <div>
                    @foreach ($children as $child)
                        <x-menu-item :item="$child" :level="$level + 1" />
                    @endforeach
                </div>
            </ul>
            <!-- Child menu items end -->
        @endif
    @endif
</li>