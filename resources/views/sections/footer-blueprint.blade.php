<footer class="content-info border-t border-(--bp-line-dim) py-7 text-sm text-(--bp-ink-dim)">
  <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-7 gap-y-3 px-4">
    <a class="font-montserrat text-xl font-extrabold text-white no-underline" href="{{ home_url('/') }}">image<span class="text-(--bp-line)">wize</span></a>
    <nav class="flex flex-wrap gap-x-5 gap-y-2" aria-label="{{ __('Footer') }}">
      @foreach ([['/', 'More about Imagewize'], ['/contact/', 'Contact'], ['/privacy-policy/', 'Privacy'], ['/terms-and-conditions/', 'Terms']] as [$path, $label])
        <a class="py-2 text-(--bp-ink-dim) no-underline hover:text-(--bp-line)" href="{{ home_url($path) }}">{{ __($label) }}</a>
      @endforeach
    </nav>
    <span class="font-menlo text-xs">&copy; {{ date('Y') }} Imagewize</span>
  </div>
</footer>

<div id="go-top" class="hidden fixed bottom-8 right-8 z-50">
  <a class="back-to-top flex items-center justify-center w-12 h-12 bg-primary hover:bg-primary-dark text-white rounded-lg transition-all duration-300 shadow-lg" href="#top" title="Back to Top">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <path d="M18 15l-6-6-6 6"/>
    </svg>
  </a>
</div>
