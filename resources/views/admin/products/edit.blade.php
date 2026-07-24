@extends('layouts.admin')

@section('content')
  <h1>Modificar datos del producto: {{ $product->nombre }}</h1>
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
            <h4>Llene los campos del formulario</h4>
        </div>
        <div class="card-body">
          <form action="{{ url("admin/products/{$product->id}") }}" method="POST">
            @method('PUT')
            @csrf
            <div class="row">
              <div class="col-4">
                <div class="form-group">
                  <label for="nombre" class="form-label">Categoria *</label>
                  <div class="input-group">
                    <span class="input-group-text pt-0">
                      <i class="bi bi-tags"></i>
                    </span>
                    <select
                      name="category_id"
                      id="category_id"
                      class="form-control">
                      <option value="">Seleccione una categoria...</option>
                      @foreach ($categories as $category)
                        <option
                          value="{{ $category->id }}"
                          {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                        >
                          {{ $category->nombre }}
                        </option>
                      @endforeach
                    </select>
                    @error('nombre')
                      <div class="invalid-feedback" role="alert">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="col-4">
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
                      value       = "{{ old('nombre', $product->nombre) }}"
                      placeholder = "Nombre del producto"
                      class       = "form-control @error('nombre') is-invalid @enderror"
                    >
                    @error('nombre')
                      <div class="invalid-feedback" role="alert">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="col-4">
                <div class="form-group">
                  <label for="nombre" class="form-label">Codigo *</label>
                  <div class="input-group">
                    <span class="input-group-text pt-0">
                      <i class="bi bi-upc-scan"></i>
                    </span>
                    <input
                      type        = "text"
                      id          = "codigo"
                      name        = "codigo"
                      value       = "{{ old('codigo', $product->codigo) }}"
                      placeholder = "Codigo del producto"
                      class       = "form-control @error('codigo') is-invalid @enderror"
                    >
                    @error('codigo')
                      <div class="invalid-feedback" role="alert">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="col-4">
                <div class="form-group">
                  <label for="nombre" class="form-label">Precio de Compra *</label>
                  <div class="input-group">
                    <span class="input-group-text pt-0">
                      <i class="bi bi-currency-dollar"></i>
                    </span>
                    <input
                      min         = "0"
                      placeholder = "0.00"
                      step        = "0.01"
                      type        = "number"
                      id          = "precio_compra"
                      name        = "precio_compra"
                      value       = "{{ old('precio_compra', $product->precio_compra) }}"
                      class       = "form-control @error('precio_compra') is-invalid @enderror"
                    >
                    @error('precio_compra')
                      <div class="invalid-feedback" role="alert">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="col-4">
                <div class="form-group">
                  <label for="nombre" class="form-label">Precio de Venta *</label>
                  <div class="input-group">
                    <span class="input-group-text pt-0">
                      <i class="bi bi-currency-dollar"></i>
                    </span>
                    <input
                      min         = "0"
                      placeholder = "0.00"
                      step        = "0.01"
                      type        = "number"
                      id          = "precio_venta"
                      name        = "precio_venta"
                      value       = "{{ old('precio_venta', $product->precio_venta) }}"
                      class       = "form-control @error('precio_venta') is-invalid @enderror"
                    >
                    @error('precio_venta')
                      <div class="invalid-feedback" role="alert">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="col-4">
                <div class="form-group">
                  <label for="nombre" class="form-label">Stock *</label>
                  <div class="input-group">
                    <span class="input-group-text pt-0">
                      <i class="bi bi-boxes"></i>
                    </span>
                    <input
                      min         = "0"
                      placeholder = "0"
                      type        = "number"
                      id          = "stock"
                      name        = "stock"
                      value       = "{{ old('stock', $product->stock) }}"
                      class       = "form-control @error('stock') is-invalid @enderror"
                    >
                    @error('stock')
                      <div class="invalid-feedback" role="alert">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group">
                  <label for="name" class="form-label">Descripcion Corta *</label>
                  <div class="input-group">
                    <span class="input-group-text pt-0">
                      <i class="bi bi-text-left"></i>
                    </span>
                    <input
                      maxlength   = "150"
                      type        = "text"
                      id          = "descripcion_corta"
                      name        = "descripcion_corta"
                      value       = "{{ old('descripcion_corta', $product->descripcion_corta) }}"
                      placeholder = "Descripcion corta del producto"
                      class       = "form-control @error('descripcion_corta') is-invalid @enderror"
                    >
                    @error('descripcion_corta')
                      <div class="invalid-feedback" role="alert">{{ $message }}</div>
                    @enderror
                  </div>
                  <small class="text-muted"><span id="contador_corta">0</span>/150 caracteres</small>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group">
                  <label for="name" class="form-label">Descripcion Larga *</label>
                  <div class="input-group">
                    <span class="input-group-text pt-0">
                      <i class="bi bi-text-paragraph"></i>
                    </span>
                    <textarea
                      rows        = "3"
                      id          = "descripcion_larga"
                      name        = "descripcion_larga"
                      value       = "{{ old('descripcion_larga', $product->descripcion_larga) }}"
                      placeholder = "Descripcion larga del producto"
                      class       = "form-control @error('descripcion_larga') is-invalid @enderror"
                    ></textarea>
                    @error('descripcion_larga')
                      <div class="invalid-feedback" role="alert">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group">
                  <a href="{{ url('/admin/products')}}" class="btn btn-secondary">Cancelar</a>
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
