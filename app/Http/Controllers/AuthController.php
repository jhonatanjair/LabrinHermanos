<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // Mostrar formulario de login
    public function showLoginForm()
    {
        return view('autenticacion.login');
    }

    // Procesar login
   public function login(Request $request)
{
    $request->validate([
        'Correo' => 'required|email',
        'Contrasena' => 'required'
    ]);

    $usuario = Usuario::where('Correo', $request->Correo)->first();

    if ($usuario && Hash::check($request->Contrasena, $usuario->Contrasena)) {
        // Guardar datos de usuario en sesión
        Session::put('usuario_id', $usuario->ID_Usuario);
        Session::put('usuario_nombre', $usuario->Nombre_Usuario);

        // Redirigir al panel principal (layout app.blade)
        return redirect()->route('usuarios.index'); // 👈 aquí redirige al panel
    }

    return back()->with('error', 'Credenciales incorrectas');
}


    // Logout
    public function logout(Request $request)
    {
        Session::flush();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Sesión cerrada'
            ]);
        }

        return redirect()->route('login');
    }
}
