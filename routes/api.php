
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('api')->group(function () {
    Route::get('/test', function () {
        return response()->json([
            'success' => true,
            'message' => 'REST API Perpustakaan berhasil dijalankan!'
        ]);
    });
});
