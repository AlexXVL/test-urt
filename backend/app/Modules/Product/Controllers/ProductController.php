<?php

namespace App\Modules\Product\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Product\Requests\ProductIndexFormRequest;
use App\Modules\Product\Resources\ProductCollection;
use App\Modules\Product\Services\Interfaces\ProductServiceInterface;

final class ProductController extends Controller
{
    public function __construct(
        private readonly ProductServiceInterface $productService
    ) {}

    public function index(ProductIndexFormRequest $request): ProductCollection
    {
        $validated = $request->validated();

        return new ProductCollection($this->productService->index($validated));
    }
}
