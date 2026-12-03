@extends('layouts.base')
{{-- Form login/registrasi sudah menampilkan error di bawah tiap field --}}
@php($hideErrors = true)

@section('body')
<main class="guest" id="konten">
    <div class="brand-head reveal">
        <span class="ribbon">• PET MONTHLY BOX • MONTHLY HAPPINESS FOR YOUR PET •</span>
        <a class="brand brand--hero" href="{{ route('landing') }}">
            <img src="{{ asset('images/logo.png') }}" alt="">
            <span>PawBox</span>
        </a>
        <span class="tagline">ARTISANAL PET CARE &amp; CURATED HAPPINESS</span>
    </div>

    @yield('content')
</main>
@endsection
