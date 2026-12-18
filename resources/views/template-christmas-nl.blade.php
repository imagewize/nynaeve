{{--
  Template Name: Christmas Home NL
  Dutch seasonal home (Dec 18 - Jan 2): same design as Christmas Home, with the Dutch header.
  To switch back, assign the page "Dutch Home" again.
--}}

@extends('layouts.app')

@section('content')
  @while(have_posts()) @php(the_post())
    @includeFirst(['partials.content-page', 'partials.content'])
  @endwhile
@endsection
