<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ejercicio;
use App\Models\ArchivoEjercicio;
use App\Models\EnlaceRecurso;
use App\Models\Usuario;
use App\Models\Grupo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EjercicioController extends Controller
{
    public function index()
    {
        $ejercicios = Ejercicio::orderBy('fecha_asignacion','desc')->paginate(12);
        return view('ejercicios.index_ejercicio', compact('ejercicios'));
    }

    public function create()
    {
        $usuarioLogueado = Auth::user();

        // Si hay usuario logueado y es profesor (id_rol = 2), solo usamos a ese usuario.
        // Si es admin u otro rol, cargamos todos los profesores (id_rol = 2).
        if ($usuarioLogueado && $usuarioLogueado->id_rol == 2) {
            $usuarios = collect([$usuarioLogueado]);
        } else {
            $usuarios = Usuario::where('id_rol', 2)   // <-- AQUÍ USAMOS id_rol
                               ->orderBy('nombre')
                               ->get();
        }

        $grupos = Grupo::orderBy('nombre_grupo')->get();

        return view('ejercicios.create_ejercicio', compact('usuarios','grupos'));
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
            'tipo' => 'nullable|in:Caligrafia,Ortografia',
            'archivos.*' => 'nullable|file|max:10240'
        ]);

        DB::beginTransaction();
        try {
            $ejercicio = Ejercicio::create([
                'titulo' => $request->titulo,
                'descripcion' => $request->descripcion,
                'id_usuario' => $request->id_usuario,
                'id_grupo' => $request->id_grupo,
                'fecha_asignacion' => Carbon::now(),
                'fecha_entrega' => $request->fecha_entrega,
                'puntaje_maximo' => $request->puntaje_maximo ?? 10.00,
                'tipo' => $request->tipo ?? null,
                'estado_ejer' => 'Pendiente'
            ]);

            // Guardar archivos en disco 'public'
            if ($request->hasFile('archivos')) {
                foreach ($request->file('archivos') as $file) {
                    $original = $file->getClientOriginalName();
                    $size = $file->getSize();
                    $ext = $file->getClientOriginalExtension();
                    $filename = Str::random(10) . '_' . time() . '.' . $ext;

                    // Guarda en disco 'public' dentro de carpeta 'ejercicios/{id}'
                    $relativePath = 'ejercicios/'.$ejercicio->id_ejercicio.'/'.$filename;
                    Storage::disk('public')->putFileAs('ejercicios/'.$ejercicio->id_ejercicio, $file, $filename);

                    ArchivoEjercicio::create([
                        'id_ejercicio' => $ejercicio->id_ejercicio,
                        'nombre_archivo' => $original,
                        'ruta_archivo' => $relativePath,
                        'tipo_archivo' => $file->getClientMimeType(),
                        'tamano_bytes' => $size,
                        'fecha_subida' => Carbon::now()
                    ]);
                }
            }

            // Enlaces (enlaces[n][titulo], enlaces[n][url], enlaces[n][tipo_enlace])
            if ($request->has('enlaces')) {
                foreach ($request->enlaces as $en) {
                    if (!empty($en['url'])) {
                        EnlaceRecurso::create([
                            'tipo_recurso' => 'Ejercicio',
                            'id_recurso' => $ejercicio->id_ejercicio,
                            'tipo_enlace' => $en['tipo_enlace'] ?? 'Otro',
                            'titulo_enlace' => $en['titulo'] ?? null,
                            'url' => $en['url'],
                            'descripcion' => null,
                            'fecha_creacion' => Carbon::now()
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('ejercicios.index')->with('success','Ejercicio creado correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Error creando ejercicio: '.$e->getMessage()]);
        }
    }

    public function show($id)
    {
        $ejercicio = Ejercicio::with(['archivos','enlaces','profesor','grupo'])
            ->where('id_ejercicio',$id)
            ->firstOrFail();

        return view('ejercicios.show_ejercicio', compact('ejercicio'));
    }

    public function edit($id)
    {
        $ejercicio = Ejercicio::where('id_ejercicio',$id)->firstOrFail();

        $usuarioLogueado = Auth::user();

        // Misma lógica que en create():
        // - Si es profesor (id_rol = 2), solo él en la colección.
        // - Si no, lista de todos los profesores (id_rol = 2).
        if ($usuarioLogueado && $usuarioLogueado->id_rol == 2) {
            $usuarios = collect([$usuarioLogueado]);
        } else {
            $usuarios = Usuario::where('id_rol', 2)   // <-- AQUÍ TAMBIÉN
                               ->orderBy('nombre')
                               ->get();
        }

        $grupos = Grupo::orderBy('nombre_grupo')->get();
        $archivos = ArchivoEjercicio::where('id_ejercicio',$id)->get();
        $enlaces = EnlaceRecurso::where('tipo_recurso','Ejercicio')
            ->where('id_recurso',$id)
            ->get();

        return view('ejercicios.editar_ejercicio', compact('ejercicio','usuarios','grupos','archivos','enlaces'));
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
            'tipo' => 'nullable|in:Caligrafia,Ortografia',
            'archivos.*' => 'nullable|file|max:10240'
        ]);

        DB::beginTransaction();
        try {
            $ejercicio = Ejercicio::where('id_ejercicio',$id)->firstOrFail();
            $ejercicio->update([
                'titulo' => $request->titulo,
                'descripcion' => $request->descripcion,
                'id_usuario' => $request->id_usuario,
                'id_grupo' => $request->id_grupo,
                'fecha_entrega' => $request->fecha_entrega,
                'puntaje_maximo' => $request->puntaje_maximo ?? $ejercicio->puntaje_maximo,
                'tipo' => $request->tipo ?? $ejercicio->tipo,
            ]);

            // Subir archivos nuevos al disco 'public'
            if ($request->hasFile('archivos')) {
                foreach ($request->file('archivos') as $file) {
                    $original = $file->getClientOriginalName();
                    $size = $file->getSize();
                    $ext = $file->getClientOriginalExtension();
                    $filename = Str::random(10) . '_' . time() . '.' . $ext;

                    $relativePath = 'ejercicios/'.$ejercicio->id_ejercicio.'/'.$filename;
                    Storage::disk('public')->putFileAs('ejercicios/'.$ejercicio->id_ejercicio, $file, $filename);

                    ArchivoEjercicio::create([
                        'id_ejercicio' => $ejercicio->id_ejercicio,
                        'nombre_archivo' => $original,
                        'ruta_archivo' => $relativePath,
                        'tipo_archivo' => $file->getClientMimeType(),
                        'tamano_bytes' => $size,
                        'fecha_subida' => Carbon::now()
                    ]);
                }
            }

            // Eliminar archivos marcados
            if ($request->has('archivos_borrar')) {
                foreach ($request->archivos_borrar as $id_arch) {
                    $archivo = ArchivoEjercicio::find($id_arch);
                    if ($archivo) {
                        if (Storage::disk('public')->exists($archivo->ruta_archivo)) {
                            Storage::disk('public')->delete($archivo->ruta_archivo);
                        }
                        $archivo->delete();
                    }
                }
            }

            // Enlaces existentes: actualizar
            if ($request->has('enlaces_existentes')) {
                foreach ($request->enlaces_existentes as $id_en => $enData) {
                    $enlace = EnlaceRecurso::find($id_en);
                    if ($enlace) {
                        $enlace->update([
                            'titulo_enlace' => $enData['titulo'] ?? $enlace->titulo_enlace,
                            'url' => $enData['url'] ?? $enlace->url,
                            'tipo_enlace' => $enData['tipo_enlace'] ?? $enlace->tipo_enlace,
                        ]);
                    }
                }
            }

            // Enlaces a borrar
            if ($request->has('enlaces_borrar')) {
                foreach ($request->enlaces_borrar as $id_en) {
                    $e = EnlaceRecurso::find($id_en);
                    if ($e) $e->delete();
                }
            }

            // Enlaces nuevos
            if ($request->has('enlaces')) {
                foreach ($request->enlaces as $en) {
                    if (!empty($en['url'])) {
                        EnlaceRecurso::create([
                            'tipo_recurso' => 'Ejercicio',
                            'id_recurso' => $ejercicio->id_ejercicio,
                            'tipo_enlace' => $en['tipo_enlace'] ?? 'Otro',
                            'titulo_enlace' => $en['titulo'] ?? null,
                            'url' => $en['url'],
                            'descripcion' => null,
                            'fecha_creacion' => Carbon::now()
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('ejercicios.index')->with('success','Ejercicio actualizado correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Error actualizando ejercicio: '.$e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $ejercicio = Ejercicio::where('id_ejercicio',$id)->firstOrFail();

        // eliminar archivos físicos y registros (usar disco 'public')
        $archivos = ArchivoEjercicio::where('id_ejercicio',$id)->get();
        foreach ($archivos as $a) {
            if (Storage::disk('public')->exists($a->ruta_archivo)) {
                Storage::disk('public')->delete($a->ruta_archivo);
            }
            $a->delete();
        }

        // eliminar enlaces
        EnlaceRecurso::where('tipo_recurso','Ejercicio')
            ->where('id_recurso',$id)
            ->delete();

        $ejercicio->delete();

        return redirect()->route('ejercicios.index')->with('success','Ejercicio eliminado.');
    }

    /**
     * Ver / descargar un archivo individual del ejercicio
     */
    public function archivo($ejercicioId, $archivoId)
    {
        $archivo = ArchivoEjercicio::where('id_archivo', $archivoId)
            ->where('id_ejercicio', $ejercicioId)
            ->firstOrFail();

        $ruta = $archivo->ruta_archivo; // por ejemplo: "ejercicios/5/mi_pdf.pdf"
        $path = Storage::disk('public')->path($ruta);

        if (!file_exists($path)) {
            abort(404, 'El archivo no existe en el servidor');
        }

        return response()->file($path);
        // Si quieres forzar descarga:
        // return response()->download($path, $archivo->nombre_archivo);
    }

    /**
     * Eliminar un archivo individual del ejercicio
     */
    public function eliminarArchivo($ejercicioId, $archivoId)
    {
        try {
            $archivo = ArchivoEjercicio::where('id_archivo', $archivoId)
                                      ->where('id_ejercicio', $ejercicioId)
                                      ->firstOrFail();

            if (Storage::disk('public')->exists($archivo->ruta_archivo)) {
                Storage::disk('public')->delete($archivo->ruta_archivo);
            }

            $archivo->delete();

            return redirect()->back()->with('success', 'Archivo eliminado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al eliminar el archivo: ' . $e->getMessage());
        }
    }

    /**
     * Eliminar un enlace individual del ejercicio
     */
    public function eliminarEnlace($ejercicioId, $enlaceId)
    {
        try {
            $enlace = EnlaceRecurso::where('id_enlace', $enlaceId)
                                   ->where('tipo_recurso', 'Ejercicio')
                                   ->where('id_recurso', $ejercicioId)
                                   ->firstOrFail();

            $enlace->delete();

            return redirect()->back()->with('success', 'Enlace eliminado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al eliminar el enlace: ' . $e->getMessage());
        }
    }
}
