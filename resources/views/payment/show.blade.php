@extends('layouts.app')
@section('title', 'Pilih Metode Pembayaran')

@php($methods = config('pawbox.payment_methods'))

@section('content')
<div class="container page">
    <div class="pay-hero reveal">
        <div class="pay-steps" aria-label="Tahap transaksi">
            <span>1. Keranjang</span>
            <span aria-hidden="true">·</span>
            <span>2. Pengiriman</span>
            <span aria-hidden="true">·</span>
            <span class="is-current">3. Pembayaran</span>
            <span aria-hidden="true">·</span>
            <span>4. Selesai</span>
        </div>
        <h1 class="page-title page-title--display">Selesaikan Pembayaran</h1>
        <p class="page-sub">Pilih metode pembayaran favoritmu untuk mengaktifkan pesanan <strong>{{ $order->code }}</strong>.</p>
    </div>

    <div class="pay-layout" style="margin-top:26px">
        <form id="pay-form" method="POST" action="{{ route('payment.pay', $order) }}" data-stagger>
            @csrf

            <div class="pay-sim-banner" role="note">
                <span class="pay-sim-dot" aria-hidden="true"></span>
                <div>
                    <strong>Simulasi Pembayaran Aktif</strong>
                    <p>Pilih metode di bawah lalu tekan <em>Bayar Sekarang</em>. Sistem akan memproses verifikasi pembayaran sebelum masuk ke halaman transaksi berhasil.</p>
                </div>
            </div>

            {{-- Pilihan 1: QRIS --}}
            <section class="pay-section card card--paper">
                <div class="pay-section__head">
                    <div>
                        <span class="pay-tag">Paling Cepat</span>
                        <h2>QRIS Instan</h2>
                    </div>
                    <span class="muted">Bebas biaya admin</span>
                </div>

                <label class="pay-card pay-card--qris">
                    <input type="radio" name="method" value="qris" data-method-label="QRIS Instan" @checked(old('method', 'qris') === 'qris')>
                    <div class="pay-card__body">
                        <div class="pay-qris-box">
                            <img class="pay-qr-img" src="{{ asset($methods['qris']['logo']) }}" alt="Kode QR pembayaran (contoh)">
                            <div class="pay-qris-info">
                                <div class="pay-qris-title">
                                    <strong>Scan QRIS PawBox</strong>
                                    <span class="num">@rupiah($order->total)</span>
                                </div>
                                <ol class="pay-qris-steps">
                                    <li>Buka aplikasi m-banking (BCA, Livin', BRImo) atau e-wallet (GoPay, OVO, ShopeePay, DANA).</li>
                                    <li>Pindai kode QR di samping dan pastikan penerima tertulis <b>PawBox Artisanal Care</b>.</li>
                                    <li>Konfirmasi nominal &amp; masukkan PIN untuk menyelesaikan pembayaran.</li>
                                </ol>
                            </div>
                        </div>
                        <span class="pay-radio-mark" aria-hidden="true"></span>
                    </div>
                </label>
            </section>

            {{-- Pilihan 2: Virtual Account --}}
            <section class="pay-section card card--paper">
                <div class="pay-section__head">
                    <div>
                        <span class="pay-tag">Otomatis</span>
                        <h2>Virtual Account</h2>
                    </div>
                    <span class="muted">Terverifikasi otomatis</span>
                </div>

                <label class="pay-card">
                    <input type="radio" name="method" value="va" data-method-label="Virtual Account" @checked(old('method') === 'va')>
                    <div class="pay-card__body pay-card__row">
                        <div class="pay-logo-wrap">
                            <img src="{{ asset($methods['va']['logo']) }}" alt="Virtual Account">
                        </div>
                        <div class="pay-card__meta">
                            <strong>Virtual Account Multi-Bank</strong>
                            <span>Nomor VA unik dibuat otomatis untuk pesanan {{ $order->code }}</span>
                        </div>
                        <span class="pay-radio-mark" aria-hidden="true"></span>
                    </div>
                </label>
            </section>

            {{-- Pilihan 3: Transfer Bank --}}
            <section class="pay-section card card--paper">
                <div class="pay-section__head">
                    <div>
                        <span class="pay-tag">Transfer Bank</span>
                        <h2>Pilih Bank Tujuan</h2>
                    </div>
                    <span class="muted">BCA · Mandiri · BNI</span>
                </div>

                <div class="pay-bank-grid">
                    @foreach (['bca' => 'Transfer Bank BCA', 'mandiri' => 'Transfer Bank Mandiri', 'bni' => 'Transfer Bank BNI'] as $bank => $label)
                        <label class="pay-card pay-card--bank">
                            <input type="radio" name="method" value="{{ $bank }}" data-method-label="{{ $label }}" @checked(old('method') === $bank)>
                            <div class="pay-card__body pay-card__bank">
                                <div class="pay-logo-wrap">
                                    <img src="{{ asset($methods[$bank]['logo']) }}" alt="{{ $methods[$bank]['name'] }}">
                                </div>
                                <div class="pay-card__meta">
                                    <strong>{{ $methods[$bank]['name'] }}</strong>
                                    <span>Cek otomatis</span>
                                </div>
                                <span class="pay-radio-mark" aria-hidden="true"></span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </section>

            @error('method')<p class="error">{{ $message }}</p>@enderror
        </form>

        <div class="stack stack--sticky reveal" style="animation-delay:.18s">
            @include('partials.voucher', ['order' => $order])

            <x-summary :breakdown="$order->breakdown()">
                <div class="pay-selected-pill">
                    <span>Metode dipilih</span>
                    <strong id="selected-method-label">QRIS Instan</strong>
                </div>
                <button id="pay-submit-btn" class="btn btn--serif" type="submit" form="pay-form">
                    Bayar Sekarang <x-icon name="arrow-right" class="arrow" width="20" height="20" />
                </button>
                <p class="secure"><x-icon name="shield" /> Transaksi aman · Pesanan {{ $order->code }}</p>
            </x-summary>
        </div>
    </div>
</div>

{{-- Overlay Proses Pembayaran --}}
<div id="pay-processing" class="pay-overlay" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="pay-proc-title">
    <div class="pay-proc-card card">
        <div class="pay-spinner" aria-hidden="true">
            <span></span>
        </div>
        <p class="pay-proc-eyebrow">Pesanan {{ $order->code }}</p>
        <h2 id="pay-proc-title">Memproses Pembayaran</h2>
        <p class="pay-proc-sub">Menggunakan <strong id="proc-method-name">QRIS Instan</strong> sebesar <strong class="num">@rupiah($order->total)</strong></p>

        <ol class="pay-proc-steps" id="pay-proc-steps">
            <li class="is-active" data-step="0">
                <span class="dot"></span>
                <span>Memverifikasi metode pembayaran...</span>
            </li>
            <li data-step="1">
                <span class="dot"></span>
                <span>Mengonfirmasi pembayaran ke gateway...</span>
            </li>
            <li data-step="2">
                <span class="dot"></span>
                <span>Mengaktifkan langganan &amp; jadwal pengiriman...</span>
            </li>
        </ol>

        <p class="pay-proc-note">Mohon jangan menutup atau me-refresh halaman ini.</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('pay-form');
    var labelEl = document.getElementById('selected-method-label');
    var procMethodEl = document.getElementById('proc-method-name');
    var overlay = document.getElementById('pay-processing');
    var submitBtn = document.getElementById('pay-submit-btn');
    var steps = document.querySelectorAll('#pay-proc-steps li');
    var submitting = false;

    function syncLabel() {
        var checked = form.querySelector('input[name="method"]:checked');
        if (!checked) return;
        var text = checked.getAttribute('data-method-label') || checked.value.toUpperCase();
        if (labelEl) labelEl.textContent = text;
        if (procMethodEl) procMethodEl.textContent = text;
    }

    form.querySelectorAll('input[name="method"]').forEach(function (radio) {
        radio.addEventListener('change', syncLabel);
    });
    syncLabel();

    form.addEventListener('submit', function (e) {
        if (submitting) return;
        e.preventDefault();
        submitting = true;
        syncLabel();

        if (submitBtn) submitBtn.disabled = true;
        overlay.hidden = false;
        overlay.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        setTimeout(function () {
            steps[0].classList.remove('is-active');
            steps[0].classList.add('is-done');
            steps[1].classList.add('is-active');
        }, 850);

        setTimeout(function () {
            steps[1].classList.remove('is-active');
            steps[1].classList.add('is-done');
            steps[2].classList.add('is-active');
        }, 1750);

        setTimeout(function () {
            steps[2].classList.remove('is-active');
            steps[2].classList.add('is-done');
            form.submit();
        }, 2550);
    });
})();
</script>
@endpush
