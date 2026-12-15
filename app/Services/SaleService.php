<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Enums\StockMovementType;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleService
{
    public function __construct(private StockService $stock) {}

    /**
     * Catat transaksi penjualan dan kurangi stok secara otomatis.
     * Harga selalu diambil dari database, bukan dari input browser.
     *
     * @param  array<int, array{product_id:int, quantity:int}>  $items
     *
     * @throws ValidationException bila stok tidak cukup atau pembayaran kurang
     */
    public function create(
        User $cashier,
        array $items,
        PaymentMethod $paymentMethod,
        ?int $paidAmount = null,
        ?string $customerName = null,
        ?string $note = null,
    ): Sale {
        // Gabungkan baris produk yang sama
        $quantities = [];
        foreach ($items as $item) {
            $id = (int) $item['product_id'];
            $quantities[$id] = ($quantities[$id] ?? 0) + (int) $item['quantity'];
        }
        ksort($quantities); // urutan kunci tetap untuk mencegah deadlock

        return DB::transaction(function () use ($cashier, $quantities, $paymentMethod, $paidAmount, $customerName, $note) {
            $products = Product::whereIn('id', array_keys($quantities))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0;
            $errors = [];
            foreach ($quantities as $id => $qty) {
                $product = $products->get($id);

                if (! $product || ! $product->is_active) {
                    $errors['items'][] = 'Produk tidak ditemukan atau tidak aktif.';

                    continue;
                }
                if ($product->stock < $qty) {
                    $errors['items'][] = "Stok {$product->name} tidak cukup (tersisa {$product->stock}).";

                    continue;
                }
                $total += $product->price * $qty;
            }

            if ($errors) {
                throw ValidationException::withMessages($errors);
            }

            // Non-tunai dianggap dibayar pas
            $paid = $paymentMethod === PaymentMethod::Cash ? (int) $paidAmount : $total;
            if ($paid < $total) {
                throw ValidationException::withMessages([
                    'paid_amount' => 'Uang yang dibayarkan kurang dari total belanja ('.rupiah($total).').',
                ]);
            }

            $sale = Sale::create([
                'invoice_number' => $this->nextInvoiceNumber(),
                'user_id' => $cashier->id,
                'customer_name' => $customerName,
                'payment_method' => $paymentMethod,
                'total' => $total,
                'paid_amount' => $paid,
                'change_amount' => $paid - $total,
                'note' => $note,
            ]);

            foreach ($quantities as $id => $qty) {
                $product = $products->get($id);

                $sale->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $qty,
                    'subtotal' => $product->price * $qty,
                ]);

                $this->stock->change(
                    $product,
                    -$qty,
                    StockMovementType::Sale,
                    $cashier,
                    "Penjualan {$sale->invoice_number}",
                    $sale->id,
                );
            }

            return $sale->load('items', 'user');
        });
    }

    /** Format: INV-20261104-0001 (nomor urut per hari). */
    private function nextInvoiceNumber(): string
    {
        $prefix = 'INV-'.now()->format('Ymd').'-';

        $last = Sale::where('invoice_number', 'like', $prefix.'%')
            ->lockForUpdate()
            ->orderByDesc('invoice_number')
            ->value('invoice_number');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
