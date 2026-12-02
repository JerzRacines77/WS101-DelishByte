@extends('layouts.admin')

@section('title', 'Orders')

@section('content')

    <section class="placed-orders order-history active-orders">

        <h1 class="heading">placed orders</h1>

        <div class="box-container order-history-list">
            @forelse ($orders as $order)
                <details class="box order-history-card active-order-card">
                    <summary class="order-history-summary">
                        <span class="order-history-info">
                            <span class="order-history-name">{{ $order->name }}</span>
                            <span class="order-history-meta">Order #{{ $order->id }} · {{ $order->placed_on?->format('Y-m-d') }}</span>
                        </span>
                        <span class="order-history-summary-right">
                            <span class="order-status {{ $order->payment_status }}">{{ $order->payment_status }}</span>
                            <strong>₱{{ $order->total_price }}</strong>
                            <span class="order-history-chevron fas fa-chevron-down" aria-hidden="true"></span>
                        </span>
                    </summary>

                    <div class="order-history-content" tabindex="0" aria-label="Details for order {{ $order->id }}">
                        <div class="order-history-grid">
                            <p>user id <span>{{ $order->user_id }}</span></p>
                            <p>placed on <span>{{ $order->placed_on?->format('Y-m-d') }}</span></p>
                            <p>name <span>{{ $order->name }}</span></p>
                            <p>email <span>{{ $order->email }}</span></p>
                            <p>phone number <span>{{ $order->number }}</span></p>
                            <p>address <span>{{ $order->address }}</span></p>
                            <p>items <span>
                                    @forelse ($order->items as $item)
                                        {{ $item->name }} (x{{ $item->quantity }})@unless($loop->last) , @endunless
                                    @empty
                                        {{ $order->total_products }}
                                    @endforelse
                                </span></p>
                            <p>total price <span>₱{{ $order->total_price }}/-</span></p>
                            <p>payment method <span>{{ $order->method }}</span></p>
                            <p>payment status <span>{{ $order->payment_status }}</span></p>
                        </div>

                        <form action="{{ route('admin.orders.update', $order->id) }}" method="post" class="active-order-actions">
                            @csrf
                            @method('PATCH')
                            <label for="order-status-{{ $order->id }}" class="sr-only">Payment status for order {{ $order->id }}</label>
                            <select id="order-status-{{ $order->id }}" name="payment_status" class="drop-down">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @selected($order->payment_status === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                            <div class="flex-btn">
                                <input type="submit" value="update" class="btn">
                                <button type="submit" form="clear-order-{{ $order->id }}" class="option-btn" data-confirm="Clear this order and move it to History?">clear</button>
                            </div>
                        </form>
                        <form id="clear-order-{{ $order->id }}" action="{{ route('admin.orders.clear', $order->id) }}" method="post" style="display:none">
                            @csrf
                            @method('PATCH')
                        </form>
                    </div>
                </details>
            @empty
                <p class="empty">no orders placed yet!</p>
            @endforelse
        </div>
        @include('partials.pagination', ['paginator' => $orders])

    </section>

@endsection
