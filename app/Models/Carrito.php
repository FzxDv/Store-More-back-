<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    use HasFactory;

    protected $table = 'carritos';
    protected $primaryKey = 'id_carrito';
    public $timestamps = false; // Desactivamos timestamps

    protected $fillable = ['id_usuario', 'fecha_actualizacion'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleCarrito::class, 'id_carrito');
    }
}
