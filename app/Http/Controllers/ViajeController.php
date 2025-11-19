<?php

namespace App\Http\Controllers;

use App\Models\Viaje;
use App\Models\Vehiculo;
use App\Models\Conductor;
use Illuminate\Http\Request;

class ViajeController extends Controller
{
    public function index()
    {
        $viajes = Viaje::with(['vehiculo', 'conductor'])->get();
        $vehiculos = Vehiculo::all();
        $conductores = Conductor::all();

        return view('viajes.index', compact('viajes', 'vehiculos', 'conductores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_vehiculo' => 'required|exists:vehiculo,id_vehiculo',
            'id_conductor' => 'required|exists:conductor,id_conductor',
            'fecha' => 'nullable|date',
            'punto_partida' => 'nullable|string|max:100',
            'punto_llegada' => 'nullable|string|max:100',
            'horas_viaje' => 'nullable|numeric|min:0',
            'costo_viaje' => 'nullable|numeric|min:0',
            'numero_viajes' => 'nullable|integer|min:1',
            'placa_unidad' => 'nullable|string|max:20',
            'observaciones' => 'nullable|string',
        ]);

        Viaje::create($request->all());

        return redirect()->route('viajes.index')
            ->with('success', 'Viaje registrado correctamente.');
    }

    public function update(Request $request, $id)
    {
        $viaje = Viaje::findOrFail($id);

        $request->validate([
            'id_vehiculo' => 'required|exists:vehiculo,id_vehiculo',
            'id_conductor' => 'required|exists:conductor,id_conductor',
            'fecha' => 'nullable|date',
            'punto_partida' => 'nullable|string|max:100',
            'punto_llegada' => 'nullable|string|max:100',
            'horas_viaje' => 'nullable|numeric|min:0',
            'costo_viaje' => 'nullable|numeric|min:0',
            'numero_viajes' => 'nullable|integer|min:1',
            'placa_unidad' => 'nullable|string|max:20',
            'observaciones' => 'nullable|string',
        ]);

        $viaje->update($request->all());

        return redirect()->route('viajes.index')
            ->with('success', 'Viaje actualizado correctamente.');
    }

    public function destroy($id)
    {
        $viaje = Viaje::findOrFail($id);
        $viaje->delete();

        return redirect()->route('viajes.index')
            ->with('success', 'Viaje eliminado correctamente.');
    }
}
