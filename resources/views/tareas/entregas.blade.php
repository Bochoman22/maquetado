@extends('layouts.app')

@section('content')
<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h3 class="mb-0">Entregas: {{ $tarea->titulo ?? 'Tarea' }}</h3>
      <div class="small text-muted">Lista de entregas de los alumnos</div>
    </div>
    <a href="{{ route('tareas.index') }}" class="btn btn-outline-secondary">Volver</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="list-group">
    @forelse($entregas as $ent)
      <div class="list-group-item d-flex justify-content-between align-items-start">
        <div>
          <strong>{{ $ent->nombre }} {{ $ent->apepaterno }} {{ $ent->apematerno }}</strong>
          <div class="small text-muted">Entregado: {{ $ent->fecha_entrega ? \Carbon\Carbon::parse($ent->fecha_entrega)->format('d/m/Y H:i') : '—' }}</div>
          <div class="mt-2">{{ \Illuminate\Support\Str::limit($ent->respuesta_texto, 220) }}</div>

          @php
            // archivos asociados (si existen)
            $archs = DB::table('archivos_entrega_tarea')->where('id_entrega', $ent->id_entrega)->get();
          @endphp
          @if($archs->count())
            <div class="mt-2">
              @foreach($archs as $a)
                <a href="{{ asset('storage/'.$a->ruta_archivo) }}" target="_blank" class="me-2 small text-decoration-none">
                  <i class="bi bi-file-earmark"></i> {{ \Illuminate\Support\Str::limit($a->nombre_archivo, 30) }}
                </a>
              @endforeach
            </div>
          @endif
        </div>

        <div class="text-end">
          <div class="mb-2">
            @if($ent->calificacion !== null)
              <span class="badge bg-success">Calif.: {{ $ent->calificacion }}</span>
            @else
              <span class="badge bg-secondary">Sin calificar</span>
            @endif
          </div>

          <div class="d-flex gap-2">
            <!-- Botón calificar -->
            <button class="btn btn-sm btn-primary btn-open-grade"
                    data-bs-toggle="modal"
                    data-bs-target="#gradeModal"
                    data-id="{{ $ent->id_entrega }}"
                    data-nombre="{{ $ent->nombre }} {{ $ent->apepaterno }}"
                    data-calificacion="{{ $ent->calificacion ?? '' }}"
                    data-cal-ortografia="{{ $ent->calificacion_ortografia ?? '' }}"
                    data-cal-caligrafia="{{ $ent->calificacion_caligrafia ?? '' }}"
                    data-retro="{{ $ent->retroalimentacion ?? '' }}">
              <i class="bi bi-check2-circle"></i> Calificar
            </button>

            <!-- Ver entrega en nueva pestaña -->
            <a href="{{ route('tareas.entrega.ver', ['tarea' => $tarea->id_tarea, 'entrega' => $ent->id_entrega] ?? '#') }}" class="btn btn-sm btn-outline-secondary" target="_blank">Ver</a>
          </div>
        </div>
      </div>
    @empty
      <div class="list-group-item">No hay entregas para esta tarea.</div>
    @endforelse
  </div>

  <div class="mt-4">
    {{ $entregas->links() }}
  </div>
</div>

<!-- Modal de calificación -->
<div class="modal fade" id="gradeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form id="gradeForm" method="POST" action="">
        @csrf
        <div class="modal-header">
          <h5 id="gradeModalTitle" class="modal-title">Calificar entrega</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="grade_entrega_id" name="entrega_id" value="">

          <div class="row">
            <div class="col-md-4 mb-3">
              <label for="calificacion" class="form-label">Calificación (0-100)</label>
              <input type="number" min="0" max="100" step="0.1" name="calificacion" id="calificacion" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
              <label for="calificacion_ortografia" class="form-label">Ortografía (0-100)</label>
              <input type="number" min="0" max="100" step="0.1" name="calificacion_ortografia" id="calificacion_ortografia" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
              <label for="calificacion_caligrafia" class="form-label">Caligrafía (0-100)</label>
              <input type="number" min="0" max="100" step="0.1" name="calificacion_caligrafia" id="calificacion_caligrafia" class="form-control">
            </div>
          </div>

          <div class="mb-3">
            <label for="retroalimentacion" class="form-label">Comentarios / Retroalimentación</label>
            <textarea name="retroalimentacion" id="retroalimentacion" rows="4" class="form-control"></textarea>
          </div>

          <div class="mb-3">
            <label for="motivo_cambio" class="form-label">Motivo (si editas una calificación existente)</label>
            <input type="text" name="motivo_cambio" id="motivo_cambio" class="form-control" maxlength="200">
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-success">Guardar calificación</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var gradeModal = document.getElementById('gradeModal');

  gradeModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var id = button.getAttribute('data-id');
    var nombre = button.getAttribute('data-nombre') || 'Entrega';
    var cal = button.getAttribute('data-calificacion') || '';
    var calOrt = button.getAttribute('data-cal-ortografia') || '';
    var calCal = button.getAttribute('data-cal-caligrafia') || '';
    var retro = button.getAttribute('data-retro') || '';

    document.getElementById('gradeModalTitle').textContent = 'Calificar: ' + nombre;
    document.getElementById('grade_entrega_id').value = id;
    document.getElementById('calificacion').value = cal;
    document.getElementById('calificacion_ortografia').value = calOrt;
    document.getElementById('calificacion_caligrafia').value = calCal;
    document.getElementById('retroalimentacion').value = retro;

    var form = document.getElementById('gradeForm');
    form.action = '/entregas/' + id + '/calificar';
  });
});
</script>
@endsection
