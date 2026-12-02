@extends('layouts.app')

@section('title', 'Profile')

@section('content')

    <div class="heading">
        <h3>my profile</h3>
        <p><a href="{{ route('home') }}">home </a> <span> / profile</span></p>
    </div>

    <section class="user-details">
        <div class="user">
            @if ($user->avatar_url)
                <img src="{{ $user->avatar_url }}" class="avatar-lg" alt="{{ $user->name }}">
            @else
                <img src="{{ asset('images/user-icon.png') }}" alt="">
            @endif
            <p><i class="fas fa-user"></i><span>{{ $user->name }}</span></p>
            <p><i class="fas fa-phone"></i><span>{{ $user->number }}</span></p>
            <p><i class="fas fa-envelope"></i><span>{{ $user->email }}</span></p>
            <a href="{{ route('profile.edit') }}" class="btn">update info</a>
            <p class="address">
                <i class="fas fa-map-marker-alt"></i>
                <span>{{ $user->address !== '' ? $user->address : 'please enter your address' }}</span>
            </p>
            <a href="{{ route('address.edit') }}" class="btn">update address</a>
        </div>
    </section>

@endsection
