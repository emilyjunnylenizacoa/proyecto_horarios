<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClassroomController;

Route::middleware('auth:sanctum')->group(function () {
    
    // Obtener información del usuario autenticado
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::apiResource('classrooms', ClassroomController::class)->only(['index', 'show']);
    

 
    // PERMISOS ESTRICTOS (Solo Administradores)
    Route::middleware('admin')->group(function () {
        // Permite crear, actualizar y eliminar aulas
        Route::apiResource('classrooms', ClassroomController::class)->except(['index', 'show']);
        
        // (Ejemplo: Lo mismo para tus especialidades)
        // Route::apiResource('specialties', SpecialtyController::class)->except(['index', 'show']);
        
        // El catálogo de usuarios completo es exclusivo del administrador
        Route::apiResource('users', UserController::class);
    });

});