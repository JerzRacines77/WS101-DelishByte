@extends('layouts.app')

@section('title', 'Order History')

@section('content')

    <div class="heading">
        <h3>order history</h3>
        <p><a href="{{ route('home') }}">home</a> <span> / </span> <a href="{{ route('orders') }}">orders</a> <span> / history</span></p>
    </div>

    <section class="orders">

        <h1 class="title">order history</h1>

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
                        <p>payment status : <span style="color: {{ $order->payment_status === 'cancelled' ? 'red' : 'green' }}">{{ $order->payment_status }}</span></p>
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
                <p class="empty">no orders in history yet!</p>
            @endforelse
        </div>
        @include('partials.pagination', ['paginator' => $orders])

        <div class="more-btn">
            <a href="{{ route('orders') }}" class="btn">back to orders</a>
        </div>

    </section>

@endsection
