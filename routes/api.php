<?php

use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\VisitorController;
use Illuminate\Support\Facades\Route;

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');

Route::apiResource('departments', DepartmentController::class)
    ->only(['index', 'store', 'update', 'destroy']);

Route::apiResource('visitors', VisitorController::class)
    ->only(['index', 'store', 'show', 'update', 'destroy']);
