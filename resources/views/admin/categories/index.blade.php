@extends('layouts.admin')

@section('content')
  <h1>Listado de categorias</h1>
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <div class="row">
            <div class="col-11">
              <h4>Categorias registradas</h4>
            </div>
            <div class="col-1 d-flex justify-content-end">
              <a href="{{ url('/admin/categories/create') }}" class="btn btn-sm icon btn-primary rounded-pill">
                <i class="bi bi-plus"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-6">
              <form action="{{ url('/admin/categories') }}" method="GET" class="mt-3">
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
                    <a href="{{ url('/admin/categories') }}" class="btn btn-secondary">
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
                  <th>Nombre</th>
                  <th>Slug</th>
                  <th>Descripcion</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                @php
                  $consecutivo = ($categories->currentPage() - 1) * $categories->perPage() + 1;
                @endphp
                @foreach ($categories as $categorie)
                  <tr>
                    <td>{{ $consecutivo++ }}</td>
                    <td>{{ $categorie->nombre }}</td>
                    <td>{{ $categorie->slug }}</td>
                    <td>{{ $categorie->descripcion }}</td>
                    <td>
                      <a href="{{ url("/admin/categorie/{$categorie->id}") }}" class="btn btn-sm icon">
                        <i class="bi bi-eye text-info"></i>
                      </a>
                      <a href="{{ url("/admin/categorie/{$categorie->id}/edit") }}" class="btn btn-sm icon">
                        <i class="bi bi-pencil text-primary"></i>
                      </a>
                      <form
                        action = "{{ url("/admin/categorie/{$categorie->id}") }}"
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
          @if ($categories->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-2">
              <div class="text-muted">
                Mostrando {{ $categories->firstItem() }} a {{ $categories->lastItem() }} de {{ $categories->total() }} registros
              </div>
              {{ $categories->links('pagination::bootstrap-4') }}
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection()
