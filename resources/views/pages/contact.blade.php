@extends('layouts.app')

@section('title', 'Contact')

@section('content')

    <div class="heading">
        <h3>contact us</h3>
        <p><a href="{{ route('home') }}">home</a> <span> / contact</span></p>
    </div>

    <section class="contact">

        <div class="row">

            <div class="image">
                <img src="{{ asset('images/contact-img.svg') }}" alt="">
            </div>

            <form action="{{ route('contact.store') }}" method="post">
                @csrf
                <input type="hidden" name="submission_token" value="{{ (string) Illuminate\Support\Str::uuid() }}">
                <h3>tell us something!</h3>
                <label class="sr-only" for="contact-name">Name</label>
                <input id="contact-name" type="text" name="name" maxlength="100" class="box" placeholder="enter your name" required value="{{ old('name', auth()->user()?->name) }}">
                <label class="sr-only" for="contact-number">Phone number</label>
                <input id="contact-number" type="tel" name="number" maxlength="20" class="box" placeholder="enter your number" required value="{{ old('number', auth()->user()?->number) }}">
                <label class="sr-only" for="contact-email">Email address</label>
                <input id="contact-email" type="email" name="email" maxlength="100" class="box" placeholder="enter your email" required value="{{ old('email', auth()->user()?->email) }}">
                <label class="sr-only" for="contact-message">Message</label>
                <textarea id="contact-message" name="message" class="box" required placeholder="enter your message" maxlength="500" cols="30" rows="10">{{ old('message') }}</textarea>
                <input type="submit" value="send message" class="btn">
            </form>

        </div>

    </section>

@endsection
