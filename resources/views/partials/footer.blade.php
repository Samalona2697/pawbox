<footer class="site-footer">
    <div class="container container--wide">
        <p>© {{ date('Y') }} PawBox Artisanal Care by Iona</p>
        <nav aria-label="Tautan footer">
            @auth
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.shipments.index') }}">Admin Pengiriman</a>
                @else
                    <a href="{{ route('packages.index') }}">Paket</a>
                    <a href="{{ route('subscriptions.index') }}">Langganan</a>
                @endif
            @endauth
            <a href="mailto:halo@pawbox.test">Bantuan</a>
        </nav>
    </div>
</footer>
