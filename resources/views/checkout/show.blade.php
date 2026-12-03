@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="container page">
    <div class="checkout-layout">
        <div>
            <div class="page-head page-head--left reveal">
                <h1 class="page-title page-title--display">Checkout</h1>
                <p class="page-sub">Tinjau kembali rincian alamat, pesanan langganan, dan pengiriman sebelum memilih metode pembayaran.</p>
            </div>

            <div data-stagger style="margin-top:34px">
                <form id="checkout-form" method="POST" action="{{ route('checkout.store') }}" class="card section-card">
                    @csrf
                    @include('partials.address', [
                        'name' => old('name', $user->name),
                        'phone' => old('phone', $user->phone),
                        'address' => old('address', $user->address) ?: 'Alamat belum diisi',
                    ])
                    <details class="disclose" @if ($errors->any() || ! $user->address) open @endif>
                        <summary>Ubah alamat untuk pesanan ini</summary>
                        <div class="addr-edit">
                            <input class="input input--soft" name="name" value="{{ old('name', $user->name) }}" placeholder="Nama penerima" required aria-label="Nama penerima">
                            <input class="input input--soft" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Nomor handphone" required aria-label="Nomor handphone">
                            <textarea class="textarea textarea--soft" name="address" rows="2" placeholder="Alamat lengkap" required aria-label="Alamat lengkap">{{ old('address', $user->address) }}</textarea>
                            @if ($cart->package)
                                <p class="card-lead">Semua box langganan ({{ $cart->months }} bulan) dikirim ke alamat ini. Bisa diubah nanti dari halaman Profil.</p>
                            @endif
                        </div>
                    </details>
                </form>

                <section class="card section-card" aria-label="Pesanan">
                    <h2 class="card-title--serif card-title--bold">Pesanan</h2>
                    <p class="card-lead">Tambahan istimewa untuk diselipkan ke dalam box pengiriman bulan ini tanpa tambahan ongkir.</p>

                    @if ($cart->package)
                        <div class="line-item">
                            <img class="cover" src="{{ asset('images/box-photo.png') }}" alt="">
                            <div>
                                <h3>{{ $cart->package->fullName() }}</h3>
                                <p>Langganan {{ $cart->months }} bulan · @rupiah($cart->package->price)/bulan</p>
                            </div>
                            <span class="amount">@rupiah($cart->packageTotal)</span>
                            <a class="btn btn--sm btn--ghost" href="{{ route('cart.show') }}">Ubah</a>
                            <span></span>
                        </div>
                    @endif

                    @foreach ($cart->lines as $line)
                        @include('partials.line-item', ['line' => $line, 'variant' => 'checkout'])
                    @endforeach
                </section>

                <section class="card section-card" aria-label="Metode pengiriman">
                    <h2 class="card-title--serif card-title--bold">Metode Pengiriman</h2>
                    <p class="card-lead">Ekspedisi berlisensi ramah hewan peliharaan</p>
                    @foreach (config('pawbox.shipping_methods') as $key => $method)
                        <form method="POST" action="{{ route('checkout.shipping') }}">
                            @csrf @method('PATCH')
                            <label class="ship-opt">
                                <img src="{{ asset('images/icon-truck.png') }}" alt="">
                                <div>
                                    <h3>{{ $method['name'] }}</h3>
                                    <p>{{ $method['description'] }}</p>
                                </div>
                                <span class="cost num">{{ $method['cost'] ? 'Rp '.number_format($method['cost'], 0, ',', '.') : 'Gratis' }}</span>
                                <input type="radio" name="method" value="{{ $key }}" @checked($cart->shippingMethod === $key) onchange="this.form.submit()">
                            </label>
                        </form>
                    @endforeach
                </section>
            </div>
        </div>

        <div class="stack stack--sticky reveal" style="animation-delay:.2s">
            @include('partials.voucher', ['cart' => $cart])

            <x-summary :breakdown="$cart->breakdown()">
                <button class="btn btn--serif" type="submit" form="checkout-form">Lanjut Check Out <x-icon name="arrow-right" class="arrow" width="20" height="20" /></button>
                <p class="secure"><x-icon name="shield" /> Langganan bisa dijeda atau dibatalkan kapan saja</p>
            </x-summary>
        </div>
    </div>
</div>
@endsection
