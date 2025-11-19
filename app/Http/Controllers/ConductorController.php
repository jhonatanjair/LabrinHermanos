<?php

namespace App\Http\Controllers;

use App\Models\Conductor;
use Illuminate\Http\Request;

class ConductorController extends Controller
{
    // Mostrar lista
    public function index()
    {
        $conductores = Conductor::all();
        return view('conductores.index', compact('conductores'));
    }

    // Registrar nuevo conductor
    public function store(Request $request)
    {
        $request->validate([
            'dni' => 'required|digits:8|unique:conductor,dni',
            'nombre' => 'required|string|max:100',
            'fecha_nacimiento' => 'nullable|date',
            'telefono' => 'nullable|string|max:20',
            'licencia' => 'nullable|string|max:50',
            'sctr' => 'nullable|string|max:50',
            'record_conductor' => 'nullable|string',
        ]);

        Conductor::create($request->all());

        return redirect()->route('conductores.index')
            ->with('success', 'Conductor registrado correctamente.');
    }

    // Actualizar conductor
    public function update(Request $request, $id)
    {
        $conductor = Conductor::findOrFail($id);

        $request->validate([
            'dni' => 'required|digits:8|unique:conductor,dni,' . $id . ',id_conductor',
            'nombre' => 'required|string|max:100',
            'fecha_nacimiento' => 'nullable|date',
            'telefono' => 'nullable|string|max:20',
            'licencia' => 'nullable|string|max:50',
            'sctr' => 'nullable|string|max:50',
            'record_conductor' => 'nullable|string',
        ]);

        $conductor->update($request->all());

        return redirect()->route('conductores.index')
            ->with('success', 'Conductor actualizado correctamente.');
    }

    // Eliminar conductor
    public function destroy($id)
    {
        $conductor = Conductor::findOrFail($id);
        $conductor->delete();

        return redirect()->route('conductores.index')
            ->with('success', 'Conductor eliminado correctamente.');
    }
}
