<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    protected $table = 'tarea';
    protected $primaryKey = 'id_tarea';
    public $timestamps = false; // tu tabla usa fecha_asignacion con default CURRENT_TIMESTAMP

    protected $fillable = [
        'titulo',
        'descripcion',
        'id_usuario',
        'id_grupo',
        'fecha_asignacion',
        'fecha_entrega',
        'puntaje_maximo',
        'estado'
    ];

    public function archivos()
    {
        return $this->hasMany(ArchivoTarea::class, 'id_tarea', 'id_tarea');
    }

    public function responsable()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    public function grupo()
    {
        return $this->belongsTo(\App\Models\Grupo::class, 'id_grupo', 'id_grupo');
    }
}
