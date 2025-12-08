<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntregasExamen extends Model
{
    protected $table = 'entregas_examenes';
    protected $primaryKey = 'id_entrega_examen';
    public $timestamps = false;

    protected $fillable = [
        'id_examen',
        'id_alumno',
        'respuesta_texto',
        'fecha_inicio',
        'fecha_entrega',
        'calificacion',
        'retroalimentacion',
        'estado_entrega',
        'tiempo_usado_minutos'
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_entrega' => 'datetime',
        'calificacion' => 'decimal:2',
        'tiempo_usado_minutos' => 'integer',
    ];

    /**
     * Alumno que entregó el examen
     */
    public function alumno()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_alumno', 'id');
    }

    /**
     * Examen asociado
     */
    public function examen()
    {
        return $this->belongsTo(\App\Models\Examen::class, 'id_examen', 'id_examen');
    }

    /**
     * Archivos subidos en la entrega (archivos_entrega_examen)
     */
    public function archivos()
    {
        return $this->hasMany(\App\Models\ArchivoEntregaExamen::class, 'id_entrega_examen', 'id_entrega_examen');
    }
}
