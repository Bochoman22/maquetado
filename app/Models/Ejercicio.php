<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ejercicio extends Model
{
    protected $table = 'ejercicio';
    protected $primaryKey = 'id_ejercicio';
    public $timestamps = false;

    protected $fillable = [
        'titulo',
        'descripcion',
        'id_usuario',
        'id_grupo',
        'respuesta_ejer',
        'estado_ejer',
        'notificacion',
        'id_realizacionejer',
        'calificacion_general',
        'tipo',
        'fecha_asignacion',
        'fecha_entrega',
        'puntaje_maximo',
        'archivo_ejercicio'
    ];

    public function archivos()
    {
        return $this->hasMany(ArchivoEjercicio::class, 'id_ejercicio', 'id_ejercicio');
    }

    public function enlaces()
    {
        return $this->hasMany(EnlaceRecurso::class, 'id_recurso', 'id_ejercicio')
                    ->where('tipo_recurso', 'Ejercicio');
    }

    public function profesor()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'id_grupo', 'id_grupo');
    }
}