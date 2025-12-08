{{-- resources/views/tareas/calificar.blade.php --}}
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Calificar Tareas — SISTEMA</title>

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Bootstrap + Icons + SweetAlert2 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    :root {
      --brand-1: #005BAC;
      --brand-2: #0077D6;
      --muted: #6c757d;
      --card-radius: 12px;
    }

    body {
      font-family: "Segoe UI", Roboto, Arial, sans-serif;
      background: #f6f8fa;
      margin: 0;
      color: #23303a;
    }

    .topbar {
      background: linear-gradient(90deg,var(--brand-1), var(--brand-2));
      color: #fff;
      padding: 12px 0;
      box-shadow: 0 4px 18px rgba(0,91,187,.08);
    }

    .container-main {
      max-width: 1200px;
      margin: 28px auto;
      padding: 0 16px;
    }

    .card-panel {
      background: #fff;
      border-radius: var(--card-radius);
      box-shadow: 0 10px 30px rgba(16,30,40,0.06);
      overflow: hidden;
      border: 1px solid rgba(0,0,0,0.03);
    }

    .card-header-panel {
      background: linear-gradient(90deg,var(--brand-1), var(--brand-2));
      color: #fff;
      padding: 14px 18px;
      font-weight: 700;
      display:flex;
      align-items:center;
      gap:12px;
    }

    .filters {
      padding: 14px 18px;
      border-bottom: 1px solid rgba(0,0,0,0.04);
      display:flex;
      gap:12px;
      align-items:center;
      flex-wrap:wrap;
    }

    .table-wrap { padding: 18px; }

    .grade-input {
      width:110px;
    }

    .btn-grade {
      background: linear-gradient(90deg,var(--brand-1),var(--brand-2));
      color:#fff;
      border: none;
      border-radius:8px;
    }

    .badge-status-pendiente { background:#ffc107; color:#212529; }
    .badge-status-aceptado { background:#28a745; color:#fff; }
    .badge-status-rechazado { background:#dc3545; color:#fff; }

    /* responsive */
    @media (max-width:768px) {
      .grade-input { width: 90px; }
      .filters { gap:8px; }
    }
  </style>
</head>
<body>

  <!-- Topbar -->
  <header class="topbar">
    <div class="container-main d-flex align-items-center">
      <img src="{{ asset('img/escuela.png') }}" alt="logo" style="height:36px; margin-right:12px; background:#fff; padding:4px; border-radius:6px;">
      <h4 class="mb-0" style="color:#fff">Calificar Tareas</h4>
    </div>
  </header>

  <main class="container-main">

    <div class="card-panel">
      <div class="card-header-panel">
        <i class="bi bi-journal-check" style="font-size:1.15rem;"></i> Calificar entregas
      </div>

      <!-- filtros -->
      <div class="filters">
        <form id="filtersForm" class="d-flex gap-2 align-items-center w-100" onsubmit="event.preventDefault(); loadTable();">
          <div class="d-flex gap-2 flex-grow-1">
            <select id="filterCurso" name="curso" class="form-select form-select-sm" style="width:220px;">
              <option value="">-- Todos los cursos --</option>
              @if(isset($cursos))
                @foreach($cursos as $curso)
                  <option value="{{ $curso->id }}">{{ $curso->nombre }}</option>
                @endforeach
              @endif
            </select>

            <select id="filterTarea" name="tarea" class="form-select form-select-sm" style="width:260px;">
              <option value="">-- Todas las tareas --</option>
              @if(isset($tareas))
                @foreach($tareas as $t)
                  <option value="{{ $t->id }}">{{ $t->titulo }}</option>
                @endforeach
              @endif
            </select>

            <input id="q" name="q" class="form-control form-control-sm" placeholder="Buscar alumno o correo">
          </div>

          <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary btn-sm" type="button" onclick="resetFilters()">Limpiar</button>
            <button class="btn btn-grade btn-sm" type="submit"><i class="bi bi-funnel-fill me-1"></i> Filtrar</button>
          </div>
        </form>
      </div>

      <!-- tabla -->
      <div class="table-wrap">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th style="width:40px"><input type="checkbox" id="checkAll"></th>
                <th>Alumno</th>
                <th>Curso / Tarea</th>
                <th>Envío</th>
                <th>Fecha</th>
                <th>Nota</th>
                <th>Estado</th>
                <th style="width:150px">Acciones</th>
              </tr>
            </thead>
            <tbody id="entregasBody">
              {{-- Ejemplo: el controlador debe pasar $entregas --}}
              @forelse($entregas ?? [] as $entrega)
                <tr data-id="{{ $entrega->id }}">
                  <td><input type="checkbox" class="rowCheck" value="{{ $entrega->id }}"></td>
                  <td>
                    <div><strong>{{ $entrega->alumno_nombre }}</strong></div>
                    <div class="text-muted small">{{ $entrega->alumno_correo }}</div>
                  </td>
                  <td>
                    <div>{{ $entrega->curso_nombre ?? '—' }}</div>
                    <div class="small text-muted">{{ $entrega->tarea_titulo ?? '—' }}</div>
                  </td>
                  <td>
                    @if($entrega->archivo_url)
                      <a href="{{ $entrega->archivo_url }}" target="_blank" class="btn btn-sm btn-outline-primary">Ver entrega</a>
                    @else
                      <span class="text-muted small">Sin archivo</span>
                    @endif
                  </td>
                  <td>{{ $entrega->created_at ? \Carbon\Carbon::parse($entrega->created_at)->format('Y-m-d H:i') : '—' }}</td>
                  <td>
                    <input type="number" min="0" max="100" step="0.1" class="form-control form-control-sm grade-input" name="nota_{{ $entrega->id }}" value="{{ $entrega->nota ?? '' }}">
                  </td>
                  <td>
                    @php $estado = $entrega->estado ?? 'Pendiente'; @endphp
                    <span class="badge {{ $estado == 'Pendiente' ? 'badge-status-pendiente' : ($estado=='Aprobado' ? 'badge-status-aceptado' : 'badge-status-rechazado') }}">
                      {{ $estado }}
                    </span>
                  </td>
                  <td>
                    <div class="d-flex gap-2">
                      <button class="btn btn-sm btn-outline-primary" onclick="openGradeModal({{ $entrega->id }})">
                        <i class="bi bi-pencil-square"></i> Calificar
                      </button>
                      <button class="btn btn-sm btn-success" onclick="quickSave({{ $entrega->id }})">
                        <i class="bi bi-save"></i> Guardar
                      </button>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="8" class="text-center text-muted">No hay entregas para calificar</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- bulk actions -->
        <div class="d-flex justify-content-between align-items-center mt-3">
          <div>
            <button class="btn btn-outline-danger btn-sm" id="bulkRejectBtn" onclick="bulkChangeStatus('Rechazado')">Marcar Rechazado</button>
            <button class="btn btn-outline-success btn-sm" id="bulkAcceptBtn" onclick="bulkChangeStatus('Aprobado')">Marcar Aprobado</button>
          </div>

          <div>
            <nav>
              {{-- Paginación si tienes --}}
              @if(isset($entregas) && method_exists($entregas,'links'))
                {{ $entregas->links() }}
              @endif
            </nav>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Modal calificar -->
  <div class="modal fade" id="gradeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form id="gradeForm">
          <div class="modal-header">
            <h5 class="modal-title"><i class="bi bi-pencil-square me-1"></i> Calificar entrega</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>

          <div class="modal-body">
            <input type="hidden" name="entrega_id" id="modal_entrega_id">
            <div class="mb-3">
              <label class="form-label">Alumno</label>
              <div id="modal_alumno" class="fw-semibold"></div>
            </div>

            <div class="mb-3">
              <label class="form-label">Nota (0-100)</label>
              <input type="number" step="0.1" min="0" max="100" class="form-control" name="nota" id="modal_nota" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Estado</label>
              <select name="estado" id="modal_estado" class="form-select">
                <option value="Pendiente">Pendiente</option>
                <option value="Aprobado">Aprobado</option>
                <option value="Rechazado">Rechazado</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Comentario (opcional)</label>
              <textarea name="comentario" id="modal_comentario" class="form-control" rows="3"></textarea>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn btn-grade"><i class="bi bi-save me-1"></i> Guardar calificación</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const gradeModalEl = document.getElementById('gradeModal');
    const gradeModal = new bootstrap.Modal(gradeModalEl);

    function resetFilters(){
      document.getElementById('filterCurso').value = '';
      document.getElementById('filterTarea').value = '';
      document.getElementById('q').value = '';
      loadTable();
    }

    // Abrir modal con datos (tú obtendrás datos reales del cliente/entrega)
    function openGradeModal(entregaId){
      // Opcional: hacer fetch a server para obtener datos detallados
      // Aquí extraemos valores desde la fila
      const row = document.querySelector(`tr[data-id='${entregaId}']`);
      if(!row) return;
      const alumno = row.querySelector('td:nth-child(2) strong')?.innerText || '';
      const notaInput = row.querySelector(`input[name="nota_${entregaId}"]`);
      const nota = notaInput ? notaInput.value : '';
      const estadoText = row.querySelector('td:nth-child(7) span')?.innerText || 'Pendiente';

      document.getElementById('modal_entrega_id').value = entregaId;
      document.getElementById('modal_alumno').innerText = alumno;
      document.getElementById('modal_nota').value = nota;
      document.getElementById('modal_estado').value = estadoText;
      document.getElementById('modal_comentario').value = '';

      gradeModal.show();
    }

    // Guardar calificación desde modal (AJAX)
    document.getElementById('gradeForm').addEventListener('submit', async function(e){
      e.preventDefault();
      const form = this;
      const fd = new FormData(form);
      const entrega_id = fd.get('entrega_id');

      // Mostrar loader
      const btn = form.querySelector('button[type="submit"]');
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Guardando...';

      try {
        const resp = await fetch(@json(route('tareas.calificar.guardar')), {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
          body: fd
        });

        if(resp.ok){
          // Actualizar fila en DOM (nota y estado)
          const data = await resp.json().catch(()=>null);
          const row = document.querySelector(`tr[data-id='${entrega_id}']`);
          if(row){
            const notaVal = fd.get('nota');
            row.querySelector(`input[name="nota_${entrega_id}"]`).value = notaVal;
            const estado = fd.get('estado');
            const badge = row.querySelector('td:nth-child(7) span');
            badge.innerText = estado;
            badge.className = 'badge ' + (estado === 'Pendiente' ? 'badge-status-pendiente' : (estado==='Aprobado' ? 'badge-status-aceptado' : 'badge-status-rechazado'));
          }
          gradeModal.hide();
          Swal.fire({ icon:'success', title:'Guardado', toast:true, position:'top-end', timer:1500, showConfirmButton:false });
        } else if(resp.status === 422){
          const j = await resp.json().catch(()=>null);
          const errs = j && j.errors ? Object.values(j.errors).flat().join('\\n') : 'Errores de validación';
          Swal.fire({ icon:'error', title:'Error', text: errs });
        } else {
          // fallback: enviar form clásico con un form oculto al servidor
          this.submit();
        }
      } catch(err){
        console.error(err);
        this.submit();
      } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-save me-1"></i> Guardar calificación';
      }
    });

    // Quick save (guardar nota desde la fila)
    async function quickSave(entregaId){
      const input = document.querySelector(`input[name="nota_${entregaId}"]`);
      if(!input) return;
      const nota = input.value;
      // Puedes validar nota aquí
      const fd = new FormData();
      fd.append('entrega_id', entregaId);
      fd.append('nota', nota);
      fd.append('_method','POST');
      try {
        const resp = await fetch(@json(route('tareas.calificar.guardar')), {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
          body: fd
        });
        if(resp.ok){
          Swal.fire({ icon:'success', title:'Guardado', toast:true, position:'top-end', timer:1200, showConfirmButton:false });
        } else {
          Swal.fire({ icon:'error', title:'Error al guardar' });
        }
      } catch(e){
        console.error(e);
        Swal.fire({ icon:'error', title:'Error de red' });
      }
    }

    // Bulk change status
    async function bulkChangeStatus(estado){
      const checks = Array.from(document.querySelectorAll('.rowCheck:checked')).map(i => i.value);
      if(!checks.length){ Swal.fire({ icon:'info', title:'Selecciona al menos una entrega' }); return; }

      const { value: confirmado } = await Swal.fire({
        title: 'Confirmar',
        text: `¿Cambiar estado a "${estado}" para ${checks.length} entregas?`,
        showCancelButton: true,
        confirmButtonText: 'Sí, confirmar'
      });
      if(!confirmado) return;

      const fd = new FormData();
      fd.append('ids', JSON.stringify(checks));
      fd.append('estado', estado);

      try {
        const resp = await fetch(@json(route('tareas.calificar.bulk')), {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
          body: fd
        });
        if(resp.ok){
          // actualizar badges
          checks.forEach(id => {
            const row = document.querySelector(`tr[data-id='${id}']`);
            if(row){
              const badge = row.querySelector('td:nth-child(7) span');
              badge.innerText = estado;
              badge.className = 'badge ' + (estado === 'Pendiente' ? 'badge-status-pendiente' : (estado==='Aprobado' ? 'badge-status-aceptado' : 'badge-status-rechazado'));
            }
          });
          Swal.fire({ icon:'success', title:'Actualizado', toast:true, position:'top-end', timer:1200, showConfirmButton:false });
        } else {
          Swal.fire({ icon:'error', title:'Error al actualizar' });
        }
      } catch(e){
        console.error(e);
        Swal.fire({ icon:'error', title:'Error de red' });
      }
    }

    // Check / uncheck all
    document.getElementById('checkAll')?.addEventListener('change', function(){
      const checked = this.checked;
      document.querySelectorAll('.rowCheck').forEach(cb => cb.checked = checked);
    });

    // Filtrado / recarga (implementa en backend o por ajax)
    async function loadTable(){
      // Este ejemplo asume filtrado en backend por query params; si quieres AJAX completa te la implemento.
      const curso = document.getElementById('filterCurso').value;
      const tarea = document.getElementById('filterTarea').value;
      const q = document.getElementById('q').value;
      const url = new URL(window.location.href);
      url.searchParams.set('curso', curso);
      url.searchParams.set('tarea', tarea);
      url.searchParams.set('q', q);
      window.location.href = url.toString(); // recarga usando backend
    }
  </script>
</body>
</html>
