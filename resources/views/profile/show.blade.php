@extends('layouts.app')
@section('title', 'Profil')

@section('content')
<div class="container page" style="padding-top:12px">
    <div class="profile-grid" data-stagger>
        <section class="profile-card" aria-label="Kartu profil">
            <div class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
            <div class="name-plate">
                <h2>{{ $user->firstName() }}</h2>
                <p>{{ $user->phone }}</p>
            </div>
        </section>

        <section class="card info-card" aria-label="Data diri">
            <div class="info-row"><span>Nama:</span><span>{{ $user->name }}</span></div>
            <div class="info-row"><span>No.Hp:</span><span class="num">{{ $user->phone ?: '-' }}</span></div>
            <div class="info-row"><span>Email:</span><span>{{ $user->email }}</span></div>
            <div class="info-row multi"><span>Alamat:</span><span>{{ $user->address ?: '-' }}</span></div>
            <div class="info-row multi"><span>Status Langganan:</span>
                <span>{{ $subscription ? $subscription->label().($subscription->status === 'paused' ? ' (dijeda)' : '') : 'Belum berlangganan' }}</span>
            </div>

            <details class="disclose" style="margin-top:20px" @if ($errors->any()) open @endif>
                <summary>Ubah profil &amp; alamat</summary>
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf @method('PUT')
                    <div class="form-grid">
                        <label class="field"><span>Nama</span><input class="input" name="name" value="{{ old('name', $user->name) }}" required></label>
                        <label class="field"><span>Nomor Handphone</span><input class="input" name="phone" value="{{ old('phone', $user->phone) }}" required></label>
                        <label class="field full"><span>Email</span><input class="input" type="email" name="email" value="{{ old('email', $user->email) }}" required></label>
                        <label class="field full"><span>Alamat</span><textarea class="textarea" name="address" rows="2" required>{{ old('address', $user->address) }}</textarea></label>
                    </div>
                    @if ($subscription)
                        <label class="check">
                            <input type="hidden" name="update_active_subscription" value="0">
                            <input type="checkbox" name="update_active_subscription" value="1" checked>
                            Pakai alamat ini juga untuk box langganan berikutnya
                        </label>
                    @endif
                    <div style="margin-top:18px"><button class="btn" type="submit">Simpan perubahan</button></div>
                </form>
            </details>
        </section>
    </div>
</div>
@endsection
