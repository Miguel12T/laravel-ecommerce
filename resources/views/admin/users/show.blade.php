@extends('layouts.admin')

@section('content')
  <h1>Datos del usuario: {{ $user->name }}</h1>
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
            <h4>Datos registrados</h4>
        </div>
        <div class="card-body">
          <form action="{{ url('admin/users/create') }}" method="POST">
            @csrf
            <div class="row">
              <div class="col-3">
                <div class="form-group">
                  <label for="name" class="form-label">Rol</label>
                  <div class="input-group">
                    <p>
                      <i class="bi bi-shield-check"></i> {{ $user->roles->pluck('name')->implode(', ') }}
                    </p>
                  </div>
                </div>
              </div>
              <div class="col-3">
                <div class="form-group">
                  <label for="name" class="form-label">Nombre</label>
                  <div class="input-group">
                    <p>
                      <i class="bi bi-person-badge-fill"></i> {{ $user->name }}
                    </p>
                  </div>
                </div>
              </div>
              <div class="col-3">
                <div class="form-group">
                  <label for="name" class="form-label">Correo Electronico</label>
                  <div class="input-group">
                    <p>
                      <i class="bi bi-envelope-fill"></i> {{ $user->email }}
                    </p>
                  </div>
                </div>
              </div>
              <div class="col-3">
                <div class="form-group">
                  <label for="name" class="form-label">Fecha y hora del registro</label>
                  <p>
                    <i class="bi bi-clock"></i> {{ $user->created_at }}
                  </p>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group">
                  <a href="{{ url('/admin/users')}}" class="btn btn-secondary">Volver</a>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection()
