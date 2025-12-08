{{-- resources/views/auth/forgot-password.blade.php --}}
@extends('layouts.app')

@section('title', 'Recuperación de contraseña')

@section('content')
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-primary text-white rounded-top-4 py-3">
          <h4 class="mb-0 d-flex align-items-center">
            <i class="bi bi-shield-lock-fill me-2"></i>
            Recuperación de contraseña
          </h4>
        </div>

        <div class="card-body p-4">

          {{-- Mensaje de estado --}}
          @if(session('status'))
            <div class="alert alert-success rounded-3">
              <i class="bi bi-check-circle-fill me-2"></i> {{ session('status') }}
            </div>
          @endif

          {{-- Errores --}}
          @if($errors->any())
            <div class="alert alert-danger rounded-3">
              <h6 class="fw-bold mb-2"><i class="bi bi-exclamation-triangle-fill"></i> Verifica la información:</h6>
              <ul class="small mb-0">
                @foreach($errors->all() as $err)
                  <li>{{ $err }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <p class="text-muted mb-4">
            Ingresa tu correo electrónico y te enviaremos un enlace seguro para restablecer tu contraseña.
          </p>

          {{-- FORMULARIO --}}
          <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-4">
              <label class="form-label fw-semibold">Correo electrónico</label>
              <div class="input-group input-group-lg">
                <span class="input-group-text bg-light">
                  <i class="bi bi-envelope-fill text-primary"></i>
                </span>
                <input 
                  type="email" 
                  name="correo" 
                  value="{{ old('correo') }}" 
                  class="form-control" 
                  placeholder="ejemplo@correo.com"
                  required 
                  autocomplete="email"
                />
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
              <a href="{{ route('login') }}" class="btn btn-outline-secondary px-4">
                <i class="bi bi-arrow-left-circle me-1"></i>
                Regresar al inicio de sesión
              </a>

              <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-send-check-fill me-1"></i>
                Enviar enlace
              </button>
            </div>
          </form>

          <hr class="my-4">

          <p class="text-muted small mb-0">
            Si no recibes el correo en unos minutos, revisa tu carpeta de spam o comunícate con el administrador del sistema.
          </p>

        </div>
      </div>

    </div>
  </div>
</div>
@endsection
