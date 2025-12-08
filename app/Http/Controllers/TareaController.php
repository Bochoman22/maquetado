<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use App\Models\ArchivoTarea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Auth;

class TareaController extends Controller
{
    public function index()
    {
        // Cargamos tareas con sus archivos y paginamos
        $tareas = Tarea::orderBy('fecha_asignacion', 'desc')->with('archivos')->paginate(12);
        return view('tareas.index', compact('tareas'));
    }

    public function create()
    {
        // Obtener grupos (sin cambios)
        $grupos = DB::table('grupos')->select('id_grupo','nombre_grupo')->get();

        // FILTRO: solo usuarios cuyo id_rol = 1 (Administradores / Profesores)
        $usuarios = DB::table('usuarios')
            ->select('id','nombre','apepaterno','apematerno','id_rol')
            ->where('id_rol', 1)
            ->orderBy('nombre')
            ->get();

        return view('tareas.create', compact('grupos','usuarios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'id_usuario' => 'required|integer|exists:usuarios,id',
            'id_grupo' => 'required|integer|exists:grupos,id_grupo',
            'fecha_entrega' => 'required|date',
            'puntaje_maximo' => 'nullable|numeric',
            'estado' => 'nullable|in:Activa,Cerrada',
            'archivos.*' => 'nullable|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png,gif,txt,zip',
            'enlaces.*.titulo' => 'nullable|string|max:200',
            'enlaces.*.url' => 'nullable|url|max:1000'
        ]);

        // Guardar tarea
        $tareaId = DB::table('tarea')->insertGetId([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'id_usuario' => $request->id_usuario,
            'id_grupo' => $request->id_grupo,
            'fecha_asignacion' => Carbon::now(),
            'fecha_entrega' => $request->fecha_entrega,
            'puntaje_maximo' => $request->puntaje_maximo ?? 10.00,
            'estado' => $request->estado ?? 'Activa'
        ]);

        // Subir y registrar archivos (si hay)
        if ($request->hasFile('archivos')) {
            foreach ($request->file('archivos') as $file) {
                if (!$file->isValid()) continue;

                $originalName = $file->getClientOriginalName();
                $mime = $file->getClientMimeType();
                $size = $file->getSize();

                $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('tareas', $filename, 'public'); // storage/app/public/tareas/...

                DB::table('archivos_tarea')->insert([
                    'id_tarea' => $tareaId,
                    'nombre_archivo' => $originalName,
                    'ruta_archivo' => $path,
                    'tipo_archivo' => $mime,
                    'tamano_bytes' => $size,
                    'fecha_subida' => Carbon::now()
                ]);
            }
        }

        // Guardar enlaces (si envías enlaces en el form)
        if ($request->filled('enlaces')) {
            foreach ($request->enlaces as $enlace) {
                if (empty($enlace['url'])) continue;
                DB::table('enlaces_recursos')->insert([
                    'tipo_recurso' => 'Tarea',
                    'id_recurso' => $tareaId,
                    'tipo_enlace' => $enlace['tipo_enlace'] ?? 'Documento',
                    'titulo_enlace' => $enlace['titulo'] ?? substr($enlace['url'],0,200),
                    'url' => $enlace['url'],
                    'descripcion' => $enlace['descripcion'] ?? '',
                    'fecha_creacion' => Carbon::now()
                ]);
            }
        }

        return redirect()->route('tareas.index')->with('success', 'Tarea creada correctamente.');
    }

    public function archivo($tareaId, $archivoId)
    {
        $archivo = DB::table('archivos_tarea')->where('id_archivo', $archivoId)->where('id_tarea', $tareaId)->first();
        if (!$archivo) abort(404);

        $disk = Storage::disk('public');
        if (!$disk->exists($archivo->ruta_archivo)) abort(404);

        $path = $disk->path($archivo->ruta_archivo);
        // Forzar ver inline si es PDF o imagen, sino descargar
        $mime = $archivo->tipo_archivo;
        return response()->file($path, [
            'Content-Type' => $mime,
            'Content-Disposition' => (str_starts_with($mime, 'image/') || str_contains($mime,'pdf')) ? "inline; filename=\"{$archivo->nombre_archivo}\"" : "attachment; filename=\"{$archivo->nombre_archivo}\""
        ]);
    }

