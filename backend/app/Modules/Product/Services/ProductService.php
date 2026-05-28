<?php

namespace App\Modules\Product\Services;

use App\Modules\Product\Repositories\Interfaces\ProductRepositoryInterface;
use App\Modules\Product\Services\Interfaces\ProductServiceInterface;
use Illuminate\Pagination\LengthAwarePaginator;

final readonly class ProductService implements ProductServiceInterface
{
    public function __construct(
        private ProductRepositoryInterface $repository
    ) {}

    public function index(array $validated): LengthAwarePaginator
    {
        return $this->repository->search($validated);
    }
}
