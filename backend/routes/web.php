<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'I-Gym API',
        'version' => '1.0.0',
        'documentation' => '/api/docs',
    ]);
});

// Page de bienvenue web
Route::get('/welcome', function () {
    return view('welcome');
});
