<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Ajuste;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {
      $ajuste = Ajuste::first();
      $search = $request->input('search');
      $query  = Product::query();
      if ($search) {
        $query->where('nombre', 'like', "%{$search}%")
              ->orWhere('codigo', 'like', "%{$search}%")
              ->orWhere('descripcion_corta', 'like', "%{$search}%")
              ->orWhere('descripcion_larga', 'like', "%{$search}%");
      }
      $products = $query->paginate(10);
      return view('admin.products.index', compact('products', 'ajuste'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create() {
      $categories = Categoria::all();
      return view('admin.products.create',  compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
      $request->validate([
        'nombre'            => 'required|string|max:100',
        'codigo'            => 'required|string|max:50|unique:products,codigo',
        'descripcion_corta' => 'required|string|max:150',
        'descripcion_larga' => 'nullable|string',
        'precio_compra'     => 'required|numeric|min:0',
        'precio_venta'      => 'required|numeric|min:0',
        'stock'             => 'required|integer|min:0',
        'category_id'       => 'required|exists:categorias,id'
      ]);
       Product::create([
        'nombre'            => $request->input('nombre'),
        'codigo'            => $request->input('codigo'),
        'descripcion_corta' => $request->input('descripcion_corta'),
        'descripcion_larga' => $request->input('descripcion_larga'),
        'precio_compra'     => $request->input('precio_compra'),
        'precio_venta'      => $request->input('precio_venta'),
        'stock'             => $request->input('stock'),
        'category_id'       => $request->input('category_id'),
      ]);
      return redirect()
             ->route('admin.products.index')
             ->with('mensaje', 'Producto creado exitosamente')
             ->with('icono', 'success');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id) {
      $product = Product::find($id);
      return view('admin.products.show', compact('product'));
    }
    /**
     * Display the specified resource.
     */
    public function images(string $id) {
      $product = Product::find($id);
      return view('admin.products.images', compact('product'));
    }
    /**
     * Display a listing of the resource.
     */
    public function upload_imagen(Request $request, $id) {
      $request->validate([
        'imagen' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
      ]);
      $product                   = Product::find($id);
      $image_product             = new ProductImage();
      $image_product->product_id = $product->id;
      $image_product->image      = $request->file('imagen')->store('productos', 'public');
      $image_product->save();
      return redirect()
             ->route('admin.products.images', $product->id)
             ->with('mensaje', 'Imagen subida exitosamente')
             ->with('icono', 'success');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy_imagen(Request $request, $id) {
      $image_product = ProductImage::find($id);
      if ($request->imagen && Storage::disk('public')->exists($request->imagen))
        Storage::disk('public')->delete($request->imagen);
      $image_product->delete();
      return redirect()
             ->route('admin.products.images', $image_product->product_id)
             ->with('mensaje', 'Imagen eliminada exitosamente')
             ->with('icono', 'success');
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id) {
      $product    = Product::find($id);
      $categories = Categoria::all();
      return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {
      $request->validate([
        'nombre'            => 'required|string|max:100',
        'codigo'            => "required|string|max:50|unique:products,codigo,{$id}",
        'descripcion_corta' => 'required|string|max:150',
        'descripcion_larga' => 'nullable|string',
        'precio_compra'     => 'required|numeric|min:0',
        'precio_venta'      => 'required|numeric|min:0',
        'stock'             => 'required|integer|min:0',
        'category_id'       => 'required|exists:categorias,id'
      ]);
      $product = Product::find($id);
      $product->update([
        'nombre'            => $request->input('nombre'),
        'codigo'            => $request->input('codigo'),
        'descripcion_corta' => $request->input('descripcion_corta'),
        'descripcion_larga' => $request->input('descripcion_larga'),
        'precio_compra'     => $request->input('precio_compra'),
        'precio_venta'      => $request->input('precio_venta'),
        'stock'             => $request->input('stock'),
        'category_id'       => $request->input('category_id'),
      ]);
      return redirect()
             ->route('admin.products.index')
             ->with('mensaje', 'Producto actualizado exitosamente')
             ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
      $product = Product::find($id);
      foreach ($product->imagenes as $imagen) {
        if (Storage::disk('public')->exists($imagen->image)) {
          Storage::disk('public')->delete($imagen->image);
        }
        $imagen->delete();
      }
      $product->delete();
      return redirect()
             ->route('admin.products.index')
             ->with('mensaje', 'Producto eliminado exitosamente')
             ->with('icono', 'success');
    }

    public function detalle_producto($id) {
      $ajuste   = Ajuste::first();
      $producto = Product::find($id);
      return view('web.detalle_producto', compact('ajuste', 'producto'));
    }
}
