@extends('layouts.admin')

@section('content')
  <h1>Listado de usuarios</h1>
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <div class="row">
            <div class="col-11">
              <h4>Usuarios registrados</h4>
            </div>
            <div class="col-1 d-flex justify-content-end">
              <a href="{{ url('/admin/users/create') }}" class="btn btn-sm icon btn-primary rounded-pill">
                <i class="bi bi-plus"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-6">
              <form action="{{ url('/admin/users') }}" method="GET" class="mt-3">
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
                    <a href="{{ url('/admin/users') }}" class="btn btn-secondary">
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
                  <th>Rol</th>
                  <th>Nombre del usuario</th>
                  <th>Email</th>
                  <th>Estado</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                @php
                  $consecutivo = ($users->currentPage() - 1) * $users->perPage() + 1;
                @endphp
                @foreach ($users as $user)
                  <tr>
                    <td>{{ $consecutivo++ }}</td>
                    <td>{{ $user->roles->pluck('name')->implode(', ') }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                      @if ($user->estado == '1')
                        <span class="badge bg-success">Activo</span>
                      @else
                        <span class="badge bg-danger">Inactivo</span>
                      @endif
                    </td>
                    <td>
                      @if ($user->estado == '1')
                        <a href="{{ url("/admin/user/{$user->id}") }}" class="btn btn-sm icon">
                          <i class="bi bi-eye text-info"></i>
                        </a>
                        <a href="{{ url("/admin/users/{$user->id}/edit") }}" class="btn btn-sm icon">
                          <i class="bi bi-pencil text-primary"></i>
                        </a>
                        <form
                          action = "{{ url("/admin/users/{$user->id}") }}"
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
                      @else
                        <form
                          action = "{{ url("/admin/users/{$user->id}/restore") }}"
                          method = "POST"
                          style  = "display: inline-block;"
                        >
                          @csrf
                          <button
                            type    = "submit"
                            class   = "btn btn-sm icon"
                            onclick = "return confirm('¿Estás seguro de que deseas restaurar este usuario?')"
                          >
                            <i class="bi bi-arrow-clockwise text-warning"></i>
                          </button>
                        </form>
                      @endif
                    </td>
                  </tr>
                @endforeach
                </tbody>
              </table>
          </div>
          @if ($users->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-2">
              <div class="text-muted">
                Mostrando {{ $users->firstItem() }} a {{ $users->lastItem() }} de {{ $users->total() }} registros
              </div>
              {{ $users->links('pagination::bootstrap-4') }}
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection()
