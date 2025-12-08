<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchivoTarea extends Model
{
    protected $table = 'archivos_tarea';
    protected $primaryKey = 'id_archivo';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'id_tarea',
        'nombre_archivo',
        'ruta_archivo',
        'tipo_archivo',
        'tamano_bytes',
        'fecha_subida'
    ];

    public function tarea()
    {
        return $this->belongsTo(Tarea::class, 'id_tarea', 'id_tarea');
    }
}
