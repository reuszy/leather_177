<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Produk '.fake()->unique()->words(2, true);
        $sku = 'PRD-'.fake()->unique()->numerify('####');

        return [
            'category_id' => Category::factory(),
            'sku' => $sku,
            'name' => $name,
            'slug' => Str::slug($name.' '.$sku),
            'description' => fake()->paragraph(),
            'price' => fake()->numberBetween(5, 100) * 5000,
            'stock' => 10,
            'is_active' => true,
        ];
    }

    public function stock(int $stock): static
    {
        return $this->state(fn () => ['stock' => $stock]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
