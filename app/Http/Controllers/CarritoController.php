<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\DetalleCarrito;
use Illuminate\Http\Request;

class CarritoController extends Controller
{
    // Ver carrito del usuario
    public function index($id_usuario)
    {
        $carrito = Carrito::with('detalles.producto')
            ->where('id_usuario', $id_usuario)
            ->first();

        if (!$carrito || $carrito->detalles->isEmpty()) {
            return response()->json(['mensaje' => 'Carrito vacío'], 200);
        }

        // Aseguramos que venga el producto con sus campos completos
        return response()->json($carrito, 200);
    }

    // Agregar producto al carrito
    public function add(Request $request, $id_usuario)
    {
        try {
            $request->validate([
                'id_producto' => 'required|integer|exists:productos,id_producto',
                'cantidad' => 'required|integer|min:1',
            ]);

            // Obtener o crear carrito
            $carrito = Carrito::firstOrCreate(
                ['id_usuario' => $id_usuario],
                ['fecha_actualizacion' => now()]
            );

            $carrito->fecha_actualizacion = now();
            $carrito->save();

            // Buscar si el producto ya está en el carrito
            $detalle = $carrito->detalles()->where('id_producto', $request->id_producto)->first();

            if ($detalle) {
                $detalle->cantidad += $request->cantidad;
                $detalle->save();
            } else {
                $detalle = $carrito->detalles()->create([
                    'id_producto' => $request->id_producto,
                    'cantidad' => $request->cantidad,
                ]);
            }

            // Recargar el detalle con el producto asociado
            $detalle = DetalleCarrito::with('producto')->find($detalle->id_detalle_carrito);

            return response()->json($detalle, 201);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al agregar al carrito',
                'mensaje' => $e->getMessage()
            ], 500);
        }
    }

    // Eliminar producto del carrito
    public function remove($id_usuario, $id_producto)
    {
        try {
            $carrito = Carrito::where('id_usuario', $id_usuario)->firstOrFail();

            DetalleCarrito::where('id_carrito', $carrito->id_carrito)
                ->where('id_producto', $id_producto)
                ->delete();

            return response()->json(['mensaje' => 'Producto eliminado del carrito']);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al eliminar del carrito',
                'mensaje' => $e->getMessage()
            ], 500);
        }
    }
// En Producto.php (Modelo) o en el controlador
public function toArray()
{
    $array = parent::toArray();
    $array['precio_final'] = $this->precio - ($this->precio * ($this->descuento / 100));
    return $array;
}

    // Vaciar carrito
    public function clear($id_usuario)
    {
        try {
            $carrito = Carrito::where('id_usuario', $id_usuario)->firstOrFail();

            DetalleCarrito::where('id_carrito', $carrito->id_carrito)->delete();

            return response()->json(['mensaje' => 'Carrito vaciado']);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al vaciar el carrito',
                'mensaje' => $e->getMessage()
            ], 500);
        }
    }
}
