@extends('layouts.guest')
@section('title', 'Registrasi')

@section('content')
<form class="auth-card reveal" style="animation-delay:.12s" method="POST" action="{{ route('register') }}" novalidate>
    @csrf
    <h1>Buat akun PawBox</h1>
    <p class="card-lead">Alamat ini dipakai untuk mengirim box setiap bulan.</p>

    @foreach ([
        ['name', 'Nama', 'text', 'name'],
        ['email', 'Email', 'email', 'email'],
        ['phone', 'Nomor Handphone', 'tel', 'tel'],
    ] as [$field, $label, $type, $auto])
        <label class="field">
            <span>{{ $label }}</span>
            <input class="input" type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}" required autocomplete="{{ $auto }}"
                   @error($field) aria-invalid="true" @enderror>
            @error($field)<p class="error">{{ $message }}</p>@enderror
        </label>
    @endforeach

    <label class="field">
        <span>Alamat</span>
        <textarea class="textarea" name="address" rows="2" required autocomplete="street-address"
                  @error('address') aria-invalid="true" @enderror>{{ old('address') }}</textarea>
        @error('address')<p class="error">{{ $message }}</p>@enderror
    </label>

    <label class="field">
        <span>Password</span>
        <x-password-input name="password" autocomplete="new-password" :invalid="$errors->has('password')" required minlength="8" />
        @error('password')<p class="error">{{ $message }}</p>@enderror
    </label>

    <button class="btn auth-submit" type="submit">Registrasi</button>
    <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
</form>
@endsection
