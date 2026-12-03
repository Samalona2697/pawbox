@extends('layouts.app')
@section('title', 'Promo')

@section('content')
<div class="container page">
    <div class="page-head reveal">
        <h1 class="page-title page-title--maroon">Lihat dan gunakan Voucher mu</h1>
        <p class="page-sub">Pilih voucher dan belanja dengan<br>hemat di Paw Box</p>
    </div>

    @if ($vouchers->isEmpty())
        @include('partials.empty', ['icon' => '🎟️', 'title' => 'Belum ada voucher aktif saat ini', 'text' => 'Cek lagi nanti, promo baru rutin hadir setiap bulan.'])
    @endif

    <div class="promo-grid" data-stagger>
        @foreach ($vouchers as $voucher)
            @php($inUse = $cart->voucher?->is($voucher))
            <article @class(['card', 'voucher', 'voucher-ticket', 'card--outline-maroon' => $inUse])>
                <h2 class="card-title">Voucher &amp; Promo</h2>
                <p class="card-lead">Gunakan voucher atau kode promo pelanggan tetap untuk diskon spesial.</p>
                <p class="promo-amount num">-@rupiah($voucher->discount_amount)</p>
                <form class="apply" method="POST" action="{{ route('cart.voucher') }}">
                    @csrf
                    <input class="input input--code" name="code" value="{{ $voucher->code }}" readonly aria-label="Kode voucher {{ $voucher->code }}">
                    <button class="btn" type="submit" @disabled($inUse)>{{ $inUse ? 'Dipakai ✓' : 'Gunakan' }}</button>
                </form>
                <div class="voucher-applied">
                    <span>{{ $voucher->description }}@if ($voucher->min_subtotal) · min. belanja @rupiah($voucher->min_subtotal)@endif</span>
                    <strong>-@rupiah($voucher->discount_amount)</strong>
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection
