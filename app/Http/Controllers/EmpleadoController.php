<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    public function index()
    {
        $empleados = Empleado::all();
        return view('empleados.index', compact('empleados'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_empleado' => 'required|string|max:100',
            'dni' => 'required|string|max:15|unique:empleado,dni',
            'cargo' => 'required|string|max:50',
            'area' => 'required|string|max:80',
            'fecha_pago' => 'required|string|max:50',
            'aporte' => 'required|string|max:100',
            'sueldo' => 'required|numeric|min:0',
        ]);

        Empleado::create($request->all());

        return redirect()->route('empleados.index')->with('success', 'Empleado registrado correctamente.');
    }

    public function update(Request $request, $id)
    {
        $empleado = Empleado::findOrFail($id);

        $request->validate([
            'nombre_empleado' => 'required|string|max:100',
            'dni' => 'required|string|max:15|unique:empleado,dni,' . $empleado->id_empleado . ',id_empleado',
            'cargo' => 'required|string|max:50',
            'area' => 'required|string|max:80',
            'fecha_pago' => 'required|string|max:50',
            'aporte' => 'required|string|max:100',
            'sueldo' => 'required|numeric|min:0',
        ]);

        $empleado->update($request->all());

        return redirect()->route('empleados.index')->with('success', 'Empleado actualizado correctamente.');
    }

    public function destroy($id)
    {
        $empleado = Empleado::findOrFail($id);
        $empleado->delete();

        return redirect()->route('empleados.index')->with('success', 'Empleado eliminado correctamente.');
    }
}
