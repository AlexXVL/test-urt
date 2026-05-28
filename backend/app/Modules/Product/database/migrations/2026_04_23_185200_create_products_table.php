<?php

use App\Modules\Category\Models\Category;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', static function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Category::class);
            $table->string('name')->nullable(false)->comment('название товара');
            $table->decimal('price')->nullable(false)->comment('цена товара');
            $table->unsignedBigInteger('stock')->nullable(false)->default(0)->comment('остаток товаров');
            $table->timestamps();

            $table->index(['category_id']);
            $table->fullText(['name'])->language('russian');
            $table->index(['price']);
            $table->index(['stock']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
