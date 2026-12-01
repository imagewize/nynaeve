<footer class="content-info bp-footer">
  <div class="bp-wrap">
    <a class="bp-logo" href="{{ home_url('/') }}">image<span>wize</span></a>
    <nav aria-label="{{ __('Footer') }}">
      <a href="{{ home_url('/') }}">{{ __('More about Imagewize') }}</a>
      <a href="{{ home_url('/contact/') }}">{{ __('Contact') }}</a>
      <a href="{{ home_url('/privacy-policy/') }}">{{ __('Privacy') }}</a>
      <a href="{{ home_url('/terms-and-conditions/') }}">{{ __('Terms') }}</a>
    </nav>
    <span class="bp-copy">&copy; {{ date('Y') }} Imagewize</span>
  </div>
</footer>

<div id="go-top" class="hidden fixed bottom-8 right-8 z-50">
  <a class="back-to-top flex items-center justify-center w-12 h-12 bg-primary hover:bg-primary-dark text-white rounded-lg transition-all duration-300 shadow-lg" href="#top" title="Back to Top">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <path d="M18 15l-6-6-6 6"/>
    </svg>
  </a>
</div>
