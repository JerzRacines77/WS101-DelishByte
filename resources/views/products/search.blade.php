@extends('layouts.app')

@section('title', 'Search')

@section('content')

    <section class="search-form">
        <form method="get" action="{{ route('search') }}">
            <input type="text" name="q" value="{{ $q }}" placeholder="search here..." class="box" maxlength="100" autofocus>
            <button type="submit" class="fas fa-search"></button>
        </form>
    </section>

    <section class="products" style="min-height: 100vh; padding-top:0;">
        <div class="box-container">
            @forelse ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                @if ($q !== '')
                    <p class="empty">no products found!</p>
                @endif
            @endforelse
        </div>
    </section>

@endsection
