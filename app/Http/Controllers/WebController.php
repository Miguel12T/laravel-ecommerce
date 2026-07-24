<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Product;
use Illuminate\Http\Request;

class WebController extends Controller {
  public function index() {
    $ajuste    = Ajuste::first();
    $productos = Product::paginate(8);
    return view('web.index', compact('ajuste', 'productos'));
  }

  public function buscar_producto(Request $request) {
    $ajuste    = Ajuste::first();
    $query     = $request->input('producto');
    $productos = Product::where('nombre', 'LIKE', "%$query%")
                          ->orWhere('descripcion_corta', 'LIKE', "%$query%")
                          ->orderBy('nombre', 'ASC')
                          ->paginate(8);
    return view('web.buscar', compact('ajuste', 'productos', 'query'));
  }
}
