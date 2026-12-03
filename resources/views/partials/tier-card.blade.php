{{-- $package, $months, $redirect (opsional) --}}
<article @class(['tier', 'tier--featured' => $package->is_featured]) id="{{ $package->tier }}">
    @if ($package->is_featured)
        <span class="tier-ribbon"><x-icon name="star" /> Paling Favorite</span>
    @endif
    <div><span class="badge">{{ $package->badge() }}</span></div>
    <h3>{{ $package->name }}</h3>
    <div class="price">@rupiah($package->price)<small>/bulan</small></div>
    @include('partials.price-total', ['package' => $package, 'months' => $months])
    <p class="desc">{{ $package->description }}</p>
    <p class="list-title">DAFTAR ISI PAKET</p>
    <ul class="tier-list">
        @foreach ($package->items as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>
    <a class="tier-detail" data-months-link href="{{ route('packages.show', [$package->pet_type, $package->tier, 'bulan' => $months]) }}">
        Lihat detail isi &amp; gramasi <x-icon name="arrow-right" width="16" height="16" />
    </a>
    <form method="POST" action="{{ route('cart.package', $package) }}">
        @csrf
        <input type="hidden" name="months" value="{{ $months }}" data-months>
        @isset($redirect)<input type="hidden" name="redirect" value="{{ $redirect }}">@endisset
        <button @class(['btn', 'btn--ghost' => ! $package->is_featured]) type="submit">
            Pilih {{ $package->name }} <x-icon name="arrow-right" class="arrow" width="18" height="18" />
        </button>
    </form>
</article>
