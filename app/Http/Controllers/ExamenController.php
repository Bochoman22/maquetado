<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Examen;
use App\Models\ArchivoExamen;
use App\Models\EnlaceRecurso;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth; 

class ExamenController extends Controller
{
    public function index()
    {
        $examenes = Examen::orderBy('fecha_inicio', 'desc')->paginate(12);
        return view('examenes.index', compact('examenes'));
    }

   public function index1()
{
    $examenes = \App\Models\Examen::with(['grupo', 'archivos', 'enlaces', 'profesor'])
        ->orderBy('id_examen', 'desc')
        ->paginate(10);

    return view('examenes.index_nuevo1', compact('examenes'));
}


    public function crear()
    {
        // 🔹 SOLO PROFESORES (id_rol = 2) Y NO MOSTRAR AL USUARIO LOGUEADO
        $usuarios = DB::table('usuarios')
            ->where('id_rol', 2)                 // <- PROFESORES
            ->where('id', '<>', Auth::id())      // <- excluir usuario autenticado
            ->get();

        $grupos = DB::table('grupos')->get();

        return view('examenes.crear', compact('usuarios','grupos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'id_usuario' => 'required|integer',
            'id_grupo' => 'required|integer',
            'fecha_asignacion' => 'nullable|date',
            'fecha_entrega' => 'nullable|date',
            'puntaje_maximo' => 'nullable|numeric',
            'tipo' => 'nullable|string',
            'archivos.*' => 'nullable|file|max:10240',
            'enlaces' => 'nullable|array',
            'enlaces.*.url' => 'nullable|url',
        ]);

        DB::beginTransaction();
        try {
            $fechaInicio = $validated['fecha_asignacion'] ?? null;
            if ($fechaInicio) {
                $fechaInicio = Carbon::parse($fechaInicio);
            } else {
                $fechaInicio = now();
            }

            $fechaFin = $validated['fecha_entrega'] ?? null;
            if ($fechaFin) {
                $fechaFin = Carbon::parse($fechaFin);
            }

            $examen = Examen::create([
                'titulo' => $validated['titulo'],
                'descripcion' => $validated['descripcion'] ?? null,
                'id_usuario' => $validated['id_usuario'],
                'id_grupo' => $validated['id_grupo'],
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin,
                'puntaje_maximo' => $validated['puntaje_maximo'] ?? 10.00,
                'tipo' => $validated['tipo'] ?? null,
                'estado' => 'Activo'
            ]);

            if ($request->hasFile('archivos')) {
                foreach ($request->file('archivos') as $file) {
                    $nombre = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                    $ruta = $file->storeAs('examenes/'.$examen->id_examen, $nombre, 'public');

                    ArchivoExamen::create([
                        'id_examen' => $examen->id_examen,
                        'nombre_archivo' => $file->getClientOriginalName(),
                        'ruta_archivo' => $ruta,
                        'tipo_archivo' => $file->getClientMimeType(),
                        'tamano_bytes' => $file->getSize(),
                        'fecha_subida' => now()
                    ]);
                }
            }

            if ($request->filled('enlaces') && is_array($request->input('enlaces'))) {
                foreach ($request->input('enlaces') as $enlace) {
                    if (!empty($enlace['url'])) {
                        EnlaceRecurso::create([
                            'tipo_recurso' => 'Examen',
                            'id_recurso' => $examen->id_examen,
                            'tipo_enlace' => $enlace['tipo_enlace'] ?? 'Documento',
                            'titulo_enlace' => $enlace['titulo'] ?? null,
                            'url' => $enlace['url'],
                            'descripcion' => $enlace['descripcion'] ?? null,
                            'fecha_creacion' => now()
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('examenes.index')->with('success', 'Examen creado correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['error' => 'Ocurrió un error al crear el examen: ' . $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $examen = Examen::with(['archivos','enlaces','profesor','grupo'])->findOrFail($id);
        return view('examenes.show', compact('examen'));
    }

    public function editar($id)
    {
        $examen = Examen::findOrFail($id);

        // 🔹 MISMO FILTRO QUE EN crear()
        $usuarios = DB::table('usuarios')
            ->where('id_rol', 2)
            ->where('id', '<>', Auth::id())
            ->get();

        $grupos = DB::table('grupos')->get();

        return view('examenes.editar', compact('examen','usuarios','grupos'));
    }

    public function update(Request $request, $id)
    {
        $examen = Examen::findOrFail($id);

        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'id_usuario' => 'required|integer',
            'id_grupo' => 'required|integer',
            'fecha_entrega' => 'nullable|date',
            'puntaje_maximo' => 'nullable|numeric',
            'tipo' => 'nullable|string',
            'archivos.*' => 'nullable|file|max:10240',
            'enlaces' => 'nullable|array',
            'enlaces.*.url' => 'nullable|url',
        ]);

        DB::beginTransaction();
        try {
            $fechaFin = $validated['fecha_entrega'] ?? null;
            if ($fechaFin) {
                $fechaFin = Carbon::parse($fechaFin);
            }

            $examen->update([
                'titulo' => $validated['titulo'],
                'descripcion' => $validated['descripcion'] ?? null,
                'id_usuario' => $validated['id_usuario'],
                'id_grupo' => $validated['id_grupo'],
                'fecha_fin' => $fechaFin ?? null,
                'puntaje_maximo' => $validated['puntaje_maximo'] ?? $examen->puntaje_maximo,
                'tipo' => $validated['tipo'] ?? $examen->tipo
            ]);

            if ($request->hasFile('archivos')) {
                foreach ($request->file('archivos') as $file) {
                    $nombre = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                    $ruta = $file->storeAs('examenes/'.$examen->id_examen, $nombre, 'public');

                    ArchivoExamen::create([
                        'id_examen' => $examen->id_examen,
                        'nombre_archivo' => $file->getClientOriginalName(),
                        'ruta_archivo' => $ruta,
                        'tipo_archivo' => $file->getClientMimeType(),
                        'tamano_bytes' => $file->getSize(),
                        'fecha_subida' => now()
                    ]);
                }
            }

            if ($request->filled('enlaces') && is_array($request->input('enlaces'))) {
                foreach ($request->input('enlaces') as $enlace) {
                    if (!empty($enlace['url'])) {
                        EnlaceRecurso::create([
                            'tipo_recurso' => 'Examen',
                            'id_recurso' => $examen->id_examen,
                            'tipo_enlace' => $enlace['tipo_enlace'] ?? 'Documento',
                            'titulo_enlace' => $enlace['titulo'] ?? null,
                            'url' => $enlace['url'],
                            'descripcion' => $enlace['descripcion'] ?? null,
                            'fecha_creacion' => now()
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('examenes.index')->with('success','Examen actualizado');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['error' => 'Ocurrió un error al actualizar el examen: ' . $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $examen = Examen::findOrFail($id);

        DB::beginTransaction();
        try {
            foreach ($examen->archivos as $a) {
                if (Storage::disk('public')->exists($a->ruta_archivo)) {
                    Storage::disk('public')->delete($a->ruta_archivo);
                }
                $a->delete();
            }

            EnlaceRecurso::where('tipo_recurso','Examen')
                ->where('id_recurso',$examen->id_examen)
                ->delete();

            $examen->delete();

            DB::commit();
            return redirect()->route('examenes.index')->with('success','Examen eliminado');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'No se pudo eliminar el examen: ' . $e->getMessage()]);
        }
    }

    public function file($examenId, $archivoId)
    {
        $archivo = ArchivoExamen::findOrFail($archivoId);
        $path = storage_path('app/public/' . $archivo->ruta_archivo);
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->file($path, [
            'Content-Type' => $archivo->tipo_archivo,
            'Content-Disposition' => 'inline; filename="'.$archivo->nombre_archivo.'"'
        ]);
    }
}
