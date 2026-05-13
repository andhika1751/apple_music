<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MusicController;

Route::get('/',       [MusicController::class, 'home']  )->name('home');
Route::get('/radio',  [MusicController::class, 'radio'] )->name('radio');
Route::get('/songs',  [MusicController::class, 'songs'] )->name('songs');
Route::get('/albums', [MusicController::class, 'albums'])->name('albums');
