@extends('layouts.app')
@section('title', 'Tracking Paket')

@php
    $flow = \App\Models\Shipment::FLOW;
    $done = $shipment->events->keyBy('status');
    $keys = array_keys($flow);
    $reached = $done->keys()->map(fn ($s) => array_search($s, $keys))->filter(fn ($i) => $i !== false)->max();
    $progress = $reached === null ? 0 : min(100, round(($reached) / (count($keys) - 1) * 100));
@endphp

@section('content')
<div class="container page">
    <div class="title-row reveal">
        <a class="back-pill" href="{{ route('subscriptions.index') }}"><x-icon name="arrow-left" width="15" height="15" /> Status Langganan</a>
        <h1>Tracking Paket kamu!</h1>
    </div>
    <p class="title-sub reveal">Pantau perjalanan kurasi box anabul kesayangan Anda dari Studio Kurasi PawBox hingga tiba di depan pintu rumah.</p>

    <div class="sheet reveal" style="animation-delay:.1s">
        <div class="track-grid">
            <section class="timeline-card" aria-label="Riwayat perjalanan">
                <header>
                    <h2>Riwayat Perjalanan Kurasi</h2>
                    <small><x-icon name="clock" /> Diperbarui {{ $shipment->updated_at->diffForHumans() }}</small>
                </header>
                <p class="card-lead">{{ $shipment->title() }}</p>

                @if ($shipment->status === 'scheduled')
                    @include('partials.empty', ['icon' => '🗓️', 'title' => 'Box ini belum diproses', 'text' => 'Dijadwalkan mulai dikurasi pada '.$shipment->scheduled_for->translatedFormat('d F Y').'.'])
                @elseif ($shipment->status === 'cancelled')
                    @include('partials.empty', ['icon' => '✕', 'title' => 'Pengiriman ini dibatalkan'])
                @else
                    <ol class="timeline" style="--progress: {{ $progress }}%" data-stagger>
                        @foreach ($flow as $status => $step)
                            @php
                                $event = $done->get($status);
                                $isCurrent = $shipment->status === $status && $status !== 'delivered';
                            @endphp
                            <li @class(['current' => $isCurrent, 'pending' => ! $event])>
                                <span class="dot">
                                    @if ($isCurrent)
                                        <x-icon name="truck" />
                                    @elseif ($event)
                                        <x-icon name="check" stroke-width="3" />
                                    @else
                                        <x-icon name="home" />
                                    @endif
                                </span>
                                <div class="body">
                                    <div class="row">
                                        <h3>{{ $event->title ?? $step['title'] }}
                                            @if ($isCurrent)<span class="tag tag--live">Sedang Berlangsung</span>@endif
                                        </h3>
                                        <time class="num">{{ $event ? $event->occurred_at->translatedFormat('j M Y • H:i').' WIB' : 'Menunggu' }}</time>
                                    </div>
                                    <p>{{ $event->description ?? $step['description'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif

                @if ($shipment->items->isNotEmpty())
                    <p class="timeline-extra"><strong>Produk tambahan di box ini:</strong>
                        {{ $shipment->items->map(fn ($i) => "{$i->name} ({$i->quantity}×)")->join(', ') }}</p>
                @endif
            </section>

            <div class="stack">
                <section class="card resi-card" aria-label="Nomor resi">
                    <small class="k">NO. RESI PENGIRIMAN</small>
                    <div class="resi">
                        <span>#{{ $shipment->tracking_number ?? 'Belum tersedia' }}</span>
                        @if ($shipment->tracking_number)
                            <button class="copy-btn" type="button" aria-label="Salin nomor resi"
                                    onclick="navigator.clipboard.writeText('{{ $shipment->tracking_number }}'); this.innerHTML='✓'">
                                <x-icon name="copy" />
                            </button>
                        @endif
                    </div>
                    <span class="state"><x-icon name="truck" /> {{ match ($shipment->status) {
                        'shipped' => 'Dalam Perjalanan Menuju Alamat Tujuan',
                        'delivered' => 'Paket Sudah Diterima',
                        'scheduled' => 'Menunggu Jadwal Pengiriman',
                        'cancelled' => 'Dibatalkan',
                        default => 'Sedang Disiapkan di Studio PawBox',
                    } }}</span>

                    <div class="facts">
                        <div class="fact">
                            <small>Estimasi Tiba</small>
                            <b>
                                @if ($shipment->delivered_at)
                                    {{ $shipment->delivered_at->translatedFormat('d M Y') }}
                                @elseif ($shipment->shipped_at)
                                    {{ $shipment->shipped_at->copy()->addDay()->translatedFormat('d M Y') }}
                                @else
                                    {{ $shipment->scheduled_for->copy()->addDays(2)->translatedFormat('d M Y') }}
                                @endif
                            </b>
                            Sebelum 17:00 WIB
                        </div>
                        <div class="fact">
                            <small>Partner Ekspedisi</small>
                            <b class="sans">{{ $shipment->courier ?? config('pawbox.courier') }}</b>
                            <span>Dedicated Pet Transit</span>
                        </div>
                        <div class="fact">
                            <small>Penerima</small>
                            <b class="sans">{{ $shipment->recipient_name }}</b>
                            {{ \Illuminate\Support\Str::limit($shipment->shipping_address, 40) }}
                        </div>
                    </div>
                </section>

                <div class="card section-card">
                    @include('partials.address', ['name' => $shipment->recipient_name, 'phone' => $shipment->recipient_phone, 'address' => $shipment->shipping_address])
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
