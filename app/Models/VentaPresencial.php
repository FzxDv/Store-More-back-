<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VentaPresencial extends Model
{
    protected $table = 'ventas_presenciales';
    protected $primaryKey = 'id_venta';
    public $timestamps = false;

    protected $fillable = [
        'id_admin',
        'cliente',
        'metodo_pago',
        'total',
        'fecha'
    ];

    // ✅ Relación con los detalles
    public function detalles()
    {
        return $this->hasMany(VentaPresencialDetalle::class, 'id_venta', 'id_venta');
    }
}
