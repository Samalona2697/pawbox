<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedPackages();
        $this->seedVouchers();

        // Produk tambahan + rincian isi tiap paket (aman dijalankan ulang).
        $this->call(CatalogSeeder::class);

        // Akun untuk development lokal. Ganti/hapus sebelum dipakai produksi.
        $admin = User::create([
            'name' => 'Admin PawBox',
            'email' => 'adminlona.pawbox@gmail.com',
            'phone' => '081200000000',
            'address' => 'Studio Kurasi PawBox, Medan',
            'password' => 'Lona1234',
            'onboarded_at' => now(),
        ]);
        $admin->forceFill(['is_admin' => true])->save();

        User::create([
            'name' => 'Althena',
            'email' => 'althena@pawbox.test',
            'phone' => '081333331111',
            'address' => 'Jl. Almamater No.1 Padang Bulan, Medan Selayang, Medan, Sumatera Utara',
            'password' => 'password',
            'onboarded_at' => now(),
        ]);
    }

    private function seedPackages(): void
    {
        // [basic, happy, premium] harga per bulan, sesuai prototype
        $prices = [
            'kucing' => [149000, 229000, 369000],
            'anjing' => [149000, 249000, 399000],
            'burung' => [99000, 169000, 275000],
            'ikan' => [89000, 149000, 249000],
            'kelinci' => [129000, 199000, 311000],
            'marmot' => [119000, 189000, 299000],
        ];

        $descriptions = [
            'basic' => 'Cocok untuk pelanggan yang baru mencoba subscription.',
            'happy' => 'Cocok untuk pelanggan yang ingin paket lebih lengkap.',
            'premium' => 'Cocok untuk pelanggan yang menginginkan paket paling lengkap.',
        ];

        foreach ($prices as $pet => [$basic, $happy, $premium]) {
            $isFish = $pet === 'ikan';
            $snack = $isFish ? 'Treat' : 'snack';

            $items = [
                'basic' => ['1 Makanan Utama', ($pet === 'kucing' ? '2 ' : '1 ').$snack, '1 Mainan', '1 Pet Care Item', '1 Surprise Item'],
                'happy' => $isFish
                    ? ['1 Makanan Utama', '2 Treat', '1 Dekorasi', '1 Aquarium Care', '1 Surprise Item']
                    : ['1 Makanan Utama', '2 snack Premium', ($pet === 'kucing' ? '2' : '1').' Mainan', '1 Grooming Item', '1 Surprise Item'],
                'premium' => $isFish
                    ? ['2 Makanan Utama', '2 Treat', '2 Dekorasi', '1 Pet Care Item', '2 Aquarium Care', '1 Surprise Item']
                    : ['2 Makanan Utama', '2 snack Premium', '2 Mainan', '1 Pet Care Item', '2 Pet Grooming Item', '1 Surprise Item'],
            ];

            foreach (['basic' => $basic, 'happy' => $happy, 'premium' => $premium] as $tier => $price) {
                Package::create([
                    'pet_type' => $pet,
                    'tier' => $tier,
                    'name' => config("pawbox.tiers.$tier.name"),
                    'price' => $price,
                    'description' => $descriptions[$tier],
                    'items' => $items[$tier],
                    'is_featured' => $tier === 'happy',
                ]);
            }
        }
    }

    private function seedVouchers(): void
    {
        $vouchers = [
            ['PELANGGANSETIA', 'Diskon Promo Pelanggan Setia', 30000],
            ['PELANGGANTETAP', 'Diskon Promo Pelanggan Tetap', 20000],
            ['SAYANGANABUL', 'Diskon Promo Sayang Anabul', 15000],
        ];

        foreach ($vouchers as [$code, $description, $amount]) {
            Voucher::create(['code' => $code, 'description' => $description, 'discount_amount' => $amount]);
        }
    }
}
