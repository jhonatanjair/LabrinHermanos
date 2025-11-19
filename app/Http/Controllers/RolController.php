<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rol;

class RolController extends Controller
{
    // Mostrar todos los roles (vista Blade)
    public function index()
    {
        $roles = Rol::all();
        return view('autenticacion.roles', compact('roles'));
    }

    // Mostrar formulario para crear rol (Blade opcional)
    public function create()
    {
        return view('autenticacion.create_rol'); // puedes crear este Blade si quieres
    }

    // Guardar un nuevo rol (Postman o formulario)
    public function store(Request $request)
    {
        $request->validate([
            'Nombre_Rol' => 'required|string|max:50|unique:rol',
        ]);

        $rol = Rol::create([
            'Nombre_Rol' => $request->Nombre_Rol,
        ]);

        // Si es API, devuelve JSON
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rol' => $rol
            ], 201);
        }

        // Si es formulario Blade
        return redirect()->route('roles.index')->with('success', 'Rol creado correctamente.');
    }

    // Mostrar un rol específico
    public function show($id)
    {
        $rol = Rol::findOrFail($id);
        return response()->json($rol);
    }

    // Mostrar formulario para editar rol (Blade opcional)
    public function edit($id)
    {
        $rol = Rol::findOrFail($id);
        return view('autenticacion.edit_rol', compact('rol')); // Blade opcional
    }

    // Actualizar rol
    public function update(Request $request, $id)
    {
        $rol = Rol::findOrFail($id);

        $request->validate([
            'Nombre_Rol' => 'required|string|max:50|unique:rol,Nombre_Rol,' . $rol->ID_Rol . ',ID_Rol',
        ]);

        $rol->Nombre_Rol = $request->Nombre_Rol;
        $rol->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rol' => $rol
            ], 200);
        }

        return redirect()->route('roles.index')->with('success', 'Rol actualizado correctamente.');
    }

    // Eliminar rol
    public function destroy(Request $request, $id)
    {
        $rol = Rol::findOrFail($id);
        $rol->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true], 200);
        }

        return redirect()->route('roles.index')->with('success', 'Rol eliminado correctamente.');
    }
}
