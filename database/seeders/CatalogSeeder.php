<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\PackageItem;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Katalog produk tambahan + rincian isi tiap paket.
 * Aman dijalankan berulang: produk di-update berdasarkan nama, rincian paket dibuat ulang.
 *
 *   php artisan db:seed --class=CatalogSeeder
 */
class CatalogSeeder extends Seeder
{
    /** Nilai isi box dibanding harga per bulan: makin tinggi paket, makin besar hematnya. */
    private const VALUE_FACTOR = ['basic' => 1.18, 'happy' => 1.25, 'premium' => 1.32];

    private const TIER_INDEX = ['basic' => 0, 'happy' => 1, 'premium' => 2];

    public function run(): void
    {
        $this->seedProducts();
        $this->seedPackageContents();
    }

    private function seedProducts(): void
    {
        // nama, deskripsi, hewan (null = semua), kategori, harga, gambar
        $products = [
            ['Cat Treat Salmon', 'Freeze-dried salmon untuk kucing · 60 g.', 'kucing', 'snack', 85000, 'cat-treat-salmon'],
            ['Cat Food Tuna', 'Makanan basah tuna untuk kucing · 6 × 85 g.', 'kucing', 'makanan', 75000, 'cat-food-tuna'],
            ['Dry Food Salmon & Tuna', 'Makanan kering grain-free untuk kucing · 1 kg.', 'kucing', 'makanan', 98000, 'cat-dry-food'],
            ['Lickable Treat Salmon', 'Camilan krim salmon yang bisa dijilat · 5 × 15 g.', 'kucing', 'snack', 28000, 'lickable-salmon'],
            ['Catnip Mouse Toy', 'Mainan interaktif berisi catnip organik.', 'kucing', 'mainan', 35000, 'catnip-mouse'],
            ['Feather Wand Teaser', 'Tongkat bulu untuk melatih insting berburu · 60 cm.', 'kucing', 'mainan', 32000, 'feather-wand'],
            ['Ball Toy', 'Mainan bola wool yarn untuk melatih ketangkasan kucing.', 'kucing', 'mainan', 20000, 'ball-toy'],
            ['Fur Care Spray', 'Perawatan untuk bulu kucing · 120 ml.', 'kucing', 'perawatan', 42000, 'fur-care-spray'],

            ['Food Chicken & Rice', 'Makanan kering ayam & beras untuk anjing · 1,5 kg.', 'anjing', 'makanan', 120000, 'dog-chicken-rice'],
            ['Puppy Kibble Lamb', 'Makanan anak anjing rasa domba · 1 kg.', 'anjing', 'makanan', 135000, 'puppy-kibble'],
            ['Wet Food Beef Stew', 'Sup daging sapi dengan sayuran · 6 × 100 g.', 'anjing', 'makanan', 69000, 'dog-wet-beef'],
            ['Beef Jerky Treat', 'Dendeng sapi panggang untuk anjing · 100 g.', 'anjing', 'snack', 65000, 'beef-jerky'],
            ['Dental Chew Stick', 'Stik kunyah pembersih gigi · 7 pcs.', 'anjing', 'snack', 49000, 'dental-chew'],
            ['Rubber Bone Toy', 'Tulang karet tahan gigit untuk anjing.', 'anjing', 'mainan', 48000, 'rubber-bone'],
            ['Rope Tug Toy', 'Tali katun untuk tarik-tarikan · 40 cm.', 'anjing', 'mainan', 38000, 'rope-tug'],
            ['Paw & Nose Balm', 'Balsam alami untuk telapak dan hidung anjing · 40 g.', 'anjing', 'perawatan', 55000, 'paw-balm'],
            ['Oatmeal Dog Shampoo', 'Shampo oatmeal untuk kulit sensitif · 250 ml.', 'anjing', 'perawatan', 59000, 'dog-shampoo'],

            ['Premium Seed Mix', 'Campuran biji milet, kenari, dan oat · 500 g.', 'burung', 'makanan', 42000, 'bird-seed-mix'],
            ['Egg Food Soft', 'Pakan telur lembut sumber protein · 150 g.', 'burung', 'makanan', 34000, 'bird-egg-food'],
            ['Millet Spray Treat', 'Malai milet alami · 100 g.', 'burung', 'snack', 25000, 'millet-spray'],
            ['Wooden Swing & Bell', 'Ayunan kayu dengan manik dan lonceng.', 'burung', 'mainan', 35000, 'bird-swing'],
            ['Bird Vitamin Drops', 'Multivitamin cair untuk air minum · 30 ml.', 'burung', 'perawatan', 39000, 'bird-vitamin'],

            ['Tropical Flakes', 'Pakan serpih untuk ikan hias tropis · 100 g.', 'ikan', 'makanan', 38000, 'fish-flakes'],
            ['Sinking Pellets', 'Pelet tenggelam untuk ikan dasar · 120 g.', 'ikan', 'makanan', 36000, 'fish-pellets'],
            ['Bloodworm Treat', 'Cacing darah kering tinggi protein · 50 g.', 'ikan', 'snack', 32000, 'bloodworm'],
            ['Aquarium Plant Decoration', 'Tanaman hias sutra untuk akuarium · 15 cm.', 'ikan', 'mainan', 45000, 'aqua-plant'],
            ['Water Conditioner', 'Penetral klorin agar air aman · 120 ml.', 'ikan', 'perawatan', 42000, 'water-conditioner'],

            ['Timothy Hay', 'Rumput timothy kering kaya serat · 500 g.', 'kelinci', 'makanan', 55000, 'timothy-hay'],
            ['Rabbit Pellet', 'Pelet lengkap dengan alfalfa · 1 kg.', 'kelinci', 'makanan', 68000, 'rabbit-pellet'],
            ['Carrot & Apple Crunch', 'Camilan wortel & apel kering · 80 g.', 'kelinci', 'snack', 29000, 'carrot-crunch'],
            ['Willow Chew Ball', 'Bola willow alami untuk mengasah gigi.', 'kelinci', 'mainan', 27000, 'willow-ball'],
            ['Soft Bristle Brush', 'Sikat bulu lembut untuk kulit sensitif.', 'kelinci', 'perawatan', 35000, 'soft-brush'],

            ['Guinea Pig Pellet Vit C', 'Pelet marmut dengan vitamin C stabil · 500 g.', 'marmot', 'makanan', 52000, 'guinea-pellet'],
            ['Veggie Crisps', 'Keripik sayur panggang · 60 g.', 'marmot', 'snack', 26000, 'veggie-crisps'],
            ['Hide & Chew Tunnel', 'Terowongan rumput anyam untuk bersembunyi.', 'marmot', 'mainan', 49000, 'hide-tunnel'],
            ['Paper Bedding', 'Alas kandang kertas daur ulang · 10 L.', 'marmot', 'perawatan', 39000, 'paper-bedding'],

            ['Pet Vitamin', 'Suplemen salmon oil untuk bulu sehat · 30 ml.', null, 'perawatan', 35000, 'pet-vitamin'],
            ['Pet Wet Wipes', 'Tisu basah tanpa alkohol · 80 lembar.', null, 'perawatan', 25000, 'pet-wipes'],
            ['Slicker Brush', 'Sisir kawat halus pengangkat bulu rontok.', null, 'perawatan', 55000, 'slicker-brush'],
            ['Fine Tooth Comb', 'Sisir gigi rapat untuk merapikan bulu.', null, 'perawatan', 22000, 'pet-comb'],
        ];

        foreach ($products as [$name, $description, $pet, $category, $price, $image]) {
            Product::updateOrCreate(['name' => $name], [
                'description' => $description,
                'pet_type' => $pet,
                'category' => $category,
                'price' => $price,
                'image' => "images/products/$image.svg",
                'is_active' => true,
            ]);
        }
    }

