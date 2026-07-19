<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

// Route::resource('users', UserController::class);

Route::livewire('/users', 'pages::users.index')->name('users.index');
Route::livewire('/create', 'pages::users.create')->name('users.create');
