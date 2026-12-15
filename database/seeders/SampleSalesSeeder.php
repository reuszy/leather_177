<?php

namespace Database\Seeders;

use App\Enums\PaymentMethod;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Services\SaleService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Contoh transaksi 14 hari terakhir agar laporan penjualan berisi data saat UAT.
 * Transaksi dibuat lewat SaleService sehingga stok ikut berkurang dengan benar.
 */
class SampleSalesSeeder extends Seeder
{
    public function run(SaleService $sales): void
    {
        if (Sale::exists()) {
            return; // jangan menggandakan data contoh
        }

        $cashier = User::where('email', 'kasir@leather177.test')->firstOrFail();
        $owner = User::where('email', 'pemilik@leather177.test')->firstOrFail();

        mt_srand(177); // hasil acak selalu sama setiap seeding

        // Produk murah lebih sering terjual
        $pool = Product::where('price', '<', 1000000)->pluck('id')->all();

        for ($daysAgo = 13; $daysAgo >= 1; $daysAgo--) {
            $count = mt_rand(1, 3);

            for ($n = 0; $n < $count; $n++) {
                $items = [];
                foreach ((array) array_rand(array_flip($pool), mt_rand(1, 3)) as $productId) {
                    $items[] = ['product_id' => $productId, 'quantity' => mt_rand(1, 2)];
                }

                // Lewati bila stok tidak cukup
                $available = Product::whereIn('id', array_column($items, 'product_id'))->pluck('stock', 'id');
                $items = array_values(array_filter($items, fn ($i) => ($available[$i['product_id']] ?? 0) >= $i['quantity']));
                if (! $items) {
                    continue;
                }

                $method = [PaymentMethod::Cash, PaymentMethod::Cash, PaymentMethod::Transfer, PaymentMethod::Qris][mt_rand(0, 3)];
                $time = Carbon::today()->subDays($daysAgo)->setTime(mt_rand(9, 16), mt_rand(0, 59));

                // Nomor nota memakai tanggal transaksi
                Carbon::setTestNow($time);
                $total = Product::whereIn('id', array_column($items, 'product_id'))->get()
                    ->sum(fn ($p) => $p->price * collect($items)->firstWhere('product_id', $p->id)['quantity']);

                $sales->create(
                    cashier: mt_rand(0, 4) ? $cashier : $owner,
                    items: $items,
                    paymentMethod: $method,
                    paidAmount: $method === PaymentMethod::Cash ? (int) (ceil($total / 50000) * 50000) : null,
                );
                Carbon::setTestNow();
            }
        }
    }
}
