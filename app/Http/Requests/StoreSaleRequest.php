<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // hak akses sudah dicek middleware role:owner,cashier
    }

    public function rules(): array
    {
        $cash = $this->input('payment_method') === PaymentMethod::Cash->value;

        return [
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'paid_amount' => [$cash ? 'required' : 'nullable', 'integer', 'min:0', 'max:2000000000'],
            'customer_name' => ['nullable', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'items' => 'daftar barang',
            'items.*.product_id' => 'produk',
            'items.*.quantity' => 'jumlah',
            'payment_method' => 'metode pembayaran',
            'paid_amount' => 'uang dibayar',
            'customer_name' => 'nama pelanggan',
            'note' => 'catatan',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Keranjang masih kosong. Pilih minimal satu produk.',
        ];
    }
}
