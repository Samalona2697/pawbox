@extends('layouts.app')
@section('title', 'Notifikasi')

@section('content')
<div class="container container--narrow page">
    <div class="page-head page-head--left reveal">
        <h1 class="page-title page-title--display">Notifikasi</h1>
        <p class="page-sub">Kabar terbaru tentang pembayaran dan perjalanan box-mu.</p>
    </div>

    <div class="card list" data-stagger>
        @forelse ($notifications as $n)
            <a @class(['item', 'unread' => ! $n->read_at]) href="{{ route('notifications.open', $n->id) }}">
                <span class="ico" aria-hidden="true"><x-icon name="{{ str_contains($n->data['title'] ?? '', 'Pembayaran') ? 'check' : 'box' }}" width="20" height="20" /></span>
                <div>
                    <h3>{{ $n->data['title'] ?? 'PawBox' }}</h3>
                    <p>{{ $n->data['message'] ?? '' }}</p>
                </div>
                <time>{{ $n->created_at->diffForHumans() }}</time>
            </a>
        @empty
            @include('partials.empty', ['icon' => '🔔', 'title' => 'Belum ada notifikasi', 'text' => 'Kabar pembayaran dan pengiriman box akan muncul di sini.'])
        @endforelse
    </div>
</div>
@endsection
