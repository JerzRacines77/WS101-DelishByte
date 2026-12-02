@extends('layouts.app')

@section('title', 'Cart')

@section('content')

    <div class="heading">
        <h3>shopping cart</h3>
        <p><a href="{{ route('home') }}">home </a> <span> / cart</span></p>
    </div>

    <section class="products">

        <h1 class="title">your cart</h1>

        <div class="box-container">
            @forelse ($items as $item)
                <form action="{{ route('cart.update', $item->id) }}" method="post" class="box">
                    @csrf
                    @method('PATCH')
                    <a href="{{ route('product.show', $item->pid) }}" class="fas fa-eye" aria-label="View {{ $item->name }}"></a>
                    {{-- This button belongs to the hidden delete form below (form="..."), not to this one --}}
                    <button type="submit" form="delete-{{ $item->id }}" class="fas fa-times" aria-label="Remove {{ $item->name }} from cart" data-confirm="Delete this item from your cart?"></button>
                    <img src="{{ asset('uploaded_img/'.$item->image) }}" alt="">
                    <div class="name">{{ $item->name }}</div>
                    <div class="flex">
                        <div class="price"><span>₱</span>{{ $item->price }}</div>
                        <label class="sr-only" for="cart-quantity-{{ $item->id }}">Quantity for {{ $item->name }}</label>
                        <input id="cart-quantity-{{ $item->id }}" type="number" name="qty" class="qty" min="1" max="99" value="{{ $item->quantity }}">
                        <button type="submit" class="fas fa-edit" aria-label="Update quantity for {{ $item->name }}"></button>
                    </div>
                    <div class="sub-total"> sub total : <span>₱{{ $item->price * $item->quantity }}/-</span> </div>
                </form>
                <form id="delete-{{ $item->id }}" action="{{ route('cart.destroy', $item->id) }}" method="post" style="display:none">
                    @csrf
                    @method('DELETE')
                </form>
            @empty
                <p class="empty">your cart is empty</p>
            @endforelse
        </div>

        <div class="cart-total">
            <p>cart total : <span>₱{{ $total }}</span></p>
            <a href="{{ route('checkout') }}" class="btn {{ $total > 0 ? '' : 'disabled' }}">proceed to checkout</a>
        </div>

        <div class="more-btn">
            <form action="{{ route('cart.clear') }}" method="post">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-btn {{ $total > 0 ? '' : 'disabled' }}" data-confirm="Delete all items from your cart?">delete all</button>
            </form>
            <a href="{{ route('menu') }}" class="btn">continue shopping</a>
        </div>

    </section>

@endsection