    private function seedPackageContents(): void
    {
        $catalog = $this->catalog();

        foreach (Package::all() as $package) {
            $vocab = $catalog[$package->pet_type] ?? null;
            if (! $vocab) {
                continue;
            }

            $tier = self::TIER_INDEX[$package->tier] ?? 0;
            $rows = [];

            foreach ($package->items as $line) {
                [$qty, $slot] = $this->parseLine($line);
                if (! $slot || ! isset($vocab[$slot])) {
                    continue;
                }

                $options = $vocab[$slot];
                $distinct = array_is_list($options) && is_array($options[0]);

                if ($distinct) {
                    // contoh "2 Mainan" -> dua mainan berbeda
                    for ($i = 0; $i < $qty; $i++) {
                        $rows[] = $this->row($slot, $options[$i % count($options)], 1, $tier);
                    }
                } else {
                    // contoh "2 snack" -> 2 bungkus snack yang sama
                    $rows[] = $this->row($slot, $options, $qty, $tier);
                }
            }

            $target = (int) (round($package->price * self::VALUE_FACTOR[$package->tier] / 500) * 500);
            $this->normalizeValues($rows, $target);

            $package->contents()->delete();
            foreach ($rows as $i => $row) {
                unset($row['weight']);
                $package->contents()->create($row + ['sort' => $i]);
            }
        }
    }

