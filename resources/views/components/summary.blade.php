@props(['breakdown'])
{{-- $breakdown = ['lines' => [[label, amount]], 'rows' => [[label, amount|string]], 'total' => int] --}}
<section {{ $attributes->merge(['class' => 'card summary']) }} aria-label="Ringkasan pembayaran">
    <h2>Ringkasan Pembayaran</h2>
    <div class="rows">
        @foreach ($breakdown['lines'] as [$label, $amount])
            <div class="row"><span>{{ $label }}</span><span>@rupiah($amount)</span></div>
        @endforeach
        <hr>
        @foreach ($breakdown['rows'] as [$label, $amount])
            <div @class(['row', 'row--minus' => is_int($amount) && $amount < 0])>
                <span>{{ $label }}</span>
                <span>
                    @if (is_string($amount))
                        {{ $amount }}
                    @elseif ($amount < 0)
                        -@rupiah(abs($amount))
                    @else
                        @rupiah($amount)
                    @endif
                </span>
            </div>
        @endforeach
    </div>
    <div class="total"><span>Total</span><span>@rupiah($breakdown['total'])</span></div>
    {{ $slot }}
</section>
