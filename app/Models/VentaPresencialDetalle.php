<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VentaPresencialDetalle extends Model
{
    protected $table = 'ventas_presenciales_detalle';
    protected $primaryKey = 'id_detalle';
    public $timestamps = false;

    protected $fillable = [
        'id_venta',
        'id_producto',
        'cantidad',
        'precio_unitario'
    ];

    // ✅ Relación con producto
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }

    // ✅ Relación inversa con la venta
    public function venta()
    {
        return $this->belongsTo(VentaPresencial::class, 'id_venta', 'id_venta');
    }
}
