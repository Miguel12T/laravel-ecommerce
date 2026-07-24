@extends('layouts.admin')

@section('content')
  <div class="page-title">
    <div class="row">
      <div class="col-12 col-md-6 order-md-1 order-last">
        <h2>Bienvenido {{ Auth::user()->name }}</h2>
        <p class="text-subtitle text-muted">
          Indicate the current page’s location within a navigational hierarchy
            that automatically adds separators via CSS.
        </p>
      </div>
      <div class="col-12 col-md-6 order-md-2 order-first">
        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">Rol del usuario</li>
            <li class="breadcrumb-item active" aria-current="page">{{ Auth::user()->roles->pluck('name')->implode(', ') }}</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
      <div class="card">
        <div class="card-body px-4 py-4-5">
          <div class="row">
            <div class="col-4 col-md-4 col-lg-4 col-xl-4 col-xxl-4 d-flex justify-content-start">
              <a href="{{ url('/admin/roles') }}">
                <div class="stats-icon blue mb-2">
                  <div>
                    <i class="bi bi-shield-check"></i>
                  </div>
                </div>
              </a>
            </div>
            <div class="col-8 col-md-8 col-lg-8 col-xl-8 col-xxl-8">
              <h6 class="text-muted font-semibold">Roles registrados</h6>
              <h6 class="font-extrabold mb-0">{{ $total_roles }} roles</h6>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
      <div class="card">
        <div class="card-body px-4 py-4-5">
          <div class="row">
            <div class="col-4 col-md-4 col-lg-4 col-xl-4 col-xxl-4 d-flex justify-content-start">
              <a href="{{ url('/admin/users') }}">
                <div class="stats-icon purple mb-2">
                  <div>
                    <i class="bi bi-person-add"></i>
                  </div>
                </div>
              </a>
            </div>
            <div class="col-8 col-md-8 col-lg-8 col-xl-8 col-xxl-8">
              <h6 class="text-muted font-semibold">Usuarios registrados</h6>
              <h6 class="font-extrabold mb-0">{{ $total_users }} usuarios</h6>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
      <div class="card">
        <div class="card-body px-4 py-4-5">
          <div class="row">
            <div class="col-4 col-md-4 col-lg-4 col-xl-4 col-xxl-4 d-flex justify-content-start">
              <a href="{{ url('/admin/categories') }}">
                <div class="stats-icon green mb-2">
                  <div>
                    <i class="bi bi-tags"></i>
                  </div>
                </div>
              </a>
            </div>
            <div class="col-8 col-md-8 col-lg-8 col-xl-8 col-xxl-8">
              <h6 class="text-muted font-semibold">Categorías registradas</h6>
              <h6 class="font-extrabold mb-0">{{ $total_categorias }} categorías</h6>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
      <div class="card">
        <div class="card-body px-4 py-4-5">
          <div class="row">
            <div class="col-4 col-md-4 col-lg-4 col-xl-4 col-xxl-4 d-flex justify-content-start">
              <a href="{{ url('/admin/products') }}">
                <div class="stats-icon red mb-2">
                  <div>
                    <i class="bi bi-box-seam"></i>
                  </div>
                </div>
              </a>
            </div>
            <div class="col-8 col-md-8 col-lg-8 col-xl-8 col-xxl-8">
              <h6 class="text-muted font-semibold">Productos registrados</h6>
              <h6 class="font-extrabold mb-0">{{ $total_productos }} productos</h6>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection()
