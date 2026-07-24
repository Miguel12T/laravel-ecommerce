@extends('layouts.admin')

@section('content')
  <h1>Listado de roles</h1>
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <div class="row">
            <div class="col-11">
              <h4>Roles registrados</h4>
            </div>
            <div class="col-1 d-flex justify-content-end">
              <a href="{{ url('/admin/roles/create') }}" class="btn btn-sm icon btn-primary rounded-pill">
                <i class="bi bi-plus"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table mb-0">
              <thead class="thead-dark">
                <tr>
                  <th>#</th>
                  <th>Nombre del rol</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                @php
                  $consecutivo = ($roles->currentPage() - 1) * $roles->perPage() + 1;
                @endphp
                @foreach ($roles as $rol)
                  <tr>
                    <td>{{ $consecutivo++ }}</td>
                    <td>{{ $rol->name }}</td>
                    <td>
                      <a href="{{ url("/admin/rol/{$rol->id}") }}" class="btn btn-sm icon">
                        <i class="bi bi-eye text-info"></i>
                      </a>
                      <a href="{{ url("/admin/roles/{$rol->id}/edit") }}" class="btn btn-sm icon">
                        <i class="bi bi-pencil text-primary"></i>
                      </a>
                      <form
                        action = "{{ url("/admin/roles/{$rol->id}") }}"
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
          @if ($roles->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-2">
              <div class="text-muted">
                Mostrando {{ $roles->firstItem() }} a {{ $roles->lastItem() }} de {{ $roles->total() }} registros
              </div>
              {{ $roles->links('pagination::bootstrap-4') }}
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection()
