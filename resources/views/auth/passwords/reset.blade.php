@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Restablecer contraseña</h3>

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
    </div>
  @endif

  <form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div class="mb-3">
      <label for="email" class="form-label">Correo</label>
      <input id="email" type="email" name="email" class="form-control" value="{{ $email ?? '' }}" required>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Nueva contraseña</label>
      <input id="password" type="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
      <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
    </div>

    <button class="btn btn-primary">Actualizar contraseña</button>
  </form>
</div>
@endsection
