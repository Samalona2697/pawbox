@extends('layouts.guest')
@section('title', 'Login')

@section('content')
<form class="auth-card reveal" style="animation-delay:.12s" method="POST" action="{{ route('login') }}" novalidate>
    @csrf
    <h1>Selamat datang kembali</h1>
    <p class="card-lead">Masuk untuk melihat box dan status langgananmu.</p>

    <label class="field">
        <span>Email</span>
        <input class="input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
               @error('email') aria-invalid="true" @enderror>
        @error('email')<p class="error">{{ $message }}</p>@enderror
    </label>

    <label class="field">
        <span>Password</span>
        <x-password-input name="password" autocomplete="current-password" required />
        @error('password')<p class="error">{{ $message }}</p>@enderror
    </label>

    <label class="check" style="margin-left:6px">
        <input type="checkbox" name="remember" value="1"> Ingat saya
    </label>

    <button class="btn auth-submit" type="submit">Login</button>
    <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Registrasi</a></p>
</form>
@endsection
