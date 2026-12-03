@extends('layouts.app')
@section('title', 'Home')

@section('content')
<div class="container">
    <section class="home-hero">
        <div data-stagger>
            <div>
                <p class="hello">Halo, {{ $user->firstName() }}! 👋</p>
                <p class="hello-sub">Siap bikin si kecil bahagia bulan ini?</p>
            </div>

            <div style="margin-top:22px"><span class="chip">New Monthly Box</span></div>
            <h1 class="home-title">{{ now()->translatedFormat('F') }} Pet Box <span class="paw">🐾</span></h1>
            <p class="home-lead">Kejutan spesial untuk hewan kesayanganmu setiap bulan. Dapatkan makanan, snack, mainan, pet care, dan surprise item dalam satu box.</p>

            <div class="price-row">
                <strong class="num">Mulai dari Rp{{ number_format($minPrice, 0, ',', '.') }}/bulan</strong>
                <span class="chip chip--sm">Gratis Ongkir Se-Kota Medan</span>
            </div>

            <div style="margin-top:30px">
                <a class="btn btn--xl btn--dark" href="#pilih-hewan">Lihat Paket <x-icon name="arrow-right" class="arrow" width="24" height="24" /></a>
            </div>

            @if ($subscription)
                <div class="next-box">
                    <div>
                        <strong>{{ $subscription->package->fullName() }}</strong>
                        <span @class(['tag', 'tag--ok' => $subscription->status === 'active', 'tag--muted' => $subscription->status !== 'active']) style="margin-left:8px">{{ $subscription->statusLabel() }}</span>
                        <p>
                            @if ($subscription->nextShipment)
                                Box berikutnya dijadwalkan {{ $subscription->nextShipment->scheduled_for->translatedFormat('d F Y') }}
                            @else
                                Semua box sudah dalam proses pengiriman.
                            @endif
                        </p>
                    </div>
                    <a class="btn btn--sm" href="{{ route('subscriptions.index') }}">Status Langganan</a>
                </div>
            @endif
        </div>

        <div class="hero-img reveal" style="animation-delay:.15s">
            <img src="{{ asset('images/home-hero.png') }}" alt="Box kayu berisi makanan, mainan, dan perlengkapan hewan bersama anjing dan kucing">
            <div class="hero-stamp">
                <span class="ico" aria-hidden="true">📦</span>
                <div>
                    <b>Dikirim otomatis</b>
                    <span>tiap bulan ke depan pintumu</span>
                </div>
            </div>
        </div>
    </section>

    <section id="pilih-hewan" style="scroll-margin-top:100px">
        <div class="section-head">
            <h2>Pilih Hewanmu</h2>
            <p>Temukan box yang sesuai untuk sahabat kecilmu.</p>
        </div>

        <div class="pets" data-stagger>
            @foreach (config('pawbox.pets') as $key => $pet)
                <a class="pet-card" href="{{ route('packages.pet', $key) }}">
                    <h3>{{ $pet['name'] }}</h3>
                    <div class="pic" style="--tint: {{ $pet['tint'] }}">
                        <img src="{{ asset($pet['image']) }}" alt="Ilustrasi {{ strtolower($pet['name']) }}" width="200" height="200">
                    </div>
                    <span class="go">Lihat paket {{ strtolower($pet['name']) }} →</span>
                </a>
            @endforeach
        </div>
    </section>
</div>
@endsection
