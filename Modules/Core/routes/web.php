<?php

use Illuminate\Support\Facades\Route;

// Web routes for Core module
Route::get('/core', function () {
    return response()->json(['message' => 'Welcome to Core Module']);
});
