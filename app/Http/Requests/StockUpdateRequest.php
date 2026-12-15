<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isOwner() ?? false;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:in,adjustment'],
            // "in": jumlah barang masuk; "adjustment": jumlah stok fisik hasil hitung
            'quantity' => ['required', 'integer', $this->input('type') === 'in' ? 'min:1' : 'min:0', 'max:100000'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'type' => 'jenis perubahan',
            'quantity' => 'jumlah',
            'note' => 'keterangan',
        ];
    }
}
