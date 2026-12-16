@extends('layouts.app')

@section('title', 'Lupa Password')

@section('content')
@php($oldEmail = old('email'))
<div class="auth-wrap">
    <section class="auth-card">
        <h1>Lupa Password</h1>
        <p class="small">Masukkan email akunmu untuk menerima tautan reset password.</p>

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <label for="email" class="label">Email</label>
            <input type="email" id="email" name="email" value="{{ is_string($oldEmail) ? $oldEmail : '' }}" class="input" autocomplete="email" required autofocus>
            @error('email') <p class="error">{{ $message }}</p> @enderror

            <button type="submit" class="btn btn-primary btn-block">Kirim Tautan Reset</button>
        </form>
        <p class="small"><a class="link" href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
    </section>
</div>
@endsection
