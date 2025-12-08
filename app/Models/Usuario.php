<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    protected $table = 'usuarios';
    
    // Deshabilitar timestamps si no existen en tu tabla
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'apepaterno',
        'apematerno',
        'correo',
        'contrasena',
        'id_rol',
        'fecha',
        'estado'
    ];

    protected $hidden = [
        'contrasena',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];
}