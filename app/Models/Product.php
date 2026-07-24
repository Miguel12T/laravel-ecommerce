<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;
    protected $fillable = [
      'nombre',
      'codigo',
      'descripcion_corta',
      'descripcion_larga',
      'precio_compra',
      'precio_venta',
      'stock',
      'category_id',
    ];

    public function categoria() {
      return $this->belongsTo(Categoria::class, 'category_id');
    }

    public function imagenes() {
      return $this->hasMany(ProductImage::class);
    }

    public function productoFavoritos() {
      return $this->hasMany(ProductoFavorito::class, 'product_id');
    }

    public function carritos() {
      return $this->hasMany(Carrito::class, 'product_id');
    }
}
