<header class="banner sticky top-0 z-50 border-b border-(--ws-line) bg-(--ws-cream)/90! backdrop-blur">
  <div class="mx-auto flex h-17 max-w-264 items-center justify-between gap-4 px-4">
    <a class="font-montserrat text-xl font-extrabold tracking-tight text-(--ws-navy) no-underline" href="{{ home_url('/nl/') }}">imagewize<span class="text-(--ws-orange)">.</span></a>
    <nav class="ml-auto flex items-center gap-3 sm:gap-7" aria-label="{{ __('Op deze pagina', 'nynaeve') }}">
      @if (has_nav_menu('nl_navigation'))
        {!! wp_nav_menu(['theme_location' => 'nl_navigation', 'container' => false, 'items_wrap' => '%3$s', 'walker' => new \App\NlHeaderMenuWalker(), 'echo' => false, 'depth' => 1, 'fallback_cb' => false]) !!}
      @else
        <a class="hidden py-3 text-sm font-medium text-(--ws-muted) no-underline hover:text-(--ws-navy) lg:inline-block" href="{{ home_url('/nl/') }}">&larr; {{ __('Alle diensten', 'nynaeve') }}</a>
      @endif
      @php($nav = \App\webshop_nav())
      @foreach ($nav['links'] as [$href, $label])
        <a class="hidden py-3 text-sm font-medium text-(--ws-muted) no-underline hover:text-(--ws-navy) lg:inline-block" href="{{ $href }}">{{ $label }}</a>
      @endforeach
      @if (($switch = \App\language_switch()) && $switch['lang'] === 'en')
        <a class="rounded-lg border-[1.5px] border-(--ws-line) px-2.5 py-1.5 font-mono text-xs font-semibold text-(--ws-navy) no-underline hover:border-(--ws-navy)" href="{{ $switch['url'] }}" hreflang="en" lang="en" aria-label="{{ __('Switch to English', 'nynaeve') }}">EN</a>
      @endif
      <a class="rounded-xl bg-(--ws-cta) px-4.5 py-2.5 font-montserrat text-sm font-semibold whitespace-nowrap text-white no-underline hover:bg-(--ws-cta-hover)" href="{{ $nav['cta'][0] }}"@isset($nav['cta'][2]) aria-label="{{ $nav['cta'][1] }}"@endisset>@isset($nav['cta'][2])<span class="sm:hidden" aria-hidden="true">{{ $nav['cta'][2] }}</span><span class="hidden sm:inline" aria-hidden="true">{{ $nav['cta'][1] }}</span>@else{{ $nav['cta'][1] }}@endisset</a>
    </nav>
    @include('sections.partials.nl-mobile-menu', ['links' => $nav['links'], 'cta' => $nav['cta']])
  </div>
</header>
