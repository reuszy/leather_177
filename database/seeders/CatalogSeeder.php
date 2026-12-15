<?php

namespace Database\Seeders;

use App\Enums\StockMovementType;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Data contoh produk Leather 177 (nama, harga, dan stok bersifat perkiraan).
 * Ganti dengan data asli dari pemilik setelah dokumentasi produk selesai.
 */
class CatalogSeeder extends Seeder
{
    public function run(StockService $stock): void
    {
        $owner = User::where('email', 'pemilik@leather177.test')->first();

        // Stok awal dicatat 14 hari lalu, sebelum contoh transaksi di SampleSalesSeeder
        Carbon::setTestNow(Carbon::today()->subDays(14)->setTime(8, 0));

        $catalog = [
            'Tas Kulit' => [
                'description' => 'Tas berbahan kulit sapi asli untuk pria dan wanita.',
                'products' => [
                    ['TAS-001', 'Tas Selempang Kulit Pria', 385000, 18, 'Tas selempang berbahan kulit sapi asli dengan finishing crazy horse. Muat tablet 10 inci, dompet, dan ponsel. Tali dapat diatur panjangnya. Ukuran 27 x 21 x 6 cm.'],
                    ['TAS-002', 'Tas Ransel Kulit Classic', 650000, 5, 'Ransel kulit sapi asli dengan kompartemen laptop 14 inci. Jahitan tangan, lapisan dalam kain kanvas. Warna cokelat tua. Ukuran 40 x 30 x 12 cm.'],
                    ['TAS-003', 'Tas Tote Kulit Wanita', 450000, 10, 'Tas tote kulit sapi asli dengan model sederhana dan elegan, cocok untuk kerja maupun santai. Dilengkapi kantong dalam beresleting. Ukuran 35 x 28 x 12 cm.'],
                    ['TAS-004', 'Tas Pinggang (Waist Bag) Kulit', 275000, 10, 'Waist bag kulit asli yang ringkas untuk bepergian. Dua ruang beresleting, tali dapat dipakai di pinggang atau diselempangkan. Ukuran 24 x 13 x 5 cm.'],
                    ['TAS-005', 'Tas Kerja (Briefcase) Kulit', 850000, 6, 'Briefcase kulit sapi pull-up untuk kebutuhan kantor. Muat laptop 14 inci dan dokumen ukuran A4. Disertai tali bahu yang dapat dilepas.'],
                    ['TAS-006', 'Clutch Kulit Wanita', 195000, 12, 'Clutch kulit domba dengan tali tangan, cocok untuk acara formal. Pilihan warna hitam dan maroon. Ukuran 25 x 14 cm.'],
                ],
            ],
            'Dompet Kulit' => [
                'description' => 'Dompet pria dan wanita dari kulit asli.',
                'products' => [
                    ['DMP-001', 'Dompet Lipat Pria Kulit Sapi', 145000, 20, 'Dompet lipat dua dengan 6 slot kartu, 2 ruang uang kertas, dan jendela KTP. Kulit sapi asli, warna cokelat.'],
                    ['DMP-002', 'Dompet Panjang Wanita', 225000, 9, 'Dompet panjang kulit asli dengan ruang koin beresleting dan 10 slot kartu. Tersedia warna cokelat muda dan hitam.'],
                    ['DMP-003', 'Card Holder Kulit Minimalis', 75000, 25, 'Tempat kartu ramping dengan 4 slot dan 1 ruang tengah. Cocok untuk kartu e-money dan kartu nama.'],
                    ['DMP-004', 'Dompet STNK Kulit', 65000, 2, 'Dompet khusus STNK dan SIM dari kulit asli, dengan grafir nama gratis.'],
                    ['DMP-005', 'Dompet Koin Kulit', 45000, 15, 'Dompet koin kecil dengan kancing tekan, kulit sapi asli.'],
                ],
            ],
            'Ikat Pinggang' => [
                'description' => 'Ikat pinggang kulit asli untuk acara formal dan kasual.',
                'products' => [
                    ['IKP-001', 'Ikat Pinggang Kulit Formal', 175000, 14, 'Ikat pinggang kulit sapi asli lebar 3,5 cm dengan gesper stainless. Panjang dapat disesuaikan.'],
                    ['IKP-002', 'Ikat Pinggang Kulit Kasual', 150000, 16, 'Ikat pinggang kulit kasual lebar 4 cm, gesper kuningan. Cocok untuk celana jeans.'],
                    ['IKP-003', 'Ikat Pinggang Kulit Wanita', 125000, 0, 'Ikat pinggang kulit wanita lebar 2,5 cm dengan gesper emas.'],
                ],
            ],
            'Aksesoris Kulit' => [
                'description' => 'Aksesoris kecil dari kulit, cocok untuk suvenir dan hadiah.',
                'products' => [
                    ['AKS-001', 'Gantungan Kunci Kulit', 25000, 40, 'Gantungan kunci kulit asli, dapat diberi grafir nama atau logo. Cocok untuk suvenir.'],
                    ['AKS-002', 'Tali Jam Tangan Kulit', 95000, 7, 'Tali jam kulit asli ukuran 20 mm dan 22 mm, jahitan tangan.'],
                    ['AKS-003', 'Sarung Paspor Kulit', 135000, 4, 'Sampul paspor kulit dengan slot kartu dan boarding pass.'],
                ],
            ],
            'Mebel Kulit' => [
                'description' => 'Mebel berlapis kulit asli. Dapat dipesan dengan ukuran khusus melalui WhatsApp.',
                'products' => [
                    ['MBL-001', 'Sofa Kulit 3 Dudukan', 8500000, 1, 'Sofa tiga dudukan berlapis kulit sapi asli dengan rangka kayu jati. Ukuran 210 x 90 x 85 cm. Warna dan ukuran dapat dipesan khusus.'],
                    ['MBL-002', 'Sofa Kulit Single', 3750000, 2, 'Sofa satu dudukan (armchair) berlapis kulit asli, rangka kayu jati. Ukuran 90 x 85 x 85 cm.'],
                    ['MBL-003', 'Kursi Kerja Kulit', 2250000, 3, 'Kursi kerja dengan sandaran tinggi berlapis kulit asli dan roda putar.'],
                    ['MBL-004', 'Puff / Ottoman Kulit', 1250000, 0, 'Puff bulat berlapis kulit asli, dapat dipakai sebagai tempat duduk atau sandaran kaki. Diameter 50 cm.'],
                ],
            ],
        ];

        foreach ($catalog as $categoryName => $data) {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'description' => $data['description']],
            );

            foreach ($data['products'] as [$sku, $name, $price, $initialStock, $description]) {
                $product = Product::updateOrCreate(
                    ['sku' => $sku],
                    [
                        'category_id' => $category->id,
                        'name' => $name,
                        'slug' => Str::slug($name.' '.$sku),
                        'description' => $description,
                        'price' => $price,
                        'is_active' => true,
                    ],
                );

                // Stok awal dicatat lewat StockService agar riwayat stok lengkap
                if ($product->wasRecentlyCreated && $initialStock > 0) {
                    $stock->change($product, $initialStock, StockMovementType::Initial, $owner, 'Stok awal');
                }
            }
        }

        Carbon::setTestNow();
    }
}
