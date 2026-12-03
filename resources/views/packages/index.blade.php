@extends('layouts.app')
@section('title', 'Paket Bulanan')

@section('content')
<div class="container page">
    <div class="page-head reveal">
        <h1 class="page-title">Paket Bulanan <span class="paw">🐾</span></h1>
        <p class="page-sub">Pilih paket bulanan sesuai kebutuhan dan budget kamu.</p>
    </div>

    <nav class="filter-row" aria-label="Pilih hewan">
        @foreach (config('pawbox.pets') as $key => $pet)
            <a href="{{ route('packages.pet', $key) }}">{{ $pet['name'] }}</a>
        @endforeach
    </nav>

    <div class="pkg-grid" data-stagger>
        @foreach ($packages as $package)
            <article class="pkg-mini">
                <div class="card">
                    <div class="card-badges">
                        <span class="badge">{{ $package->tier === 'happy' ? 'Happy Box' : $package->badge() }}</span>
                        <span class="badge">{{ $package->petName() }}</span>
                    </div>
                    <h3>{{ $package->name }}</h3>
                    <div class="price">@rupiah($package->price)<small>/bulan</small></div>
                    <p class="pkg-mini__total num">3 bulan @rupiah($package->totalFor(3)['net']) <span>hemat {{ config('pawbox.durations.3') }}%</span></p>
                    <p class="desc">{{ $package->description }}</p>
                </div>
                <a class="btn btn--brown" href="{{ route('packages.show', [$package->pet_type, $package->tier]) }}">Lihat Detail <x-icon name="arrow-right" class="arrow" width="16" height="16" /></a>
            </article>
        @endforeach
    </div>
</div>
@endsection
