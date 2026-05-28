<?php

namespace App\Modules\Product\Repositories\Interfaces;

use Illuminate\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    public function search(array $filters): LengthAwarePaginator;
}
