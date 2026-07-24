<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {
      $search = $request->input('search');
      $query  = Categoria::query();
      if ($search) {
        $query->where('nombre', 'like', "%{$search}%")
              ->orWhere('descripcion', 'like', "%{$search}%");
      }
      $categories = $query->paginate(10);
      return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {
      return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
      $request->validate([
        'nombre'      => 'required|string|max:255',
        'slug'        => 'required|string|max:255|unique:categorias',
        'descripcion' => 'nullable|string',
      ]);
      $categoria              = new Categoria();
      $categoria->nombre      = $request->input('nombre');
      $categoria->slug        = $request->input('slug');
      $categoria->descripcion = $request->input('descripcion');
      $categoria->save();
      return redirect()
             ->route('admin.categories.index')
             ->with('mensaje', 'Categoría creada exitosamente')
             ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id) {
      $categorie = Categoria::find($id);
      return view('admin.categories.show', compact('categorie'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id) {
      $categorie = Categoria::find($id);
      return view('admin.categories.edit', compact('categorie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id) {
      $request->validate([
        'nombre'      => 'required|string|max:255',
        'slug'        => "required|string|max:255|unique:categorias,slug,{$id}",
        'descripcion' => 'nullable|string',
      ]);
      $categoria              = Categoria::find($id);
      $categoria->nombre      = $request->input('nombre');
      $categoria->slug        = $request->input('slug');
      $categoria->descripcion = $request->input('descripcion');
      $categoria->save();
      return redirect()
             ->route('admin.categories.index')
             ->with('mensaje', 'Categoría actualizada exitosamente')
             ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) {
      $categoria = Categoria::find($id);
      $categoria->delete();
      return redirect()
             ->route('admin.categories.index')
             ->with('mensaje', 'Categoría eliminada exitosamente')
             ->with('icono', 'success');
    }
}
