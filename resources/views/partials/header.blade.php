{{-- Flash messages (replaces the old $message[] array) --}}
@foreach ((array) session('messages', []) as $msg)
    <div class="message">
        <span>{{ $msg }}</span>
        <button type="button" class="message-close" aria-label="Dismiss message"><i class="fas fa-times" aria-hidden="true"></i></button>
    </div>
@endforeach

{{-- Validation errors use the same message box --}}
@if ($errors->any())
    @foreach ($errors->all() as $error)
        <div class="message">
            <span>{{ $error }}</span>
            <button type="button" class="message-close" aria-label="Dismiss message"><i class="fas fa-times" aria-hidden="true"></i></button>
        </div>
    @endforeach
@endif

<header class="header">
    <section class="flex">
        <img src="{{ asset('images/header_logo_trim.png') }}" class="logo-img" alt="Delish Bytes">

        <nav class="navbar" aria-label="Main navigation">
            <a href="{{ route('home') }}">HOME</a>
            <a href="{{ route('about') }}">ABOUT US</a>
            <a href="{{ route('menu') }}">MENU</a>
            <a href="{{ url('/order') }}">ORDERS</a>
            <a href="{{ url('/contact') }}">CONTACT</a>
        </nav>

        <div class="icons">
            @auth
                <a href="{{ url('/search') }}" aria-label="Search products"><i class="fas fa-search" aria-hidden="true"></i></a>
                <a href="{{ url('/cart') }}" aria-label="View cart with {{ auth()->user()->cartItems()->count() }} items">
                    <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                    <span>({{ auth()->user()->cartItems()->count() }})</span>
                </a>
                <a href="{{ url('/messages') }}" aria-label="View messages">
                    <i class="fas fa-envelope" aria-hidden="true"></i>
                    <span>({{ auth()->user()->messages()->where('unread_by_user', true)->count() }})</span>
                </a>
            @endauth
            @if (auth()->check() && auth()->user()->avatar_url)
                <button type="button" id="user-btn" class="header-icon-button" aria-label="Open profile menu" aria-expanded="false">
                    <img src="{{ auth()->user()->avatar_url }}" class="header-avatar" alt="">
                </button>
            @else
                <button type="button" id="user-btn" class="header-icon-button fas fa-user" aria-label="Open profile menu" aria-expanded="false"></button>
            @endif
            <button type="button" id="menu-btn" class="header-icon-button fas fa-bars" aria-label="Open navigation menu" aria-expanded="false"></button>
            <button type="button" id="icon" class="header-icon-button fas fa-moon" aria-label="Toggle dark mode" aria-pressed="false"></button>
        </div>

        <div class="profile">
            @auth
                @if (auth()->user()->avatar_url)
                    <img src="{{ auth()->user()->avatar_url }}" class="avatar-sm" alt="">
                @endif
                <p class="name">{{ auth()->user()->name }}</p>
                <div class="flex">
                    <a href="{{ url('/profile') }}" class="btn">profile</a>
                    <a href="{{ url('/order/history') }}" class="btn">history</a>
                    <form action="{{ url('/logout') }}" method="post" data-confirm="Logout from this website?">
                        @csrf
                        <button type="submit" class="delete-btn">logout</button>
                    </form>
                </div>
            @else
                <p class="name">please login first!</p>
                <a href="{{ url('/login') }}" class="btn">login</a>
                <p class="account">
                    <a href="{{ url('/login') }}">login</a> or
                    <a href="{{ url('/register') }}">register</a>
                </p>
            @endauth
        </div>
    </section>
</header>
