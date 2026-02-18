<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Direccion extends Model
{
    use HasFactory;

    protected $table = 'direcciones';
    protected $primaryKey = 'id_direccion';

    public $timestamps = false; // ⚠️ Solo ponlo en true si tu tabla tiene created_at/updated_at

    protected $fillable = [
        'id_usuario',
        'direccion',
        'ciudad',
        'distrito',
        'referencia',
        'principal', // 👀 campo para saber si es la dirección principal
    ];

    // 🔹 Relación con Usuario
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    // 🔹 Relación con pedidos (opcional, útil si quieres acceder desde la dirección)
    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'id_direccion', 'id_direccion');
    }
}
