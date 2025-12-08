<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use App\Models\Tarea;

class TareaExport implements FromQuery, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function query(): Builder
    {
        $q = Tarea::query()
            ->leftJoin('usuarios', 'tarea.id_usuario', '=', 'usuarios.id')
            ->leftJoin('grupos', 'tarea.id_grupo', '=', 'grupos.id_grupo')
            ->select(
                'tarea.id_tarea as id',
                'tarea.titulo as titulo',
                'usuarios.nombre as creador',
                'grupos.nombre_grupo as grupo',
                'tarea.fecha_asignacion as fecha_asignacion',
                'tarea.fecha_entrega as fecha_entrega',
                'tarea.estado as estado',
                'tarea.puntaje_maximo as puntaje_maximo'
            );

        if (!empty($this->filters['from'])) {
            $q->whereDate('tarea.fecha_asignacion', '>=', $this->filters['from']);
        }
        if (!empty($this->filters['to'])) {
            $q->whereDate('tarea.fecha_asignacion', '<=', $this->filters['to']);
        }

        return $q;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Título',
            'Creador',
            'Grupo',
            'Fecha asignación',
            'Fecha entrega',
            'Estado',
            'Puntaje máximo',
        ];
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->titulo,
            $row->creador,
            $row->grupo,
            !empty($row->fecha_asignacion) ? date('Y-m-d H:i:s', strtotime($row->fecha_asignacion)) : '',
            !empty($row->fecha_entrega) ? date('Y-m-d H:i:s', strtotime($row->fecha_entrega)) : '',
            $row->estado,
            $row->puntaje_maximo,
        ];
    }
}
