@extends('layouts.app')

@section('title', ucfirst($category))

@section('content')

    <section class="products">

        <h1 class="title">{{ $category }}</h1>

        <div class="box-container">
            @forelse ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <p class="empty">no products added yet!</p>
            @endforelse
        </div>

    </section>

@endsection
