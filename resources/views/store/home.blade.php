@extends('layouts.store')

@section('content')
    @if (($homeSections ?? collect())->isNotEmpty())
        @foreach ($homeSections as $section)
            @include($section['view'], $section)
        @endforeach
    @else
        @include('store.partials.home-static')
    @endif
@endsection
