<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Direccion;

class DireccionController extends Controller
{
    // 📌 Listar direcciones de un usuario
    public function index($id_usuario)
    {
        return response()->json(
            Direccion::where('id_usuario', $id_usuario)->get()
        );
    }

    // 📌 Guardar una nueva dirección
    public function store(Request $request, $id_usuario)
    {
        $request->validate([
            'direccion' => 'required|string|max:255',
            'ciudad'    => 'required|string|max:255',
            'distrito'  => 'required|string|max:255',
            'referencia'=> 'nullable|string|max:255',
            'principal' => 'boolean',
        ]);

        // Si se marca como principal, desactivar las otras
        if ($request->principal) {
            Direccion::where('id_usuario', $id_usuario)->update(['principal' => false]);
        }

        $direccion = Direccion::create([
            'id_usuario' => $id_usuario,
            'direccion'  => $request->direccion,
            'ciudad'     => $request->ciudad,
            'distrito'   => $request->distrito,
            'referencia' => $request->referencia,
            'principal'  => $request->principal ?? false,
        ]);

        return response()->json(['direccion' => $direccion], 201);
    }

    // 📌 Actualizar dirección existente
    public function update(Request $request, $id_direccion)
    {
        $direccion = Direccion::findOrFail($id_direccion);

        $request->validate([
            'direccion' => 'required|string|max:255',
            'ciudad'    => 'required|string|max:255',
            'distrito'  => 'required|string|max:255',
            'referencia'=> 'nullable|string|max:255',
            'principal' => 'boolean',
        ]);

        // Si se marca como principal, desactivar las otras
        if ($request->principal) {
            Direccion::where('id_usuario', $direccion->id_usuario)
                     ->update(['principal' => false]);
        }

        $direccion->update($request->all());

        return response()->json(['direccion' => $direccion]);
    }

    // 📌 Eliminar dirección
    public function destroy($id_direccion)
    {
        $direccion = Direccion::findOrFail($id_direccion);
        $direccion->delete();

        return response()->json(['message' => 'Dirección eliminada correctamente']);
    }
}
