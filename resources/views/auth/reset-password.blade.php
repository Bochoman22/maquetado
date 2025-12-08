{{-- resources/views/auth/reset-password.blade.php --}}
@extends('layouts.app')

@section('title','Restablecer contraseña')

@section('content')
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-7">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white"><h5 class="mb-0"><i class="bi bi-key-fill"></i> Restablecer contraseña</h5></div>
        <div class="card-body">
          @if($errors->any())
            <div class="alert alert-danger"><ul class="mb-0 small">@foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach</ul></div>
          @endif

            <form method="POST" action="{{ url('/reset-password') }}">
            @csrf
            <input type="hidden" name="token" value="{{ old('token', request('token')) }}">
            <div class="mb-3">
              <label class="form-label fw-bold">Correo</label>
              <input type="email" name="email" value="{{ old('email', request('email')) }}" class="form-control" required>
            </div>

            <div class="mb-3 position-relative">
              <label class="form-label fw-bold">Nueva contraseña</label>
              <div class="input-group">
                <input type="password" name="password" id="password" class="form-control" required>
                <button type="button" class="btn btn-outline-secondary" id="togglePass" style="position:absolute; right:6px; top:6px;">
                  <i class="bi bi-eye-slash" id="toggleIcon"></i>
                </button>
              </div>
              <small class="text-muted">6-12 caracteres, al menos una mayúscula, número y símbolo.</small>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold">Confirmar contraseña</label>
              <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <div class="d-flex justify-content-between">
              <a href="{{ route('login') }}" class="btn btn-outline-secondary">Cancelar</a>
              <button class="btn btn-success" type="submit"><i class="bi bi-check-circle"></i> Restablecer</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  const t = document.getElementById('togglePass');
  const pass = document.getElementById('password');
  const icon = document.getElementById('toggleIcon');
  if (!t || !pass) return;
  t.addEventListener('click', function(){
    if (pass.type === 'password') { pass.type = 'text'; icon.classList.replace('bi-eye-slash','bi-eye'); }
    else { pass.type = 'password'; icon.classList.replace('bi-eye','bi-eye-slash'); }
  });
});
</script>
@endsection
