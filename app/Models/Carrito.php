<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrito extends Model {
    protected $table = 'carritos';

    protected $fillable = [
        'product_id',
        'cantidad',
        'user_id',
    ];

    public function producto() {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function usuario() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
