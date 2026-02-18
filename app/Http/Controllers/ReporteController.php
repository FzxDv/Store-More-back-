<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\VentaPresencial;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    // 📦 Reporte general (pedidos + ventas presenciales)
    public function ventas()
    {
        // 🛒 Pedidos (online)
        $pedidos = Pedido::with('usuario')
            ->select('id_pedido as id', 'id_usuario', 'total', 'fecha', 'metodo_pago')
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'cliente' => $p->usuario ? $p->usuario->nombre : 'Cliente Web',
                    'metodo_pago' => $p->metodo_pago,
                    'total' => $p->total,
                    'fecha' => $p->fecha,
                    'tipo' => 'Pedido Online',
                ];
            });

        // 🏪 Ventas presenciales
        $ventas = VentaPresencial::select('id_venta as id', 'cliente', 'metodo_pago', 'total', 'fecha')
            ->get()
            ->map(function ($v) {
                return [
                    'id' => $v->id,
                    'cliente' => $v->cliente ?? 'Cliente Mostrador',
                    'metodo_pago' => $v->metodo_pago,
                    'total' => $v->total,
                    'fecha' => $v->fecha,
                    'tipo' => 'Venta Presencial',
                ];
            });

        // 📊 Unir ambas colecciones
        $reporte = $pedidos->concat($ventas)->sortByDesc('fecha')->values();

        return response()->json($reporte);
    }

    // 📄 Reporte en PDF (opcional)
    public function ventasPdf()
    {
        $ventas = $this->ventas()->original;
        $pdf = Pdf::loadView('reportes.ventas', ['ventas' => $ventas]);
        return $pdf->download('reporte_ventas.pdf');
    }
}
