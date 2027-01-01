<?php

namespace App\Http\Requests;

use App\Models\ProductImage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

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
            'images' => ['nullable', 'array', 'list', 'max:'.ProductImage::MAX_PER_PRODUCT],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_images' => [$creating ? 'prohibited' : 'nullable', 'array'],
            'remove_images.*' => ['integer', 'distinct', Rule::exists('product_images', 'id')->where('product_id', $id)],
            // Foto utama: ID foto lama ("12") atau indeks foto baru ("new-0")
            'cover' => ['nullable', 'string', 'regex:/^(new-)?\d+$/'],
            'is_active' => ['boolean'],
        ];
    }

    /** Jumlah foto lama yang tersisa ditambah foto baru tidak boleh melebihi batas. */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $product = $this->route('product');

                if (! $product || ! $this->hasFile('images') || $validator->errors()->hasAny(['images', 'remove_images', 'remove_images.*'])) {
                    return;
                }

                $uploads = count($this->file('images'));
                $kept = $product->images()->whereKeyNot($this->input('remove_images', []))->count();

                if ($kept + $uploads > ProductImage::MAX_PER_PRODUCT) {
                    $validator->errors()->add('images', $this->messages()['images.max']);
                }
            },
        ];
    }

    /** Data untuk tabel products (tanpa stok dan foto yang dikelola terpisah). */
    public function productData(): array
    {
        return $this->safe()->except(['stock', 'images', 'remove_images', 'cover']);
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
            'images' => 'foto produk',
            'images.*' => 'foto produk',
            'remove_images.*' => 'foto yang dihapus',
            'cover' => 'foto utama',
        ];
    }

    public function messages(): array
    {
        return [
            'sku.regex' => 'Kode produk hanya boleh berisi huruf, angka, dan tanda hubung (-).',
            'images.max' => 'Foto produk maksimal '.ProductImage::MAX_PER_PRODUCT.' per produk.',
            'images.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
            'slug.unique' => 'Kombinasi nama dan kode produk sudah dipakai.',
        ];
    }
}
