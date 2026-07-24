@extends('layouts.admin')

@section('content')
  <h1>Imagenes del producto: {{ $product->nombre }}</h1>
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h4>Imagenes guardadas</h4>
        </div>
        <div class="card-body">
          <div class="row">
            <form action="{{ url("/admin/product/{$product->id}/upload_imagen") }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="col-6">
                <div class="form-group">
                  <label for="imagen" class="form-label">Imagen del producto *</label>
                  <div class="input-group">
                    <span class="input-group-text pt-0">
                      <i class="bi bi-image"></i>
                    </span>
                    <input
                      required
                      type     = "file"
                      name     = "imagen"
                      id       = "imagen"
                      accept   = "image/*"
                      onchange = "mostrar_imagen(event)"
                      class    = "form-control @error('logo') is-invalid @enderror"
                    >
                    @error('imagen')
                      <div class="invalid-feedback" role="alert">
                        {{ $message }}
                      </div>
                    @enderror
                  </div>
                </div>
                <img
                  id    = "imagen_logo_preview"
                  style = "max-width: 200px; margin-top: 10px"
                  class = "mb-2"
                >
                <script>
                  const mostrar_imagen = e => document.getElementById('imagen_logo_preview').src = URL.createObjectURL(e.target.files[0]);
                </script>
              </div>
              <div class="col-12">
                <div class="form-group">
                  <a href="{{ url('/admin/products')}}" class="btn btn-secondary">Volver</a>
                  <button type="submit" class="btn btn-primary">Guardar Imagen</button>
                </div>
              </div>
            </form>
          </div>
          <div class="row">
            @foreach ($product->imagenes as $imagen)
              <div class="col-3" style="margin-botom: 20px">
                <div class="card">
                  <img src="{{ asset("storage/{$imagen->image}") }}" class="card-img-top" alt="">
                  <form
                        action = "{{ url("/admin/product/imagen/{$imagen->id}/destroy_imagen") }}"
                        method = "POST"
                        style  = "display: inline-block;"
                      >
                        @csrf
                        @method('DELETE')
                        <button
                          type    = "submit"
                          class   = "btn btn-sm icon"
                          onclick = "return confirm('¿Estás seguro de que deseas eliminar esta imagen?')"
                        >
                          <i class="bi bi-trash3 text-danger"></i>
                        </button>
                      </form>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection()
