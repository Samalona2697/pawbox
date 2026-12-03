@extends('layouts.app')
@section('title', 'Pembayaran Berhasil')

@section('content')
<div class="container page">
    <div class="title-row reveal">
        <a class="back-pill" href="{{ route('home') }}"><x-icon name="arrow-left" width="15" height="15" /> Home</a>
        <h1>Pembayaran Berhasil</h1>
    </div>
    <p class="title-sub reveal">Terima kasih. Pet Box kamu sedang kami persiapkan dengan penuh cinta dan sentuhan artisanal.</p>

    <div class="sheet reveal" style="animation-delay:.1s">
        <div class="check-badge" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7"/></svg>
        </div>

        <div class="success-grid">
            <div data-stagger>
                <div class="card card--paper section-card">
                    @include('partials.address', ['name' => $order->recipient_name, 'phone' => $order->recipient_phone, 'address' => $order->shipping_address])
                </div>

                <section class="card card--paper section-card" aria-label="Pesanan">
                    <h2 class="card-title--serif card-title--bold">Pesanan</h2>
                    <p class="card-lead num">No. pesanan {{ $order->code }} · dibayar {{ $order->paid_at->translatedFormat('d M Y, H:i') }}</p>
                    @foreach ($order->items as $item)
                        <div class="line-item" style="grid-template-columns:68px 1fr auto auto">
                            <img @class(['cover' => $item->type === 'package']) src="{{ $item->type === 'package' ? asset('images/box-photo.png') : ($item->product?->imageUrl() ?? asset('images/logo.png')) }}" alt="">
                            <div>
                                <h3>{{ $item->type === 'package' ? ($order->package?->fullName() ?? $item->name) : $item->name }}</h3>
                                <p>{{ $item->type === 'package' ? "Langganan {$order->duration_months} bulan" : 'Produk Tambahan' }}</p>
                            </div>
                            <span class="amount">@rupiah($item->line_total)</span>
                            <span class="qty-label">{{ $item->type === 'package' ? '' : $item->quantity.'×' }}</span>
                        </div>
                    @endforeach
                </section>
            </div>

            <div class="reveal" style="animation-delay:.25s">
                <x-summary :breakdown="$order->breakdown()" />

                @if ($order->subscription)
                    <div class="card schedule">
                        <h3><x-icon name="calendar" width="16" height="16" style="vertical-align:-3px;color:var(--maroon)" /> Jadwal pengiriman otomatis</h3>
                        <ol>
                            @foreach ($order->subscription->shipments as $s)
                                <li><span>Box ke-{{ $s->cycle_number }} · {{ $s->scheduled_for->translatedFormat('d F Y') }}</span><span class="muted">{{ $s->statusLabel() }}</span></li>
                            @endforeach
                        </ol>
                    </div>
                @endif

                @if ($firstShipment)
                    <a class="btn btn--xl track-cta" href="{{ route('tracking.show', $firstShipment) }}">Tracking paket kamu <x-icon name="arrow-right" class="arrow" width="24" height="24" /></a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