    /** "2 snack Premium" -> [2, 'snack_premium'] */
    private function parseLine(string $line): array
    {
        $qty = (int) $line ?: 1;
        $text = strtolower($line);

        $slot = match (true) {
            str_contains($text, 'makanan') => 'makanan',
            str_contains($text, 'snack') && str_contains($text, 'premium') => 'snack_premium',
            str_contains($text, 'snack') => 'snack',
            str_contains($text, 'treat') => 'treat',
            str_contains($text, 'mainan') => 'mainan',
            str_contains($text, 'dekorasi') => 'dekorasi',
            str_contains($text, 'grooming') => 'grooming',
            str_contains($text, 'aquarium') || str_contains($text, 'aqurium') => 'aquarium_care',
            str_contains($text, 'pet care') => 'pet_care',
            str_contains($text, 'surpri') => 'surprise',
            default => null,
        };

        return [$qty, $slot];
    }

    /** @param array{0:string,1:string,2:array,3:string} $def */
    private function row(string $slot, array $def, int $qty, int $tier): array
    {
        [$name, $image, $sizes, $description] = $def;

        // bobot dasar nilai produk (sebelum disesuaikan ke harga paket)
        $weight = match ($slot) {
            'makanan' => [60, 95, 130][$tier],
            'snack' => 18,
            'snack_premium' => 28,
            'treat' => 20,
            'mainan' => 30,
            'dekorasi' => 40,
            'pet_care' => 25,
            'grooming' => 40,
            'aquarium_care' => 35,
            'surprise' => [20, 30, 40][$tier],
            default => 25,
        } * $qty;

        return [
            'category' => $slot,
            'name' => $name,
            'quantity' => $qty,
            'size' => $sizes[$tier],
            'description' => $description,
            'image' => "images/products/$image.svg",
            'weight' => $weight,
            'value' => 0,
        ];
    }

    /** Bagi nilai total ke tiap item sesuai bobotnya, dibulatkan ke Rp500. */
    private function normalizeValues(array &$rows, int $target): void
    {
        $sum = array_sum(array_column($rows, 'weight')) ?: 1;
        $assigned = 0;

        foreach ($rows as $i => &$row) {
            if ($i === array_key_last($rows)) {
                $row['value'] = $target - $assigned;
            } else {
                $row['value'] = (int) (round($target * $row['weight'] / $sum / 500) * 500);
                $assigned += $row['value'];
            }
        }
    }

