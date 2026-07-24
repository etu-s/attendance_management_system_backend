<?php

use Illuminate\Support\Facades\Route;

// Web routes for Personnel module
Route::get('/personnel', function () {
    return response()->json(['message' => 'Welcome to Personnel Module']);
});
