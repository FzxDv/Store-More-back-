<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\VentaPresencial;
use App\Models\VentaPresencialDetalle;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class VentaPresencialController extends Controller
{
    // 📌 Listar todas las ventas
    public function index()
    {
        try {
            $ventas = VentaPresencial::with('detalles.producto')
                ->orderBy('fecha', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $ventas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Error obteniendo ventas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // 📌 Mostrar una venta específica
    public function show($id)
    {
        try {
            $venta = VentaPresencial::with('detalles.producto')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $venta
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Venta no encontrada',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    // 📌 Registrar nueva venta
    public function store(Request $request)
    {
        $request->validate([
            'productos' => 'required|array',
            'productos.*.id_producto' => 'required|exists:productos,id_producto',
            'productos.*.cantidad' => 'required|integer|min:1',
            'metodo_pago' => 'required|string|max:50',
            'cliente' => 'nullable|string|max:100',
            'id_admin' => 'required|integer',
        ]);

        DB::beginTransaction();
        try {
            $total = 0;

            // Calcular total
            foreach ($request->productos as $p) {
                $producto = Producto::findOrFail($p['id_producto']);
                $total += $producto->precio * $p['cantidad'];
            }

            // Crear venta
            $venta = VentaPresencial::create([
                'id_admin' => $request->id_admin,
                'fecha' => Carbon::now(),
                'cliente' => $request->cliente ?? 'Mostrador',
                'metodo_pago' => $request->metodo_pago,
                'total' => $total,
            ]);

            // Insertar detalles y actualizar stock
            foreach ($request->productos as $p) {
                $producto = Producto::findOrFail($p['id_producto']);

                VentaPresencialDetalle::create([
                    'id_venta' => $venta->id_venta,
                    'id_producto' => $producto->id_producto,
                    'cantidad' => $p['cantidad'],
                    'precio_unitario' => $producto->precio,
                ]);

                $producto->decrement('stock', $p['cantidad']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'mensaje' => 'Venta registrada',
                'data' => $venta->load('detalles.producto'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'mensaje' => 'Error registrando venta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // 📌 Actualizar venta (solo cliente o método de pago, no productos)
    public function update(Request $request, $id)
    {
        try {
            $venta = VentaPresencial::findOrFail($id);

            $venta->update([
                'cliente' => $request->cliente ?? $venta->cliente,
                'metodo_pago' => $request->metodo_pago ?? $venta->metodo_pago,
            ]);

            return response()->json([
                'success' => true,
                'mensaje' => 'Venta actualizada',
                'data' => $venta
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Error actualizando venta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // 📌 Eliminar venta
    public function destroy($id)
    {
        try {
            $venta = VentaPresencial::with('detalles')->findOrFail($id);

            // Revertir stock antes de eliminar
            foreach ($venta->detalles as $detalle) {
                $detalle->producto->increment('stock', $detalle->cantidad);
            }

            $venta->detalles()->delete();
            $venta->delete();

            return response()->json([
                'success' => true,
                'mensaje' => 'Venta eliminada'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Error eliminando venta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // 📌 Generar boleta en PDF
    public function boleta($id)
    {
        $venta = VentaPresencial::with('detalles.producto')->findOrFail($id);

        $pdf = Pdf::loadView('reportes.boleta_presencial', compact('venta'))
                  ->setPaper('a4');

        return $pdf->download("boleta_venta_{$venta->id_venta}.pdf");
    }
}
