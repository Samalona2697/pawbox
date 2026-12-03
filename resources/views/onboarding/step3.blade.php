@extends('layouts.onboarding')
@section('title', 'Box Baru Setiap Bulan')

@section('content')
<div class="t-center reveal">
    <span class="step-pill step-pill--serif"><span>• LANGKAH 3 DARI 3</span><span>• RINGKASAN PILIHAN</span></span>
</div>
<h1 class="ob-title reveal">Box Baru Setiap Bulan</h1>
<p class="ob-copy reveal">
    Nikmati kombinasi produk yang berbeda setiap bulan agar hewan peliharaan mendapatkan pengalaman baru dan tidak bosan dengan isi box yang sama. Variasi isi paket memang menjadi salah satu value utama konsep Pet Monthly Box.
</p>

<div class="ob-summary">
    <div data-stagger>
        <h2 class="ob-picked-title">Paket dan item tambahan yang dibeli:</h2>

        @if ($cart->package)
            <div class="picked">
                <div>
                    <h3>{{ $cart->package->fullName() }}</h3>
                    <div class="price">@rupiah($cart->package->price)<small>/bulan · {{ $cart->months }} bulan</small></div>
                </div>
                <span class="badge">{{ $cart->package->badge() }}</span>
            </div>
        @else
            @include('partials.empty', ['icon' => '📦', 'title' => 'Belum ada paket', 'action' => ['Pilih paket', route('onboarding', 2)]])
        @endif

        @foreach ($cart->lines as $line)
            <div class="picked">
                <div>
                    <h3>{{ $line->product->name }}</h3>
                    <div class="price">@rupiah($line->product->price)</div>
                </div>
                <span class="qty">{{ $line->quantity }} ×</span>
            </div>
        @endforeach

        <a class="add-more" href="{{ route('products.index') }}"><x-icon name="plus" width="16" height="16" /> Tambah produk add-on</a>
    </div>

    <aside class="nota reveal" style="animation-delay:.15s">
        <div class="nota__head">
            <span class="badge">Nota Pemesanan</span>
            <h2>Ringkasan Pilihanmu</h2>
        </div>
        <div class="nota__body">
            @if ($cart->package)
                <div class="nota__pick">
                    <small>PAKET TERPILIH</small>
                    <h3>{{ $cart->package->name }}</h3>
                    <div class="price">@rupiah($cart->package->price)<small>/bulan</small></div>
                </div>
            @endif
            <p class="nota__perks-title">Keuntungan tambahan:</p>
            <ul class="perks">
                <li>Gratis ongkir</li>
                <li>Bebas jeda atau batalkan kapan saja</li>
                <li>Hadiah spesial untuk anabul</li>
            </ul>
        </div>
        <div class="nota__foot">
            <div class="nota__row"><span>Subtotal Langganan</span><span class="num">@rupiah($cart->subtotal)</span></div>
            @if ($cart->durationDiscount)
                <div class="nota__row"><span>Hemat Diskon ({{ $cart->durationRate }}%)</span><span class="num">-@rupiah($cart->durationDiscount)</span></div>
            @endif
            <div class="nota__row"><span>Tax 10%</span><span class="num">@rupiah($cart->tax)</span></div>
            <div class="nota__row nota__row--total"><span>Total Tagihan</span><span class="num">@rupiah($cart->total)</span></div>
            <a class="btn btn--block" style="margin-top:18px" href="{{ route('cart.show') }}">Mulai Berlangganan <x-icon name="arrow-right" class="arrow" width="18" height="18" /></a>
        </div>
    </aside>
</div>

<div class="ob-nav">
    <a class="btn btn--xl btn--taupe" href="{{ route('onboarding', 2) }}"><x-icon name="arrow-left" width="24" height="24" /> Sebelumnya</a>
    <a class="btn btn--xl btn--dark" href="{{ route('cart.show') }}">Selanjutnya <x-icon name="arrow-right" class="arrow" width="24" height="24" /></a>
</div>
@endsection
