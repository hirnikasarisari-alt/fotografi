<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeralatanFotografiController;

Route::get('/', function () {
    return redirect()->route('peralatan.index');
});

Route::resource('peralatan', PeralatanFotografiController::class);