    // ---------- EXISTENTES: edit, update, destroyArchivo, destroy ----------
    public function edit($id)
    {
        $tarea = DB::table('tarea')->where('id_tarea', $id)->first();
        if (!$tarea) abort(404);

        $archivos = DB::table('archivos_tarea')->where('id_tarea', $id)->get();
        $enlaces = DB::table('enlaces_recursos')->where('tipo_recurso', 'Tarea')->where('id_recurso', $id)->get();

        $grupos = DB::table('grupos')->select('id_grupo','nombre_grupo')->get();
        $usuarios = DB::table('usuarios')->select('id','nombre','apepaterno','apematerno')->where('id_rol',1)->orderBy('nombre')->get();

        return view('tareas.edit', compact('tarea','archivos','enlaces','grupos','usuarios'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'id_usuario' => 'required|integer|exists:usuarios,id',
            'id_grupo' => 'required|integer|exists:grupos,id_grupo',
            'fecha_entrega' => 'required|date',
            'puntaje_maximo' => 'nullable|numeric',
            'estado' => 'nullable|in:Activa,Cerrada',
            'archivos.*' => 'nullable|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png,gif,txt,zip',
            'enlaces.*.titulo' => 'nullable|string|max:200',
            'enlaces.*.url' => 'nullable|url|max:1000'
        ]);

        $tarea = DB::table('tarea')->where('id_tarea', $id)->first();
        if (!$tarea) abort(404);

        // Actualizar campos básicos
        DB::table('tarea')->where('id_tarea', $id)->update([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'id_usuario' => $request->id_usuario,
            'id_grupo' => $request->id_grupo,
            'fecha_entrega' => $request->fecha_entrega,
            'puntaje_maximo' => $request->puntaje_maximo ?? $tarea->puntaje_maximo,
            'estado' => $request->estado ?? $tarea->estado
        ]);

        // Subir y registrar archivos nuevos (si hay)
        if ($request->hasFile('archivos')) {
            foreach ($request->file('archivos') as $file) {
                if (!$file->isValid()) continue;

                $originalName = $file->getClientOriginalName();
                $mime = $file->getClientMimeType();
                $size = $file->getSize();

                $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('tareas', $filename, 'public');

                DB::table('archivos_tarea')->insert([
                    'id_tarea' => $id,
                    'nombre_archivo' => $originalName,
                    'ruta_archivo' => $path,
                    'tipo_archivo' => $mime,
                    'tamano_bytes' => $size,
                    'fecha_subida' => Carbon::now()
                ]);
            }
        }

        // Reemplazar enlaces: eliminar los existentes y crear los nuevos si vienen
        DB::table('enlaces_recursos')->where('tipo_recurso', 'Tarea')->where('id_recurso', $id)->delete();
        if ($request->filled('enlaces')) {
            foreach ($request->enlaces as $enlace) {
                if (empty($enlace['url'])) continue;
                DB::table('enlaces_recursos')->insert([
                    'tipo_recurso' => 'Tarea',
                    'id_recurso' => $id,
                    'tipo_enlace' => $enlace['tipo_enlace'] ?? 'Documento',
                    'titulo_enlace' => $enlace['titulo'] ?? substr($enlace['url'],0,200),
                    'url' => $enlace['url'],
                    'descripcion' => $enlace['descripcion'] ?? '',
                    'fecha_creacion' => Carbon::now()
                ]);
            }
        }

        return redirect()->route('tareas.index')->with('success', 'Tarea actualizada correctamente.');
    }

    public function destroyArchivo($tareaId, $archivoId)
    {
        $archivo = DB::table('archivos_tarea')
            ->where('id_archivo', $archivoId)
            ->where('id_tarea', $tareaId)
            ->first();

        if (!$archivo) {
            return redirect()->back()->with('error', 'Archivo no encontrado.');
        }

        $disk = Storage::disk('public');

        // eliminar archivo físico si existe
        if (!empty($archivo->ruta_archivo) && $disk->exists($archivo->ruta_archivo)) {
            try {
                $disk->delete($archivo->ruta_archivo);
            } catch (\Exception $ex) {
                // continuar aunque falle el borrado físico
            }
        }

        // eliminar registro en BD
        DB::table('archivos_tarea')->where('id_archivo', $archivoId)->delete();

        return redirect()->back()->with('success', 'Archivo eliminado correctamente.');
    }

