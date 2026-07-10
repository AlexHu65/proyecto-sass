<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json(['message' => 'API is working']);
});

Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});
