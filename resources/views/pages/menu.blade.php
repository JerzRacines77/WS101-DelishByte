@extends('layouts.app')

@section('title', 'Menu')

@section('content')

    <div class="heading">
        <h3>our menu</h3>
        <p><a href="{{ route('home') }}">home</a> <span> / menu</span></p>
    </div>

    <section class="products">
        <h1 class="title">latest dishes</h1>

        <div class="box-container">
            @forelse ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <p class="empty">no products added yet!</p>
            @endforelse
        </div>
    </section>

@endsection
