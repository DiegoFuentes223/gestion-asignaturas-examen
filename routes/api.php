<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsignaturaController;

Route::get('asignaturas', [AsignaturaController::class, 'index']);
Route::match(['get','post'], 'asignaturas/{nombre}/{nivel}', [AsignaturaController::class, 'store']);
