<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('index');
});

Auth::routes();



Route::get('/index', [App\Http\Controllers\WebController::class, 'index'])->name('index');
Route::get('/desserts', [App\Http\Controllers\WebController::class, 'desserts'])->name('desserts');
Route::get('/cakes', [App\Http\Controllers\WebController::class, 'cakes'])->name('cakes');
Route::get('/pastries', [App\Http\Controllers\WebController::class, 'pastries'])->name('pastries');
Route::get('/contacts', [App\Http\Controllers\WebController::class, 'contacts'])->name('contacts');
Route::get('/cart', [App\Http\Controllers\WebController::class, 'cart'])->name('cart');
Route::post('/cart/add', [App\Http\Controllers\WebController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/remove', [App\Http\Controllers\WebController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/account', [App\Http\Controllers\WebController::class, 'account'])->name('account');
Route::get('/card/{id}', [App\Http\Controllers\WebController::class, 'card'])->name('card');


// Товары
Route::get('/admin/products', [App\Http\Controllers\WebController::class, 'adminProducts']);
Route::post('/admin/products/add', [App\Http\Controllers\WebController::class, 'addProduct']);
Route::post('/admin/products/update/{id}', [App\Http\Controllers\WebController::class, 'updateProduct']);
Route::get('/admin/products/delete/{id}', [App\Http\Controllers\WebController::class, 'deleteProduct']);

// Категории
Route::get('/admin/categories', [App\Http\Controllers\WebController::class, 'adminCategories']);
Route::post('/admin/categories/add', [App\Http\Controllers\WebController::class, 'addCategory']);
Route::post('/admin/categories/update/{id}', [App\Http\Controllers\WebController::class, 'updateCategory']);
Route::get('/admin/categories/delete/{id}', [App\Http\Controllers\WebController::class, 'deleteCategory']);

// Начинки
Route::get('/admin/tastes', [App\Http\Controllers\WebController::class, 'adminTastes']);
Route::post('/admin/tastes/add', [App\Http\Controllers\WebController::class, 'addTaste']);
Route::post('/admin/tastes/update/{id}', [App\Http\Controllers\WebController::class, 'updateTaste']);
Route::get('/admin/tastes/delete/{id}', [App\Http\Controllers\WebController::class, 'deleteTaste']);

// Заявки
Route::get('/admin/contacts', [App\Http\Controllers\WebController::class, 'adminContacts']);

Route::post('/admin/contacts/send', [App\Http\Controllers\WebController::class, 'sendContact']);









