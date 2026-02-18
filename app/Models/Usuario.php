<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    use HasFactory;

    protected $table = 'usuarios'; 
    protected $primaryKey = 'id_usuario'; 

    public $timestamps = false; // 👀 Ojo: Solo si tu tabla NO tiene created_at / updated_at

    protected $fillable = [
        'nombre',
        'email',
        'contrasena',
        'rol',
        'telefono',
    ];

    protected $hidden = [
        'contrasena',
        'remember_token', // ✅ agregado por seguridad si en algún momento lo usas
    ];

    // 🔹 Indicarle a Laravel que el campo de autenticación es "contrasena"
    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    // 🔹 Relaciones
    public function direcciones()
    {
        return $this->hasMany(Direccion::class, 'id_usuario', 'id_usuario');
    }

    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'id_usuario', 'id_usuario');
    }
}

