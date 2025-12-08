<?php
namespace App\Exports;

use App\Models\Usuario;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsuarioExport implements FromQuery, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function query()
    {
        $q = Usuario::query()
            ->leftJoin('rol', 'usuarios.id_rol', '=', 'rol.id_rol')
            ->select(
                'usuarios.id as id',
                'usuarios.nombre as nombre',
                'usuarios.apepaterno as apepaterno',
                'usuarios.apematerno as apematerno',
                'usuarios.correo as correo',
                'usuarios.fecha as fecha',
                'rol.nombre as rol_nombre'
            );

        if (!empty($this->filters['rol'])) {
            $q->where('rol.nombre', $this->filters['rol']);
        }
        if (!empty($this->filters['from'])) {
            $q->whereDate('usuarios.fecha', '>=', $this->filters['from']);
        }
        if (!empty($this->filters['to'])) {
            $q->whereDate('usuarios.fecha', '<=', $this->filters['to']);
        }

        return $q;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nombre',
            'Ape. Paterno',
            'Ape. Materno',
            'Correo',
            'Fecha',
            'Rol',
        ];
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->nombre,
            $row->apepaterno,
            $row->apematerno,
            $row->correo,
            optional($row->fecha) ? date('Y-m-d', strtotime($row->fecha)) : '',
            $row->rol_nombre ?? '',
        ];
    }
}
