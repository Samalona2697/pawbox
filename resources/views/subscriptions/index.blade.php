@extends('layouts.app')
@section('title', 'Status Langganan')

@section('content')
<div class="container page">
    <div class="page-head page-head--left reveal">
        <h1 class="page-title page-title--display">Status Langganan</h1>
        <p class="page-sub">Pantau jadwal box bulanan yang dikirim otomatis ke alamatmu.</p>
    </div>

    <div data-stagger>
        @foreach ($pendingOrders as $order)
            <section class="card sub-card sub-card--pending">
                <header>
                    <div>
                        <h2 style="font-size:23px">Menunggu Pembayaran · {{ $order->code }}</h2>
                        <p class="sub-meta"><span class="num">Total @rupiah($order->total)</span><span>dibuat {{ $order->created_at->diffForHumans() }}</span></p>
                    </div>
                    <a class="btn" href="{{ route('payment.show', $order) }}">Bayar Sekarang <x-icon name="arrow-right" class="arrow" width="18" height="18" /></a>
                </header>
            </section>
        @endforeach

        @forelse ($subscriptions as $sub)
            @php
                $delivered = $sub->shipments->where('status', 'delivered')->count();
                $total = $sub->shipments->where('status', '!=', 'cancelled')->count() ?: 1;
            @endphp
            <section @class(['card', 'sub-card', 'card--outline-maroon' => $sub->isRunning(), 'sub-card--muted' => ! $sub->isRunning()])>
                <header>
                    <div>
                        <h2>{{ $sub->package->fullName() }}</h2>
                        <div class="sub-meta">
                            <span @class(['tag', 'tag--ok' => $sub->status === 'active', 'tag--soft' => $sub->status === 'paused', 'tag--muted' => ! $sub->isRunning()])>{{ $sub->statusLabel() }}</span>
                            <span>{{ $sub->duration_months }} bulan · {{ $sub->starts_on->translatedFormat('d M Y') }} – {{ $sub->ends_on->translatedFormat('d M Y') }}</span>
                            <span>Dikirim ke {{ $sub->recipient_name }}, {{ \Illuminate\Support\Str::limit($sub->shipping_address, 50) }}</span>
                        </div>
                    </div>
                    <div class="sub-actions">
                        @if ($sub->status === 'active')
                            <form method="POST" action="{{ route('subscriptions.pause', $sub) }}">
                                @csrf
                                <button class="btn btn--sm btn--ghost" type="submit">Jeda</button>
                            </form>
                        @elseif ($sub->status === 'paused')
                            <form method="POST" action="{{ route('subscriptions.resume', $sub) }}">
                                @csrf
                                <button class="btn btn--sm" type="submit">Lanjutkan</button>
                            </form>
                        @endif
                        @if ($sub->isRunning())
                            <form method="POST" action="{{ route('subscriptions.cancel', $sub) }}" onsubmit="return confirm('Batalkan langganan? Box yang belum dikirim tidak akan diproses.')">
                                @csrf
                                <button class="btn btn--sm btn--link" type="submit">Batalkan</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('cart.package', $sub->package) }}">
                                @csrf
                                <input type="hidden" name="months" value="{{ $sub->duration_months }}">
                                <button class="btn btn--sm" type="submit">Perpanjang</button>
                            </form>
                        @endif
                    </div>
                </header>

                <div class="progress" role="progressbar" aria-valuenow="{{ $delivered }}" aria-valuemin="0" aria-valuemax="{{ $total }}" aria-label="Box diterima">
                    <span style="width: {{ round($delivered / $total * 100) }}%"></span>
                </div>
                <div class="progress-label"><span>{{ $delivered }} dari {{ $total }} box diterima</span><span>Berakhir {{ $sub->ends_on->translatedFormat('d M Y') }}</span></div>

                <div class="cycles">
                    @foreach ($sub->shipments as $shipment)
                        @php($live = in_array($shipment->status, ['processing', 'packed', 'shipped']))
                        <div @class([
                            'cycle',
                            'is-done' => $shipment->status === 'delivered',
                            'is-live' => $live,
                            'is-cancelled' => $shipment->status === 'cancelled',
                        ])>
                            <h3>Box bulan ke-{{ $shipment->cycle_number }}</h3>
                            <small>Jadwal {{ $shipment->scheduled_for->translatedFormat('d F Y') }}</small>
                            <span @class(['tag', 'tag--live' => $live, 'tag--ok' => $shipment->status === 'delivered', 'tag--muted' => in_array($shipment->status, ['scheduled', 'cancelled'])])>{{ $shipment->statusLabel() }}</span>
                            @if ($shipment->items->isNotEmpty())
                                <small>+ {{ $shipment->items->map(fn ($i) => "{$i->name} ({$i->quantity}×)")->join(', ') }}</small>
                            @endif
                            @if (! in_array($shipment->status, ['scheduled', 'cancelled']))
                                <a href="{{ route('tracking.show', $shipment) }}">Lacak paket →</a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @empty
            @if ($pendingOrders->isEmpty())
                <section class="card sub-card">
                    @include('partials.empty', [
                        'icon' => '📦',
                        'title' => 'Kamu belum punya langganan',
                        'text' => 'Pilih paket untuk hewanmu, lalu box akan dikirim otomatis setiap bulan.',
                        'action' => ['Pilih Paket Bulanan', route('packages.index')],
                    ])
                </section>
            @endif
        @endforelse
    </div>

    @if ($oneOffShipments->isNotEmpty())
        <h2 class="section-label">Pengiriman Produk Tambahan</h2>
        <div class="cycles">
            @foreach ($oneOffShipments as $shipment)
                <div class="cycle">
                    <h3>{{ $shipment->items->map(fn ($i) => $i->name)->join(', ') }}</h3>
                    <small>{{ $shipment->scheduled_for->translatedFormat('d F Y') }}</small>
                    <span class="tag tag--muted">{{ $shipment->statusLabel() }}</span>
                    <a href="{{ route('tracking.show', $shipment) }}">Lacak paket →</a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
