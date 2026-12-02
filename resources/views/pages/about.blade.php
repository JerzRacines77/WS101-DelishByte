@extends('layouts.app')

@section('title', 'About Us')

@section('content')

    <div class="heading">
        <h3>about us</h3>
        <p><a href="{{ route('home') }}">home </a> <span> / about</span></p>
    </div>

    <section class="about">
        <div class="row">

            <div class="image">
                <img src="{{ asset('images/about-img.svg') }}" alt="">
            </div>

            <div class="content">
                <h3>Why choose us?</h3>
                <p>We offer a unique dining experience with high-quality ingredients, expertly crafted dishes by our skilled chefs, exceptional service, and a warm and inviting ambiance that makes them feel valued and appreciated.!</p>
                <a href="{{ route('menu') }}" class="btn">our menu</a>
            </div>

        </div>
    </section>

@endsection
