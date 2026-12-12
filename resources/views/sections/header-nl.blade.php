<header class="banner sticky top-0 z-50 border-b border-border-light bg-base/95 backdrop-blur">
  <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4">
    <a class="font-montserrat text-xl font-extrabold tracking-tight text-main no-underline" href="{{ home_url('/nl/') }}">imagewize<span class="text-primary">.</span></a>
    <nav class="flex items-center gap-6" aria-label="{{ __('Op deze pagina', 'nynaeve') }}">
      @foreach ([['#diensten', 'Diensten'], ['#werkwijze', 'Werkwijze'], ['#prijs', 'Prijs'], ['#faq', 'FAQ']] as [$href, $label])
        <a class="hidden py-3 text-sm font-medium text-main-accent no-underline hover:text-main lg:inline-block" href="{{ $href }}">{{ $label }}</a>
      @endforeach
      <a class="text-sm font-semibold text-main-accent no-underline hover:text-main" href="{{ home_url('/') }}" hreflang="en" lang="en" aria-label="{{ __('Switch to English', 'nynaeve') }}">EN</a>
      <a class="rounded-lg bg-primary px-4 py-2 font-montserrat text-sm font-semibold text-white no-underline hover:bg-primary-accent" href="#contact">{{ __('Neem contact op', 'nynaeve') }}</a>
    </nav>
  </div>
</header>
