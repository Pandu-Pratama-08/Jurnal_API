<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\CatatanController;

Route::get('/students', [StudentController::class, 'index']);
Route::get('/students/catatan/{nis}', [StudentController::class, 'catatanByNis']);
Route::get('/students/setting/{nis}', [StudentController::class, 'setting']);
Route::get('/catatans', [CatatanController::class, 'index']);