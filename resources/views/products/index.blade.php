@extends('layouts.app')
@section('title', 'Produk Tambahan')

@section('content')
<div class="container page">
    <div class="page-head reveal" style="max-width:none">
        <h1 class="page-title">Tambah Sedikit Kebahagiaan <span class="paw">🐾</span></h1>
        <p class="page-sub">Tambahkan produk favorit ke dalam pengiriman box bulan ini.</p>
    </div>

    <nav class="filter-row" aria-label="Filter hewan">
        <a href="{{ route('products.index') }}" @class(['is-active' => ! $pet])>Semua</a>
        @foreach (config('pawbox.pets') as $key => $info)
            <a href="{{ route('products.index', ['hewan' => $key]) }}" @class(['is-active' => $pet === $key])>{{ $info['name'] }}</a>
        @endforeach
    </nav>

    @if ($products->isEmpty())
        @include('partials.empty', [
            'icon' => '🧺',
            'title' => 'Belum ada produk tambahan untuk hewan ini',
            'text' => 'Coba lihat produk untuk semua hewan.',
            'action' => ['Lihat semua produk', route('products.index')],
        ])
    @endif

    <div class="products" data-stagger>
        @foreach ($products as $product)
            <article class="product">
                <div class="pic">
                    @if ($product->imageUrl())
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy">
                    @endif
                </div>
                <div class="meta">
                    <span class="cat">{{ \App\Models\Product::CATEGORIES[$product->category] ?? $product->category }}</span>
                    <h3>{{ $product->name }}</h3>
                    <p>{{ $product->description }}</p>
                    <div class="row">
                        <strong class="num">@rupiah($product->price)</strong>
                        <form method="POST" action="{{ route('cart.product.add', $product) }}">
                            @csrf
                            <button class="btn" type="submit" aria-label="Tambah {{ $product->name }} ke keranjang">+ Tambah</button>
                        </form>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection
