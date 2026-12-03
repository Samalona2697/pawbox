{{-- Kotak "Voucher & Promo". $cart: CartSummary (bisa diubah) atau $order: Order (hanya tampil). --}}
<section class="card voucher" aria-label="Voucher dan promo">
    <h2 class="card-title">Voucher &amp; Promo</h2>
    <p class="card-lead">Gunakan voucher atau kode promo pelanggan tetap untuk diskon spesial.</p>

    @isset($order)
        @if ($order->voucher_code)
            <div class="voucher-applied">
                <span>Voucher diterapkan: {{ $order->voucher_code }}</span>
                <strong>-@rupiah($order->voucher_discount)</strong>
            </div>
        @else
            <p class="card-lead" style="margin-top:14px">Pesanan ini tidak memakai voucher.</p>
        @endif
    @else
        <form class="apply" method="POST" action="{{ route('cart.voucher') }}">
            @csrf
            <input class="input input--code" name="code" placeholder="Kode voucher"
                   value="{{ old('code', $code ?? $cart->voucherCode) }}" aria-label="Kode voucher"
                   @error('code') aria-invalid="true" @enderror>
            <button class="btn" type="submit">Gunakan</button>
        </form>
        @error('code')<p class="error">{{ $message }}</p>@enderror

        @if ($cart->hasVoucherApplied())
            <div class="voucher-applied">
                <span>Voucher diterapkan: {{ $cart->voucher->description }}</span>
                <strong>-@rupiah($cart->voucherDiscount)</strong>
                <form method="POST" action="{{ route('cart.voucher.remove') }}">
                    @csrf @method('DELETE')
                    <button type="submit" aria-label="Hapus voucher">✕</button>
                </form>
            </div>
        @elseif ($cart->voucherError)
            <p class="error">{{ $cart->voucherError }}</p>
        @else
            <a class="add-more" href="{{ route('promo') }}" style="margin-top:12px">Lihat voucher yang tersedia</a>
        @endif
    @endisset
</section>
