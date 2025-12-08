<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Exámenes (vista 1)</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <style>
    :root{ --azul:#0d6efd; --azul-dark:#0b5ed7; --bg:#eef3fa; }
    body { background:var(--bg); font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial; }
    .topbar { background: linear-gradient(90deg,var(--azul),var(--azul-dark)); color:#fff; }
    .page-title{ font-weight:700; color:#0b3b8a; }
    .card-task{ border-radius:14px; box-shadow:0 8px 24px rgba(11,78,215,0.08); overflow:hidden;}
    .task-head { background: linear-gradient(90deg, rgba(13,110,253,0.08), rgba(11,78,215,0.06)); padding:14px 18px; border-bottom:1px solid rgba(13,110,253,0.06); }
    .chip { background: rgba(13,110,253,0.08); color:var(--azul); padding:6px 10px; border-radius:999px; font-weight:600; }
    .no-files{ color:#9aa7c7; font-style:italic; }
    .action-btns .btn { min-width:40px; }
  </style>
</head>
<body>

<nav class="navbar topbar">
  <div class="container">
    <a class="navbar-brand text-white" href="{{ url('/index') }}">
      <i class="bi bi-journal-text"></i> SISTEMA ESCOLAR
    </a>
    <div class="ms-auto">
      <a href="{{ url('/index') }}" class="btn btn-outline-light btn-sm">
        <i class="bi bi-house"></i> Inicio
      </a>
    </div>
  </div>
</nav>

<main class="container my-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="page-title mb-1">Exámenes (lista 1)</h2>
      <div class="text-muted">Vista nueva con edición rápida desde la misma página.</div>
    </div>

    <div>
      <a href="{{ route('examenes.crear') }}" class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i> Crear examen
      </a>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if($examenes->count() === 0)
    <div class="alert alert-info">
      No hay exámenes registrados.
    </div>
  @endif

  <div class="row g-4">
    @foreach($examenes as $e)
      <div class="col-md-6">
        <div class="card card-task">
          <div class="task-head d-flex justify-content-between align-items-center">
            <div>
              <div class="d-flex align-items-center gap-2">
                <span class="chip">{{ optional($e->grupo)->nombre_grupo ?? 'Sin grupo' }}</span>
                <h5 class="mb-0 ms-2">{{ $e->titulo }}</h5>
              </div>
              <div class="small text-muted mt-1">
                Creado:
                {{ $e->fecha_asignacion
                    ? \Carbon\Carbon::parse($e->fecha_asignacion)->format('d/m/Y H:i')
                    : ($e->fecha_inicio
                        ? \Carbon\Carbon::parse($e->fecha_inicio)->format('d/m/Y H:i')
                        : '—') }}
              </div>
            </div>

            <div class="text-end">
              <div class="small text-muted">Entrega</div>
              <div class="fw-bold">
                {{ $e->fecha_entrega
                    ? \Carbon\Carbon::parse($e->fecha_entrega)->format('d/m/Y - H:i')
                    : ($e->fecha_fin
                        ? \Carbon\Carbon::parse($e->fecha_fin)->format('d/m/Y - H:i')
                        : '—') }}
              </div>
            </div>
          </div>

          <div class="card-body">
            <p class="mb-3">
              {{ \Illuminate\Support\Str::limit($e->descripcion, 180) }}
            </p>

            <div class="d-flex justify-content-between align-items-center">
              <small class="text-muted">
                Creador: {{ optional($e->profesor)->nombre ?? '—' }}
              </small>

              <div class="d-flex gap-2 action-btns">
                <!-- Ver -->
                <a href="{{ route('examenes.show', $e->id_examen) }}"
                   class="btn btn-sm btn-outline-secondary"
                   title="Ver examen">
                  <i class="bi bi-eye"></i>
                </a>

                <!-- Calificar (ver entregas de este examen) -->
                <a href="{{ route('examenes.entregas', $e->id_examen) }}"
                   class="btn btn-sm btn-outline-success"
                   title="Calificar entregas">
                  <i class="bi bi-clipboard-check"></i>
                </a>

                <!-- Edición rápida -->
                <button type="button"
                        class="btn btn-sm btn-primary btn-edit-exam1"
                        title="Editar rápido"
                        data-action="{{ route('examenes.update', $e->id_examen) }}"
                        data-titulo="{{ e($e->titulo) }}"
                        data-descripcion="{{ e($e->descripcion) }}"
                        data-fecha-entrega="{{ $e->fecha_entrega ? \Carbon\Carbon::parse($e->fecha_entrega)->format('Y-m-d\TH:i') : '' }}">
                  <i class="bi bi-pencil"></i>
                </button>

                <!-- Eliminar -->
                <form action="{{ route('examenes.destroy', $e->id_examen) }}"
                      method="POST"
                      onsubmit="return confirm('¿Seguro que deseas eliminar este examen?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit"
                          class="btn btn-sm btn-outline-danger"
                          title="Eliminar examen">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </div>
            </div>

          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div class="mt-4 d-flex justify-content-center">
    {{ $examenes->links() }}
  </div>

</main>

<!-- MODAL EDICIÓN RÁPIDA -->
<div class="modal fade" id="editExamenModal1" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form id="quickEditForm1" method="POST">
        @csrf
        @method('PUT')

        <div class="modal-header">
          <h5 class="modal-title">Editar examen</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" class="form-control" id="editTitulo1" name="titulo" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea class="form-control" id="editDescripcion1" name="descripcion" rows="4"></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Fecha de entrega</label>
            <input type="datetime-local" class="form-control" id="editFechaEntrega1" name="fecha_entrega">
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Guardar cambios
          </button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Cancelar
          </button>
        </div>

      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const modalEl1 = document.getElementById('editExamenModal1');
  const modal1 = new bootstrap.Modal(modalEl1);
  const form1 = document.getElementById('quickEditForm1');

  const inputTitulo1 = document.getElementById('editTitulo1');
  const inputDescripcion1 = document.getElementById('editDescripcion1');
  const inputFechaEntrega1 = document.getElementById('editFechaEntrega1');

  document.querySelectorAll('.btn-edit-exam1').forEach(btn => {
    btn.addEventListener('click', function () {
      const action = this.dataset.action;
      const titulo = this.dataset.titulo || '';
      const descripcion = this.dataset.descripcion || '';
      const fechaEntrega = this.dataset.fechaEntrega || '';

      form1.action = action;
      inputTitulo1.value = titulo;
      inputDescripcion1.value = descripcion;
      inputFechaEntrega1.value = fechaEntrega;

      modal1.show();
    });
  });
});
</script>

</body>
</html>
