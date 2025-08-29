<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;


Route::get('/', function () {
    return view('create');
});

Route::resource('/tasks', TaskController::class);
Route::view('task/database','index');