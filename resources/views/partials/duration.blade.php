{{-- Pilihan lama langganan. Mengisi input [data-months], total harga [data-total], dan link [data-months-link]. $months --}}
<div class="duration-wrap">
    <div class="duration" role="radiogroup" aria-label="Lama langganan" data-rates='@json(config('pawbox.durations'))'>
        @foreach (config('pawbox.durations') as $m => $rate)
            <label>
                <input type="radio" name="duration_picker" value="{{ $m }}" @checked($m === $months)>
                <span>{{ $m }} Bulan @if ($rate)<em>hemat {{ $rate }}%</em>@endif</span>
            </label>
        @endforeach
    </div>
    <p class="duration-note">Harga per bulan × lama langganan, dipotong diskon durasi. Box dikirim otomatis setiap bulan ke alamatmu.</p>
</div>

@push('scripts')
<script>
    (function () {
        var group = document.querySelector('.duration[data-rates]');
        if (!group) return;
        var rates = JSON.parse(group.dataset.rates);
        var rupiah = function (n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); };

        function apply(months) {
            var rate = rates[months] || 0;
            document.querySelectorAll('[data-months]').forEach(function (input) { input.value = months; });
            document.querySelectorAll('[data-months-link]').forEach(function (a) {
                var url = new URL(a.href); url.searchParams.set('bulan', months); a.href = url.toString();
            });
            document.querySelectorAll('[data-total]').forEach(function (box) {
                var gross = Number(box.dataset.price) * months;
                var discount = Math.round(gross * rate / 100);
                box.querySelector('[data-total-months]').textContent = months;
                box.querySelector('[data-total-gross]').textContent = rupiah(gross);
                box.querySelector('[data-total-gross]').hidden = !discount;
                box.querySelector('[data-total-net]').textContent = rupiah(gross - discount);
                box.querySelector('[data-total-save]').hidden = !discount;
                box.querySelector('[data-total-discount]').textContent = rupiah(discount);
                box.querySelector('[data-total-rate]').textContent = rate;
                box.classList.remove('is-bump'); void box.offsetWidth; box.classList.add('is-bump');
            });
        }

        group.querySelectorAll('input[name="duration_picker"]').forEach(function (radio) {
            radio.addEventListener('change', function () { apply(Number(radio.value)); });
        });
    })();
</script>
@endpush
