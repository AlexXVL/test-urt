<?php

use App\Modules\Category\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

$namePrefix = 'categories';

Route::prefix($namePrefix)->group(function () use ($namePrefix) {
    Route::get(null, [CategoryController::class, 'index'])->name($namePrefix . '.index');
});
