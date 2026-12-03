@extends('layouts.onboarding')
@section('title', 'Kenalan dengan PawBox')

@section('content')
<div class="ob-grid">
    <div data-stagger>
        <span class="step-pill"><span>• LANGKAH 1 DARI 3</span><span>• KENALAN DENGAN PAWBOX</span></span>
        <h1 class="ob-title">Semua Kebutuhan dalam<br>Satu Box</h1>
        <p class="ob-lead">Makanan, snack, mainan, dan kebutuhan hewan dikemas dalam satu paket praktis untuk memudahkan pemilik memenuhi kebutuhan hewan setiap bulan.</p>

        <div class="features">
            <div class="feature"><img src="{{ asset('images/icon-makanan.png') }}" alt="">Makanan Sehat Bergizi</div>
            <div class="feature"><img src="{{ asset('images/icon-snack.png') }}" alt="">Cemilan Sehat &amp; Alami</div>
            <div class="feature"><img src="{{ asset('images/icon-mainan.png') }}" alt="">Mainan Interaktif</div>
            <div class="feature"><img src="{{ asset('images/icon-grooming.png') }}" alt="">Produk Perawatan &amp; Grooming</div>
        </div>
    </div>

    <div class="ob-photo reveal" style="animation-delay:.2s">
        <span class="photo-label photo-label--tl">100% Produk Aman Teruji</span>
        <img src="{{ asset('images/onboarding-box.png') }}" alt="Contoh isi box: snack, mainan, dan treats">
        <span class="photo-label photo-label--br">Dikirim Langsung ke Pintu Rumah</span>
    </div>
</div>

<div class="ob-actions">
    <a class="btn btn--xl btn--dark" href="{{ route('onboarding', 2) }}">Selanjutnya <x-icon name="arrow-right" class="arrow" width="24" height="24" /></a>
    <p class="ob-hint"><x-icon name="clock" /> Hanya butuh 2 menit untuk melengkapi preferensi anabulmu.</p>
</div>
@endsection
