@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="auth-wrap">
    <section class="auth-card">
        <h1>Daftar</h1>
        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <label for="name" class="label">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" class="input" placeholder="Nama lengkap" required autofocus>
            @error('name') <p class="error">{{ $message }}</p> @enderror

            <label for="email" class="label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="input" placeholder="Email" required>
            @error('email') <p class="error">{{ $message }}</p> @enderror

            <label for="password" class="label">Password</label>
            <input type="password" id="password" name="password" class="input" placeholder="Minimal 8 karakter" required>
            @error('password') <p class="error">{{ $message }}</p> @enderror

            <label for="password_confirmation" class="label">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="input" placeholder="Ulangi password" required>

            <button type="submit" class="btn btn-primary btn-block">Daftar</button>
        </form>
        <p class="small">Sudah punya akun? <a class="link" href="{{ route('login') }}">Masuk</a></p>
    </section>
</div>
@endsection
