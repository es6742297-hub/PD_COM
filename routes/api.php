<?php

use App\Http\Controllers\Api\AtencionController;
use App\Http\Controllers\Api\AtencionServicioController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\NominaSemanalController;
use App\Http\Controllers\Api\PodologoController;
use App\Http\Controllers\Api\ServicioController;
use Illuminate\Support\Facades\Route;

Route::post('login', [LoginController::class, 'Store']);

Route::options('{all:.*}', function () {
    return response()->json([], 200);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('podologo', PodologoController::class);
    Route::apiResource('nominasemanal', NominaSemanalController::class);
    Route::apiResource('atencion', AtencionController::class);
    Route::apiResource('atencionservicio', AtencionServicioController::class);
    Route::apiResource('servicio', ServicioController::class);
});
