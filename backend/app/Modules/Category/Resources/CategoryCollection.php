<?php

namespace App\Modules\Category\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

final class CategoryCollection extends ResourceCollection
{
    public $collects = CategoryResource::class;
}
