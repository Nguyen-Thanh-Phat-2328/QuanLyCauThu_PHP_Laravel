<?php

use App\Http\Controllers\PlayerController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/player/list', [PlayerController::class, 'index']);

Route::get('/player/add', [PlayerController::class, 'add']);
Route::post('/player/add', [PlayerController::class, 'insert']);

Route::get('/player/edit/{id}', [PlayerController::class, 'edit']);
Route::post('/player/edit/{id}', [PlayerController::class, 'update']);

Route::get('/player/delete/{id}', [PlayerController::class, 'delete']);


//sinh vien
Route::get('/student/list', [StudentController::class, 'index']);

Route::get('/student/add', [StudentController::class, 'add']);
Route::post('/student/add', [StudentController::class, 'insert']);

Route::get('/student/edit/{id}', [StudentController::class, 'edit']);
Route::post('/student/edit/{id}', [StudentController::class, 'update']);

Route::get('/student/delete/{id}', [StudentController::class, 'delete']);
