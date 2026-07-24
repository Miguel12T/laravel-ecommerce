<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoFavorito extends Model {
    protected $table    = 'producto_favoritos';
    protected $fillable = [
      'user_id',
      'product_id',
    ];
    public function user() {
      return $this->belongsTo(User::class, 'user_id');
    }
    public function producto() {
      return $this->belongsTo(Product::class, 'product_id');
    }
}
