{{-- Total harga sesuai lama langganan. $package, $months. Diperbarui live oleh partials.duration. --}}
@php($t = $package->totalFor($months))
<div class="price-total" data-total data-price="{{ $package->price }}">
    <span class="price-total__label">Total <b data-total-months>{{ $t['months'] }}</b> bulan</span>
    <span class="price-total__nums">
        <s data-total-gross @if (! $t['discount']) hidden @endif>@rupiah($t['gross'])</s>
        <strong data-total-net>@rupiah($t['net'])</strong>
    </span>
    <span class="price-total__save" data-total-save @if (! $t['discount']) hidden @endif>
        Hemat <span data-total-discount>@rupiah($t['discount'])</span> (<span data-total-rate>{{ $t['rate'] }}</span>%)
    </span>
</div>
