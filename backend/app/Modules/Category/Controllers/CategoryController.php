<?php

namespace App\Modules\Category\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Category\Resources\CategoryCollection;
use App\Modules\Category\Services\Interfaces\CategoryServiceInterface;

final class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryServiceInterface $categoryService
    ) {}

    public function index(): CategoryCollection
    {
        return new CategoryCollection($this->categoryService->index());
    }
}
