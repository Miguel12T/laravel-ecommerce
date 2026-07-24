@extends('layouts.admin')

@section('content')
  <h1>Modificar categoria: {{ $categorie->nombre }}</h1>
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
            <h4>Llene los campos del formulario</h4>
        </div>
        <div class="card-body">
          <form action="{{ url("admin/categorie/{$categorie->id}") }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="nombre" class="form-label">Nombre *</label>
                  <div class="input-group">
                    <span class="input-group-text pt-0">
                      <i class="bi bi-tag"></i>
                    </span>
                    <input
                      type        = "text"
                      id          = "nombre"
                      name        = "nombre"
                      value       = "{{ old('nombre', $categorie->nombre) }}"
                      placeholder = "Nombre de la categoria"
                      class       = "form-control @error('nombre') is-invalid @enderror"
                    >
                    @error('nombre')
                      <div class="invalid-feedback" role="alert">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <label for="name" class="form-label">Slug *</label>
                  <div class="input-group">
                    <span class="input-group-text pt-0">
                      <i class="bi bi-link-45deg"></i>
                    </span>
                    <input
                      readonly
                      type        = "text"
                      id          = "slug"
                      name        = "slug"
                      value       = "{{ old('slug', $categorie->slug) }}"
                      placeholder = "slug-de-la-categoria"
                      class       = "form-control @error('slug') is-invalid @enderror"
                    >
                    @error('slug')
                      <div class="invalid-feedback" role="alert">{{ $message }}</div>
                    @enderror
                  </div>
                  <small class="text-secondary">URL amigable (ej: electronica, ropa-deportiva)</small>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group">
                  <label for="name" class="form-label">Descripcion</label>
                  <div class="input-group">
                    <span class="input-group-text pt-0">
                      <i class="bi bi-text-paragraph"></i>
                    </span>
                    <textarea
                      rows        = "3"
                      id          = "descripcion"
                      name        = "descripcion"
                      value       = "{{ old('descripcion') }}"
                      placeholder = "Descripcion de la categoria"
                      class       = "form-control @error('descripcion') is-invalid @enderror"
                    >{{ old('descripcion', $categorie->descripcion) }}</textarea>
                    @error('descripcion')
                      <div class="invalid-feedback" role="alert">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group">
                  <a href="{{ url('/admin/categories')}}" class="btn btn-secondary">Cancelar</a>
                  <button type="submit" class="btn btn-success">Actualizar</button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <script>
    // Generar slug automaticamente
    document.getElementById('nombre').addEventListener('input', function() {
      let nombre = this.value;
      let slug   = nombre.toLowerCase()
                          .replace(/[áàäâ]/g, 'a')
                          .replace(/[éèëê]/g, 'e')
                          .replace(/[íìïî]/g, 'i')
                          .replace(/[óòöô]/g, 'o')
                          .replace(/[úùüû]/g, 'u')
                          .replace(/ñ/g, 'n')
                          .replace(/[^a-z0-9]+/g, '-')
                          .replace(/^-+|-+$/g, '');
      document.getElementById('slug').value = slug;
    });
  </script>
@endsection()
