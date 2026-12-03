@extends('layouts.app')
@section('title', $package->fullName())

@php($pet = config("pawbox.pets.{$package->pet_type}"))

@section('content')
<div class="container page">
    <a class="back-pill reveal" href="{{ route('packages.pet', $package->pet_type) }}"><x-icon name="arrow-left" width="15" height="15" /> Paket {{ $package->petName() }}</a>

    <section class="pkg-hero">
        <div class="pkg-hero__media reveal" style="animation-delay:.08s">
            <img class="pkg-hero__photo" src="{{ asset('images/box-photo.png') }}" alt="Contoh isi {{ $package->fullName() }}">
            <img class="pkg-hero__pet" src="{{ asset($pet['image']) }}" alt="" width="120" height="120">
            <div class="pkg-hero__stamp">
                <small>Nilai isi box</small>
                <b class="num">± @rupiah($value)</b>
                <span>per bulan</span>
            </div>
        </div>

        <div class="pkg-hero__info" data-stagger>
            <div class="pkg-hero__badges">
                <span class="badge">{{ $package->badge() }}</span>
                <span class="badge badge--soft">{{ $package->petName() }}</span>
                @if ($package->is_featured)<span class="tag tag--soft">★ Paling Favorite</span>@endif
            </div>
            <h1 class="pkg-hero__title">{{ $package->fullName() }}</h1>
            <div class="price price--lg">@rupiah($package->price)<small>/bulan</small></div>
            <p class="pkg-hero__desc">{{ $package->description }} Isi box di bawah ini dikurasi ulang setiap bulan dengan nilai yang setara.</p>

            <div>
                @include('partials.duration', ['months' => $months])
            </div>

            @include('partials.price-total', ['package' => $package, 'months' => $months])

            <form method="POST" action="{{ route('cart.package', $package) }}" class="pkg-hero__cta">
                @csrf
                <input type="hidden" name="months" value="{{ $months }}" data-months>
                <button class="btn btn--xl" type="submit">Pilih {{ $package->name }} <x-icon name="arrow-right" class="arrow" width="22" height="22" /></button>
                <span class="muted">Gratis ongkir · bebas jeda atau batalkan kapan saja</span>
            </form>
        </div>
    </section>

    <section class="contents" aria-labelledby="isi-box">
        <div class="contents__head">
            <div>
                <p class="eyebrow"><i></i> Daftar isi paket</p>
                <h2 id="isi-box">Isi box setiap bulan</h2>
            </div>
            <p class="muted">{{ $package->itemsText() }}</p>
        </div>

        <div class="contents-grid" data-stagger>
            @foreach ($package->contents as $item)
                <article class="content-card">
                    <div class="content-card__pic">
                        <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}" loading="lazy" width="240" height="240">
                        @if ($item->quantity > 1)<span class="content-card__qty">{{ $item->quantity }}×</span>@endif
                    </div>
                    <div class="content-card__body">
                        <span class="content-card__cat">{{ $item->categoryLabel() }}</span>
                        <h3>{{ $item->name }}</h3>
                        <span class="size-chip">{{ $item->quantity > 1 ? $item->quantity.' × ' : '' }}{{ $item->size }}</span>
                        <p>{{ $item->description }}</p>
                        <span class="content-card__value num">± @rupiah($item->value)</span>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="value-strip">
            <div><small>Total nilai produk</small><b class="num">± @rupiah($value)</b></div>
            <span class="value-strip__op" aria-hidden="true">−</span>
            <div><small>Harga per bulan</small><b class="num">@rupiah($package->price)</b></div>
            <span class="value-strip__op" aria-hidden="true">=</span>
            <div class="value-strip__save"><small>Kamu hemat setiap bulan</small><b class="num">± @rupiah($saving)</b></div>
        </div>
        <p class="contents__note"><x-icon name="info" width="16" height="16" /> Merek, rasa, dan varian bisa berganti setiap bulan agar anabul tidak bosan, dengan ukuran dan nilai yang setara.</p>
    </section>

    <nav class="compare" aria-label="Paket lain">
        <p class="eyebrow"><i></i> Bandingkan paket {{ strtolower($package->petName()) }}</p>
        <div class="compare__list">
            @foreach ($siblings as $s)
                <a @class(['compare__item', 'is-current' => $s->is($package)]) data-months-link href="{{ route('packages.show', [$s->pet_type, $s->tier, 'bulan' => $months]) }}" @if ($s->is($package)) aria-current="page" @endif>
                    <span class="badge">{{ $s->badge() }}</span>
                    <b>{{ $s->name }}</b>
                    <span class="num">@rupiah($s->price)<small>/bulan</small></span>
                </a>
            @endforeach
        </div>
    </nav>
</div>
@endsection
