<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\VentaPresencial;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // ✅ Verificar que solo admins acceden
    private function verificarAdmin(Request $request)
    {
        if ($request->user()->rol !== 'admin') {
            return response()->json(['error' => 'Acceso denegado'], 403);
        }
        return null;
    }

    // 📌 Obtener todos los pedidos
    public function pedidos(Request $request)
    {
        if ($resp = $this->verificarAdmin($request)) return $resp;

        $pedidos = Pedido::with('usuario', 'detalles.producto')
            ->orderBy('id_pedido', 'desc')
            ->get();

        return response()->json($pedidos);
    }

    // 📌 Obtener todos los productos
    public function productos(Request $request)
    {
        if ($resp = $this->verificarAdmin($request)) return $resp;

        $productos = Producto::orderBy('id_producto', 'desc')->get();

        return response()->json($productos);
    }

    // 📌 Obtener todas las ventas presenciales
    public function ventas(Request $request)
    {
        if ($resp = $this->verificarAdmin($request)) return $resp;

        $ventas = VentaPresencial::with('usuario')
            ->orderBy('id', 'desc')
            ->get();

        return response()->json($ventas);
    }
}
