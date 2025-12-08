<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Examen extends Model
{
    protected $table = 'examen';
    protected $primaryKey = 'id_examen';
    public $timestamps = false; // cambia a true si tu tabla tiene created_at/updated_at

    protected $fillable = [
        'titulo',
        'descripcion',
        'id_usuario',
        'id_grupo',
        'tipo',
        'fecha_asignacion',
        'fecha_entrega',
        'puntaje_maximo',
        'estado'
    ];

    public function archivos()
    {
        return $this->hasMany(ArchivoExamen::class, 'id_examen', 'id_examen');
    }

    public function enlaces()
    {
        return $this->hasMany(\App\Models\EnlaceRecurso::class, 'id_recurso', 'id_examen')
                    ->where('tipo_recurso', 'Examen');
    }

    public function profesor()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usuario', 'id');
    }

    public function grupo()
    {
        return $this->belongsTo(\App\Models\Grupo::class, 'id_grupo', 'id_grupo');
    }
}
