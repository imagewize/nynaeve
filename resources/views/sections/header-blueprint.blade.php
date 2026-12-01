<header class="banner border-b border-(--bp-line-dim) bg-(--bp)!">
  <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4">
    <a class="font-montserrat text-xl font-extrabold text-white no-underline" href="{{ home_url('/') }}">image<span class="text-(--bp-line)">wize</span></a>
    <nav class="flex items-center gap-5" aria-label="{{ __('Page sections') }}">
      @foreach ([['#die', 'How it works'], ['#packages', 'Packages'], ['#faq', 'FAQ']] as [$href, $label])
        <a class="hidden py-3 text-sm text-(--bp-ink-dim) no-underline hover:text-(--bp-line) sm:inline-block" href="{{ $href }}">{{ __($label) }}</a>
      @endforeach
      <a class="rounded-md bg-(--bp-line) px-4 py-2.5 font-montserrat font-bold text-main no-underline hover:bg-(--bp-line-hover)" href="#contact">{{ __('Send me your stack') }}</a>
    </nav>
  </div>
</header>
