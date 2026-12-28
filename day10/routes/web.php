<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SimpleNoteController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('simple-notes', SimpleNoteController::class);