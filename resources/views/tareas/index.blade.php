<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Tareas — Sistema Escolar</title>

  <!-- Bootstrap + icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <style>
    :root{ --azul: #0d6efd; --azul-dark: #0b5ed7; --bg: #eef3fa; }
    body { background: var(--bg); font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; }
    .navbar-brand { font-weight: 700; letter-spacing: .2px; }
    .topbar { background: linear-gradient(90deg, var(--azul), var(--azul-dark)); color: #fff; }
    .page-title { font-weight: 700; color: #0b3b8a; }
    .card-task { border-radius: 14px; box-shadow: 0 8px 24px rgba(11,78,215,0.08); transition: transform .15s ease, box-shadow .15s ease; overflow: hidden; }
    .card-task:hover { transform: translateY(-6px); box-shadow: 0 14px 30px rgba(11,78,215,0.12); }
    .task-head { background: linear-gradient(90deg, rgba(13,110,253,0.08), rgba(11,78,215,0.06)); padding: 14px 18px; border-bottom: 1px solid rgba(13,110,253,0.06); }
    .btn-azul { background-color: var(--azul); color: #fff; border-radius: 10px; padding: 8px 12px; border: none; }
    .btn-azul:hover { background-color: var(--azul-dark); }
    .chip { background: rgba(13,110,253,0.08); color: var(--azul); padding: 6px 10px; border-radius: 999px; font-weight: 600; font-size: .85rem; }
    .file-thumb { width: 130px; height: 86px; object-fit: cover; border-radius: 8px; border: 1px solid rgba(0,0,0,0.06); }
    .small-muted { color: #6c757d; font-size: .9rem; }
    .no-files { color: #9aa7c7; font-style: italic; }
    .task-actions .btn { border-radius: 8px; }
  </style>
</head>
<body>
  @include('partials.theme-toggle')

<nav class="navbar navbar-expand-lg topbar shadow-sm">
  <div class="container">
    <a class="navbar-brand text-white" href="{{ url('/index') }}">
      <i class="bi bi-journal-text"></i> SISTEMA ESCOLAR
    </a>

    <div class="ms-auto d-flex gap-2">
      <i class="bi bi-plus-circle-fill text-primary"></i> <span class="text-primary">Nueva tarea</span>
      <a href="{{ url('/index') }}" class="btn btn-outline-light btn-sm">
        <i class="bi bi-house"></i> Inicio
      </a>
    </div>
  </div>
</nav>

<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="page-title mb-1">Tareas registradas</h2>
      <div class="small-muted">Aquí puedes ver las tareas creadas, archivos y enlaces asociados.</div>
    </div>

    <div>
      <i class="bi bi-plus-lg me-1"></i> Crear tarea
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if($tareas->count() === 0)
    <div class="alert alert-info">No hay tareas. <a href="{{ route('tareas.create') }}" class="fw-bold">Crear una ahora</a></div>
  @endif

  <div class="row g-4">
    @foreach($tareas as $t)
      <div class="col-md-6">
        <div class="card card-task">
          <div class="task-head d-flex justify-content-between align-items-center">
            <div>
              <div class="d-flex align-items-center gap-2">
                <span class="chip">{{ DB::table('grupos')->where('id_grupo',$t->id_grupo)->value('nombre_grupo') ?? 'Sin grupo' }}</span>
                <h5 class="mb-0 ms-2">{{ $t->titulo }}</h5>
              </div>
              <div class="small-muted mt-1">Creada: {{ $t->fecha_asignacion ? \Carbon\Carbon::parse($t->fecha_asignacion)->format('d/m/Y H:i') : '—' }}</div>
            </div>

            <div class="text-end">
              <div class="small-muted">Entrega</div>
              <div class="fw-bold">{{ $t->fecha_entrega ? \Carbon\Carbon::parse($t->fecha_entrega)->format('d/m/Y - H:i') : '—' }}</div>

              <div class="mt-2 task-actions">
                <!-- EDITAR: usamos URL basada en path /tareas/{id}/editar para compatibilidad -->
                <a href="{{ url('/tareas/'.$t->id_tarea.'/editar') }}" class="btn btn-sm btn-outline-secondary me-1" title="Editar" data-bs-toggle="tooltip" data-bs-placement="top">
                  <i class="bi bi-pencil"></i>
                </a>

                <!-- Eliminar -->
                <form action="{{ route('tareas.destroy', $t->id_tarea) }}" method="POST" class="d-inline-block" onsubmit="return confirmDelete(event)">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar" data-bs-toggle="tooltip" data-bs-placement="top">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </div>
            </div>
          </div>

          <div class="card-body">
            <p class="mb-2">{{ \Illuminate\Support\Str::limit($t->descripcion, 220) }}</p>

            <div class="d-flex gap-3 flex-wrap align-items-start">
              {{-- Archivos --}}
              <div>
                <strong>Archivos</strong>
                <div class="d-flex gap-2 flex-wrap mt-2">
                  @php
                    $archivos = $t->archivos ?? collect();
                  @endphp

                  @forelse($archivos as $a)
                    @php
                      $isImage = \Illuminate\Support\Str::startsWith($a->tipo_archivo, 'image/');
                      $isPdf = \Illuminate\Support\Str::contains($a->tipo_archivo, 'pdf');
                      $urlPublic = Storage::disk('public')->url($a->ruta_archivo);
                    @endphp

                    <div class="text-center">
                      @if($isImage)
                        <a href="#" class="preview-file" data-type="image" data-url="{{ $urlPublic }}" data-name="{{ $a->nombre_archivo }}">
                          <img src="{{ $urlPublic }}" alt="{{ $a->nombre_archivo }}" class="file-thumb">
                        </a>
                        <div class="small-muted mt-1" style="max-width:130px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ \Illuminate\Support\Str::limit($a->nombre_archivo,22) }}</div>
                      @elseif($isPdf)
                        <a href="#" class="preview-file d-inline-block text-decoration-none" data-type="pdf" data-url="{{ $urlPublic }}" data-name="{{ $a->nombre_archivo }}">
                          <div class="file-thumb d-flex align-items-center justify-content-center bg-white">
                            <i class="bi bi-file-earmark-pdf fs-1 text-danger"></i>
                          </div>
                        </a>
                        <div class="small-muted mt-1" style="max-width:130px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ \Illuminate\Support\Str::limit($a->nombre_archivo,22) }}</div>
                      @else
                        <div class="file-thumb d-flex align-items-center justify-content-center bg-light">
                          <i class="bi bi-file-earmark-text fs-2 text-secondary"></i>
                        </div>
                        <div class="small-muted mt-1" style="max-width:130px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                          <a href="{{ route('tareas.archivo', [$t->id_tarea, $a->id_archivo]) }}" class="text-decoration-none">{{ \Illuminate\Support\Str::limit($a->nombre_archivo,24) }}</a>
                        </div>
                      @endif

                      <div class="mt-1 text-center">
                        <a href="{{ route('tareas.archivo', [$t->id_tarea, $a->id_archivo]) }}" class="btn btn-sm btn-outline-primary mt-1" title="Abrir/Descargar">
                          <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                      </div>
                    </div>
                  @empty
                    <div class="no-files small-muted">Sin archivos</div>
                  @endforelse
                </div>
              </div>

              {{-- Enlaces --}}
              <div>
                <strong>Enlaces</strong>
                <div class="mt-2">
                  @php
                    $enlaces = \DB::table('enlaces_recursos')->where('tipo_recurso','Tarea')->where('id_recurso', $t->id_tarea)->get();
                  @endphp

                  @if($enlaces->count())
                    <ul class="mb-0">
                      @foreach($enlaces as $e)
                        <li><a href="{{ $e->url }}" target="_blank" class="text-decoration-none"><i class="bi bi-link-45deg me-1"></i>{{ $e->titulo_enlace }}</a></li>
                      @endforeach
                    </ul>
                  @else
                    <div class="no-files small-muted">Sin enlaces</div>
                  @endif
                </div>
              </div>
            </div>

            <div class="mt-3 d-flex justify-content-between align-items-center">
              <div class="small-muted">Creador: {{ \DB::table('usuarios')->where('id', $t->id_usuario)->value('nombre') ?? '—' }}</div>
              <div></div>
            </div>
          </div> <!-- card-body -->
        </div> <!-- card -->
      </div>
    @endforeach
  </div>

  <div class="mt-4 d-flex justify-content-center">
    {{ $tareas->links() }}
  </div>
</div>

<!-- Modal preview (image/pdf) -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="previewTitle" class="modal-title">Vista previa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body p-0" style="min-height:60vh;">
        <div id="previewContainer" class="w-100 h-100 d-flex align-items-center justify-content-center bg-dark">
          <!-- Content injected by JS -->
        </div>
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
<script>
  document.addEventListener('DOMContentLoaded', function(){
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(function (el) { return new bootstrap.Tooltip(el) })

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

        previewContainer.innerHTML = ''; // limpiar
        previewTitle.textContent = name;
        previewDownload.href = url;

        if (type === 'image') {
          const img = document.createElement('img');
          img.src = url;
          img.alt = name;
          img.style.maxWidth = '100%';
          img.style.maxHeight = '80vh';
          img.className = 'img-fluid';
          previewContainer.appendChild(img);
        } else if (type === 'pdf') {
          const iframe = document.createElement('iframe');
          iframe.src = url;
          iframe.style.width = '100%';
          iframe.style.height = '80vh';
          iframe.frameBorder = 0;
          previewContainer.appendChild(iframe);
        } else {
          const a = document.createElement('a');
          a.href = url;
          a.target = '_blank';
          a.textContent = 'Abrir archivo en nueva pestaña';
          a.className = 'btn btn-light';
          previewContainer.appendChild(a);
        }

        previewModal.show();
      });
    });
  });

  function confirmDelete(e){
    return confirm('¿Estás seguro que deseas eliminar esta tarea? Esta acción no se puede deshacer.');
  }
</script>

</body>
</html>
