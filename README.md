---
title: PawBox
emoji: 🐾
colorFrom: red
colorTo: yellow
sdk: docker
app_port: 7860
pinned: false
---

# PawBox: Pet Monthly Box (Laravel)

Website langganan box bulanan untuk hewan peliharaan. Satu box berisi makanan, snack, mainan, dan pet care. Kalau pelanggan berlangganan 3 bulan, sistem otomatis menjadwalkan 3 pengiriman (satu per bulan) ke alamat pelanggan.

## Menjalankan (Laragon / PHP 8.3+)

```powershell
cd pawbox
php artisan migrate:fresh --seed   # buat tabel + isi data paket, produk, voucher, akun demo
php artisan serve                  # buka http://localhost:8000
```

Akun demo (pelanggan dan admin) ada di `database/seeders/DatabaseSeeder.php`.

Untuk pakai MySQL Laragon, ubah di `.env`: `DB_CONNECTION=mysql`, `DB_DATABASE=pawbox`, `DB_USERNAME=root`, `DB_PASSWORD=`, buat database `pawbox`, lalu jalankan `migrate:fresh --seed`.

## Alur sistem

1. **Registrasi** → onboarding 3 langkah (kenalan → pilih hewan & paket → ringkasan).
2. **Paket**: 6 hewan × 3 tingkat (Basic / Happy / Premium). Pelanggan memilih lama langganan 1, 3, 6, atau 12 bulan (diskon 0/5/10/15%, atur di `config/pawbox.php`).
3. **Produk tambahan** ikut dikirim di box pertama. Kalau dibeli terpisah saat langganan aktif, produk diselipkan di box bulan berikutnya.
4. **Keranjang → Checkout → Pembayaran**: voucher, pajak 10%, ongkir (Regular gratis / Express).
5. **Setelah lunas**: dibuat 1 `Subscription` + N `Shipment` terjadwal (hari ini, +1 bulan, +2 bulan, dst).
6. **Pengiriman otomatis**: scheduler harian `pawbox:process-shipments` memindahkan box yang jadwalnya sudah tiba ke tahap *Dikurasi* dan mengirim notifikasi ke pelanggan.
7. **Admin** (`/admin`) meneruskan status: Dikemas → Dikirim (no. resi) → Diterima. Semua tahap tercatat di halaman *Tracking Paket*.
8. Pelanggan bisa **jeda**, **lanjutkan** (sisa box dijadwalkan ulang), atau **batalkan** langganan. Setelah semua box diterima, status langganan jadi *Selesai* dan pelanggan diingatkan untuk perpanjang.

### Menyalakan scheduler

- Development: `php artisan schedule:work`
- Server (cron): `* * * * * cd /path/pawbox && php artisan schedule:run`
- Manual: `php artisan pawbox:process-shipments`, atau tombol "Proses jadwal hari ini" di `/admin`.

## Pembayaran (belum final)

Untuk sekarang dipakai `App\Services\Payment\SimulatorGateway`: tombol **Payment Now** langsung menandai order lunas. Untuk menyambungkan gateway sungguhan (Midtrans, Xendit, dll.):

1. Buat class baru yang mengimplementasikan `App\Services\Payment\PaymentGateway`.
2. Daftarkan di `App\Providers\AppServiceProvider` (ganti `SimulatorGateway`).
3. Di webhook/callback gateway, panggil `OrderService::markAsPaid($order, $method, $reference)`. Method ini aman dipanggil berulang kali, dan otomatis mengaktifkan langganan beserta jadwal pengirimannya.

Kalau nanti ingin tagihan dibayar per bulan (bukan dibayar di muka), logika jadwalnya tetap bisa dipakai; tinggal tambahkan penagihan berulang per `Shipment`.

## Struktur penting

| Bagian | Lokasi |
| --- | --- |
| Pengaturan (hewan, durasi, pajak, ongkir, metode bayar) | `config/pawbox.php` |
| Keranjang & hitung total | `app/Services/Cart.php`, `CartSummary.php` |
| Order & pelunasan | `app/Services/OrderService.php` |
| Langganan & pengiriman otomatis | `app/Services/SubscriptionService.php` |
| Scheduler | `routes/console.php` |
| Tampilan (Blade) | `resources/views` · CSS: `public/css/pawbox.css` |
| Gambar | `public/images` (dipotong dari prototype, silakan ganti dengan foto asli) |
| Tes | `tests/Feature/SubscriptionFlowTest.php` (`php artisan test`) |
