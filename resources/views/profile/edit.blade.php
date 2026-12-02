@extends('layouts.app')

@section('title', 'Update Profile')

@section('content')

    <section class="form-container update-form">
        <form action="{{ route('profile.update') }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <h3>update profile</h3>
            <div class="avatar-edit">
                <img src="{{ $user->avatar_url ?? asset('images/user-icon.png') }}" class="avatar-lg" alt="">
                <input type="file" name="avatar" class="box" accept="image/jpg, image/jpeg, image/png, image/webp">
                @if ($user->avatar)
                    <label class="avatar-remove"><input type="checkbox" name="remove_avatar" value="1"> remove my picture</label>
                @endif
            </div>
            <input type="text" name="name" required value="{{ old('name', $user->name) }}" placeholder="Your name" class="box" maxlength="100">
            <input type="email" name="email" required value="{{ old('email', $user->email) }}" placeholder="Your email" class="box" maxlength="100">
            <input type="tel" name="number" required value="{{ old('number', $user->number) }}" placeholder="Your phone number" class="box" maxlength="11" inputmode="numeric" pattern="[0-9]{7,11}">
            <input type="password" name="current_password" placeholder="enter your old password (only to change it)" class="box">
            <input type="password" name="password" placeholder="enter your new password" class="box">
            <input type="password" name="password_confirmation" placeholder="confirm your new password" class="box">
            <input type="submit" value="update now" class="btn">
        </form>
    </section>

@endsection
