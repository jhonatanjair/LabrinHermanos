<?php

namespace App\Http\Controllers;

use App\Models\Mantenimiento;
use App\Models\Vehiculo;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class MantenimientoController extends Controller
{
    public function index()
    {
        $mantenimientos = Mantenimiento::with(['vehiculo', 'proveedor'])->get();
        $vehiculos = Vehiculo::all();
        $proveedores = Proveedor::all();

        return view('mantenimientos.index', compact('mantenimientos', 'vehiculos', 'proveedores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_vehiculo' => 'required',
            'tipo' => 'required',
            'fecha' => 'nullable|date',
            'id_proveedor' => 'nullable',
            'descripcion' => 'nullable|string',
            'observaciones' => 'nullable|string',
        ]);

        Mantenimiento::create($request->all());

        return redirect()->route('mantenimientos.index')
            ->with('success', 'Mantenimiento registrado correctamente.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_vehiculo' => 'required',
            'tipo' => 'required',
            'fecha' => 'nullable|date',
            'id_proveedor' => 'nullable',
            'descripcion' => 'nullable|string',
            'observaciones' => 'nullable|string',
        ]);

        $mantenimiento = Mantenimiento::findOrFail($id);
        $mantenimiento->update($request->all());

        return redirect()->route('mantenimientos.index')
            ->with('success', 'Mantenimiento actualizado correctamente.');
    }

    public function destroy($id)
    {
        Mantenimiento::destroy($id);

        return redirect()->route('mantenimientos.index')
            ->with('success', 'Mantenimiento eliminado.');
    }
}
