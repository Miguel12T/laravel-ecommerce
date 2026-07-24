@extends('layouts.admin')

@section('content')
  <h1>Modificar rol: {{ $rol->name }}</h1>
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
            <h4>Llene los campos del formulario</h4>
        </div>
        <div class="card-body">
          <form action="{{ url("admin/roles/{$rol->id}") }}" method="POST">
            @method('PUT')
            @csrf
            <div class="row">
              <div class="col-12">
                <div class="form-group">
                  <label for="name" class="form-label">Nombre del rol *</label>
                  <div class="input-group">
                    <span class="input-group-text pt-0">
                      <i class="bi bi-shield-lock-fill"></i>
                    </span>
                    <input
                      type        = "text"
                      id          = "name"
                      name        = "name"
                      value       = "{{ $rol->name }}"
                      placeholder = "Ingrese el nombre del rol"
                      class       = "form-control @error('name') is-invalid @enderror"
                    >
                    @error('name')
                      <div class="invalid-feedback" role="alert">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group">
                  <a href="{{ url('/admin/roles')}}" class="btn btn-secondary">Cancelar</a>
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
