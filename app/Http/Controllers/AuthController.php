<?php
// app/Http/Controllers/AuthController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Muestra formulario de registro
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Procesa el registro (Asigna Rol 2)
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol' => 2, // Asignación de Rol 2 (Usuario)
        ]);

        return redirect()->route('login')->with('success', '¡Usuario creado exitosamente! Por favor, inicia sesión.');
    }

    // Muestra formulario de login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Procesa el inicio de sesión (Redirección por Rol)
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->rol == 1) {
                // Rol 1: Administrador
                return redirect()->intended('/admin/dashboard');
            } else {
                // Rol 2: Usuario Estándar -> Redirige al Catálogo
                return redirect()->intended('/catalogo');
            }
        }

        // Si falla, regresa con el error
        return back()->withErrors(['email' => 'Credenciales incorrectas'])->onlyInput('email');
    }

    // Cierra la sesión
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
