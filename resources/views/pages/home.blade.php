@extends('layouts.app')

@section('title', 'Home')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css">
@endpush

@section('content')

    <!-- featured slider start -->
    <section class="hero">
        <div class="hero-slider">
            <div class="swiper-wrapper">

                @foreach ([
                    ['Delish Bytes',     'translogo.png'],
                    ['Pepperoni Pizza',  'pizza.png'],
                    ['Fried Chicken',    'fchicken.png'],
                    ['Bacon Burger',     'bacon-burger.png'],
                ] as [$title, $img])
                    <div class="swiper-slide slide">
                        <div class="content">
                            <span>ORDER ONLINE</span>
                            <h3>{{ $title }}</h3>
                            <a href="{{ route('menu') }}" class="btn">see menus</a>
                        </div>
                        <div class="image">
                            <img src="{{ asset('images/'.$img) }}" alt="{{ $title }}">
                        </div>
                    </div>
                @endforeach

            </div>
            <div class="swiper-pagination"></div>
        </div>
    </section>
    <!-- featured slider end -->

    <!-- food category start -->
    <section class="category">
        <h1 class="title">Food Category</h1>

        <div class="box-container">
            @foreach ([
                ['main dish', 'Main Dish', 'meal.jpg'],
                ['side dish', 'Side Dish', 'SideDish.png'],
                ['drinks',    'Drinks',    'Drinkz.png'],
                ['desserts',  'Dessert',   'Desserts.png'],
            ] as [$slug, $label, $img])
                <a href="{{ url('/category/'.rawurlencode($slug)) }}" class="box">
                    <img src="{{ asset('images/'.$img) }}" alt="{{ $label }}">
                    <h3>{{ $label }}</h3>
                </a>
            @endforeach
        </div>
    </section>
    <!-- food category end -->

    <!-- last viewed product start (set by the last_viewed_product cookie) -->
    @if ($lastViewedProduct)
        <section class="products">
            <h1 class="title">continue where you left off</h1>

            <div class="box-container">
                @include('partials.product-card', ['product' => $lastViewedProduct])
            </div>
        </section>
    @endif
    <!-- last viewed product end -->

    <!-- home product start -->
    <section class="products">
        <h1 class="title">latest dishes</h1>

        <div class="box-container">
            @forelse ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <p class="empty">no products added yet!</p>
            @endforelse
        </div>

        <div class="more-btn">
            <a href="{{ route('menu') }}" class="btn">view all</a>
        </div>
    </section>
    <!-- home product end -->

@endsection

@push('scripts')
    <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
    <script>
        new Swiper(".hero-slider", {
            loop: true,
            grabCursor: true,
            effect: "flip",
            pagination: { el: ".swiper-pagination", clickable: true },
        });
    </script>
@endpush
