@extends('layouts.guest')
@section('title', 'Selamat Datang')

@section('content')
<div class="landing-hero reveal" style="animation-delay:.1s">
    <img src="{{ asset('images/landing-hero.png') }}" alt="Anjing dan kucing di dalam kotak PawBox dikelilingi makanan, mainan, dan perlengkapan hewan">
</div>

<div class="landing-copy container" data-stagger>
    <h1>Semua kebutuhan hewan kesayanganmu<br>dalam satu box setiap bulan.</h1>
    <p>Kurasi nutrisi organik pilihan dokter hewan, mainan stimulasi premium, dan perlengkapan eksklusif yang dirancang khusus untuk anjing dan kucing tercinta.</p>

    <div class="landing-cta">
        <a class="btn btn--lg" href="{{ route('register') }}">Mulai Sekarang <x-icon name="arrow-right" class="arrow" width="20" height="20" /></a>
        <a class="btn btn--lg btn--taupe" href="{{ route('login') }}">Sudah berlangganan? Masuk ke Akun Anda</a>
    </div>

    <div class="landing-proof">
        <span><x-icon name="truck" /> Dikirim otomatis tiap bulan</span>
        <span><x-icon name="refresh" /> Jeda atau batalkan kapan saja</span>
        <span><x-icon name="shield" /> 100% produk aman teruji</span>
    </div>
</div>
@endsection
