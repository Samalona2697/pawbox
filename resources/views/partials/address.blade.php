{{-- $name, $phone, $address --}}
<div class="addr-head">
    <svg viewBox="0 0 52 52" fill="none" stroke="#7b4a10" stroke-width="2.6" aria-hidden="true"><circle cx="26" cy="26" r="24"/><path d="M26 40s-9-9.2-9-16a9 9 0 0 1 18 0c0 6.8-9 16-9 16Z"/><circle cx="26" cy="24" r="3.5"/></svg>
    <div>
        <h2>Alamat Pengiriman</h2>
        <p>Lokasi pengantaran paket berkala bulanan</p>
    </div>
</div>
<div class="addr-box">
    <b>{{ $name }}</b> <span class="phone">{{ $phone }}</span>
    <p>{{ $address }}</p>
</div>
