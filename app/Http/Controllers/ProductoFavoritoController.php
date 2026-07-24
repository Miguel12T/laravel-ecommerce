<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\ProductoFavorito;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class ProductoFavoritoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
      if (!FacadesAuth::check()) {
        return redirect()
              ->route('web.login')
              ->with('mensaje', 'Debes iniciar sesión para ver tus productos favoritos')
              ->with('icono', 'warning');
      }
      $ajuste    = Ajuste::first();
      $favoritos = ProductoFavorito::where('user_id', FacadesAuth::id())->with('producto')->get();
      return view('web.favoritos', compact('favoritos', 'ajuste'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
      $request->validate([
        'product_id' => 'required|exists:products,id'
      ]);
      if (ProductoFavorito::where('user_id', FacadesAuth::id())->where('product_id', $request->product_id)->exists()) {
        return redirect()
               ->back()
               ->with('mensaje', 'Producto ya está en favoritos')
               ->with('icono', 'warning');
      }
      $productoFavorito             = new ProductoFavorito();
      $productoFavorito->user_id    = FacadesAuth::id();
      $productoFavorito->product_id = $request->product_id;
      $productoFavorito->save();
      return redirect()
             ->back()
             ->with('mensaje', 'Producto agregado a favoritos')
             ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductoFavorito $productoFavorito)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductoFavorito $productoFavorito)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductoFavorito $productoFavorito)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
      $favorito = ProductoFavorito::find($id); 
      if (!$favorito) {
        return redirect()
               ->back()
               ->with('mensaje', 'Producto favorito no encontrado')
               ->with('icono', 'error');
      }
      $favorito->delete();
      return redirect()
             ->back()
             ->with('mensaje', 'Producto eliminado de favoritos')
             ->with('icono', 'success');
    }
}
