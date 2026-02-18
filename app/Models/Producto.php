<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'productos';

    // PK personalizada
    protected $primaryKey = 'id_producto';

    // Laravel espera created_at y updated_at, pero tu tabla tiene fecha_creacion
    public $timestamps = false;

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'categoria',
        'descuento',
        'imagen_url',
        'fecha_creacion',
    ];
    // ✅ Relación con los detalles de ventas presenciales
    public function detallesVentas()
    {
        return $this->hasMany(VentaPresencialDetalle::class, 'id_producto', 'id_producto');
    }
}
