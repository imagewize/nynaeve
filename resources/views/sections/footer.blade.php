<footer class="content-info py-20 bg-main text-main-accent font-open-sans">
  <div class="max-w-6xl mx-auto px-10 w-full">
    @php(dynamic_sidebar('sidebar-footer'))
    <div class="mt-10 flex items-center gap-5 border-t border-white/10 pt-6">
      <a class="inline-block no-underline text-main-accent hover:text-white" href="https://mastodon.social/@jfrumau" aria-label="Mastodon" rel="me">
        <x-fab-mastodon class="h-6 w-6 fill-current" />
      </a>
      <a class="inline-block no-underline text-main-accent hover:text-white" href="https://github.com/imagewize/" aria-label="GitHub">
        <x-fab-github class="h-5 w-5 fill-current" />
      </a>
    </div>
  </div>
</footer>

<div id="go-top" class="hidden fixed bottom-8 right-8 z-50">
  <a class="back-to-top flex items-center justify-center w-12 h-12 bg-primary hover:bg-primary-dark text-white rounded-lg transition-all duration-300 shadow-lg" href="#top" title="Back to Top">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <path d="M18 15l-6-6-6 6"/>
    </svg>
  </a>
</div>
