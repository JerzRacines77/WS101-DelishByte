@extends('layouts.admin')

@section('title', 'Register Admin')

@section('content')

    <section class="form-container">
        <form action="{{ route('admin.accounts.store') }}" method="post">
            @csrf
            <h3>register new</h3>
            <input type="text" name="name" maxlength="50" required placeholder="enter username (no spaces)" class="box" value="{{ old('name') }}">
            <input type="password" name="password" required placeholder="enter password (min. 8 characters)" class="box">
            <input type="password" name="password_confirmation" required placeholder="confirm password" class="box">
            <input type="submit" value="register now" class="btn">
        </form>
    </section>

@endsection
