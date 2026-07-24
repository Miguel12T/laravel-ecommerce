@extends('layouts.admin')

@section('content')
  <h1>Datos del rol: {{ $rol->name }}</h1>
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
            <h4>Datos registrados</h4>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-4">
              <div class="form-group">
                <label for="name" class="form-label">Nombre del rol</label>
                <p>
                  <i class="bi bi-shield-lock-fill"></i>
                  {{ $rol->name }}
                </p>
              </div>
            </div>
            <div class="col-6">
              <div class="form-group">
                <label for="name" class="form-label">Fecha y hora del registro</label>
                <p>
                  <i class="bi bi-clock"></i>
                  {{ $rol->created_at }}
                </p>
              </div>
            </div>
            <div class="col-12">
              <div class="form-group">
                <a href="{{ url('/admin/roles')}}" class="btn btn-secondary">Volver</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection()
