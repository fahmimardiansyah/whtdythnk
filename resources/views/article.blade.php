@extends('layouts.app')

@section('Title', 'whtdythnk - Online Magz')

@section('content')
    <!-- News With Sidebar Start -->
    @include('partials.article.banner')

    <div class="container-fluid">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!-- News Detail Start -->
                    @include('partials.article.content')
                    <!-- News Detail End -->

                    @include('partials.article.comment')
                </div>

                {{-- WIDGET --}}
                <div class="col-lg-4">
                    <!-- Social Follow Start -->
                    @include('partials.widget.follow')
                    <!-- Social Follow End -->

                    <!-- Ads Start -->
                    @include('partials.widget.advertisement')
                    <!-- Ads End -->

                    <!-- Popular News Start -->
                    @include('partials.widget.tranding')
                    <!-- Popular News End -->

                    <!-- Newsletter Start -->
                    @include('partials.widget.newsletter')
                    <!-- Newsletter End -->

                    <!-- Tags Start -->
                    @include('partials.widget.tags')
                    <!-- Tags End -->
                </div>
            </div>
        </div>
    </div>
    <!-- News With Sidebar End -->

@endsection
