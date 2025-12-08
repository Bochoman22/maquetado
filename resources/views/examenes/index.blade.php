<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Exámenes</title>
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
    .file-thumb{ width:130px; height:86px; object-fit:cover; border-radius:8px; border:1px solid rgba(0,0,0,0.06); }
    .no-files{ color:#9aa7c7; font-style:italic; }
    .action-btns .btn { min-width:40px; }
  </style>
</head>
<body>
  @include('partials.theme-toggle')
<nav class="navbar topbar">
  <div class="container">
    <a class="navbar-brand text-white" href="{{ url('/index') }}"><i class="bi bi-journal-text"></i> SISTEMA ESCOLAR</a>
    <div class="ms-auto">
      <a href="{{ url('/index') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-house"></i> Inicio</a>
    </div>
  </div>
</nav>

<main class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="page-title mb-1">Exámenes</h2>
      <div class="text-muted">Lista de exámenes y recursos asociados.</div>
    </div>

    <div>
      <a href="{{ route('examenes.crear') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i> Crear examen</a>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if($examenes->count() === 0)
    <div class="alert alert-info">No hay exámenes. <a href="{{ route('examenes.crear') }}" class="fw-bold">Crear uno ahora</a></div>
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
              <div class="small text-muted mt-1">Creada: {{ $e->fecha_asignacion ? \Carbon\Carbon::parse($e->fecha_asignacion)->format('d/m/Y H:i') : ($e->fecha_inicio ? \Carbon\Carbon::parse($e->fecha_inicio)->format('d/m/Y H:i') : '—') }}</div>
            </div>

            <div class="text-end">
              <div class="small text-muted">Entrega</div>
              <div class="fw-bold">{{ $e->fecha_entrega ? \Carbon\Carbon::parse($e->fecha_entrega)->format('d/m/Y - H:i') : ($e->fecha_fin ? \Carbon\Carbon::parse($e->fecha_fin)->format('d/m/Y - H:i') : '—') }}</div>
            </div>
          </div>

          <div class="card-body">
            <p class="mb-2">{{ \Illuminate\Support\Str::limit($e->descripcion, 220) }}</p>

            <div class="d-flex gap-3 flex-wrap align-items-start">
              <div>
                <strong>Archivos</strong>
                <div class="d-flex gap-2 flex-wrap mt-2">
                  @forelse($e->archivos as $a)
                    @php
                      $isImage = Str::startsWith($a->tipo_archivo,'image/');
                      $isPdf = Str::contains($a->tipo_archivo,'pdf');
                      $url = Storage::disk('public')->url($a->ruta_archivo);
                    @endphp
                    <div class="text-center">
                      @if($isImage)
                        <a href="#" class="preview-file" data-type="image" data-url="{{ $url }}" data-name="{{ $a->nombre_archivo }}">
                          <img src="{{ $url }}" class="file-thumb" alt="{{ $a->nombre_archivo }}">
                        </a>
                      @elseif($isPdf)
                        <a href="#" class="preview-file" data-type="pdf" data-url="{{ $url }}" data-name="{{ $a->nombre_archivo }}">
                          <div class="file-thumb d-flex align-items-center justify-content-center bg-white"><i class="bi bi-file-earmark-pdf fs-1 text-danger"></i></div>
                        </a>
                      @else
                        <div class="file-thumb d-flex align-items-center justify-content-center bg-light"><i class="bi bi-file-earmark-text fs-2"></i></div>
                      @endif
                      <div class="small text-muted mt-1">{{ Str::limit($a->nombre_archivo,22) }}</div>
                      <div class="mt-1">
                        <a href="{{ route('examenes.archivo', [$e->id_examen, $a->id_archivo]) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-box-arrow-up-right"></i></a>
                      </div>
                    </div>
                  @empty
                    <div class="no-files text-muted">Sin archivos</div>
                  @endforelse
                </div>
              </div>

              <div>
                <strong>Enlaces</strong>
                <div class="mt-2">
                  @if($e->enlaces->count())
                    <ul class="mb-0">
                      @foreach($e->enlaces as $ln)
                        <li><a href="{{ $ln->url }}" target="_blank"><i class="bi bi-link-45deg me-1"></i>{{ $ln->titulo_enlace ?? $ln->url }}</a></li>
                      @endforeach
                    </ul>
                  @else
                    <div class="no-files text-muted">Sin enlaces</div>
                  @endif
                </div>
              </div>
            </div>

            <div class="mt-3 d-flex justify-content-between align-items-center">
              <div class="text-muted">Creador: {{ optional($e->profesor)->nombre ?? '—' }}</div>

              <div class="d-flex align-items-center gap-2 action-btns">
                <!-- Ver -->
                <a href="{{ route('examenes.show', $e->id_examen) }}" class="btn btn-sm btn-outline-secondary" title="Ver">
                  <i class="bi bi-eye"></i>
                </a>

                <!-- Editar -->
                <a href="{{ route('examenes.editar', $e->id_examen) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                  <i class="bi bi-pencil-square"></i>
                </a>

                <!-- Eliminar (form con confirmación JS) -->
                <form action="{{ route('examenes.destroy', $e->id_examen) }}" method="POST" class="m-0 p-0 d-inline-block" onsubmit="return confirmarEliminar(event)">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                    <i class="bi bi-trash-fill"></i>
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

<!-- Modal preview -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="previewTitle" class="modal-title">Vista previa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-0" style="min-height:60vh;">
        <div id="previewContainer" class="w-100 h-100 d-flex align-items-center justify-content-center bg-dark"></div>
      </div>
      <div class="modal-footer">
        <a id="previewDownload" class="btn btn-primary" href="#" target="_blank"><i class="bi bi-download"></i> Descargar</a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function(){
  // Preview modal logic
  const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
  const previewContainer = document.getElementById('previewContainer');
  const previewTitle = document.getElementById('previewTitle');
  const previewDownload = document.getElementById('previewDownload');

  document.querySelectorAll('.preview-file').forEach(el => {
    el.addEventListener('click', function(e){
      e.preventDefault();
      const type = this.dataset.type;
      const url = this.dataset.url;
      const name = this.dataset.name || 'archivo';

      previewContainer.innerHTML = '';
      previewTitle.textContent = name;
      previewDownload.href = url;

      if (type === 'image') {
        const img = document.createElement('img');
        img.src = url; img.alt = name;
        img.style.maxWidth = '100%'; img.style.maxHeight = '80vh'; img.className = 'img-fluid';
        previewContainer.appendChild(img);
      } else if (type === 'pdf') {
        const iframe = document.createElement('iframe');
        iframe.src = url; iframe.style.width = '100%'; iframe.style.height = '80vh'; iframe.frameBorder = 0;
        previewContainer.appendChild(iframe);
      } else {
        const a = document.createElement('a');
        a.href = url; a.target = '_blank'; a.textContent = 'Abrir archivo en nueva pestaña'; a.className = 'btn btn-light';
        previewContainer.appendChild(a);
      }

      previewModal.show();
    });
  });
});

// Confirmación antes de eliminar
function confirmarEliminar(event) {
  event.preventDefault();
  const form = event.target.tagName === 'FORM' ? event.target : event.target.closest('form');

  Swal.fire({
    title: "¿Eliminar examen?",
    text: "Esta acción eliminará archivos, enlaces y el registro del examen. ¿Deseas continuar?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Sí, eliminar",
    cancelButtonText: "Cancelar"
  }).then((result) => {
    if (result.isConfirmed) {
      // enviar el formulario
      form.submit();
    }
  });

  return false;
}
</script>
</body>
</html>
