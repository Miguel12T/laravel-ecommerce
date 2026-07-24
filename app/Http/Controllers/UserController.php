<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {
      $search = $request->input('search');
      $query  = User::whereDoesntHave('roles', function ($sql) {
        $sql->where('name', 'Super Admin');
      })->withTrashed();
      if ($search) {
        $query->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
      }
      $users = $query->paginate(5);
      return view('admin.users.index', compact('users'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create() {
      $roles = Role::all();
      return view('admin.users.create', compact('roles'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
      $request->validate([
        'rol'      => 'required|string|exists:roles,name',
        'name'     => 'required|string|max:255',
        'email'    => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
      ]);
      $user           = new User();
      $user->name     = $request->input('name');
      $user->email    = $request->input('email');
      $user->password = bcrypt($request->input('password'));
      $user->save();
      $user->assignRole($request->input('rol'));
      return redirect()
             ->route('admin.users.index')
             ->with('mensaje', 'Usuario creado exitosamente')
             ->with('icono', 'success');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id) {
      $user = User::find($id);
      return view('admin.users.show', compact('user'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id) {
      $user  = User::find($id);
      $roles = Role::all();
      return view('admin.users.edit', compact('user', 'roles'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id) {
      $request->validate([
        'rol'      => 'required|string|exists:roles,name',
        'name'     => 'required|string|max:255',
        'email'    => "required|string|email|max:255|unique:users,email,{$id}",
        'password' => 'nullable|string|min:8|confirmed',
      ]);
      $user        = User::find($id);
      $user->name  = $request->input('name');
      $user->email = $request->input('email');
      if ($request->filled('password'))
        $user->password = bcrypt($request->input('password'));
      $user->save();
      $user->syncRoles($request->input('rol'));
      return redirect()
             ->route('admin.users.index')
             ->with('mensaje', 'Usuario actualizado exitosamente')
             ->with('icono', 'success');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) {
      $user = User::find($id);
      $user->estado = false;
      $user->save();
      $user->delete();
      return redirect()
             ->route('admin.users.index')
             ->with('mensaje', 'Usuario eliminado exitosamente')
             ->with('icono', 'success');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function restore(string $id) {
      $user = User::withTrashed()->find($id);
      $user->restore();
      $user->estado = true;
      $user->save();
      return redirect()
             ->route('admin.users.index')
             ->with('mensaje', 'Usuario restaurado exitosamente')
             ->with('icono', 'success');
    }
}
