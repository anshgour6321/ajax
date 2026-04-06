<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/students-data', [StudentController::class, 'getData']);
Route::view('/students', 'students');

Route::get('/', function () {
    return view('welcome');
});


Route::view('form','form');
Route::view('crud','crud');
Route::post('/store', [StudentController::class, 'store']);
Route::post('/update', [StudentController::class, 'update']);
Route::post('/delete', [StudentController::class, 'delete']);

