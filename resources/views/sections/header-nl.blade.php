@php
  $navLinks = $navLinks ?? [['#diensten', 'Diensten'], ['#werkwijze', 'Werkwijze'], ['#prijs', 'Prijs'], ['#faq', 'FAQ']];
  $navCta = $navCta ?? ['#contact', 'Neem contact op'];
@endphp
<header class="banner sticky top-0 z-50 border-b border-(--ws-line) bg-(--ws-cream)/90! backdrop-blur">
  <div class="mx-auto flex h-17 max-w-264 items-center justify-between gap-4 px-4">
    <a class="font-montserrat text-xl font-extrabold tracking-tight text-(--ws-navy) no-underline" href="{{ home_url('/nl/') }}">imagewize<span class="text-(--ws-orange)">.</span></a>
    <nav class="ml-auto flex items-center gap-7" aria-label="{{ __('Op deze pagina', 'nynaeve') }}">
      @foreach ($navLinks as [$href, $label])
        <a class="hidden py-3 text-sm font-medium text-(--ws-muted) no-underline hover:text-(--ws-navy) lg:inline-block" href="{{ $href }}">{{ $label }}</a>
      @endforeach
      <a class="rounded-lg border-[1.5px] border-(--ws-line) px-2.5 py-1.5 font-mono text-xs font-semibold text-(--ws-navy) no-underline hover:border-(--ws-navy)" href="{{ home_url('/') }}" hreflang="en" lang="en" aria-label="{{ __('Switch to English', 'nynaeve') }}">EN</a>
      <a class="rounded-xl bg-(--ws-cta) px-4.5 py-2.5 font-montserrat text-sm font-semibold whitespace-nowrap text-white no-underline hover:bg-(--ws-cta-hover)" href="{{ $navCta[0] }}" aria-label="{{ $navCta[1] }}"><span class="sm:hidden" aria-hidden="true">{{ __('Contact', 'nynaeve') }}</span><span class="hidden sm:inline" aria-hidden="true">{{ $navCta[1] }}</span></a>
    </nav>
    @include('sections.partials.nl-mobile-menu', ['links' => $navLinks, 'cta' => $navCta])
  </div>
</header>
