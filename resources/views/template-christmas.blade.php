{{--
  Template Name: Christmas Home
  Seasonal home (Dec 18 - Jan 2). To switch back, assign the page its previous template.
--}}

@extends('layouts.app')

@section('content')
  @while(have_posts()) @php(the_post())
    @includeFirst(['partials.content-page', 'partials.content'])
  @endwhile
@endsection
