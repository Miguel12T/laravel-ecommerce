<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Carrito;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class CarritoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      if (!FacadesAuth::check()) {
        return redirect()
              ->route('web.login')
              ->with('mensaje', 'Debes iniciar sesión para ver tus productos favoritos')
              ->with('icono', 'warning');
      }
      $ajuste    = Ajuste::first();
      $carritos = Carrito::where('user_id', FacadesAuth::id())->with('producto')->get();
      return view('web.carritos', compact('carritos', 'ajuste'));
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
        'product_id' => 'required|exists:products,id',
        'cantidad'   => 'required|integer|min:1'
      ]);
      $carrito_existe = Carrito::where('user_id', FacadesAuth::id())
                        ->where('product_id', $request->product_id)
                        ->first();
      if ($carrito_existe) {
        $carrito_existe->cantidad += $request->cantidad;
        $carrito_existe->save();
      }
      else {
        $carrito = Carrito::create([
          'user_id'    => FacadesAuth::id(),
          'product_id' => $request->product_id,
          'cantidad'   => $request->cantidad,
        ]);
      }
      return redirect()
            ->route('web.carrito.index')
            ->with('mensaje', 'Producto agregado al carrito')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(Carrito $carrito)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Carrito $carrito)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Carrito $carrito)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Carrito $carrito)
    {
        //
    }
}
