@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="auth-wrap">
    <section class="auth-card">
        <h1>Masuk</h1>
        @if (session()->has('url.intended'))
            <p class="small">Masuk atau daftar untuk membuka halaman yang kamu pilih.</p>
        @endif
        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <label for="email" class="label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="input" placeholder="Email" required autofocus>
            @error('email') <p class="error">{{ $message }}</p> @enderror

            <label for="password" class="label">Password</label>
            <input type="password" id="password" name="password" class="input" placeholder="Password" required>
            @error('password') <p class="error">{{ $message }}</p> @enderror

            <label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <a class="link small" href="{{ route('password.request') }}">Lupa password?</a>

            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>
        <p class="small">Belum Punya Akun? <a class="link" href="{{ route('register') }}">Daftar</a></p>
    </section>
</div>
@endsection
