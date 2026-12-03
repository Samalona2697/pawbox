@extends('layouts.app')
@section('title', 'Keranjang Belanja')

@section('content')
<div class="container page">
    <div class="page-head page-head--left reveal">
        <h1 class="page-title page-title--display">Keranjang Belanja</h1>
        <p class="page-sub">Periksa kembali paket subscription dan produk tambahan pilihanmu sebelum lanjut ke pengiriman.</p>
    </div>

    <div class="cart-layout" data-stagger>
        {{-- Paket langganan --}}
        @if ($cart->package)
            <section class="card box-card" aria-label="Paket langganan">
                <img src="{{ asset('images/box-photo.png') }}" alt="Contoh isi {{ $cart->package->name }}">
                <div>
                    <span class="for">Untuk {{ $cart->package->petName() }}</span>
                    <h2>{{ $cart->package->name }}</h2>
                    <p class="sub">Paket Curated {{ $cart->months }} Bulan ({{ $cart->months }} Siklus Pengiriman)</p>
                    <p class="calc num">
                        @rupiah($cart->package->price) × {{ $cart->months }} bulan = @rupiah($cart->packageTotal)
                        @if ($cart->durationDiscount)
                            <span>− hemat {{ $cart->durationRate }}% = <b>@rupiah($cart->packageTotal - $cart->durationDiscount)</b></span>
                        @endif
                    </p>
                    <div class="contents"><b>DAFTAR ISI PAKET</b>{{ $cart->package->itemsText() }} · <a href="{{ route('packages.show', [$cart->package->pet_type, $cart->package->tier, 'bulan' => $cart->months]) }}">lihat detail</a></div>
                    <div class="tools">
                        <form method="POST" action="{{ route('cart.months') }}">
                            @csrf @method('PATCH')
                            <label>Lama langganan
                                <select class="select select--soft" name="months" onchange="this.form.submit()">
                                    @foreach (config('pawbox.durations') as $m => $rate)
                                        <option value="{{ $m }}" @selected($m === $cart->months)>{{ $m }} bulan{{ $rate ? " · hemat $rate%" : '' }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <noscript><button class="btn btn--sm">Ubah</button></noscript>
                        </form>
                        <a class="btn btn--sm btn--ghost" href="{{ route('packages.pet', $cart->package->pet_type) }}">Ganti paket</a>
                        <form method="POST" action="{{ route('cart.package.remove') }}">
                            @csrf @method('DELETE')
                            <button class="btn btn--sm btn--link" type="submit">Hapus</button>
                        </form>
                    </div>
                </div>
            </section>
        @else
            <section class="card">
                @include('partials.empty', [
                    'icon' => '📦',
                    'title' => 'Belum ada paket langganan di keranjang',
                    'text' => 'Pilih box untuk hewanmu, nanti dikirim otomatis setiap bulan.',
                    'action' => ['Pilih Paket Bulanan', route('packages.index')],
                ])
            </section>
        @endif

        @include('partials.voucher', ['cart' => $cart])
    </div>

    <div class="cart-layout cart-layout--half">
        <section class="card addons" aria-label="Produk tambahan">
            <h2 class="card-title--serif">Produk Tambahan Pilihan</h2>
            <p class="page-sub" style="margin-top:4px;font-size:17px">Tambahan istimewa untuk diselipkan ke dalam box pengiriman bulan ini tanpa tambahan ongkir.</p>

            @forelse ($cart->lines as $line)
                @include('partials.line-item', ['line' => $line, 'variant' => 'cart'])
            @empty
                @include('partials.empty', ['icon' => '🧸', 'title' => 'Belum ada produk tambahan', 'text' => 'Snack, mainan, atau vitamin bisa ikut di box yang sama.'])
            @endforelse

            <a class="add-more" href="{{ route('products.index') }}"><x-icon name="plus" width="16" height="16" /> Tambah produk add-on lainnya</a>
        </section>

        <x-summary :breakdown="$cart->breakdown()">
            @if ($cart->isEmpty())
                <button class="btn btn--serif" disabled>Lanjut Check Out</button>
            @else
                <a class="btn btn--serif" href="{{ route('checkout.show') }}">Lanjut Check Out <x-icon name="arrow-right" class="arrow" width="20" height="20" /></a>
            @endif
        </x-summary>
    </div>
</div>
@endsection
