<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

// Exports
use App\Exports\UsuarioExport;
use App\Exports\EjercicioExport;
use App\Exports\ExamenExport;
use App\Exports\TareaExport;

// Models
use App\Models\Usuario;
use App\Models\Ejercicio;
use App\Models\Examen;
use App\Models\Tarea;

class ReportController extends Controller
{
    // -----------------------
    // Usuarios
    // -----------------------
    public function exportExcel(Request $request)
    {
        $filters = $request->only(['rol','from','to']);
        $fileName = 'usuarios_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new UsuarioExport($filters), $fileName);
    }

    public function exportPdf(Request $request)
    {
        $filters = $request->only(['rol','from','to']);

        $query = Usuario::query()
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

        if (!empty($filters['rol'])) {
            $query->where('rol.nombre', $filters['rol']);
        }
        if (!empty($filters['from'])) {
            $query->whereDate('usuarios.fecha', '>=', $filters['from']);
        }
        if (!empty($filters['to'])) {
            $query->whereDate('usuarios.fecha', '<=', $filters['to']);
        }

        $usuarios = $query->get();

        $pdf = PDF::loadView('reportes.usuarios_pdf', ['usuarios' => $usuarios])
                  ->setPaper('a4', 'landscape');

        $fileName = 'usuarios_' . now()->format('Ymd_His') . '.pdf';
        return $pdf->download($fileName);
    }

    // -----------------------
    // Ejercicios
    // -----------------------
    public function exportEjerciciosExcel(Request $request)
    {
        $filters = $request->only(['tipo','from','to']);
        $fileName = 'ejercicios_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new EjercicioExport($filters), $fileName);
    }

    public function exportEjerciciosPdf(Request $request)
    {
        $filters = $request->only(['tipo','from','to']);

        $query = Ejercicio::query()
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

        if (!empty($filters['tipo'])) {
            $query->where('ejercicio.tipo', $filters['tipo']);
        }
        if (!empty($filters['from'])) {
            $query->whereDate('ejercicio.fecha_asignacion', '>=', $filters['from']);
        }
        if (!empty($filters['to'])) {
            $query->whereDate('ejercicio.fecha_asignacion', '<=', $filters['to']);
        }

        $items = $query->get();

        $pdf = PDF::loadView('reportes.actividades.ejercicios_pdf', ['items' => $items])
                  ->setPaper('a4', 'landscape');

        return $pdf->download('ejercicios_' . now()->format('Ymd_His') . '.pdf');
    }

    // -----------------------
    // Exámenes
    // -----------------------
    public function exportExamenesExcel(Request $request)
    {
        $filters = $request->only(['tipo','from','to']);
        $fileName = 'examenes_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new ExamenExport($filters), $fileName);
    }

    public function exportExamenesPdf(Request $request)
    {
        $filters = $request->only(['tipo','from','to']);

        $query = Examen::query()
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

        if (!empty($filters['tipo'])) {
            $query->where('examen.tipo', $filters['tipo']);
        }
        if (!empty($filters['from'])) {
            $query->whereDate('examen.fecha_creacion', '>=', $filters['from']);
        }
        if (!empty($filters['to'])) {
            $query->whereDate('examen.fecha_creacion', '<=', $filters['to']);
        }

        $items = $query->get();

        $pdf = PDF::loadView('reportes.actividades.examenes_pdf', ['items' => $items])
                  ->setPaper('a4', 'landscape');

        return $pdf->download('examenes_' . now()->format('Ymd_His') . '.pdf');
    }

    // -----------------------
    // Tareas
    // -----------------------
    public function exportTareasExcel(Request $request)
    {
        $filters = $request->only(['from','to']);
        $fileName = 'tareas_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new TareaExport($filters), $fileName);
    }

    public function exportTareasPdf(Request $request)
    {
        $filters = $request->only(['from','to']);

        $query = Tarea::query()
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

        if (!empty($filters['from'])) {
            $query->whereDate('tarea.fecha_asignacion', '>=', $filters['from']);
        }
        if (!empty($filters['to'])) {
            $query->whereDate('tarea.fecha_asignacion', '<=', $filters['to']);
        }

        $items = $query->get();

        $pdf = PDF::loadView('reportes.actividades.tareas_pdf', ['items' => $items])
                  ->setPaper('a4', 'landscape');

        return $pdf->download('tareas_' . now()->format('Ymd_His') . '.pdf');
    }
}
