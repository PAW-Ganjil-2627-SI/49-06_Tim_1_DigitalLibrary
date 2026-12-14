<?php

use Illuminate\Support\Facades\Route;

Route::get('/status', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API Digital Library berhasil diakses.',
        'authentication' => 'Tidak memerlukan login'
    ]);
});
