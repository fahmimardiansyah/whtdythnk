@extends('layouts.app')

@section('Title', 'whtdythnk - Online Magz')

@section('content')

    {{-- SLIDER BANNER --}}
    @include('partials.hero')

    <!-- Featured News Slider Start -->
    @include('partials.featured')
    <!-- Featured News Slider End -->


    <!-- News With Sidebar Start -->
    @include('partials.latest')
    <!-- News With Sidebar End -->

@endsection
