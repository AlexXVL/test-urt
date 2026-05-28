<?php

namespace App\Modules\Product\database\seeders;

use App\Modules\Product\Models\Product;
use Illuminate\Database\Seeder;

final class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::factory(1000)->create();
    }
}
