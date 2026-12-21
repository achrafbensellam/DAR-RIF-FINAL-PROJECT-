@extends('layouts.main')

@section('title', 'DarRif - Home')

@section('content')

   @include('components.hero')
   <x-how-it-works />
   <x-featured-houses :featured-houses="$featuredHouses" />
@endsection