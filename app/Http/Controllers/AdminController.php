<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Categoria;
use App\Models\Product;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    public function index() {
      $total_roles      = Role::count();
      $total_categorias = Categoria::count();
      $total_productos  = Product::count();
      $total_users      = User::whereDoesntHave('roles', function ($sql) {
        $sql->where('name', 'Super Admin');
      })->count();
      return view('admin.index', compact('total_roles', 'total_categorias', 'total_productos', 'total_users'));
    }
}
