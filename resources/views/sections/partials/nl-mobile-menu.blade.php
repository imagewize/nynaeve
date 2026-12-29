{{-- Mobile menu for the Dutch landing pages (hamburger + dropdown with submenu). Hidden from lg up, where the inline nav shows. $links = in-page anchors, $cta = [href, label]; the button stays in view while the links scroll. --}}
@php($current = is_page() ? (string) get_post_field('post_name', get_queried_object_id()) : '')
<button type="button" class="nl-menu-toggle -ml-2 grid size-11 place-items-center rounded-xl border-[1.5px] border-(--ws-line) bg-white p-0 text-(--ws-navy) lg:ml-0 lg:hidden" aria-expanded="false" aria-controls="nl-menu" aria-label="{{ __('Menu', 'nynaeve') }}">
  <svg class="nl-menu-icon-open size-5.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
  <svg class="nl-menu-icon-close hidden size-5.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
</button>
<div id="nl-menu" class="nl-menu absolute inset-x-0 top-full hidden border-b border-(--ws-line) bg-(--ws-cream) shadow-[0_24px_40px_-20px_rgb(18_32_58/.3)] lg:hidden" hidden>
  <div class="flex max-h-[calc(100dvh-4.25rem-1px)] flex-col px-4 pt-2 pb-5">
  <nav class="mx-auto min-h-0 w-full max-w-264 overflow-y-auto overscroll-contain" aria-label="{{ __('Menu', 'nynaeve') }}">
    @if (has_nav_menu('nl_mobile_navigation'))
      {!! wp_nav_menu(['theme_location' => 'nl_mobile_navigation', 'container' => false, 'items_wrap' => '%3$s', 'walker' => new \App\NlMobileMenuWalker(), 'echo' => false, 'depth' => 2, 'fallback_cb' => false]) !!}
    @else
      {{-- Fallback until a menu is assigned to "NL Mobile Navigation" --}}
      <a class="flex min-h-12 items-center border-b border-(--ws-line) px-1 font-montserrat font-semibold text-(--ws-navy) no-underline" href="{{ home_url('/nl/') }}">{{ __('Home (NL)', 'nynaeve') }}</a>
      <details class="group" open>
        <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between border-b border-(--ws-line) px-1 font-montserrat font-semibold text-(--ws-navy) [&::-webkit-details-marker]:hidden">
          {{ __('Diensten', 'nynaeve') }}
          <span class="mr-1 size-2 rotate-45 border-r-2 border-b-2 border-(--ws-muted) transition-transform group-open:-rotate-135" aria-hidden="true"></span>
        </summary>
        <div class="my-2 rounded-2xl border border-(--ws-line) bg-white px-3.5 py-1">
          @foreach (\App\nl_network_pages() as $slug => [$label, $hint])
            <a class="flex min-h-11.5 flex-col justify-center border-b border-(--ws-line) py-2 no-underline last:border-b-0 {{ $slug === $current ? 'font-bold text-(--ws-cta)' : 'text-(--ws-ink)' }}" href="{{ home_url('/'.$slug.'/') }}"@if ($slug === $current) aria-current="page"@endif>
              <span>{{ $label }}</span>
              <span class="text-xs font-normal text-(--ws-muted)">{{ $hint }}</span>
            </a>
          @endforeach
        </div>
      </details>
    @endif
    @foreach ($links as [$href, $label])
      @continue($label === 'Diensten')
      <a class="flex min-h-12 items-center border-b border-(--ws-line) px-1 font-montserrat font-semibold text-(--ws-navy) no-underline" href="{{ $href }}">{{ $label }}</a>
    @endforeach
    <div class="flex gap-2 pt-3.5">
      <span class="rounded-[10px] border-[1.5px] border-(--ws-navy) bg-(--ws-navy) px-3 py-1.5 font-mono text-xs font-semibold text-white" aria-current="true">NL</span>
      <a class="rounded-[10px] border-[1.5px] border-(--ws-line) px-3 py-1.5 font-mono text-xs font-semibold text-(--ws-navy) no-underline" href="{{ home_url('/') }}" hreflang="en" lang="en">EN</a>
    </div>
  </nav>
  <a class="mx-auto mt-3.5 flex w-full max-w-264 shrink-0 min-h-13 items-center justify-center rounded-xl bg-(--ws-cta) px-4 text-center font-montserrat font-semibold text-white no-underline hover:bg-(--ws-cta-hover)" href="{{ $cta[0] }}">{{ $cta[1] }}</a>
  </div>
</div>
