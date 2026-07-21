<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//CRUD API for User
Route::get('/users', [UserController::class, "funListar"]);
Route::post('/users', [UserController::class, "funGuardar"]);
Route::get('/users/{id}', [UserController::class, "funMostrar"]);
Route::put('/users/{id}', [UserController::class, "funModificar"]);
Route::delete('/users/{id}', [UserController::class, "funEliminar"]);