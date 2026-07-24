@extends('layouts.admin')

@section('content')
  <h1>Categoria: {{ $categorie->nombre }}</h1>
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
                <label for="nombre" class="form-label">Nombre</label>
                <div class="input-group">
                  <p>
                    <i class="bi bi-tag"></i>
                    {{ $categorie->nombre }}
                  </p>
                </div>
              </div>
            </div>
            <div class="col-4">
              <div class="form-group">
                <label for="name" class="form-label">Slug</label>
                <div class="input-group">
                  <p>
                    <i class="bi bi-link-45deg"></i>
                    {{ $categorie->slug }}
                  </p>
                </div>
              </div>
            </div>
            <div class="col-4">
                <div class="form-group">
                  <label for="name" class="form-label">Fecha y hora del registro</label>
                  <p>
                    <i class="bi bi-clock"></i> {{ $categorie->created_at }}
                  </p>
                </div>
              </div>
            <div class="col-12">
              <div class="form-group">
                <label for="name" class="form-label">Descripcion</label>
                <div class="input-group">
                  <p>
                    <i class="bi bi-text-paragraph"></i>
                    {{ $categorie->descripcion }}
                  </p>
                </div>
              </div>
            </div>
            <div class="col-12">
              <div class="form-group">
                <a href="{{ url('/admin/categories')}}" class="btn btn-secondary">Volver</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection()
