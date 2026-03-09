<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoodsController;

Route::get('/', function () {
    return view('welcome');
});
