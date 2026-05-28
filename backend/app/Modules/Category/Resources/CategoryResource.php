<?php

namespace App\Modules\Category\Resources;

use App\Modules\Category\Models\Category;
use Illuminate\Http\Resources\Json\JsonResource;

final class CategoryResource extends JsonResource
{
    public function toArray($request): array
    {
        /**
         * @var Category $this
         */
        return [
            'id' => $this->id,
            'name' => $this->name,
        ];
    }
}