    public function destroy($id)
    {
        $tarea = DB::table('tarea')->where('id_tarea', $id)->first();
        if (!$tarea) abort(404);

        // Eliminar archivos físicos y registros
        $archivos = DB::table('archivos_tarea')->where('id_tarea', $id)->get();
        $disk = Storage::disk('public');
        foreach ($archivos as $a) {
            if (!empty($a->ruta_archivo) && $disk->exists($a->ruta_archivo)) {
                try {
                    $disk->delete($a->ruta_archivo);
                } catch (\Exception $ex) {
                    // si falla el borrado físico, continuar (registro DB será borrado)
                }
            }
            DB::table('archivos_tarea')->where('id_archivo', $a->id_archivo)->delete();
        }

        // Eliminar enlaces relacionados
        DB::table('enlaces_recursos')->where('tipo_recurso', 'Tarea')->where('id_recurso', $id)->delete();

        // Finalmente eliminar la tarea
        DB::table('tarea')->where('id_tarea', $id)->delete();

        return redirect()->route('tareas.index')->with('success', 'Tarea eliminada correctamente.');
    }

    // ---------- NUEVOS MÉTODOS: entregas, verEntrega, calificarEntrega, calificar (vista), guardarCalificacion y bulkActualizar ----------

    /**
     * Mostrar entregas de una tarea (lista paginada para el docente)
     */
    public function entregas($id_tarea)
    {
        $tarea = DB::table('tarea')->where('id_tarea', $id_tarea)->first();
        if (! $tarea) abort(404);

        $entregas = DB::table('entregas_tareas as et')
            ->join('usuarios as u','u.id','et.id_alumno')
            ->where('et.id_tarea', $id_tarea)
            ->select('et.*','u.nombre','u.apepaterno','u.apematerno')
            ->orderBy('et.fecha_entrega','desc')
            ->paginate(20);

        return view('tareas.entregas', compact('tarea','entregas'));
    }

    /**
     * Ver una entrega individual (detalle)
     */
    public function verEntrega($id_tarea, $id_entrega)
    {
        $tarea = DB::table('tarea')->where('id_tarea', $id_tarea)->first();
        if (! $tarea) abort(404);

        $entrega = DB::table('entregas_tareas as et')
            ->join('usuarios as u','u.id','et.id_alumno')
            ->where('et.id_entrega', $id_entrega)
            ->select('et.*','u.nombre','u.apepaterno','u.apematerno')
            ->first();

        if (! $entrega) abort(404);

        $archivos = DB::table('archivos_entrega_tarea')->where('id_entrega', $id_entrega)->get();

        return view('tareas.entrega_ver', compact('tarea','entrega','archivos'));
    }

