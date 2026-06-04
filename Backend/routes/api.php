<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DashboardController;
use App\Models\Colaborador;
use App\Http\Controllers\Api\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::get('/dashboard', [DashboardController::class, 'index']);

// Endpoint para traer a todos los colaboradores
Route::get('/colaboradores', function () {
    return response()->json(Colaborador::all());
});

// Ruta pública para iniciar sesión
Route::post('/login', [AuthController::class, 'login']);

// Ruta pública para registrarse
Route::post('/register', [AuthController::class, 'register']);


// 1. CREAR un nuevo colaborador (POST)
Route::post('/colaboradores', function (Request $request) {
    $colaborador = Colaborador::create([
        'nombre_completo' => $request->nombre,
        'email' => $request->correo,
        'password' => bcrypt('password123'), // Asignamos una temporal por seguridad
        'estado' => $request->estado,
        'especialidades' => [$request->oficio],
        'subcategoria' => $request->subcategoria,
        'tipoTarifa' => $request->tipoTarifa,
        'precioUnidad' => $request->precioUnidad,
        'experiencia' => $request->experiencia,
        'descripcion' => $request->descripcion,
        'herramientas' => $request->herramientas,
        'documentacion' => $request->documentacion,
        'quejas' => $request->quejas ?? 0,
        'nivel' => 'Bronce', // Valores por defecto para nuevos
        'calificacion' => 5.0
    ]);
    return response()->json($colaborador, 201);
});

// 2. ACTUALIZAR un colaborador existente (PUT)
Route::put('/colaboradores/{id}', function (Request $request, $id) {
    $colaborador = Colaborador::find($id);
    
    if (!$colaborador) {
        return response()->json(['message' => 'Colaborador no encontrado'], 404);
    }

    $colaborador->update([
        'nombre_completo' => $request->nombre,
        'email' => $request->correo,
        'estado' => $request->estado,
        'especialidades' => [$request->oficio],
        'subcategoria' => $request->subcategoria,
        'tipoTarifa' => $request->tipoTarifa,
        'precioUnidad' => $request->precioUnidad,
        'experiencia' => $request->experiencia,
        'descripcion' => $request->descripcion,
        'herramientas' => $request->herramientas,
        'documentacion' => $request->documentacion
    ]);
    
    return response()->json($colaborador);
});

// 3. ELIMINAR un colaborador (DELETE)
Route::delete('/colaboradores/{id}', function ($id) {
    $colaborador = Colaborador::find($id);
    
    if ($colaborador) {
        $colaborador->delete();
    }
    
    return response()->json(['message' => 'Colaborador eliminado correctamente']);
});