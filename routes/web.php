<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use Illuminate\Support\Facades\DB;

Route::get('/prueba-db', function () {
    try {
        $usuarios = DB::select("SELECT * FROM usuarios");
        return response()->json($usuarios);
    } catch (\Exception $e) {
        return "Error de conexión: " . $e->getMessage();
    }
});
use App\Models\Usuario;

Route::get('/usuarios', function () {
    return Usuario::with('direcciones')->get();
});


Route::get('/prueba', fn() => 'Hola desde web.php');
