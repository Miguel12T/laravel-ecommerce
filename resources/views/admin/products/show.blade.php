@extends('layouts.admin')

@section('content')
  <h1>Datos del producto: {{ $product->nombre }}</h1>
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
                <label for="nombre" class="form-label">Categoria</label>
                <p>
                  <i class="bi bi-tags"></i>
                  {{ $product->categoria->nombre }}
                </p>
              </div>
            </div>
            <div class="col-4">
              <div class="form-group">
                <label for="nombre" class="form-label">Nombre</label>
                <p>
                  <i class="bi bi-tag"></i>
                  {{ $product->nombre }}
                </p>
              </div>
            </div>
            <div class="col-4">
              <div class="form-group">
                <label for="nombre" class="form-label">Codigo</label>
                <p>
                  <i class="bi bi-upc-scan"></i>
                  {{ $product->codigo }}
                </p>
              </div>
            </div>
            <div class="col-4">
              <div class="form-group">
                <label for="nombre" class="form-label">Precio de Compra</label>
                <p>
                  <i class="bi bi-currency-dollar"></i>
                  {{ $product->precio_compra }}
                </p>
              </div>
            </div>
            <div class="col-4">
              <div class="form-group">
                <label for="nombre" class="form-label">Precio de Venta</label>
                <p>
                  <i class="bi bi-currency-dollar"></i>
                  {{ $product->precio_venta }}
                </p>
              </div>
            </div>
            <div class="col-4">
              <div class="form-group">
                <label for="nombre" class="form-label">Stock</label>
                <p>
                  <i class="bi bi-boxes"></i>
                  {{ $product->stock }}
                </p>
              </div>
            </div>
            <div class="col-12">
              <div class="form-group">
                <label for="name" class="form-label">Descripcion Corta</label>
                <p>
                  <i class="bi bi-text-left"></i>
                  {{ $product->descripcion_corta }}
                </p>
              </div>
            </div>
            <div class="col-12">
              <div class="form-group">
                <label for="name" class="form-label">Descripcion Larga</label>
                <p>
                  <i class="bi bi-text-paragraph"></i>
                  {{ $product->descripcion_larga }}
                </p>
              </div>
            </div>
            <div class="col-12">
              <div class="form-group">
                <a href="{{ url('/admin/products')}}" class="btn btn-secondary">Volver</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection()
