@extends('layouts.guest')
@section('title', 'Login Admin')

@section('content')
<form class="auth-card reveal" style="animation-delay:.12s" method="POST" action="{{ route('admin.login') }}" novalidate>
    @csrf
    <h1>Login Admin</h1>
    <p class="card-lead">Khusus pengelola PawBox.</p>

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

    <button class="btn auth-submit" type="submit">Masuk sebagai Admin</button>
</form>
@endsection
