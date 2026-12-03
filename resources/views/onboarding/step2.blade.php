@extends('layouts.onboarding')
@section('title', 'Tentukan Paket Terbaik')

@section('content')
<div class="page-head reveal">
    <span class="step-pill step-pill--serif"><span>• LANGKAH 2 DARI 3</span><span>• TENTUKAN PAKET TERBAIK</span></span>
    <h1 class="ob-title">Pilih Paket Sesuai Kebutuhan</h1>
    <p class="ob-copy" style="margin-inline:auto">Pilih box yang paling pas untuk menemani aktivitas harian anabulmu dengan racikan nutrisi dan hiburan terbaik.</p>
</div>

<nav class="pet-tabs" aria-label="Jenis hewan">
    @foreach (config('pawbox.pets') as $key => $info)
        <a href="{{ route('onboarding', ['step' => 2, 'pet' => $key]) }}" @class(['is-active' => $key === $pet]) @if ($key === $pet) aria-current="true" @endif>{{ $info['name'] }}</a>
    @endforeach
</nav>

@include('partials.duration', ['months' => $cart->months])

<div class="tiers" data-stagger>
    @foreach ($packages as $package)
        @include('partials.tier-card', ['package' => $package, 'months' => $cart->months, 'redirect' => 'onboarding'])
    @endforeach
</div>

<div class="ob-nav">
    <a class="btn btn--xl btn--taupe" href="{{ route('onboarding', 1) }}"><x-icon name="arrow-left" width="24" height="24" /> Sebelumnya</a>
    <p><x-icon name="refresh" /> Bisa upgrade atau ganti paket kapan saja tanpa penalti biaya</p>
    @if ($cart->package)
        <a class="btn btn--xl btn--dark" href="{{ route('onboarding', 3) }}">Selanjutnya <x-icon name="arrow-right" class="arrow" width="24" height="24" /></a>
    @else
        <span class="btn btn--xl btn--dark is-disabled" title="Pilih paket dulu">Selanjutnya <x-icon name="arrow-right" width="24" height="24" /></span>
    @endif
</div>
@endsection
