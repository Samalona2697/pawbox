{{-- $line: object{product, quantity, total}, $variant: 'cart' | 'checkout' --}}
@php($isCart = ($variant ?? 'cart') === 'cart')
<div class="line-item">
    <img src="{{ $line->product->imageUrl() }}" alt="{{ $line->product->name }}">
    <div>
        <h3>{{ $line->product->name }}</h3>
        @if ($isCart)
            <p>{{ $line->product->description }}</p>
            <p class="price-sm num">@rupiah($line->product->price)</p>
        @else
            <p>Produk Tambahan</p>
        @endif
    </div>
    @if ($isCart)
        <span></span>
    @else
        <span class="amount">@rupiah($line->total)</span>
    @endif
    <div class="stepper" aria-label="Jumlah {{ $line->product->name }}">
        <form method="POST" action="{{ route('cart.product.update', $line->product) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="quantity" value="{{ $line->quantity - 1 }}">
            <button type="submit" aria-label="Kurangi">−</button>
        </form>
        <span>{{ $line->quantity }}</span>
        <form method="POST" action="{{ route('cart.product.update', $line->product) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="quantity" value="{{ $line->quantity + 1 }}">
            <button type="submit" aria-label="Tambah">+</button>
        </form>
    </div>
    <form method="POST" action="{{ route('cart.product.remove', $line->product) }}">
        @csrf @method('DELETE')
        <button class="remove" type="submit" aria-label="Hapus {{ $line->product->name }}"><x-icon name="x" stroke-width="2.2" /></button>
    </form>
</div>