    /**
     * Calificar una entrega (POST) - guarda calificación y retroalimentación
     */
    public function calificarEntrega(Request $request, $id_entrega)
    {
        $request->validate([
            'calificacion' => 'required|numeric|min:0|max:100',
            'calificacion_ortografia' => 'nullable|numeric|min:0|max:100',
            'calificacion_caligrafia' => 'nullable|numeric|min:0|max:100',
            'retroalimentacion' => 'nullable|string|max:5000',
            'motivo_cambio' => 'nullable|string|max:2000',
        ]);

        DB::beginTransaction();
        try {
            $entrega = DB::table('entregas_tareas')->where('id_entrega', $id_entrega)->first();
            if (! $entrega) {
                return redirect()->back()->with('error', 'Entrega no encontrada.');
            }

            $prev = $entrega->calificacion;

            DB::table('entregas_tareas')->where('id_entrega', $id_entrega)->update([
                'calificacion' => $request->calificacion,
                'calificacion_ortografia' => $request->calificacion_ortografia ?? $entrega->calificacion_ortografia,
                'calificacion_caligrafia' => $request->calificacion_caligrafia ?? $entrega->calificacion_caligrafia,
                'retroalimentacion' => $request->retroalimentacion ?? $entrega->retroalimentacion,
                'estado_entrega' => 'Calificada',
                'fecha_entrega' => $entrega->fecha_entrega ?? now() // no forzamos cambio, solo aseguramos existencia
            ]);

            // Guardar historial si cambió la calificación
            if ($prev !== $request->calificacion) {
                DB::table('historial_de_calificacion')->insert([
                    'id_calificacionejer' => null,
                    'id_calificacionexam' => null,
                    'id_usuario' => $entrega->id_alumno,
                    'calificacion_anterior' => $prev,
                    'calificacion_nueva' => $request->calificacion,
                    'fecha_modificacion' => now(),
                    'motivo_cambio' => $request->motivo_cambio ?? 'Calificación guardada'
                ]);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Calificación guardada correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            // opcional: \Log::error($e);
            return redirect()->back()->with('error', 'Ocurrió un error al guardar la calificación.');
        }
    }

    /**
     * Mostrar la vista de calificar una tarea (compatibilidad con tu ruta GET /tareas/{tarea}/calificar)
     * Redirige a la lista de entregas (puedes personalizar para mostrar otro layout)
     */
    public function calificar($id_tarea)
    {
        // reutilizamos entregas()
        return $this->entregas($id_tarea);
    }

    /**
     * Guardar calificación desde el formulario de la tarea (compatibilidad con tu ruta POST /tareas/{tarea}/calificar)
     * Espera recibir 'entrega_id' + campos de calificación.
     */
    public function guardarCalificacion(Request $request, $id_tarea)
    {
        $request->validate([
            'entrega_id' => 'required|integer|exists:entregas_tareas,id_entrega',
            'calificacion' => 'required|numeric|min:0|max:100',
            'calificacion_ortografia' => 'nullable|numeric|min:0|max:100',
            'calificacion_caligrafia' => 'nullable|numeric|min:0|max:100',
            'retroalimentacion' => 'nullable|string|max:5000',
            'motivo_cambio' => 'nullable|string|max:2000',
        ]);

        // delegar a calificarEntrega
        return $this->calificarEntrega($request, $request->entrega_id);
    }

    /**
     * Actualización masiva de calificaciones (bulk)
     * Recibe un array 'items' => [ { id_entrega, calificacion, calificacion_ortografia, calificacion_caligrafia, retroalimentacion, motivo_cambio }, ... ]
     */
    public function bulkActualizar(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id_entrega' => 'required|integer|exists:entregas_tareas,id_entrega',
            'items.*.calificacion' => 'required|numeric|min:0|max:100',
            'items.*.calificacion_ortografia' => 'nullable|numeric|min:0|max:100',
            'items.*.calificacion_caligrafia' => 'nullable|numeric|min:0|max:100',
            'items.*.retroalimentacion' => 'nullable|string|max:5000',
            'items.*.motivo_cambio' => 'nullable|string|max:2000',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->items as $it) {
                $entrega = DB::table('entregas_tareas')->where('id_entrega', $it['id_entrega'])->first();
                if (! $entrega) continue;

                $prev = $entrega->calificacion;

                DB::table('entregas_tareas')->where('id_entrega', $it['id_entrega'])->update([
                    'calificacion' => $it['calificacion'],
                    'calificacion_ortografia' => $it['calificacion_ortografia'] ?? $entrega->calificacion_ortografia,
                    'calificacion_caligrafia' => $it['calificacion_caligrafia'] ?? $entrega->calificacion_caligrafia,
                    'retroalimentacion' => $it['retroalimentacion'] ?? $entrega->retroalimentacion,
                    'estado_entrega' => 'Calificada',
                ]);

                if ($prev !== $it['calificacion']) {
                    DB::table('historial_de_calificacion')->insert([
                        'id_calificacionejer' => null,
                        'id_calificacionexam' => null,
                        'id_usuario' => $entrega->id_alumno,
                        'calificacion_anterior' => $prev,
                        'calificacion_nueva' => $it['calificacion'],
                        'fecha_modificacion' => now(),
                        'motivo_cambio' => $it['motivo_cambio'] ?? 'Actualización masiva'
                    ]);
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Calificaciones actualizadas correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            // opcional: \Log::error($e);
            return redirect()->back()->with('error', 'Ocurrió un error al actualizar las calificaciones en lote.');
        }
    }
}
