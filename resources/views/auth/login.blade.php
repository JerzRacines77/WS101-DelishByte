@extends('layouts.app')

@section('title', 'Login')

@section('content')

    <section class="form-container">
        <form action="{{ route('login.store') }}" method="post">
            @csrf
            <h3>Login now</h3>
            <label class="sr-only" for="login-email">Email address</label>
            <input id="login-email" type="email" required maxlength="100" name="email" value="{{ old('email') }}" placeholder="Enter Your Email" class="box">
            <label class="sr-only" for="login-password">Password</label>
            <input id="login-password" type="password" required name="password" placeholder="Enter Your Password" class="box">
            <input type="submit" value="Login now" class="btn">
            <p>You don't have an account? <a href="{{ route('register') }}">Register now!</a></p>
        </form>
    </section>

@endsection