    /**
     * Isi box per hewan. Slot dengan beberapa pilihan (list of list) dipakai
     * untuk item berbeda; slot tunggal dipakai untuk item yang jumlahnya dikali.
     * Ukuran: [basic, happy, premium].
     */
    private function catalog(): array
    {
        $surprise = ['Surprise Item', 'surprise-box', ['Edisi bulan ini', 'Edisi bulan ini', 'Edisi spesial'], 'Kejutan yang berganti tiap bulan: bandana, kalung, atau mainan edisi terbatas.'];
        $wipes = ['Pet Wet Wipes', 'pet-wipes', ['30 lembar', '50 lembar', '80 lembar'], 'Tisu basah lembut tanpa alkohol untuk membersihkan bulu dan kaki.'];
        $comb = ['Fine Tooth Comb', 'pet-comb', ['1 pcs', '1 pcs', '1 pcs'], 'Sisir gigi rapat untuk merapikan bulu dan memeriksa kutu.'];
        $softBrush = ['Soft Bristle Brush', 'soft-brush', ['Ukuran S', 'Ukuran M', 'Ukuran M'], 'Sikat bulu lembut yang nyaman untuk kulit sensitif.'];
        $hay = ['Timothy Hay', 'timothy-hay', ['300 g', '500 g', '1 kg'], 'Rumput timothy kering kaya serat untuk pencernaan sehat.'];
        $willow = ['Willow Chew Ball', 'willow-ball', ['1 pcs', '1 pcs', '2 pcs'], 'Bola anyaman willow alami untuk mengasah gigi.'];
        $tunnel = ['Hide & Chew Tunnel', 'hide-tunnel', ['Ukuran S', 'Ukuran M', 'Ukuran M'], 'Terowongan rumput anyam untuk bersembunyi sekaligus dikunyah.'];
        $carrot = ['Carrot & Apple Crunch', 'carrot-crunch', ['40 g / bungkus', '60 g / bungkus', '80 g / bungkus'], 'Camilan wortel dan apel kering tanpa gula tambahan.'];

        return [
            'kucing' => [
                'makanan' => [
                    ['Dry Food Salmon & Tuna', 'cat-dry-food', ['400 g', '800 g', '1,2 kg'], 'Makanan kering grain-free dengan protein salmon dan tuna untuk bulu berkilau.'],
                    ['Wet Food Tuna Kitten', 'cat-wet-tuna', ['3 × 85 g', '4 × 85 g', '6 × 85 g'], 'Makanan basah tuna yang lembut, kaya air untuk hidrasi.'],
                ],
                'snack' => ['Chicken Bites Treat', 'cat-chicken-bites', ['40 g / bungkus', '50 g / bungkus', '50 g / bungkus'], 'Camilan ayam panggang renyah untuk reward harian.'],
                'snack_premium' => ['Freeze-dried Salmon Treat', 'cat-treat-salmon', ['30 g / bungkus', '40 g / bungkus', '60 g / bungkus'], '100% salmon freeze-dried tanpa pengawet, tinggi protein.'],
                'mainan' => [
                    ['Feather Wand Teaser', 'feather-wand', ['45 cm', '45 cm', '60 cm'], 'Tongkat bulu interaktif untuk melatih insting berburu.'],
                    ['Catnip Mouse Toy', 'catnip-mouse', ['1 pcs', '1 pcs', '2 pcs'], 'Tikus mainan berisi catnip organik.'],
                ],
                'pet_care' => $wipes,
                'grooming' => [
                    ['Slicker Brush', 'slicker-brush', ['Ukuran S', 'Ukuran M', 'Ukuran M'], 'Sisir kawat halus untuk mengangkat bulu rontok.'],
                    $comb,
                ],
                'surprise' => $surprise,
            ],
            'anjing' => [
                'makanan' => [
                    ['Kibble Chicken & Rice', 'dog-chicken-rice', ['500 g', '1 kg', '1,5 kg'], 'Makanan kering ayam dan beras merah yang mudah dicerna.'],
                    ['Wet Food Beef Stew', 'dog-wet-beef', ['2 × 100 g', '4 × 100 g', '6 × 100 g'], 'Sup daging sapi dengan sayuran sebagai topper makan.'],
                ],
                'snack' => ['Beef Jerky Treat', 'beef-jerky', ['50 g / bungkus', '70 g / bungkus', '100 g / bungkus'], 'Dendeng sapi panggang alami untuk reward latihan.'],
                'snack_premium' => ['Dental Chew Stick', 'dental-chew', ['3 pcs / bungkus', '5 pcs / bungkus', '7 pcs / bungkus'], 'Stik kunyah yang membantu membersihkan gigi dan menyegarkan napas.'],
                'mainan' => [
                    ['Rubber Bone Toy', 'rubber-bone', ['Ukuran S', 'Ukuran M', 'Ukuran L'], 'Tulang karet tahan gigit yang aman untuk gigi.'],
                    ['Rope Tug Toy', 'rope-tug', ['30 cm', '35 cm', '40 cm'], 'Tali katun untuk tarik-tarikan sekaligus membersihkan gigi.'],
                ],
                'pet_care' => ['Paw & Nose Balm', 'paw-balm', ['15 g', '25 g', '40 g'], 'Balsam alami untuk melembapkan telapak dan hidung yang kering.'],
                'grooming' => [
                    ['Oatmeal Dog Shampoo', 'dog-shampoo', ['100 ml', '250 ml', '250 ml'], 'Shampo oatmeal yang lembut untuk kulit sensitif.'],
                    ['Slicker Brush', 'slicker-brush', ['Ukuran M', 'Ukuran M', 'Ukuran L'], 'Sisir kawat untuk merapikan bulu yang kusut.'],
                ],
                'surprise' => $surprise,
            ],
            'burung' => [
                'makanan' => [
                    ['Premium Seed Mix', 'bird-seed-mix', ['250 g', '500 g', '1 kg'], 'Campuran biji milet, kenari, dan oat pilihan.'],
                    ['Egg Food Soft', 'bird-egg-food', ['75 g', '100 g', '150 g'], 'Pakan telur lembut sebagai sumber protein tambahan.'],
                ],
                'snack' => ['Millet Spray Treat', 'millet-spray', ['50 g / ikat', '80 g / ikat', '100 g / ikat'], 'Malai milet alami yang disukai burung kecil.'],
                'snack_premium' => ['Honey Seed Stick', 'honey-stick', ['1 stik / bungkus', '2 stik / bungkus', '2 stik / bungkus'], 'Stik biji berlapis madu untuk camilan bergantung.'],
                'mainan' => [
                    ['Wooden Swing & Bell', 'bird-swing', ['Ukuran S', 'Ukuran M', 'Ukuran M'], 'Ayunan kayu dengan manik warna-warni dan lonceng.'],
                    $willow,
                ],
                'pet_care' => ['Bird Vitamin Drops', 'bird-vitamin', ['15 ml', '30 ml', '30 ml'], 'Multivitamin cair, cukup diteteskan ke air minum.'],
                'grooming' => [
                    ['Bath Spray Mist', 'bird-bath-spray', ['100 ml', '150 ml', '150 ml'], 'Semprotan mandi untuk menjaga bulu tetap bersih dan halus.'],
                    ['Cuttlebone Mineral', 'cuttlebone', ['1 pcs', '1 pcs', '2 pcs'], 'Sumber kalsium alami sekaligus pengasah paruh.'],
                ],
                'surprise' => $surprise,
            ],
            'ikan' => [
                'makanan' => [
                    ['Tropical Flakes', 'fish-flakes', ['50 g', '100 g', '150 g'], 'Pakan serpih lengkap untuk ikan hias tropis.'],
                    ['Sinking Pellets', 'fish-pellets', ['60 g', '90 g', '120 g'], 'Pelet tenggelam untuk ikan yang makan di dasar.'],
                ],
                'treat' => ['Bloodworm Treat', 'bloodworm', ['20 g / jar', '35 g / jar', '50 g / jar'], 'Cacing darah kering, camilan tinggi protein.'],
                // "Mainan" untuk ikan = dekorasi akuarium
                'mainan' => [
                    ['Aquarium Plant Decoration', 'aqua-plant', ['10 cm', '15 cm', '15 cm'], 'Tanaman hias sutra yang aman untuk ikan dan tidak mudah kotor.'],
                ],
                'dekorasi' => [
                    ['Aquarium Plant Decoration', 'aqua-plant', ['10 cm', '15 cm', '15 cm'], 'Tanaman hias sutra yang aman untuk ikan dan tidak mudah kotor.'],
                    ['Red Leaf Plant Decoration', 'aqua-plant-red', ['10 cm', '12 cm', '15 cm'], 'Tanaman daun merah sebagai aksen warna akuarium.'],
                ],
                'pet_care' => ['Water Conditioner', 'water-conditioner', ['60 ml', '120 ml', '120 ml'], 'Menetralkan klorin agar air aman untuk ikan.'],
                'aquarium_care' => [
                    ['Filter Sponge', 'filter-sponge', ['1 pcs', '2 pcs', '2 pcs'], 'Spons filter pengganti agar air tetap jernih.'],
                    ['Algae Scraper', 'algae-scraper', ['1 pcs', '1 pcs', '1 pcs'], 'Pembersih lumut untuk kaca akuarium.'],
                ],
                'surprise' => $surprise,
            ],
            'kelinci' => [
                'makanan' => [
                    $hay,
                    ['Rabbit Pellet', 'rabbit-pellet', ['300 g', '500 g', '1 kg'], 'Pelet lengkap dengan alfalfa dan sayuran.'],
                ],
                'snack' => $carrot,
                'snack_premium' => ['Herbal Treat Mix', 'veggie-crisps', ['30 g / bungkus', '40 g / bungkus', '50 g / bungkus'], 'Campuran daun dandelion, chamomile, dan sayur kering.'],
                'mainan' => [$willow, $tunnel],
                'pet_care' => $wipes,
                'grooming' => [$softBrush, $comb],
                'surprise' => $surprise,
            ],
            'marmot' => [
                'makanan' => [
                    ['Guinea Pig Pellet Vit C', 'guinea-pellet', ['300 g', '500 g', '1 kg'], 'Pelet dengan vitamin C stabil, nutrisi wajib untuk marmut.'],
                    $hay,
                ],
                'snack' => ['Veggie Crisps', 'veggie-crisps', ['30 g / bungkus', '45 g / bungkus', '60 g / bungkus'], 'Keripik sayur panggang: wortel, bit, dan brokoli.'],
                'snack_premium' => $carrot,
                'mainan' => [$tunnel, $willow],
                'pet_care' => ['Paper Bedding', 'paper-bedding', ['2 L', '5 L', '10 L'], 'Alas kandang dari kertas daur ulang yang menyerap bau.'],
                'grooming' => [$softBrush, $comb],
                'surprise' => $surprise,
            ],
        ];
    }
}
