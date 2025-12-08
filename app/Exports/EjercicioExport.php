<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use App\Models\Ejercicio;

class EjercicioExport implements FromQuery, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function query(): Builder
    {
        $q = Ejercicio::query()
            ->leftJoin('usuarios', 'ejercicio.id_usuario', '=', 'usuarios.id')
            ->leftJoin('grupos', 'ejercicio.id_grupo', '=', 'grupos.id_grupo')
            ->select(
                'ejercicio.id_ejercicio as id',
                'ejercicio.titulo as titulo',
                'ejercicio.tipo as tipo',
                'usuarios.nombre as creador',
                'grupos.nombre_grupo as grupo',
                'ejercicio.fecha_asignacion as fecha_asignacion',
                'ejercicio.fecha_entrega as fecha_entrega',
                'ejercicio.estado_ejer as estado'
            );

        if (!empty($this->filters['tipo'])) {
            $q->where('ejercicio.tipo', $this->filters['tipo']);
        }
        if (!empty($this->filters['from'])) {
            $q->whereDate('ejercicio.fecha_asignacion', '>=', $this->filters['from']);
        }
        if (!empty($this->filters['to'])) {
            $q->whereDate('ejercicio.fecha_asignacion', '<=', $this->filters['to']);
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
            'Fecha asignación',
            'Fecha entrega',
            'Estado',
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
            !empty($row->fecha_asignacion) ? date('Y-m-d H:i:s', strtotime($row->fecha_asignacion)) : '',
            !empty($row->fecha_entrega) ? date('Y-m-d H:i:s', strtotime($row->fecha_entrega)) : '',
            $row->estado,
        ];
    }
}
