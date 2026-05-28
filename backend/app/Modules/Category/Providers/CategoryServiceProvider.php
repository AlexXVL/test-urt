<?php

namespace App\Modules\Category\Providers;

use App\Modules\Category\Services\CategoryService;
use App\Modules\Category\Services\Interfaces\CategoryServiceInterface;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

final class CategoryServiceProvider extends ServiceProvider
{
    public $bindings = [
        CategoryServiceInterface::class => CategoryService::class,
    ];

    public function register(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }

    public function boot(): void
    {
        $this->mapApiRoutes();
    }

    protected function mapApiRoutes(): void
    {
        Route::middleware('api')
            ->prefix('api')
            ->group(__DIR__ . '/../routes/api.php');
    }
}
