<?php

use App\Http\Controllers\KatalogController;

Route::get('/', function () {
    return view('beranda');
});
Route::get('/katalog',[KatalogController::class,'index']);
Route::get('/tentang', function () {
    return view('tentang');
});