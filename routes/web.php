<?php

use App\Http\Controllers\UserController;
use Inertia\Inertia;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Inertia::render('Home');
});

Route::get('/user', [UserController::class, 'index'])->name('user');
Route::get('/user/add', [UserController::class, 'add']);
// Route::post('/user', [UserController::class, 'store']);
Route::post('/user', [UserController::class, 'store']);

// Route::get('/user', function () {
//     // return Inertia::render('User/All');
//     $user = [
//         'name' => 'Ben',
//         'age' => '29'
//     ];
//     return inertia('User/All', [
//         'user' => $user
//     ]);
// });
