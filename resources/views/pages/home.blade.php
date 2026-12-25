@extends('layouts.main')

@section('title', 'DarRif - Home')

@section('content')

   @include('components.hero')
   <x-how-it-works />
   <x-featured-houses :featured-houses="$featuredHouses" />
    <x-neighborhoods :neighborhoods="$neighborhoods"/>
    <x-why-darrif />
      <x-customer-reviews :reviews="$reviews" />
      <x-become-a-host />
      <x-home-faq />
@endsection