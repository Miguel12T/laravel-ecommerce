@extends('layouts.admin')

@section('content')
  <h1>Ajustes del sistema</h1>
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
            <h4>Configuraciones del Sistema</h4>
        </div>
        <div class="card-body">
          <form action="{{ url('/admin/config/create') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
              <div class="col-md-12">
                <div class="row">
                  <div class="col-6">
                    <div class="form-group">
                      <label for="nombre" class="form-label">Nombre *</label>
                      <div class="input-group">
                        <span class="input-group-text pt-0">
                          <i class="bi bi-building"></i>
                        </span>
                        <input
                          required
                          type        = "text"
                          name        = "nombre"
                          id          = "nombre"
                          value       = "{{ old('nombre', $ajuste->nombre ?? '') }}"
                          placeholder = "Nombre de la empresa"
                          class       = "form-control @error('nombre') is-invalid @enderror"
                        >
                        @error('nombre')
                          <div class="invalid-feedback" role="alert">
                            {{ $message }}
                          </div>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="form-group">
                      <label for="descripcion" class="form-label">Descripcion *</label>
                      <div class="input-group">
                        <span class="input-group-text pt-0">
                          <i class="bi bi-tag"></i>
                        </span>
                        <input
                          required
                          type        = "text"
                          name        = "descripcion"
                          id          = "descripcion"
                          value       = "{{ old('descripcion', $ajuste->descripcion ?? '') }}"
                          placeholder = "Breve descripcion de la empresa"
                          class       = "form-control @error('descripcion') is-invalid @enderror"
                        >
                        @error('descripcion')
                          <div class="invalid-feedback" role="alert">
                            {{ $message }}
                          </div>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="form-group">
                      <label for="sucursal" class="form-label">Sucursal *</label>
                      <div class="input-group">
                        <span class="input-group-text pt-0">
                          <i class="bi bi-shop"></i>
                        </span>
                        <input
                          required
                          type        = "text"
                          name        = "sucursal"
                          id          = "sucursal"
                          value       = "{{ old('sucursal', $ajuste->sucursal ?? '') }}"
                          placeholder = "Ej: Sucursal Principal"
                          class       = "form-control @error('sucursal') is-invalid @enderror"
                        >
                        @error('sucursal')
                          <div class="invalid-feedback" role="alert">
                            {{ $message }}
                          </div>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="form-group">
                      <label for="direccion" class="form-label">Direccion *</label>
                      <div class="input-group">
                        <span class="input-group-text pt-0">
                          <i class="bi bi-geo-alt"></i>
                        </span>
                        <textarea
                          required
                          type        = "text"
                          name        = "direccion"
                          id          = "direccion"
                          rows        = "1"
                          placeholder = "Ej: Calle Falsa 123, Ciudad, Pais"
                          class       = "form-control @error('direccion') is-invalid @enderror"
                        >{{ old('direccion', $ajuste->direccion ?? '') }}</textarea>
                        @error('direccion')
                          <div class="invalid-feedback" role="alert">
                            {{ $message }}
                          </div>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="form-group">
                      <label for="telefonos" class="form-label">Telefonos *</label>
                      <div class="input-group">
                        <span class="input-group-text pt-0">
                          <i class="bi bi-telephone"></i>
                        </span>
                        <input
                          required
                          type        = "text"
                          name        = "telefonos"
                          id          = "telefonos"
                          value       = "{{ old('telefonos', $ajuste->telefonos ?? '') }}"
                          placeholder = "Ej: +1234567890, +0987654321"
                          class       = "form-control @error('telefonos') is-invalid @enderror"
                        >
                        @error('telefonos')
                          <div class="invalid-feedback" role="alert">
                            {{ $message }}
                          </div>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="form-group">
                      <label for="email" class="form-label">Email *</label>
                      <div class="input-group">
                        <span class="input-group-text pt-0">
                          <i class="bi bi-envelope"></i>
                        </span>
                        <input
                          required
                          type        = "email"
                          name        = "email"
                          id          = "email"
                          value       = "{{ old('email', $ajuste->email ?? '') }}"
                          placeholder = "Ej: info@miempresa.com"
                          class       = "form-control @error('email') is-invalid @enderror"
                        >
                        @error('email')
                          <div class="invalid-feedback" role="alert">
                            {{ $message }}
                          </div>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="form-group">
                      <label for="divisa" class="form-label">Divisa *</label>
                      <div class="input-group">
                        <span class="input-group-text pt-0">
                          <i class="bi bi-currency-dollar"></i>
                        </span>
                        <select
                          name  = "divisa"
                          id    = "divisa"
                          class = "form-control @error('divisa') is-invalid @enderror"
                        >
                          <option value="">-- Seleccione una divisa --</option>
                          @foreach($divisas as $divisa)
                            <option
                              value="{{ $divisa['symbol'] }}"
                              {{ old('divisa', $ajuste->divisa ?? '') == $divisa['symbol'] ? 'selected' : '' }}
                            >
                              {{ $divisa['name'] }} ({{ $divisa['symbol'] }})
                            </option>
                          @endforeach
                        </select>
                        @error('divisa')
                          <div class="invalid-feedback" role="alert">
                            {{ $message }}
                          </div>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="form-group">
                      <label for="pagina_web" class="form-label">Pagina Web</label>
                      <div class="input-group">
                        <span class="input-group-text pt-0">
                          <i class="bi bi-globe"></i>
                        </span>
                        <input
                          type        = "text"
                          name        = "pagina_web"
                          id          = "pagina_web"
                          value       = "{{ old('pagina_web', $ajuste->pagina_web ?? '') }}"
                          placeholder = "Ej: https://www.miempresa.com"
                          class       = "form-control @error('pagina_web') is-invalid @enderror"
                        >
                        @error('pagina_web')
                          <div class="invalid-feedback" role="alert">
                            {{ $message }}
                          </div>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="form-group">
                      <label for="logo" class="form-label">Logo @if (!isset($ajuste) || !$ajuste->logo) * @endif</label>
                      <div class="input-group">
                        <span class="input-group-text pt-0">
                          <i class="bi bi-image"></i>
                        </span>
                        <input
                          @if (!isset($ajuste) || !$ajuste->logo) required @endif
                          type     = "file"
                          name     = "logo"
                          id       = "logo"
                          accept   = "image/*"
                          onchange = "mostrar_imagen_logo(event)"
                          class    = "form-control @error('logo') is-invalid @enderror"
                        >
                        @error('logo')
                          <div class="invalid-feedback" role="alert">
                            {{ $message }}
                          </div>
                        @enderror
                      </div>
                    </div>
                    @if (isset($ajuste) && $ajuste->logo)
                      <img
                        id    = "imagen_logo_preview"
                        style = "max-width: 200px; margin-top: 10px"
                        class = "mb-2"
                        src   = "{{ asset('storage/' . $ajuste->logo) }}"
                      >
                    @else
                      <img
                        id    = "imagen_logo_preview"
                        style = "max-width: 200px; margin-top: 10px"
                        class = "mb-2"
                        >
                    @endif
                    <script>
                      const mostrar_imagen_logo = e => document.getElementById('imagen_logo_preview').src = URL.createObjectURL(e.target.files[0]);
                    </script>
                  </div>
                  <div class="col-6">
                    <div class="form-group">
                      <label for="imagen_login" class="form-label">Imagen de Login @if (!isset($ajuste) || !$ajuste->imagen_login) * @endif</label>
                      <div class="input-group">
                        <span class="input-group-text pt-0">
                          <i class="bi bi-camera"></i>
                        </span>
                        <input
                          @if (!isset($ajuste) || !$ajuste->imagen_login) required @endif
                          type     = "file"
                          name     = "imagen_login"
                          id       = "imagen_login"
                          accept   = "image/*"
                          onchange = "mostrar_imagen_login(event)"
                          class    = "form-control @error('imagen_login') is-invalid @enderror"
                        >
                        @error('imagen_login')
                          <div class="invalid-feedback" role="alert">
                            {{ $message }}
                          </div>
                        @enderror
                      </div>
                    </div>
                    @if (isset($ajuste) && $ajuste->imagen_login)
                      <img
                        id    = "imagen_login_preview"
                        style = "max-width: 200px; margin-top: 10px"
                        class = "mb-2"
                        src   = "{{ asset('storage/' . $ajuste->imagen_login) }}"
                      >
                    @else
                      <img
                        id    = "imagen_login_preview"
                        style = "max-width: 200px; margin-top: 10px"
                        class = "mb-2"
                      >
                    @endif
                    <script>
                      const mostrar_imagen_login = e => document.getElementById('imagen_login_preview').src = URL.createObjectURL(e.target.files[0]);
                    </script>
                  </div>
                </div>
                <div class="row">
                  <div class="col-12">
                    <div class="form-group">
                      <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i>
                        Guardar Cambios
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection()
