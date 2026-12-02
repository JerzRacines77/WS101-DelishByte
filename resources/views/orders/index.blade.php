@extends('layouts.app')

@section('title', 'Orders')

@section('content')

    <div class="heading">
        <h3>your orders</h3>
        <p><a href="{{ route('home') }}">home</a> <span> / orders</span></p>
    </div>

    <section class="orders">

        <h1 class="title">placed orders</h1>

        <div class="box-container">
            @forelse ($orders as $order)
                <div class="box order-card-split">
                    <div class="order-details-col">
                        <p>placed on : <span>{{ $order->placed_on?->format('Y-m-d') }}</span></p>
                        <p>name : <span>{{ $order->name }}</span></p>
                        <p>email : <span>{{ $order->email }}</span></p>
                        <p>phone number : <span>{{ $order->number }}</span></p>
                        <p>address : <span>{{ $order->address }}</span></p>
                        <p>payment method : <span>{{ $order->method }}</span></p>
                        <p>your orders : <span>
                            @forelse ($order->items as $item)
                                {{ $item->name }} (x{{ $item->quantity }})@unless($loop->last) , @endunless
                            @empty
                                {{ $order->total_products }}
                            @endforelse
                        </span></p>
                        <p>total price : <span>₱{{ $order->total_price }}/-</span></p>
                        <p>payment status : <span style="color:{{ $order->payment_status === 'pending' ? 'red' : ($order->payment_status === 'cancelled' ? 'gray' : 'green') }}">{{ $order->payment_status }}</span></p>
                        @if ($order->payment_status === 'pending')
                            <form action="{{ route('orders.cancel', $order->id) }}" method="post" style="margin-top: 1rem;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="delete-btn" data-confirm="Cancel this order? This cannot be undone.">cancel order</button>
                            </form>
                        @endif
                    </div>

                    @if ($order->items->isNotEmpty())
                        <div class="order-images-col">
                            @foreach ($order->items as $item)
                                <div class="order-image-card">
                                    <img src="{{ asset('uploaded_img/' . $item->image) }}" alt="{{ $item->name }}">
                                    <div class="order-image-info">
                                        <span class="name">{{ $item->name }}</span>
                                        <span class="qty">x{{ $item->quantity }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <p class="empty">no orders placed yet!</p>
            @endforelse
        </div>
        
        @include('partials.pagination', ['paginator' => $orders])

        <div class="more-btn">
            <a href="{{ route('orders.history') }}" class="btn">view order history</a>
        </div>

    </section>

@endsection