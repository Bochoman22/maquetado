<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    use HasFactory;

    // Agrega aquí las propiedades y relaciones del modelo Grupo
    protected $table = 'grupos';
    protected $primaryKey = 'id_grupo';
    public $timestamps = false;

    protected $fillable = [
        'nombre_grupo',
        'grado',
        'seccion',
        'turno',
        'ciclo_escolar',
        'activo',
        'fecha_creacion',
    ];
}
