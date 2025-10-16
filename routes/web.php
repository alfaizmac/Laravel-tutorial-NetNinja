<?php

// use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/product', function () {
//     $products = [
//         ["name" => "Milk", "price" => "13", "id" => "1"],
//         ["name" => "Choco", "price" => "8", "id" => "2"],
//     ];
    
//     return view('product.index', ["greeting" => "hello", "products" => $products]);
// });


// Route::get('/product/create', function () {
//     return view('product.create');
// });

// Route::get('/product/{id}', function ($id) {
    
//     return view('product.show', ["id" => $id]);
// });


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/product', [ProductController::class, 'index'])->name('product.index');
Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
// Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');
Route::post('/product', [ProductController::class, 'store'])->name('product.store');
// Route::delete('/product/{id}', [ProductController::class, 'delete'])->name('product.delete');
Route::delete('/product/{product}', [ProductController::class, 'delete'])->name('product.delete');