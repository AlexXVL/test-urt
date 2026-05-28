<?php

namespace App\Modules\Product\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

final class ProductCollection extends ResourceCollection
{
    public $collects = ProductResource::class;
}
