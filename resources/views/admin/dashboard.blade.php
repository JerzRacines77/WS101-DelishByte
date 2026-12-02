@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    <section class="dashboard">

        <h1 class="heading">dashboard</h1>

        <div class="box-container">

            <div class="box">
                <h3>welcome!</h3>
                <p>{{ $admin->name }}</p>
                <a href="{{ route('admin.profile') }}" class="btn">update profile</a>
            </div>

            <div class="box">
                <h3><span>₱</span>{{ $totalPendings }}<span>/-</span></h3>
                <p>total pendings</p>
                <a href="{{ route('admin.orders') }}" class="btn">see orders</a>
            </div>

            <div class="box">
                <h3><span>₱</span>{{ $totalCompletes }}<span>/-</span></h3>
                <p>total completes</p>
                <a href="{{ route('admin.orders') }}" class="btn">see orders</a>
            </div>

            <div class="box">
                <h3>{{ $ordersCount }}</h3>
                <p>total orders</p>
                <a href="{{ route('admin.orders') }}" class="btn">see orders</a>
            </div>

            <div class="box">
                <h3>{{ $historyCount }}</h3>
                <p>cleared orders</p>
                <a href="{{ route('admin.history') }}" class="btn">see history</a>
            </div>

            <div class="box">
                <h3>{{ $productsCount }}</h3>
                <p>products added</p>
                <a href="{{ route('admin.products') }}" class="btn">see products</a>
            </div>

            <div class="box">
                <h3>{{ $hiddenCount }}</h3>
                <p>hidden products</p>
                <a href="{{ route('admin.products.hidden') }}" class="btn">see hidden</a>
            </div>

            <div class="box">
                <h3>{{ $usersCount }}</h3>
                <p>users accounts</p>
                <a href="{{ route('admin.users') }}" class="btn">see users</a>
            </div>

            <div class="box">
                <h3>{{ $adminsCount }}</h3>
                <p>admins</p>
                <a href="{{ route('admin.accounts') }}" class="btn">see admins</a>
            </div>

            <div class="box">
                <h3>{{ $messagesCount }}</h3>
                <p>new messages</p>
                <a href="{{ route('admin.messages') }}" class="btn">see messages</a>
            </div>

        </div>

    </section>

@endsection
