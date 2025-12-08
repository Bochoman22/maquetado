<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use App\Models\Examen;

class ExamenExport implements FromQuery, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function query(): Builder
    {
        $q = Examen::query()
            ->leftJoin('usuarios', 'examen.id_usuario', '=', 'usuarios.id')
            ->leftJoin('grupos', 'examen.id_grupo', '=', 'grupos.id_grupo')
            ->select(
                'examen.id_examen as id',
                'examen.titulo as titulo',
                'examen.tipo as tipo',
                'usuarios.nombre as creador',
                'grupos.nombre_grupo as grupo',
                'examen.fecha_inicio as fecha_inicio',
                'examen.fecha_fin as fecha_fin',
                'examen.estado as estado',
                'examen.puntaje_maximo as puntaje_maximo'
            );

        if (!empty($this->filters['tipo'])) {
            $q->where('examen.tipo', $this->filters['tipo']);
        }
        if (!empty($this->filters['from'])) {
            $q->whereDate('examen.fecha_creacion', '>=', $this->filters['from']);
        }
        if (!empty($this->filters['to'])) {
            $q->whereDate('examen.fecha_creacion', '<=', $this->filters['to']);
        }

        return $q;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Título',
            'Tipo',
            'Creador',
            'Grupo',
            'Inicio',
            'Fin',
            'Estado',
            'Puntaje máximo',
        ];
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->titulo,
            $row->tipo,
            $row->creador,
            $row->grupo,
            !empty($row->fecha_inicio) ? date('Y-m-d H:i:s', strtotime($row->fecha_inicio)) : '',
            !empty($row->fecha_fin) ? date('Y-m-d H:i:s', strtotime($row->fecha_fin)) : '',
            $row->estado,
            $row->puntaje_maximo,
        ];
    }
}
