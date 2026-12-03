@extends('layouts.app')
@section('title', "Paket $petName")

@php($months = array_key_exists($months, config('pawbox.durations')) ? $months : 3)

@section('content')
<div class="container page">
    <div class="page-head reveal">
        <h1 class="page-title">Paket Favorit {{ $petName }} <span class="paw">🐾</span></h1>
        <p class="page-sub">Pilih paket bulanan sesuai<br>kebutuhan dan budget kamu.</p>
    </div>

    @include('partials.duration', ['months' => $months])

    <div class="tiers" data-stagger>
        @foreach ($packages as $package)
            @include('partials.tier-card', ['package' => $package, 'months' => $months])
        @endforeach
    </div>

    <a class="see-all" href="{{ route('packages.index') }}">Lihat Semua Paket <x-icon name="arrow-right" width="26" height="26" /></a>
</div>
@endsection
