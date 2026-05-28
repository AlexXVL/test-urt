<?php

namespace App\Modules\Product\database\factories;

use App\Modules\Category\Models\Category;
use App\Modules\Product\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Random\RandomException;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     * @throws RandomException
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::query()->pluck('id')->random(),
            'name' => 'product ' . random_int(1, 10000),
            'price' => random_int(0, 5000000) / 100,
            'stock' => random_int(0, 50),
        ];
    }
}
