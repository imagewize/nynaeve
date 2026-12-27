<!doctype html>
<html @php(language_attributes())>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php(do_action('get_header'))
    @php(wp_head())

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if (\App\is_blueprint_template())
      @vite(['resources/css/blueprint.css'])
    @endif
    @if (\App\is_webshop_offer_template() || \App\is_dutch_home_template() || \App\is_christmas_nl_template() || \App\is_services_home_template())
      @vite(['resources/css/webshop.css'])
    @endif
    @if (\App\is_checkup_template())
      @vite(['resources/css/checkup.css'])
    @endif
    @if (\App\is_christmas_template())
      @vite(['resources/css/christmas.css'])
    @endif
  </head>

  <body @php(body_class())>
    @php(wp_body_open())

    <div id="app">
      <a class="sr-only focus:not-sr-only" href="#main">
        {{ __('Skip to content') }}
      </a>

      @if (\App\is_christmas_nl_template())
        @include('sections.header-nl', ['navLinks' => [['#check', 'De check'], ['#fout', 'Wat stuk gaat'], ['#prijs', 'Prijs'], ['#beschikbaar', 'Beschikbaar']], 'navCta' => ['#contact', 'Gratis check']])
      @else
        @include(\App\is_blueprint_template() ? 'sections.header-blueprint' : (\App\is_webshop_offer_template() ? 'sections.header-webshop' : (\App\is_dutch_home_template() ? 'sections.header-nl' : 'sections.header')))
      @endif

      <main id="main" class="main">
        @yield('content')
      </main>

      @hasSection('sidebar')
        <aside class="sidebar">
          @yield('sidebar')
        </aside>
      @endif

      @include(\App\is_blueprint_template() ? 'sections.footer-blueprint' : 'sections.footer')
    </div>

    @php(do_action('get_footer'))
    @php(wp_footer())
  </body>
</html>
