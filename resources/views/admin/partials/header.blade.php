<header class="header">

    <section class="flex">
        <a href="{{ route('admin.dashboard') }}" class="logo">Admin<span>Panel</span></a>

        <nav id="admin-navigation" class="navbar" aria-label="Admin navigation">
            <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" class="active" @endif>home</a>
            <a href="{{ route('admin.products') }}" @if(request()->routeIs('admin.products', 'admin.products.hidden', 'admin.products.edit')) aria-current="page" class="active" @endif>products</a>
            <a href="{{ route('admin.orders') }}" @if(request()->routeIs('admin.orders')) aria-current="page" class="active" @endif>orders</a>
            <a href="{{ route('admin.users') }}" @if(request()->routeIs('admin.users')) aria-current="page" class="active" @endif>users</a>
            @php($unreadMessages = \App\Models\Message::where('unread_by_admin', true)->count())
            <a href="{{ route('admin.messages') }}" @if(request()->routeIs('admin.messages')) aria-current="page" class="active" @endif>messages
                @if ($unreadMessages > 0)<span class="nav-badge">{{ $unreadMessages }}</span>@endif
            </a>

            <details class="nav-dropdown @if(request()->routeIs('admin.products.hidden', 'admin.history', 'admin.accounts', 'admin.accounts.create', 'admin.profile')) active @endif">
                <summary>more <i class="fas fa-chevron-down" aria-hidden="true"></i></summary>
                <div class="nav-dropdown-menu">
                    <a href="{{ route('admin.products.hidden') }}">hidden products</a>
                    <a href="{{ route('admin.history') }}">order history</a>
                    <a href="{{ route('admin.accounts') }}">admins</a>
                </div>
            </details>
        </nav>

        <div class="icons">
            @if (auth()->user()->avatar_url)
                <button type="button" id="user-btn" class="header-icon-button" aria-label="Open admin profile menu" aria-expanded="false">
                    <img src="{{ auth()->user()->avatar_url }}" class="header-avatar" alt="">
                </button>
            @else
                <button type="button" id="user-btn" class="header-icon-button fas fa-user" aria-label="Open admin profile menu" aria-expanded="false"></button>
            @endif
            <button type="button" id="menu-btn" class="header-icon-button fas fa-bars" aria-label="Open admin navigation menu" aria-controls="admin-navigation" aria-expanded="false"></button>
            <button type="button" id="theme-btn" class="header-icon-button fas fa-moon" aria-label="Toggle dark mode" aria-pressed="false"></button>
        </div>

        <div class="profile">
            @if (auth()->user()->avatar_url)
                <img src="{{ auth()->user()->avatar_url }}" class="avatar-sm" alt="">
            @endif
            <p>{{ auth()->user()->name }}</p>
            <a href="{{ route('admin.profile') }}" class="btn">update profile</a>
            <div class="flex-btn">
                <a href="{{ route('admin.accounts.create') }}" class="option-btn">register</a>
                <a href="{{ route('home') }}" class="option-btn">view site</a>
            </div>
            <form action="{{ route('admin.logout') }}" method="post" data-confirm="Logout from the admin panel?">
                @csrf
                <button type="submit" class="delete-btn">logout</button>
            </form>
        </div>
    </section>

</header>
