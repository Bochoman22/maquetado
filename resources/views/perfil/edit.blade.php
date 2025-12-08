@extends('layouts.app')

@section('title','Configuración de Perfil')

@section('content')
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">Configuración de Perfil</h5>
        </div>

        <div class="card-body">
          <form method="POST" action="{{ route('perfil.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3 text-center">
              <label for="avatarPreview" class="d-block mb-2">Avatar actual</label>
              @if($user->avatar)
                <img id="avatarPreview" src="{{ asset('storage/' . $user->avatar) }}" alt="avatar" class="rounded-circle" style="width:120px;height:120px;object-fit:cover;">
              @else
                <img id="avatarPreview" src="{{ asset('images/default-avatar.png') }}" alt="avatar" class="rounded-circle" style="width:120px;height:120px;object-fit:cover;">
              @endif
            </div>

            <div class="mb-3">
              <label for="avatar" class="form-label">Subir nueva imagen (opcional)</label>
              <input class="form-control @error('avatar') is-invalid @enderror" type="file" id="avatar" name="avatar" accept="image/*">
              @error('avatar') <div class="invalid-feedback">{{ $message }}</div> @enderror
              <small class="text-muted">Tamaño máximo 2MB. Formatos: jpeg,png,gif,webp.</small>
            </div>

            <div class="mb-3">
              <label for="name" class="form-label">Nombre de usuario</label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
              @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
              <label for="description" class="form-label">Descripción</label>
              <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" maxlength="1000">{{ old('description', $user->description) }}</textarea>
              @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
              <small class="text-muted">Escribe algo sobre ti (máx. 1000 caracteres).</small>
            </div>

            <div class="d-flex justify-content-end gap-2">
              <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Cancelar</a>
              <button type="submit" class="btn btn-primary">Guardar cambios</button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

{{-- Preview JS --}}
@push('scripts')
<script>
document.getElementById('avatar')?.addEventListener('change', function(e){
  const file = e.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = function(ev){
    const img = document.getElementById('avatarPreview');
    if(img){
      img.src = ev.target.result;
    }
  }
  reader.readAsDataURL(file);
});
</script>
@endpush

@endsection
