<?php

use Illuminate\Support\Facades\Route;

Route::get('/',\App\Livewire\HomePage::class)->middleware('auth:web')->name('home');
Route::get('/login',\App\Livewire\Login::class)->middleware('guest')->name('login');
