@extends('layouts.app')
@section('title', 'Admin Pengiriman')

@php($filters = [
    'aktif' => 'Perlu diproses',
    'processing' => 'Dikurasi',
    'packed' => 'Dikemas',
    'shipped' => 'Dikirim',
    'scheduled' => 'Terjadwal',
    'delivered' => 'Diterima',
    'cancelled' => 'Dibatalkan',
    'semua' => 'Semua',
])
@php($toPackCount = ($counts['processing'] ?? 0) + ($counts['packed'] ?? 0))
@php($shippedCount = $counts['shipped'] ?? 0)
@php($deliveredCount = $counts['delivered'] ?? 0)

@section('content')
<div class="container container--wide page">
    <div class="admin-head reveal">
        <div class="page-head page-head--left">
            <h1 class="page-title page-title--display">Admin Pengiriman</h1>
            <p class="page-sub">Kelola antrean kurasi, pengemasan, input resi, dan status pengiriman box pelanggan.</p>
        </div>
        <form method="POST" action="{{ route('admin.shipments.process-due') }}">
            @csrf
            <button class="btn btn--brown" type="submit">
                <x-icon name="refresh" width="18" height="18" />
                Proses jadwal hari ini
                @if ($dueTodayCount > 0)<span class="admin-badge">{{ $dueTodayCount }}</span>@endif
            </button>
        </form>
    </div>

    <div class="admin-kpis reveal">
        <a class="card admin-kpi" href="{{ route('admin.shipments.index', ['status' => 'processing']) }}">
            <span>Perlu Dikemas / Kurasi</span>
            <strong class="num">{{ $toPackCount }}</strong>
        </a>
        <a class="card admin-kpi" href="{{ route('admin.shipments.index', ['status' => 'shipped']) }}">
            <span>Dalam Perjalanan</span>
            <strong class="num">{{ $shippedCount }}</strong>
        </a>
        <a class="card admin-kpi" href="{{ route('admin.shipments.index', ['status' => 'scheduled']) }}">
            <span>Jadwal Siap Diproses</span>
            <strong class="num">{{ $dueTodayCount }}</strong>
        </a>
        <a class="card admin-kpi" href="{{ route('admin.shipments.index', ['status' => 'delivered']) }}">
            <span>Selesai Diterima</span>
            <strong class="num">{{ $deliveredCount }}</strong>
        </a>
    </div>

    <div class="admin-toolbar">
        <nav class="stats" aria-label="Filter status">
            @foreach ($filters as $key => $label)
                @php($n = $key === 'aktif' ? ($counts['processing'] ?? 0) + ($counts['packed'] ?? 0) + ($counts['shipped'] ?? 0) : ($key === 'semua' ? $counts->sum() : ($counts[$key] ?? 0)))
                <a href="{{ route('admin.shipments.index', array_filter(['status' => $key, 'q' => $search !== '' ? $search : null])) }}" @class(['is-active' => $status === $key])>{{ $label }}<b>{{ $n }}</b></a>
            @endforeach
        </nav>

        <form class="admin-search" method="GET" action="{{ route('admin.shipments.index') }}" role="search">
            <input type="hidden" name="status" value="{{ $status }}">
            <input class="input input--soft" type="search" name="q" value="{{ $search }}" placeholder="Cari #ID, nama, HP, resi..." aria-label="Cari pengiriman">
            <button class="btn btn--sm" type="submit">Cari</button>
            @if ($search !== '')
                <a class="btn btn--ghost btn--sm" href="{{ route('admin.shipments.index', ['status' => $status]) }}">Reset</a>
            @endif
        </form>
    </div>

    <div class="card table-wrap">
        <table class="table">
            <thead>
                <tr><th>#</th><th>Pelanggan &amp; alamat</th><th>Box</th><th>Jadwal</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($shipments as $s)
                    <tr>
                        <td class="num">#{{ $s->id }}</td>
                        <td><strong>{{ $s->recipient_name }}</strong> · <span class="num">{{ $s->recipient_phone }}</span><br><span class="muted">{{ $s->shipping_address }}</span></td>
                        <td>
                            {{ $s->title() }}
                            @if ($s->items->isNotEmpty())<br><span class="muted">+ {{ $s->items->map(fn ($i) => "{$i->name} ({$i->quantity}×)")->join(', ') }}</span>@endif
                            @if ($s->subscription)<br><span class="muted">Isi: {{ $s->subscription->package->itemsText() }}</span>@endif
                        </td>
                        <td class="num">{{ $s->scheduled_for->translatedFormat('d M Y') }}</td>
                        <td>
                            <span @class(['tag', 'tag--live' => in_array($s->status, ['processing', 'packed', 'shipped']), 'tag--ok' => $s->status === 'delivered', 'tag--muted' => in_array($s->status, ['scheduled', 'cancelled'])])>{{ $s->statusLabel() }}</span>
                            @if ($s->tracking_number)<br><small class="num">{{ $s->courier ? "{$s->courier} · " : '' }}{{ $s->tracking_number }}</small>@endif
                        </td>
                        <td>
                            @if ($next = $s->nextStatus())
                                <form method="POST" action="{{ route('admin.shipments.advance', $s) }}">
                                    @csrf @method('PATCH')
                                    @if ($next === 'shipped')
                                        <input class="input input--soft" name="tracking_number" placeholder="No. resi (opsional)" aria-label="Nomor resi">
                                        <input class="input input--soft" name="courier" placeholder="Kurir" value="{{ config('pawbox.courier') }}" aria-label="Kurir">
                                    @endif
                                    <button class="btn btn--sm" type="submit">→ {{ \App\Models\Shipment::FLOW[$next]['label'] }}</button>
                                </form>
                            @endif
                            <a class="link" href="{{ route('tracking.show', $s) }}">Lihat tracking</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">@include('partials.empty', ['icon' => '✅', 'title' => $search !== '' ? 'Tidak ada pengiriman yang cocok dengan pencarian' : 'Tidak ada pengiriman di daftar ini'])</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $shipments->links() }}</div>
</div>
@endsection
