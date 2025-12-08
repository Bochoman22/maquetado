<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Ejercicios - Sistema Escolar</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  
  <style>
    :root{
      --azul: #0d6efd;
      --azul-dark: #0b5ed7;
      --bg: #eef3fa;
    }
    body { background: var(--bg); font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial; }
    .navbar-custom { background: linear-gradient(90deg, var(--azul), var(--azul-dark)); }
    .page-title { font-weight: 700; color: #0b3b8a; }
    .card-task { border-radius: 14px; box-shadow: 0 8px 24px rgba(11,78,215,0.08); overflow: hidden; transition: transform .15s ease, box-shadow .15s ease; }
    .card-task:hover { transform: translateY(-6px); box-shadow: 0 14px 30px rgba(11,78,215,0.12); }
    .task-head { background: linear-gradient(90deg, rgba(13,110,253,0.08), rgba(11,78,215,0.06)); padding: 14px 18px; border-bottom: 1px solid rgba(13,110,253,0.06); }
    .chip { background: rgba(13,110,253,0.08); color: var(--azul); padding: 6px 10px; border-radius:999px; font-weight:600; font-size:.85rem; }
    .file-thumb { width:130px; height:86px; object-fit:cover; border-radius:8px; border:1px solid rgba(0,0,0,0.06); }
    .small-muted { color:#6c757d; font-size:.9rem; }
    .no-files { color:#9aa7c7; font-style:italic; }
    .btn-azul { background-color: var(--azul); color: #fff; border-radius:10px; padding:8px 12px; border:none; }
    .btn-azul:hover { background-color: var(--azul-dark); color:#fff; }
    .file-item { position: relative; }
    .btn-delete-file { position: absolute; top: -8px; right: -8px; width: 24px; height: 24px; padding: 0; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #dc3545; color: white; border: 2px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.2); }
    .btn-delete-file:hover { background: #bb2d3b; color: white; }
  </style>
</head>
<body>
  @include('partials.theme-toggle')

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom fixed-top shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center text-white" href="{{ url('/index') }}">
      <div class="logo-bg">
        <img src="{{ asset('img/escuela.png') }}" alt="Logo" style="height:40px;">
      </div>
      <span class="ms-2">SISTEMA ESCOLAR</span>
    </a>

    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item"><a class="nav-link text-white" href="{{ url('/index') }}"><i class="bi bi-house-door-fill"></i> Inicio</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="{{ url('/usuario') }}"><i class="bi bi-people-fill"></i> Usuarios</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white" href="#" id="tareasDropdown" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-journal-text"></i> Tareas
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="{{ url('/tareas/calificar') }}">Calificar tarea</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right"></i> Cerrar sesión
              </a>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main content -->
<main class="main-content container" style="padding-top:100px;">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h3 page-title">Ejercicios</h1>
      <p class="text-muted mb-0">Lista de ejercicios asignados.</p>
    </div>
    <div>
      <a href="{{ route('ejercicios.crear') }}" class="btn btn-azul">
        <i class="bi bi-plus-lg me-1"></i> Crear Ejercicio
      </a>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger">
      {{ $errors->first() }}
    </div>
  @endif

  @if($ejercicios->count())
    <div class="row g-4">
      @foreach($ejercicios as $ej)
        <div class="col-md-6">
          <div class="card card-task">
            <div class="task-head d-flex justify-content-between align-items-center">
              <div>
                <div class="d-flex align-items-center gap-2">
                  @php
                    $nombreGrupo = \DB::table('grupos')->where('id_grupo', $ej->id_grupo)->value('nombre_grupo');
                  @endphp
                  <span class="chip">{{ $nombreGrupo ?? 'Sin grupo' }}</span>
                  <h5 class="mb-0 ms-2">{{ $ej->titulo }}</h5>
                </div>
                <div class="small-muted mt-1">
                  Creado: {{ $ej->fecha_asignacion ? \Carbon\Carbon::parse($ej->fecha_asignacion)->format('d/m/Y H:i') : '—' }}
                </div>
              </div>

              <div class="text-end">
                <div class="small-muted">Entrega</div>
                <div class="fw-bold">{{ $ej->fecha_entrega ? \Carbon\Carbon::parse($ej->fecha_entrega)->format('d/m/Y - H:i') : '—' }}</div>

                <div class="mt-2 d-flex justify-content-end gap-1">
                  <!-- EDITAR (vista completa) -->
                  <a href="{{ route('ejercicios.editar', $ej->id_ejercicio) }}"
                     class="btn btn-sm btn-outline-secondary"
                     title="Editar ejercicio">
                    <i class="bi bi-pencil-square"></i>
                  </a>

                  <!-- EDICIÓN RÁPIDA (modal) -->
                  <button type="button"
                          class="btn btn-sm btn-primary btn-edit-ejercicio"
                          title="Edición rápida"
                          data-action="{{ route('ejercicios.actualizar', $ej->id_ejercicio) }}"
                          data-titulo="{{ e($ej->titulo) }}"
                          data-descripcion="{{ e($ej->descripcion) }}"
                          data-fecha-asignacion="{{ $ej->fecha_asignacion ? \Carbon\Carbon::parse($ej->fecha_asignacion)->format('Y-m-d\TH:i') : '' }}"
                          data-fecha-entrega="{{ $ej->fecha_entrega ? \Carbon\Carbon::parse($ej->fecha_entrega)->format('Y-m-d\TH:i') : '' }}"
                          data-tipo="{{ e($ej->tipo ?? '') }}"
                          data-id-usuario="{{ $ej->id_usuario }}"
                          data-id-grupo="{{ $ej->id_grupo }}">
                    <i class="bi bi-pencil"></i>
                  </button>

                  <!-- ELIMINAR -->
                  <form action="{{ route('ejercicios.eliminar', $ej->id_ejercicio) }}"
                        method="POST"
                        class="d-inline-block"
                        onsubmit="return confirm('¿Eliminar ejercicio?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="btn btn-sm btn-outline-danger"
                            title="Eliminar">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </div>
              </div>
            </div>

            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start">
                <div style="flex:1;">
                  <p class="mb-2">{{ \Illuminate\Support\Str::limit($ej->descripcion, 220) }}</p>

                  <div class="d-flex gap-3 flex-wrap align-items-start">
                    {{-- Archivos --}}
                    <div>
                      <strong>Archivos</strong>
                      <div class="d-flex gap-2 flex-wrap mt-2">
                        @php
                          $archivos = \DB::table('archivos_ejercicio')->where('id_ejercicio', $ej->id_ejercicio)->get();
                        @endphp

                        @forelse($archivos as $a)
                          @php
                            $isImage = \Illuminate\Support\Str::startsWith($a->tipo_archivo, 'image/');
                            $isPdf = \Illuminate\Support\Str::contains($a->tipo_archivo, 'pdf');
                            $previewUrl = route('ejercicios.archivo', [$ej->id_ejercicio, $a->id_archivo]);
                          @endphp

                          <div class="text-center file-item">
                            {{-- Botón eliminar archivo --}}
                            <form action="{{ route('ejercicios.archivo.eliminar', [$ej->id_ejercicio, $a->id_archivo]) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('¿Eliminar este archivo?');"
                                  style="display:inline;">
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="btn btn-delete-file" title="Eliminar archivo">
                                <i class="bi bi-x"></i>
                              </button>
                            </form>

                            @if($isImage)
                              <a href="#"
                                 class="preview-file"
                                 data-type="image"
                                 data-url="{{ $previewUrl }}"
                                 data-name="{{ $a->nombre_archivo }}">
                                <img src="{{ $previewUrl }}" alt="{{ $a->nombre_archivo }}" class="file-thumb">
                              </a>
                              <div class="small-muted mt-1" style="max-width:130px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                {{ \Illuminate\Support\Str::limit($a->nombre_archivo,22) }}
                              </div>

                            @elseif($isPdf)
                              <a href="#"
                                 class="preview-file d-inline-block text-decoration-none"
                                 data-type="pdf"
                                 data-url="{{ $previewUrl }}"
                                 data-name="{{ $a->nombre_archivo }}">
                                <div class="file-thumb d-flex align-items-center justify-content-center bg-white">
                                  <i class="bi bi-file-earmark-pdf fs-1 text-danger"></i>
                                </div>
                              </a>
                              <div class="small-muted mt-1" style="max-width:130px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                {{ \Illuminate\Support\Str::limit($a->nombre_archivo,22) }}
                              </div>

                            @else
                              <div class="file-thumb d-flex align-items-center justify-content-center bg-light">
                                <i class="bi bi-file-earmark-text fs-2 text-secondary"></i>
                              </div>
                              <div class="small-muted mt-1" style="max-width:130px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                <a href="{{ $previewUrl }}" target="_blank" class="text-decoration-none">
                                  {{ \Illuminate\Support\Str::limit($a->nombre_archivo,24) }}
                                </a>
                              </div>
                            @endif

                            <div class="mt-1 text-center">
                              <a href="{{ $previewUrl }}" 
                                 class="btn btn-sm btn-outline-primary mt-1" 
                                 title="Abrir/Descargar" target="_blank">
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
                          $enlaces = \DB::table('enlaces_recursos')
                            ->where('tipo_recurso', 'Ejercicio')
                            ->where('id_recurso', $ej->id_ejercicio)
                            ->get();
                        @endphp

                        @if($enlaces->count())
                          <ul class="mb-0 list-unstyled">
                            @foreach($enlaces as $e)
                              <li class="d-flex align-items-center gap-2 mb-1">
                                <a href="{{ $e->url }}" target="_blank" class="text-decoration-none flex-grow-1">
                                  <i class="bi bi-link-45deg me-1"></i>{{ $e->titulo_enlace }}
                                </a>
                                <form action="{{ route('ejercicios.enlace.eliminar', [$ej->id_ejercicio, $e->id_enlace]) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('¿Eliminar este enlace?');"
                                      style="display:inline;">
                                  @csrf
                                  @method('DELETE')
                                  <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar enlace">
                                    <i class="bi bi-trash"></i>
                                  </button>
                                </form>
                              </li>
                            @endforeach
                          </ul>
                        @else
                          <div class="no-files small-muted">Sin enlaces</div>
                        @endif
                      </div>
                    </div>
                  </div>

                  <div class="mt-3 small-muted">
                    Creador: {{ \DB::table('usuarios')->where('id',$ej->id_usuario)->value('nombre') ?? '—' }}
                    @if($ej->tipo)
                      <span class="badge bg-info ms-2">{{ $ej->tipo }}</span>
                    @endif
                  </div>
                </div>

                <div class="text-end ms-3">
                  {{-- Aquí podrías agregar más acciones si quieres --}}
                </div>
              </div>
            </div> <!-- card-body -->
          </div> <!-- card -->
        </div>
      @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
      {{ $ejercicios->links() }}
    </div>
  @else
    <div class="card">
      <div class="card-body text-center">
        <p class="mb-0 text-muted">No hay ejercicios aún. Crea uno nuevo.</p>
        <a href="{{ route('ejercicios.crear') }}" class="btn btn-azul mt-2">
          <i class="bi bi-plus-lg me-1"></i> Crear ejercicio
        </a>
      </div>
    </div>
  @endif
</main>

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
        <a id="previewDownload" class="btn btn-primary" href="#" target="_blank">
          <i class="bi bi-download"></i> Descargar
        </a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL EDICIÓN RÁPIDA DE EJERCICIO -->
<div class="modal fade" id="editEjercicioModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form id="quickEditEjercicioForm" method="POST">
        @csrf
        @method('PUT')

        <div class="modal-header">
          <h5 class="modal-title">Editar ejercicio</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="id_usuario" id="editIdUsuario">
          <input type="hidden" name="id_grupo" id="editIdGrupo">

          <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" id="editTitulo" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" id="editDescripcion" class="form-control" rows="4"></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Fecha de asignación</label>
            <input type="datetime-local" name="fecha_asignacion" id="editFechaAsignacion" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">Fecha de entrega</label>
            <input type="datetime-local" name="fecha_entrega" id="editFechaEntrega" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">Tipo</label>
            <input type="text" name="tipo" id="editTipo" class="form-control">
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Guardar cambios
          </button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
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

        previewContainer.innerHTML = '';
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

    // === EDICIÓN RÁPIDA DE EJERCICIO ===
    const editModalEl = document.getElementById('editEjercicioModal');
    const editModal = new bootstrap.Modal(editModalEl);
    const quickEditForm = document.getElementById('quickEditEjercicioForm');

    const inputTitulo = document.getElementById('editTitulo');
    const inputDescripcion = document.getElementById('editDescripcion');
    const inputFechaAsignacion = document.getElementById('editFechaAsignacion');
    const inputFechaEntrega = document.getElementById('editFechaEntrega');
    const inputTipo = document.getElementById('editTipo');
    const inputIdUsuario = document.getElementById('editIdUsuario');
    const inputIdGrupo = document.getElementById('editIdGrupo');

    document.querySelectorAll('.btn-edit-ejercicio').forEach(btn => {
      btn.addEventListener('click', function(){
        const action = this.dataset.action;
        const titulo = this.dataset.titulo || '';
        const descripcion = this.dataset.descripcion || '';
        const fechaAsignacion = this.dataset.fechaAsignacion || '';
        const fechaEntrega = this.dataset.fechaEntrega || '';
        const tipo = this.dataset.tipo || '';
        const idUsuario = this.dataset.idUsuario || '';
        const idGrupo = this.dataset.idGrupo || '';

        quickEditForm.action = action;
        inputTitulo.value = titulo;
        inputDescripcion.value = descripcion;
        inputFechaAsignacion.value = fechaAsignacion;
        inputFechaEntrega.value = fechaEntrega;
        inputTipo.value = tipo;
        inputIdUsuario.value = idUsuario;
        inputIdGrupo.value = idGrupo;

        editModal.show();
      });
    });
  });
</script>

</body>
</html>
