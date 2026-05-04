<?php

use App\Http\Controllers\LibroController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/libros", [LibroController::class, "index"]);

// Crear libro

Route::get("/libros/crear", [LibroController::class, "create"]);

// Guardar libro

Route::post("/libros", [LibroController::class, "store"]);

// Editar libro

Route::get("/libros/{id}/editar", [LibroController::class, "edit"]);

// Modificar libro
Route::put("/libros/{id}", [LibroController::class, "update"]);

// Eliminar libro
Route::delete("/libros/{id}", [LibroController::class, "destroy"]);
