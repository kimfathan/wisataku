@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
@php($oldEmail = old('email', $email))
<div class="auth-wrap">
    <section class="auth-card">
        <h1>Reset Password</h1>
        @error('token') <p class="error" role="alert">{{ $message }}</p> @enderror

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <label for="email" class="label">Email</label>
            <input type="email" id="email" name="email" value="{{ is_string($oldEmail) ? $oldEmail : '' }}" class="input" autocomplete="email" required>
            @error('email') <p class="error">{{ $message }}</p> @enderror

            <label for="password" class="label">Password Baru</label>
            <input type="password" id="password" name="password" class="input" placeholder="Minimal 8 karakter" autocomplete="new-password" minlength="8" required>
            @error('password') <p class="error">{{ $message }}</p> @enderror

            <label for="password_confirmation" class="label">Konfirmasi Password Baru</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="input" autocomplete="new-password" minlength="8" required>

            <button type="submit" class="btn btn-primary btn-block">Simpan Password Baru</button>
        </form>
        <p class="small"><a class="link" href="{{ route('password.request') }}">Minta tautan reset baru</a></p>
    </section>
</div>
@endsection
