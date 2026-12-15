<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isOwner() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $sku = Str::upper(trim((string) $this->input('sku')));
        $name = trim((string) $this->input('name'));

        $this->merge([
            'sku' => $sku,
            'name' => $name,
            'slug' => Str::slug($name.' '.$sku),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        $id = $this->route('product')?->id;
        $creating = $id === null;

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'sku' => ['required', 'string', 'max:30', 'regex:/^[A-Z0-9\-]+$/', Rule::unique('products', 'sku')->ignore($id)],
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:180', Rule::unique('products', 'slug')->ignore($id)],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'integer', 'min:0', 'max:1000000000'],
            // Stok awal hanya diisi saat tambah produk; perubahan berikutnya lewat menu Stok
            'stock' => [$creating ? 'required' : 'prohibited', 'integer', 'min:0', 'max:100000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'kategori',
            'sku' => 'kode produk',
            'name' => 'nama produk',
            'slug' => 'nama produk',
            'description' => 'deskripsi',
            'price' => 'harga',
            'stock' => 'stok awal',
            'image' => 'gambar',
        ];
    }

    public function messages(): array
    {
        return [
            'sku.regex' => 'Kode produk hanya boleh berisi huruf, angka, dan tanda hubung (-).',
            'slug.unique' => 'Kombinasi nama dan kode produk sudah dipakai.',
        ];
    }
}
