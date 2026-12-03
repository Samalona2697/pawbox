@extends('layouts.app')
@section('title', 'Pilih Metode Pembayaran')

@php($methods = config('pawbox.payment_methods'))

@section('content')
<div class="container page">
    <div class="page-head page-head--left reveal">
        <h1 class="page-title page-title--display" style="font-size:clamp(34px,3.6vw,50px)">Pilih Metode Pembayaran</h1>
        <p class="page-sub">Pilih metode penyelesaian transaksi yang paling nyaman dan aman untuk Anda.</p>
    </div>

    <div class="checkout-layout" style="margin-top:22px">
        <form id="pay-form" method="POST" action="{{ route('payment.pay', $order) }}" data-stagger>
            @csrf

            <div class="notice" role="note">
                <x-icon name="info" />
                <p><strong>Mode simulasi pembayaran.</strong> Payment gateway belum disambungkan, jadi tombol <em>Payment Now</em> langsung menandai pesanan <b>{{ $order->code }}</b> sebagai lunas.</p>
            </div>

            <div class="pay-methods">
                <label class="pay-option">
                    <input type="radio" name="method" value="qris" @checked(old('method', 'qris') === 'qris')>
                    <div class="pay-face qris">
                        <div>
                            <h3>Qris</h3>
                            <p class="sub">Bayar Lebih Instan</p>
                            <img class="qr" src="{{ asset($methods['qris']['logo']) }}" alt="Kode QR pembayaran (contoh)">
                        </div>
                        <div class="howto">
                            <h4>Cara Pembayaran dengan Qris</h4>
                            <ol>
                                <li>Buka aplikasi mobile banking (BCA Mobile, Livin', BRImo) atau e-wallet (GoPay, OVO, ShopeePay, DANA).</li>
                                <li>Pilih menu Pindai / Bayar QR lalu arahkan kamera ke kode QR di samping.</li>
                                <li>Pastikan nama penerima tertulis PawBox Artisanal Care dengan nominal tepat <b class="num">@rupiah($order->total)</b>, lalu masukkan PIN Anda.</li>
                            </ol>
                        </div>
                    </div>
                </label>

                <label class="pay-option">
                    <input type="radio" name="method" value="va" @checked(old('method') === 'va')>
                    <span class="pay-face"><img src="{{ asset($methods['va']['logo']) }}" alt="">Virtual Account</span>
                </label>

                <div class="bank-group">
                    <h3>Transfer Bank</h3>
                    <div class="pay-methods">
                        @foreach (['bca', 'mandiri', 'bni'] as $bank)
                            <label class="pay-option">
                                <input type="radio" name="method" value="{{ $bank }}" @checked(old('method') === $bank)>
                                <span class="pay-face"><img src="{{ asset($methods[$bank]['logo']) }}" alt="">{{ $methods[$bank]['name'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
            @error('method')<p class="error">{{ $message }}</p>@enderror
        </form>

        <div class="stack stack--sticky reveal" style="animation-delay:.2s">
            @include('partials.voucher', ['order' => $order])

            <x-summary :breakdown="$order->breakdown()">
                <button class="btn btn--serif" type="submit" form="pay-form">Payment Now <x-icon name="arrow-right" class="arrow" width="20" height="20" /></button>
                <p class="secure"><x-icon name="shield" /> Pesanan {{ $order->code }}</p>
            </x-summary>
        </div>
    </div>
</div>
@endsection
