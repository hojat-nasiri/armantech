<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ConsultationRequestController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', AboutController::class)->name('about');
Route::get('/customers', CustomersController::class)->name('customers');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('blog.show');
Route::get('/consultation', [ConsultationRequestController::class, 'create'])->name('consultation.create');
Route::post('/consultation', [ConsultationRequestController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('consultation.store');
Route::get('/products/{category}', ProductCategoryController::class)->name('products.category');
Route::get('/products/{category}/{product}', ProductController::class)->name('products.show');
