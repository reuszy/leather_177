<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Satu produk dapat memiliki banyak foto. Foto lama di products.image dipindahkan ke tabel ini. */
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->unsignedSmallInteger('sort_order')->default(0); // urutan terkecil = foto utama
            $table->timestamps();

            $table->index(['product_id', 'sort_order']);
        });

        DB::table('product_images')->insertUsing(
            ['product_id', 'path', 'sort_order', 'created_at', 'updated_at'],
            DB::table('products')
                ->whereNotNull('image')
                ->where('image', '!=', '')
                ->selectRaw('id, image, 0, created_at, updated_at'),
        );

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }

    /** Hanya foto utama yang dapat dikembalikan ke kolom products.image. */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('image')->nullable()->after('stock');
        });

        DB::table('product_images')->orderByDesc('sort_order')->orderByDesc('id')->get()
            ->each(fn ($image) => DB::table('products')->where('id', $image->product_id)->update(['image' => $image->path]));

        Schema::dropIfExists('product_images');
    }
};
