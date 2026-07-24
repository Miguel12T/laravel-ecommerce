<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DashboardController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index() {
      if (Auth::check())
        return view('web.dashboard');
      else
        return redirect()->route('web.login');
    }

    public function carrito() {
      if (Auth::check())
        return view('web.carrito');
      else
        return redirect()->route('web.login');
    }

    public function login() {
      $ajuste = Ajuste::first();
      return view('web.login', compact('ajuste'));
    }

    public function autenticacion(Request $request) {
      $request->validate([
          'email' => 'required|email',
          'password' => 'required|string',
      ]);
      $credentials = $request->only('email', 'password');

      if (Auth::attempt($credentials)) {
          // La autenticación fue exitosa
          return redirect()->intended(route('web.dashboard'));
      }
      else {
          // La autenticación falló
          return redirect()->route('web.login')->withErrors(['email' => 'Credenciales inválidas']);
      }
    }

    public function registro() {
      $ajuste = Ajuste::first();
      return view('web.registro', compact('ajuste'));
    }

    public function crear_cuenta(Request $request) {
      $request->validate([
          'name'     => 'required|string|max:255',
          'email'    => 'required|email|unique:users,email',
          'password' => 'required|string|min:8|confirmed',
      ]);

      $user           = new User();
      $user->name     = $request->input('name');
      $user->email    = $request->input('email');
      $user->password = bcrypt($request->input('password'));
      $user->save();

      $user->assignRole('CLIENTE');

      Auth::login($user);

      return redirect()->route('web.dashboard');
    }
}
