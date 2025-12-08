<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntregasTarea extends Model
{
    protected $table = 'entregas_tareas';
    protected $primaryKey = 'id_entrega';
    public $timestamps = false;

    protected $fillable = [
        'id_tarea',
        'id_alumno',
        'respuesta_texto',
        'fecha_entrega',
        'calificacion',
        'retroalimentacion',
        'estado_entrega',
        'calificacion_ortografia',
        'calificacion_caligrafia'
    ];

    protected $casts = [
        'fecha_entrega' => 'datetime',
        'calificacion' => 'decimal:2',
        'calificacion_ortografia' => 'decimal:2',
        'calificacion_caligrafia' => 'decimal:2',
    ];

    /**
     * Alumno que entregó la tarea
     */
    public function alumno()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_alumno', 'id');
    }

    /**
     * La tarea a la que pertenece esta entrega
     */
    public function tarea()
    {
        return $this->belongsTo(\App\Models\Tarea::class, 'id_tarea', 'id_tarea');
    }

    /**
     * Archivos entregados (archivos_entrega_tarea)
     */
    public function archivos()
    {
        return $this->hasMany(\App\Models\ArchivoEntregaTarea::class, 'id_entrega', 'id_entrega');
    }
}
