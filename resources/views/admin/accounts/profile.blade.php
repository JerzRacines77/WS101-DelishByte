@extends('layouts.admin')

@section('title', 'Update Profile')

@section('content')

    <section class="form-container">
        <form action="{{ route('admin.profile.update') }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <h3>update profile</h3>
            <div class="avatar-edit">
                <img src="{{ $admin->avatar_url ?? asset('images/user-icon.png') }}" class="avatar-lg" alt="">
                <input type="file" name="avatar" class="box" accept="image/jpg, image/jpeg, image/png, image/webp">
                @if ($admin->avatar)
                    <label class="avatar-remove"><input type="checkbox" name="remove_avatar" value="1"> remove my picture</label>
                @endif
            </div>
            <input type="text" name="name" maxlength="50" required class="box" placeholder="username" value="{{ old('name', $admin->name) }}">
            <input type="password" name="current_password" placeholder="enter your old password (only to change it)" class="box">
            <input type="password" name="password" placeholder="enter your new password" class="box">
            <input type="password" name="password_confirmation" placeholder="confirm your new password" class="box">
            <input type="submit" value="update now" class="btn">
        </form>
    </section>

@endsection
