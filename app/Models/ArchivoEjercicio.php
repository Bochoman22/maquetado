<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchivoEjercicio extends Model
{
    protected $table = 'archivos_ejercicio';
    protected $primaryKey = 'id_archivo';
    public $timestamps = false;

    protected $fillable = [
        'id_ejercicio',
        'nombre_archivo',
        'ruta_archivo',
        'tipo_archivo',
        'tamano_bytes',
        'fecha_subida'
    ];
}