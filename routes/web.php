<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotesController;
use Illuminate\Support\Facades\Route;

Route::resource('/notes', NotesController::class);

require __DIR__.'/auth.php';
