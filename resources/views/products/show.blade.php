@extends('layouts.app')

@section('title', 'Quick View')

@section('content')

    <section class="quick-view">

        <h1 class="title">Quick View</h1>

        <form action="{{ route('cart.add') }}" method="post" class="box">
            @csrf
            <input type="hidden" name="pid" value="{{ $product->id }}">
            <img src="{{ asset('uploaded_img/'.$product->image) }}" alt="{{ $product->name }}">
            <a href="{{ url('/category/'.rawurlencode($product->category)) }}" class="cat">{{ $product->category }}</a>
            <div class="name">{{ $product->name }}</div>
            <div class="flex">
                <div class="price"><span>₱</span>{{ $product->price }}</div>
                <input type="number" name="qty" class="qty" min="1" max="99" value="1">
            </div>
            <button type="submit" class="cart-btn">add to cart</button>
        </form>

    </section>

@endsection
