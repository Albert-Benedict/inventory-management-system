<?php

use App\Http\Controllers\ItemsController;

use Illuminate\Support\Facades\Route;

Route::get('/', [ItemsController::class, 'index']);
Route::get('/create', [ItemsController::class, 'create']);
Route::post('/create', [ItemsController::class, 'createItemHandler']);
Route::get('/update/{id}', [ItemsController::class, 'update']);
Route::put('/update/{id}', [ItemsController::class, 'updateItemHandler']);
Route::delete('/delete/{id}', [ItemsController::class, 'deleteItemHandler']);
 
Route::get('/latihan', function () {
    return view('latihan');
});

Route::get('/bootstrap', function () {
    return view('bootstrap');
});
Route::get('/home', function () {
    return view('home');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/contact', function () {
    return view('contact');
});

Route::post('/contact', function () {
    return 'Form berhasil dikirim!';
});
Route::get('/bootstrap', function () {
    return view('bootstrap');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::post('/contact', function () {
    return 'Form berhasil dikirim!';
});

Route::get('/php-blade', function () {
    $nama = 'Budi';
    $umur = 18;
    $buah = ['jeruk', 'stroberi', 'nanas', 'apel'];

    return view('php-blade', [
        'nama' => $nama,
        'umur' => $umur,
        'buah' => $buah,
    ]);
});

use App\Models\ItemCategories;

Route::get('/relationship', function () {
    $categories = ItemCategories::with('items.detail')->get();
    return view('relationship', compact('categories'));
});

use App\Models\Warehouses;

Route::get('/warehouses', function () {
    $warehouses = Warehouses::with('items.item')->get();
    return view('warehouses', compact('warehouses'));
});