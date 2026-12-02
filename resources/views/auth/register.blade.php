@extends('layouts.app')

@section('title', 'Register')

@section('content')

    <section class="form-container">
        <form action="{{ route('register.store') }}" method="post">
            @csrf
            <h3>register now</h3>
            <label class="sr-only" for="register-name">Name</label>
            <input id="register-name" type="text" required maxlength="100" name="name" value="{{ old('name') }}" placeholder="Enter Your Name" class="box">
            <label class="sr-only" for="register-email">Email address</label>
            <input id="register-email" type="email" required maxlength="100" name="email" value="{{ old('email') }}" placeholder="Enter Your Email" class="box">
            <label class="sr-only" for="register-number">Phone number</label>
            <input id="register-number" type="tel" required maxlength="11" inputmode="numeric" pattern="[0-9]{7,11}" name="number" value="{{ old('number') }}" placeholder="Enter Your 11-Digit Phone Number" class="box">
            <label class="sr-only" for="register-password">Password</label>
            <input id="register-password" type="password" required name="password" placeholder="Enter Your Password (min. 8 characters)" class="box">
            <label class="sr-only" for="register-password-confirmation">Confirm password</label>
            <input id="register-password-confirmation" type="password" required name="password_confirmation" placeholder="Confirm Password" class="box">
            <input type="submit" value="Register now" class="btn">
            <p>already have an account? <a href="{{ route('login') }}">login now</a></p>
        </form>
    </section>

@endsection
