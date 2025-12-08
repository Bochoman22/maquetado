<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchivoEntregaTarea extends Model
{
    protected $table = 'archivos_entrega_tarea';
    protected $primaryKey = 'id_archivo_entrega';
    public $timestamps = false;

    protected $fillable = [
        'id_entrega',
        'nombre_archivo',
        'ruta_archivo',
        'tipo_archivo',
        'tamano_bytes',
        'fecha_subida',
    ];

    protected $casts = [
        'fecha_subida' => 'datetime',
        'tamano_bytes' => 'integer',
    ];

    /**
     * Relación: El archivo pertenece a una entrega de tarea
     */
    public function entrega()
    {
        return $this->belongsTo(\App\Models\EntregasTarea::class, 'id_entrega', 'id_entrega');
    }
}
