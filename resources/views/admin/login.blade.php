<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <!-- tab icon -->
    <link rel="icon" href="{{ asset('images/admin-favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/admin-favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/admin-apple-touch-icon.png') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin_style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-fixes.css') }}">

    @include('admin.partials.theme-init')
</head>
<body>

    @include('admin.partials.flash')

    <a href="{{ route('home') }}" class="back-button"><i class="fas fa-home"></i> Go back to Home</a>

    <section class="form-container">
        <form action="{{ route('admin.login.store') }}" method="post">
            @csrf
            <h3>login now</h3>
            <label class="sr-only" for="admin-login-name">Admin username</label>
            <input id="admin-login-name" type="text" name="name" maxlength="50" required placeholder="enter your username" class="box" value="{{ old('name') }}" autofocus>
            <label class="sr-only" for="admin-login-password">Password</label>
            <input id="admin-login-password" type="password" name="password" required placeholder="enter your password" class="box">
            <input type="submit" value="login now" class="btn">
        </form>
    </section>

</body>
</html>
