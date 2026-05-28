<?php

namespace App\Modules\Product\Resources;

use App\Modules\Product\Enums\ProductStockStateEnum;
use App\Modules\Product\Models\Product;
use Illuminate\Http\Resources\Json\JsonResource;

final class ProductResource extends JsonResource
{
    public function toArray($request): array
    {
        /**
         * @var Product $this
         */
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'category' => $this->category->name,
            'name' => $this->name,
            'price' => $this->price,
            'stock' => ProductStockStateEnum::title($this->stock),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
