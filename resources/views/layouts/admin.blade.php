<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | Admin Panel</title>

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
    @include('admin.partials.header')

    @yield('content')

    <script src="{{ asset('js/admin_script.js') }}"></script>
</body>
</html>
