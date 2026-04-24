<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EduHelperController;



Route::get('/', [EduHelperController::class , 'index'])->name('chat.index');
Route::post('/chat/message', [EduHelperController::class , 'send'])->name('chat.send');
