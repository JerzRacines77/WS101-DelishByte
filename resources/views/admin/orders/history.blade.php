@extends('layouts.admin')

@section('title', 'Order History')

@section('content')

    <section class="placed-orders">

        <h1 class="heading">order history</h1>
        <p class="history-note">Cleared orders are kept here permanently as a record.</p>

        <form method="get" action="{{ route('admin.history') }}" class="history-filter">
            <div class="field">
                <label for="from">from</label>
                <input type="date" id="from" name="from" value="{{ $from }}">
            </div>
            <div class="field">
                <label for="to">to</label>
                <input type="date" id="to" name="to" value="{{ $to }}">
            </div>
            <button type="submit" class="btn">filter</button>
            @if ($from)
                <a href="{{ route('admin.history') }}" class="option-btn">show all</a>
            @endif
        </form>

        <p class="history-note">
            Pick <strong>one date</strong> to see a single day, or <strong>two dates</strong> to see a range.
        </p>

    </section>

    <section class="dashboard">
        <div class="box-container">

            <div class="box">
                <h3>{{ $ordersCount }}</h3>
                <p>orders {{ $rangeLabel ? 'placed on ' . $rangeLabel : 'in total' }}</p>
            </div>

            <div class="box">
                <h3><span>₱</span>{{ $earnings }}<span>/-</span></h3>
                <p>total earnings (completed orders)</p>
            </div>

            <div class="box">
                <h3><span>₱</span>{{ $notDone }}<span>/-</span></h3>
                <p>not completed (pending / delivering)</p>
            </div>

        </div>
    </section>

    <section class="placed-orders order-history">
        <div class="box-container order-history-list">
            @forelse ($orders as $order)
                <details class="box order-history-card">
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
                            <p>placed on <span>{{ $order->placed_on?->format('Y-m-d') }}</span></p>
                            <p>cleared on <span>{{ $order->cleared_at->timezone('Asia/Manila')->format('Y-m-d H:i') }}</span></p>
                            <p>user <span>{{ $order->user?->name ?? 'Deleted User' }}</span></p>
                            <p>user id <span>{{ $order->user_id }}</span></p>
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
                    </div>
                </details>
            @empty
                <p class="empty">{{ $rangeLabel ? 'no orders on ' . $rangeLabel . '!' : 'no orders yet!' }}</p>
            @endforelse
        </div>
        @include('partials.pagination', ['paginator' => $orders])
    </section>

@endsection
