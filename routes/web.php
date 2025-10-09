<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EditorController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::match(['get', 'post'], '/index.php', [EditorController::class, 'route'])->name('editor.route');
});
