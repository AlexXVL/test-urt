<?php

use App\Modules\Product\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

$namePrefix = 'products';

Route::prefix($namePrefix)->group(function () use ($namePrefix) {
    Route::get(null, [ProductController::class, 'index'])->name($namePrefix . '.index');
});
