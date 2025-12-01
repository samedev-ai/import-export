<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('users.index');
});

Route::resource('users',UserController::class);

Route::get('students',[UserController::class,'test'])->name('users.test');
Route::get('users-export',[UserController::class,'export'])->name('users.export');
Route::post('users-import',[UserController::class,'import'])->name('users.import');
