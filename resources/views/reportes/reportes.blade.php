{{-- resources/views/reportes/reportes.blade.php --}}
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reportes - Sistema Escolar</title>

    <!-- Bootstrap 5 (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
      :root{
        --primary:#0d6efd;
        --muted:#6c757d;
        --card-radius:14px;
      }

      body{
        background: linear-gradient(180deg,#f6f9ff 0%, #eef4ff 60%);
        min-height:100vh;
        font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        color:#1f2937;
      }

      .topbar {
        background: linear-gradient(90deg,var(--primary), #0b5ed7);
        color: #fff;
        border-bottom-left-radius: 18px;
        border-bottom-right-radius: 18px;
        box-shadow: 0 8px 30px rgba(13,110,253,0.12);
      }

      .brand {
        font-weight:700;
        letter-spacing: .2px;
      }

      .page-title {
        font-weight:700;
        color:#0b2545;
      }

      .report-card {
        border-radius: var(--card-radius);
        transition: transform .18s ease, box-shadow .18s ease;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(27,40,62,0.06);
      }
      .report-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 42px rgba(27,40,62,0.12);
      }

      .report-media {
        height: 180px;
        background: linear-gradient(180deg, rgba(13,110,253,0.06), rgba(13,110,253,0.02));
        display:flex;
        align-items:center;
        justify-content:center;
        padding:16px;
      }

      .report-media img {
        max-height: 130px;
        opacity: .95;
      }

      .report-actions .btn {
        border-radius: 10px;
        padding-left:14px;
        padding-right:14px;
      }

      .filters .form-control, .filters .form-select {
        border-radius: 10px;
      }

      .preview-table thead th {
        background: linear-gradient(90deg, rgba(13,110,253,0.06), rgba(13,110,253,0.02));
        border: none;
        font-weight:600;
      }

      .preview-row {
        border-radius: 10px;
        transition: background .12s ease;
      }
      .preview-row:hover {
        background: rgba(13,110,253,0.02);
      }

      footer.site-foot {
        background: rgba(15,23,42,0.95);
        color: #fff;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
      }

      @media (max-width: 767px) {
        .report-media { height: 140px; }
      }
    </style>
</head>
<body>
    @include('partials.theme-toggle')

    <header class="topbar py-3 mb-4">
      <div class="container d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
          <a class="navbar-brand text-white brand d-flex align-items-center gap-2" href="{{ url('/') }}">
            <i class="bi bi-journal-text" style="font-size:1.45rem"></i>
            <span style="font-size:1.05rem">Sistema Escolar</span>
          </a>
          <div class="d-none d-md-block text-white-50 small">Panel de reportes — Exporta PDF / Excel rápidamente</div>
        </div>

        <div>
          <a class="btn btn-light btn-sm" href="{{ url('/') }}">
            <i class="bi bi-house-door-fill"></i> Inicio
          </a>
        </div>
      </div>
    </header>

<main class="container mb-5">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="page-title mb-0">Reportes</h1>
            <small class="text-muted">Genera y descarga listados en PDF o Excel</small>
        </div>

        <div class="text-end d-none d-sm-block">
            <a class="btn btn-outline-light text-primary border-0 shadow-sm" href="{{ route('index') }}" 
               style="background: #fff; border-radius: 10px;">
               <i class="bi bi-arrow-left-circle me-1"></i> Volver al panel
            </a>
        </div>
    </div>

    <div class="row gy-4">
        <!-- Cards -->
        <div class="col-lg-6">
            <div class="card report-card">
                <div class="report-media">
                    <img src="{{ asset('img/pdf.png') }}" alt="PDF report">
                </div>
                <div class="card-body">
                    <h5 class="mb-1">Reporte Usuarios (PDF)</h5>
                    <p class="text-muted small mb-3">Descarga un PDF con todos los usuarios filtrados según los parámetros.</p>

                    <div class="d-flex gap-2 report-actions">
                        <a class="btn btn-primary" href="{{ route('reports.users.pdf', request()->only(['rol','from','to'])) }}" role="button" data-bs-toggle="tooltip" data-bs-title="Descargar PDF"><i class="bi bi-file-earmark-pdf me-2"></i> Descargar PDF</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card report-card">
                <div class="report-media">
                    <img src="{{ asset('img/Excel.png') }}" alt="Excel report">
                </div>
                <div class="card-body">
                    <h5 class="mb-1">Reporte Usuarios (Excel)</h5>
                    <p class="text-muted small mb-3">Exporta la información a Excel para análisis y filtrado adicional.</p>

                    <div class="d-flex gap-2 report-actions">
                        <a class="btn btn-success" href="{{ route('reports.users.excel', request()->only(['rol','from','to'])) }}" data-bs-toggle="tooltip" data-bs-title="Descargar Excel"><i class="bi bi-file-earmark-spreadsheet me-2"></i> Descargar Excel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mt-4 mb-3">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end filters">
                <div class="col-md-4">
                    <label class="form-label">Rol</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                        <input type="text" name="rol" class="form-control" placeholder="Ej. Administrador" value="{{ request('rol') }}">
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Desde</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                        <input type="date" name="from" class="form-control" value="{{ request('from') }}">
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Hasta</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                        <input type="date" name="to" class="form-control" value="{{ request('to') }}">
                    </div>
                </div>

                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel-fill me-1"></i> Aplicar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Quick action buttons -->
    <div class="d-flex gap-2 flex-wrap mb-3">
        <a href="{{ route('reports.ejercicios.excel', request()->only(['tipo','from','to'])) }}" class="btn btn-success shadow-sm"><i class="bi bi-file-earmark-spreadsheet me-2"></i> Excel Ejercicios</a>
        <a href="{{ route('reports.ejercicios.pdf', request()->only(['tipo','from','to'])) }}" class="btn btn-primary shadow-sm"><i class="bi bi-file-earmark-pdf me-2"></i> PDF Ejercicios</a>

        <a href="{{ route('reports.examenes.excel', request()->only(['tipo','from','to'])) }}" class="btn btn-success shadow-sm"><i class="bi bi-file-earmark-spreadsheet me-2"></i> Excel Exámenes</a>
        <a href="{{ route('reports.examenes.pdf', request()->only(['tipo','from','to'])) }}" class="btn btn-primary shadow-sm"><i class="bi bi-file-earmark-pdf me-2"></i> PDF Exámenes</a>

        <a href="{{ route('reports.tareas.excel', request()->only(['from','to'])) }}" class="btn btn-success shadow-sm"><i class="bi bi-file-earmark-spreadsheet me-2"></i> Excel Tareas</a>
        <a href="{{ route('reports.tareas.pdf', request()->only(['from','to'])) }}" class="btn btn-primary shadow-sm"><i class="bi bi-file-earmark-pdf me-2"></i> PDF Tareas</a>
    </div>

    <!-- Preview table -->
    @if(isset($users) && $users->count())
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-3">Vista previa de usuarios</h5>
                <div class="table-responsive">
                    <table class="table table-sm align-middle preview-table">
                        <thead>
                            <tr>
                                <th style="width:64px">ID</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Creado</th>
                                <th>Rol</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $u)
                                <tr class="preview-row">
                                    <td><span class="badge bg-primary">{{ $u->id }}</span></td>
                                    <td class="fw-semibold">{{ $u->name ?? ($u->nombre ?? $u->nombre_completo ?? '-') }}</td>
                                    <td class="text-muted">{{ $u->email ?? ($u->correo ?? '-') }}</td>
                                    <td class="text-muted">{{ optional($u->created_at)->format('Y-m-d') }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            {{ $u->role_name ?? ($u->role->nombre ?? ($u->id_rol ?? '-')) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Paginación si aplica --}}
                @if(method_exists($users, 'links'))
                    <div class="mt-3">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
    @endif

</main>

<footer class="site-foot py-3">
    <div class="container text-center text-white small">
        © {{ date('Y') }} Sistema Escolar — Hecho con <i class="bi bi-heart-fill text-danger"></i>
    </div>
</footer>

<!-- Bootstrap JS (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Inicializar tooltips de bootstrap
  document.addEventListener('DOMContentLoaded', function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(function (el) {
      new bootstrap.Tooltip(el);
    });
  });
</script>

</body>
</html>
