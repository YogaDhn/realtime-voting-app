<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoteController;

Route::get('/', [VoteController::class, 'index']);

Route::post('/vote/{id}', [VoteController::class, 'vote']);