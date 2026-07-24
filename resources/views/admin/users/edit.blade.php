@extends('layouts.admin')

@section('content')
  <h1>Modificar los datos del usuario: {{ $user->name }}</h1>
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
            <h4>Llene los campos del formulario</h4>
        </div>
        <div class="card-body">
          <form action="{{ url("admin/users/{$user->id}") }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="name" class="form-label">Roles *</label>
                  <div class="input-group">
                    <span class="input-group-text pt-0">
                      <i class="bi bi-shield-check"></i>
                    </span>
                    <select
                      required
                      name  = "rol"
                      id    = "rol"
                      class = "form-control"
                    >
                      <option value="">Seleccione un rol...</option>
                      @foreach ($roles as $rol)
                        @if (!($rol->name == 'SUPER ADMIN'))
                          <option value="{{ $rol->name }}"
                            {{ old('rol', $user->roles->pluck('name')->implode(', ')) == $rol->name ? 'selected' : '' }}
                          >
                            {{ $rol->name }}
                          </option>
                        @endif
                      @endforeach
                    </select>
                    @error('rol')
                      <div class="invalid-feedback" role="alert">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <label for="name" class="form-label">Nombre *</label>
                  <div class="input-group">
                    <span class="input-group-text pt-0">
                      <i class="bi bi-person-badge-fill"></i>
                    </span>
                    <input
                      type        = "text"
                      id          = "name"
                      name        = "name"
                      value       = "{{ old('name', $user->name) }}"
                      placeholder = "Nombre del usuario"
                      class       = "form-control @error('name') is-invalid @enderror"
                    >
                    @error('name')
                      <div class="invalid-feedback" role="alert">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <label for="name" class="form-label">Correo Electronico *</label>
                  <div class="input-group">
                    <span class="input-group-text pt-0">
                      <i class="bi bi-envelope-fill"></i>
                    </span>
                    <input
                      type        = "email"
                      id          = "email"
                      name        = "email"
                      value       = "{{ old('email', $user->email) }}"
                      placeholder = "ejemplo@correo.com"
                      class       = "form-control @error('email') is-invalid @enderror"
                    >
                    @error('email')
                      <div class="invalid-feedback" role="alert">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <label for="name" class="form-label">Contraseña</label>
                  <div class="input-group">
                    <span class="input-group-text pt-0">
                      <i class="bi bi-lock-fill"></i>
                    </span>
                    <input
                      type  = "password"
                      id    = "password"
                      name  = "password"
                      value = "{{ old('password') }}"
                      class = "form-control @error('password') is-invalid @enderror"
                    >
                    @error('password')
                      <div class="invalid-feedback" role="alert">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <label for="name" class="form-label">Confirmar Contraseña *</label>
                  <div class="input-group">
                    <span class="input-group-text pt-0">
                      <i class="bi bi-lock-fill"></i>
                    </span>
                    <input
                      type  = "password"
                      id    = "password_confirmation"
                      name  = "password_confirmation"
                      value = "{{ old('password') }}"
                      class = "form-control @error('password_confirmation') is-invalid @enderror"
                    >
                    @error('password_confirmation')
                      <div class="invalid-feedback" role="alert">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group">
                  <a href="{{ url('/admin/users')}}" class="btn btn-secondary">Cancelar</a>
                  <button type="submit" class="btn btn-success">Actualizar</button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection()
