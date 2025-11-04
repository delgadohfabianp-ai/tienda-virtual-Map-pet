<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    // Mostrar formulario de cambio de contraseña
    public function showChangeForm()
    {
        return view('auth.change-password');
    }

    // Cambiar contraseña
    public function change(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'La contraseña actual no es correcta']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('catalogo')->with('success', 'Contraseña actualizada con éxito');
    }
}
