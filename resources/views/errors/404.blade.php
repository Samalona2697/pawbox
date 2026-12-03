@extends('layouts.base')
@section('title', 'Halaman tidak ditemukan')

@section('body')
<main id="konten" class="container notfound">
    <div data-stagger>
        <a class="brand" href="{{ url('/') }}" style="justify-content:center">
            <img src="{{ asset('images/logo.png') }}" alt="">
            <span>PawBox</span>
        </a>
        <p class="big">4<span>🐾</span>4</p>
        <h1 class="page-title" style="font-size:clamp(28px,3vw,40px)">Halaman ini tidak ditemukan</h1>
        <p class="page-sub">Sepertinya anabul membawa halaman ini kabur. Coba kembali ke beranda.</p>
        <div style="margin-top:26px">
            <a class="btn btn--lg" href="{{ auth()->check() ? route('home') : route('landing') }}"><x-icon name="arrow-left" width="20" height="20" /> Kembali ke beranda</a>
        </div>
    </div>
</main>
@endsection
