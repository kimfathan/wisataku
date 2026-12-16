<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') | WisataKu</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/wisataku.css') }}">
    @stack('head')
</head>
<body @class(['home-page' => request()->routeIs('home')])>
<header class="navbar">
    <a class="logo" href="{{ route('home') }}">WisataKu</a>
    <nav class="menu" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Beranda</a>
        <a href="{{ route('destinations.index') }}" @class(['active' => request()->routeIs('destinations.index', 'destinations.show')])>Destinasi</a>
        <a href="{{ route('destinations.map') }}" @class(['active' => request()->routeIs('destinations.map')])>Peta</a>
        @auth
            <span class="hello">Halo, {{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Masuk</a>
        @endauth
    </nav>
</header>

@if (session('status'))
    <div class="flash" role="status">{{ session('status') }}</div>
@endif

<main>
    @yield('content')
</main>

<footer class="footer">
    &copy; {{ date('Y') }} WisataKu &mdash; Sistem Informasi Pariwisata
</footer>

@stack('scripts')
</body>
</html>
