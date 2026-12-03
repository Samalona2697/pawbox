@extends('layouts.base')

@section('body')
@php($isAdmin = auth()->user()->is_admin)
<header class="site-header">
    <div class="container container--wide">
        <a class="brand" href="{{ $isAdmin ? route('admin.shipments.index') : route('home') }}">
            <img src="{{ asset('images/logo.png') }}" alt="">
            <span>PawBox</span>
        </a>

        <button class="icon-btn nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false"
                onclick="var n=document.querySelector('.nav');n.classList.toggle('is-open');this.setAttribute('aria-expanded',n.classList.contains('is-open'))">
            <x-icon name="menu" />
        </button>

        <nav class="nav" aria-label="Navigasi utama">
            @if ($isAdmin)
                <a class="nav-link {{ request()->routeIs('admin.shipments.*', 'tracking.*') ? 'is-active' : '' }}" href="{{ route('admin.shipments.index') }}" @if (request()->routeIs('admin.shipments.*')) aria-current="page" @endif>Admin Pengiriman</a>
            @else
                <a class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Home</a>
                <a class="nav-link {{ request()->routeIs('packages.*', 'onboarding') ? 'is-active' : '' }}" href="{{ route('packages.index') }}">Paket Bulanan</a>
                <a class="nav-link {{ request()->routeIs('products.*') ? 'is-active' : '' }}" href="{{ route('products.index') }}">Produk Tambahan</a>
                <a class="nav-link {{ request()->routeIs('promo') ? 'is-active' : '' }}" href="{{ route('promo') }}">Promo</a>
                <a class="nav-link {{ request()->routeIs('subscriptions.*', 'tracking.*') ? 'is-active' : '' }}" href="{{ route('subscriptions.index') }}">Status Langganan</a>
            @endif

            <div class="nav-icons">
                <a class="icon-btn {{ request()->routeIs('notifications.*') ? 'is-active' : '' }}" href="{{ route('notifications.index') }}" aria-label="Notifikasi{{ $unreadCount ? " ($unreadCount belum dibaca)" : '' }}">
                    <x-icon name="bell" style="color:#b05a00" />
                    @if ($unreadCount > 0)<span class="icon-count">{{ $unreadCount }}</span>@endif
                </a>
                @unless ($isAdmin)
                    <a class="icon-btn {{ request()->routeIs('cart.*', 'checkout.*', 'payment.*') ? 'is-active' : '' }}" href="{{ route('cart.show') }}" aria-label="Keranjang{{ $cartCount ? " ($cartCount item)" : '' }}">
                        <x-icon name="bag" style="color:var(--maroon)" />
                        @if ($cartCount > 0)<span class="icon-count">{{ $cartCount }}</span>@endif
                    </a>
                @endunless
                <details class="menu">
                    <summary class="icon-btn {{ request()->routeIs('profile.*') ? 'is-active' : '' }}" aria-label="Menu akun">
                        <x-icon name="user" />
                    </summary>
                    <div class="menu-panel">
                        <div class="who">
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ auth()->user()->email }}</span>
                        </div>
                        <a href="{{ route('profile.show') }}"><x-icon name="user" width="18" height="18" /> Profil saya</a>
                        @if ($isAdmin)
                            <a href="{{ route('admin.shipments.index') }}"><x-icon name="settings" width="18" height="18" /> Admin pengiriman</a>
                        @else
                            <a href="{{ route('subscriptions.index') }}"><x-icon name="box" width="18" height="18" /> Langganan &amp; pesanan</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="danger" type="submit"><x-icon name="logout" width="18" height="18" /> Keluar</button>
                        </form>
                    </div>
                </details>
            </div>
        </nav>
    </div>
</header>

<main id="konten">
    @yield('content')
</main>

@include('partials.footer')
@endsection
