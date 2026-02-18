<?php
namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    // 📌 Listar productos
   public function index()
{
    $productos = Producto::all()->map(function ($producto) {
        $producto->precio_final = $producto->descuento > 0
            ? $producto->precio - ($producto->precio * $producto->descuento / 100)
            : $producto->precio;
        return $producto;
    });

    return response()->json($productos);
}


    // 📌 Mostrar detalle de producto
    public function show($id)
    {
        return Producto::findOrFail($id);
    }

    // 📌 Crear producto (admin)
    public function store(Request $request)
    {
        $request->validate([
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio'      => 'required|numeric',
            'stock'       => 'required|integer',
            'categoria'   => 'nullable|string|max:255',
            'descuento'   => 'nullable|numeric|min:0|max:100',
            'imagen'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['nombre', 'descripcion', 'precio', 'stock', 'categoria', 'descuento']);

if ($request->hasFile('imagen')) {
    $path = $request->file('imagen')->store('productos', 'public');
    $data['imagen_url'] = '/storage/' . $path; // 👈 corregido
}


$producto = Producto::create($data);

return response()->json($producto, 201);

    }

    // 📌 Editar producto
    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $request->validate([
            'nombre'      => 'sometimes|string|max:255',
            'descripcion' => 'sometimes|nullable|string',
            'precio'      => 'sometimes|numeric',
            'stock'       => 'sometimes|integer',
            'categoria'   => 'sometimes|nullable|string|max:255',
            'descuento'   => 'sometimes|nullable|numeric|min:0|max:100',
            'imagen'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->all();

        // 📌 Si hay nueva imagen, borrar la anterior y guardar la nueva
       if ($request->hasFile('imagen')) {
    $path = $request->file('imagen')->store('productos', 'public');
    $data['imagen_url'] = '/storage/' . $path; // 👈 corregido
}
        if ($producto->imagen) {
            $oldPath = str_replace('/storage/', '', $producto->imagen);
            Storage::disk('public')->delete($oldPath);
        }
        $producto->update($data);

        return response()->json([
            'mensaje'  => 'Producto actualizado correctamente',
            'producto' => $producto
        ]);
    }

    // 📌 Eliminar producto
    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);

        // 📌 Borrar imagen asociada si existe
        if ($producto->imagen) {
            $oldPath = str_replace('/storage/', '', $producto->imagen);
            Storage::disk('public')->delete($oldPath);
        }

        $producto->delete();

        return response()->json(['mensaje' => 'Producto eliminado correctamente']);
    }
}
