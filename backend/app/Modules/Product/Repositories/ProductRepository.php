<?php

namespace App\Modules\Product\Repositories;

use App\Modules\Product\Models\Product;
use App\Modules\Product\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

final class ProductRepository implements ProductRepositoryInterface
{
    public function search(array $filters): LengthAwarePaginator
    {
        $query = Product::query()->with('category');

        $this->applyFilters($query, $filters);
//        $query->dd();

        return $query->paginate($filters['per_page'] ?? 15);
    }

    protected function applyFilters(Builder $query, array $filters): void
    {
        foreach ($filters as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            switch ($key) {
                case 'q':
                    $query->whereFullText('name', $value);
                    break;
                case 'price_from':
                    $query->where('price', '>=', $value);
                    break;
                case 'price_to':
                    $query->where('price', '<=', $value);
                    break;
                case 'category_id':
                    $query->where('category_id', $value);
                    break;
                case 'category_ids':
                    $query->whereIn('category_id', $value);
                    break;
                case 'in_stock':
                    $query->where('stock', '>', 0);
                    break;
                case 'sort':
                    $this->applySorting($query, $value);
                    break;
            }
        }
    }

    protected function applySorting(Builder $query, string $sort): void
    {
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
        }
    }
}
