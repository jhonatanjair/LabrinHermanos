<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Rol;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    // 🟩 Mostrar lista de usuarios con su rol
    public function index()
    {
        // Carga los usuarios junto con el nombre del rol
        $usuarios = Usuario::with('rol')->get();
        return view('autenticacion.usuario', compact('usuarios'));
    }

    // 🟦 Guardar nuevo usuario
public function store(Request $request)
{
    $request->validate([
        'Nombre_Usuario' => 'required|string|max:100',
        'Correo' => 'required|email|unique:usuario,Correo',
        'Contrasena' => 'required|min:6',
        'ID_Rol' => 'required|exists:rol,ID_Rol',
    ]);

    Usuario::create([
        'Nombre_Usuario' => $request->Nombre_Usuario,
        'Correo' => $request->Correo,
        'Contrasena' => $request->Contrasena, // 👈 sin bcrypt()
        'ID_Rol' => $request->ID_Rol,
    ]);

    return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente');
}


public function edit($id)
{
    $usuario = Usuario::with('rol')->findOrFail($id);
    $roles = \App\Models\Rol::all();
    return view('autenticacion.usuario_edit', compact('usuario', 'roles'));
}

public function update(Request $request, $id)
{
    $usuario = Usuario::findOrFail($id);

    $request->validate([
        'Nombre_Usuario' => 'required|string|max:100',
        'Correo' => 'required|email|unique:usuario,Correo,' . $usuario->ID_Usuario . ',ID_Usuario',
        'ID_Rol' => 'required|exists:rol,ID_Rol',
        'Contrasena' => 'nullable|min:6', // <- Contraseña opcional
    ]);

    $data = $request->only(['Nombre_Usuario', 'Correo', 'ID_Rol']);

    // Si el usuario ingresó una nueva contraseña, la actualizamos
    if (!empty($request->Contrasena)) {
        $data['Contrasena'] = $request->Contrasena; // El modelo la encripta automáticamente
    }

    $usuario->update($data);

    return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente');
}



    // 🟥 Eliminar usuario
public function destroy($id)
{
    $usuario = Usuario::where('ID_Usuario', $id)->firstOrFail();
    $usuario->delete();

    return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente');
}

}
