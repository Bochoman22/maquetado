<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Examen extends Model
{
    protected $table = 'examenes';
    protected $primaryKey = 'id_examen';
    public $timestamps = true; // o false si no usas timestamps

    protected $fillable = [
        'titulo','descripcion','id_usuario','id_grupo','tipo',
        'fecha_asignacion','fecha_entrega','puntaje_maximo','estado'
    ];

    public function archivos()
    {
        // si la tabla de archivos es archivos_examen y su FK es id_examen
        return $this->hasMany(ArchivoExamen::class, 'id_examen', 'id_examen');
    }

    public function enlaces()
    {
        return $this->hasMany(\App\Models\EnlaceRecurso::class, 'id_recurso', 'id_examen')
                   ->where('tipo_recurso', 'Examen');
    }

    public function profesor()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id');
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'id_grupo', 'id_grupo');
    }
}
