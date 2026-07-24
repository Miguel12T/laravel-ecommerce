@extends('layouts.web')
@section('content')
<!-- /Hero Section -->
     <!-- Best Sellers Section -->
    <section id="best-sellers" class="best-sellers section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Resultados de búsqueda para: "{{ $query ?? '' }}"</h2>
        <p>Encuentra lo que buscas.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-5">
          @if ($productos->isEmpty())
            <div class="col-12">
              <div class="alert alert-warning text-center" role="alert">
                No se encontraron productos que coincidan con tu búsqueda.
              </div>
            </div>
          @else
          @foreach ($productos as $producto)
            @php
              $imagen_producto = $producto->imagenes->first();
              $imagen_url      = !empty($imagen_producto->image) ? asset("storage/$imagen_producto->image") : 'assets/img/product/default-product.webp';
            @endphp
            <!-- Product 2 -->
            <div class="col-lg-3 col-md-6">
              <div class="product-item">
                <div class="product-image">
                  <img src="{{ $imagen_url }}" alt="Product Image" class="img-fluid" loading="lazy">
                  <div class="product-actions">
                    <button class="action-btn wishlist-btn">
                      <i class="bi bi-heart"></i>
                    </button>
                    <button class="action-btn quickview-btn">
                      <i class="bi bi-zoom-in"></i>
                    </button>
                  </div>
                  <button class="cart-btn">Agregar al Carrito</button>
                </div>
                <div class="product-info">
                  <div class="product-category">{{ $producto->nombre }}</div>
                  <h4 class="product-name"><a href="{{ route('web.detalle_producto', ['id' => $producto->id]) }}">{{ $producto->descripcion_corta }}</a></h4>
                  <div class="product-rating">
                    <div class="stars">
                      <i class="bi bi-star-fill"></i>
                      <i class="bi bi-star-fill"></i>
                      <i class="bi bi-star-fill"></i>
                      <i class="bi bi-star-fill"></i>
                      <i class="bi bi-star-half"></i>
                    </div>
                    <span class="rating-count">(38)</span>
                    <span class="badge bg-danger">{{ $producto->stock }} disponibles</span>
                  </div>
                  <div class="product-price">
                    {{-- <span class="old-price">$240.00</span> --}}
                    <span class="current-price">{{ $ajuste->divisa }} {{ number_format($producto->precio_venta, 2) }}</span>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Product 2 -->
          @endforeach

            @if ($productos->hasPages())
              <div class="d-flex justify-content-between align-items-center mt-2">
                <div class="text-muted">
                  Mostrando {{ $productos->appends(request()->except('page'))->firstItem() }} a {{ $productos->lastItem() }} de {{ $productos->total() }} productos
                </div>
                {{ $productos->links('pagination::bootstrap-4') }}
              </div>
            @endif
          @endif

        </div>

      </div>

    </section><!-- /Best Sellers Section -->
@endsection
