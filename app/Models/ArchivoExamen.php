<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchivoExamen extends Model
{
    protected $table = 'archivos_examen';
    protected $primaryKey = 'id_archivo';
    public $timestamps = false;

    protected $fillable = [
        'id_examen',
        'nombre_archivo',
        'ruta_archivo',
        'tipo_archivo',
        'tamano_bytes',
        'fecha_subida'
    ];

    public function examen()
    {
        return $this->belongsTo(\App\Models\Examen::class, 'id_examen', 'id_examen');
    }
}
