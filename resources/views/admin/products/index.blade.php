@extends('layouts.admin')

@section('content')
  <h1>Listado de productos</h1>
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <div class="row">
            <div class="col-11">
              <h4>Productos registrados</h4>
            </div>
            <div class="col-1 d-flex justify-content-end">
              <a href="{{ url('/admin/products/create') }}" class="btn btn-sm icon btn-primary rounded-pill">
                <i class="bi bi-plus"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-6">
              <form action="{{ url('/admin/products') }}" method="GET" class="mt-3">
                <div class="input-group">
                  <input
                    type        = "text"
                    name        = "search"
                    value       = "{{ request('search') }}"
                    class       = "form-control"
                    placeholder = "Buscar..."
                  >
                  <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i>
                  </button>
                  @if (!empty(request('search')))
                    <a href="{{ url('/admin/products') }}" class="btn btn-secondary">
                      <i class="bi bi-x-lg"></i>
                    </a>
                  @endif
                </div>
              </form>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table mb-0">
              <thead class="thead-dark">
                <tr>
                  <th>#</th>
                  <th>Categoria</th>
                  <th>Nombre</th>
                  <th>Codigo</th>
                  <th>Descripcion Corta</th>
                  <th>Precio Compra</th>
                  <th>Precio Venta</th>
                  <th>Stock</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                @php
                  $consecutivo = ($products->currentPage() - 1) * $products->perPage() + 1;
                @endphp
                @foreach ($products as $product)
                  <tr>
                    <td>{{ $consecutivo++ }}</td>
                    <td>{{ $product->categoria->nombre }}</td>
                    <td>{{ $product->nombre }}</td>
                    <td>{{ $product->codigo }}</td>
                    <td>{{ $product->descripcion_corta }}</td>
                    <td>{{ "{$ajuste->divisa} {$product->precio_compra}" }}</td>
                    <td>{{ "{$ajuste->divisa} {$product->precio_venta}" }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                      <a href="{{ url("/admin/product/{$product->id}") }}" class="btn btn-sm icon">
                        <i class="bi bi-eye text-info"></i>
                      </a>
                      <a href="{{ url("/admin/product/{$product->id}/images") }}" class="btn btn-sm icon">
                        <i class="bi bi-card-image text-success"></i>
                      </a>
                      <a href="{{ url("/admin/product/{$product->id}/edit") }}" class="btn btn-sm icon">
                        <i class="bi bi-pencil text-primary"></i>
                      </a>
                      <form
                        action = "{{ url("/admin/product/{$product->id}") }}"
                        method = "POST"
                        style  = "display: inline-block;"
                      >
                        @csrf
                        @method('DELETE')
                        <button
                          type    = "submit"
                          class   = "btn btn-sm icon"
                          onclick = "return confirm('¿Estás seguro de que deseas eliminar este rol?')"
                        >
                          <i class="bi bi-trash3 text-danger"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                @endforeach
                </tbody>
              </table>
          </div>
          @if ($products->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-2">
              <div class="text-muted">
                Mostrando {{ $products->firstItem() }} a {{ $products->lastItem() }} de {{ $products->total() }} registros
              </div>
              {{ $products->links('pagination::bootstrap-4') }}
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection()
