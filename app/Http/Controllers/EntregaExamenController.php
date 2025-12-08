<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EntregaExamenController extends Controller
{
    /**
     * Lista todas las entregas de un examen.
     */
    public function index($examenId)
    {
        // Traemos datos del examen
        $examen = DB::table('examen')
            ->where('id_examen', $examenId)
            ->first();

        if (!$examen) {
            abort(404, 'Examen no encontrado');
        }

        // Traemos las entregas de ese examen con datos del alumno
        $entregas = DB::table('entregas_examenes as ee')
            ->join('usuarios as u', 'u.id', '=', 'ee.id_alumno')
            ->select(
                'ee.*',
                'u.nombre as nombre_alumno',
                'u.apepaterno',
                'u.apematerno'
            )
            ->where('ee.id_examen', $examenId)
            ->orderBy('ee.fecha_entrega', 'desc')
            ->get();

        // Vista sugerida: resources/views/examenes/entregas_index.blade.php
        return view('examenes.entregas_index', compact('examen', 'entregas'));
    }

    /**
     * Muestra una entrega para poder verla / editarla / calificarla.
     */
    public function edit($examenId, $entregaId)
    {
        // Traemos la entrega con info de examen y alumno
        $entrega = DB::table('entregas_examenes as ee')
            ->join('examen as e', 'e.id_examen', '=', 'ee.id_examen')
            ->join('usuarios as u', 'u.id', '=', 'ee.id_alumno')
            ->select(
                'ee.*',
                'e.titulo as titulo_examen',
                'u.nombre as nombre_alumno',
                'u.apepaterno',
                'u.apematerno'
            )
            ->where('ee.id_entrega_examen', $entregaId)
            ->where('ee.id_examen', $examenId) // aseguramos que pertenezca a ese examen
            ->first();

        if (!$entrega) {
            abort(404, 'Entrega no encontrada');
        }

        // Vista sugerida: resources/views/examenes/entregas_editar.blade.php
        return view('examenes.entregas_editar', compact('entrega'));
    }

    /**
     * Actualiza/califica una entrega de examen.
     */
    public function update(Request $request, $entregaId)
    {
        $validated = $request->validate([
            'calificacion'      => 'nullable|numeric|min:0|max:10',
            'retroalimentacion' => 'nullable|string',
            'respuesta_texto'   => 'nullable|string',
        ]);

        // Buscamos la entrega para saber a qué examen pertenece (por si quieres redirigir ahí)
        $entrega = DB::table('entregas_examenes')
            ->where('id_entrega_examen', $entregaId)
            ->first();

        if (!$entrega) {
            abort(404, 'Entrega no encontrada');
        }

        $estado = $entrega->estado_entrega;

        // Si se ingresó calificación, marcamos como "Calificada"
        if (isset($validated['calificacion']) && $validated['calificacion'] !== null) {
            $estado = 'Calificada';
        }

        DB::table('entregas_examenes')
            ->where('id_entrega_examen', $entregaId)
            ->update([
                'calificacion'      => $validated['calificacion'] ?? null,
                'retroalimentacion' => $validated['retroalimentacion'] ?? null,
                'respuesta_texto'   => $validated['respuesta_texto'] ?? null,
                'estado_entrega'    => $estado,
            ]);

        return redirect()
            ->route('examenes.entregas.editar', [
                'examen'   => $entrega->id_examen,
                'entrega'  => $entregaId,
            ])
            ->with('success', 'Entrega actualizada y calificada correctamente.');
    }
}
