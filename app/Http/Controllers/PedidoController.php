<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\DetallePedido;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PedidoController extends Controller
{
    // 📌 Crear pedido con detalles
    public function store(Request $request, $id_usuario)
    {
        $request->validate([
            'id_direccion' => 'required|exists:direcciones,id_direccion',
            'metodo_pago'  => 'required|string|max:50',
            'total'        => 'required|numeric|min:0',
            'carrito'      => 'required|array',
            'carrito.*.id_producto' => 'required|integer|exists:productos,id_producto',
            'carrito.*.cantidad'   => 'required|integer|min:1',
            'carrito.*.precio'     => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Crear pedido
            $pedido = Pedido::create([
                'id_usuario'   => $id_usuario,
                'id_direccion' => $request->id_direccion,
                'fecha'        => Carbon::now(),
                'metodo_pago'  => $request->metodo_pago,
                'estado'       => 'pendiente',
                'total'        => $request->total,
            ]);

            // Crear detalles
            foreach ($request->carrito as $item) {
                DetallePedido::create([
                    'id_pedido'       => $pedido->id_pedido,
                    'id_producto'     => $item['id_producto'],
                    'cantidad'        => $item['cantidad'],
                    'precio_unitario' => $item['precio'],
                ]);
            }

            // 🚀 Cargar relaciones
            $pedido->load('detalles.producto');

            DB::commit();

            return response()->json([
                'success' => true,
                'pedido'  => $pedido
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error creando pedido',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // 📌 Listar pedidos de un usuario
    public function index($id_usuario)
    {
        $pedidos = Pedido::where('id_usuario', $id_usuario)
            ->with(['detalles.producto'])
            ->orderBy('fecha', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $pedidos
        ]);
    }

    // 📌 Actualizar estado de un pedido
    // 📌 Actualizar pedido (estado y/o método de pago)
public function update(Request $request, $id_pedido)
{
    $request->validate([
        'estado'      => 'sometimes|string|max:50',
        'metodo_pago' => 'sometimes|string|max:50',
    ]);

    try {
        $pedido = Pedido::findOrFail($id_pedido);

        // Solo actualiza los campos enviados
        if ($request->has('estado')) {
            $pedido->estado = $request->estado;
        }
        if ($request->has('metodo_pago')) {
            $pedido->metodo_pago = $request->metodo_pago;
        }

        $pedido->save();

        return response()->json([
            'success' => true,
            'pedido'  => $pedido
        ]);
    } catch (ModelNotFoundException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Pedido no encontrado'
        ], 404);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error actualizando pedido',
            'error'   => $e->getMessage()
        ], 500);
    }
}
public function destroy($id_pedido)
{
    try {
        $pedido = Pedido::findOrFail($id_pedido);
        $pedido->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pedido eliminado correctamente'
        ]);
    } catch (ModelNotFoundException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Pedido no encontrado'
        ], 404);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error eliminando pedido',
            'error'   => $e->getMessage()
        ], 500);
    }
}


    // 📌 Alias
    public function getPedidosByUser($id_usuario)
    {
        return $this->index($id_usuario);
    }

    // 📌 Listar todos los pedidos (admin)
    public function getAll()
    {
        try {
            $pedidos = Pedido::with('detalles.producto', 'usuario')
                ->orderBy('fecha', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $pedidos
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error obteniendo pedidos',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
