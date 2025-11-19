<?php

namespace App\Http\Controllers;

use App\Models\Combustible;
use App\Models\Vehiculo;
use Illuminate\Http\Request;

class CombustibleController extends Controller
{
    public function index()
    {
        $combustibles = Combustible::with('vehiculo')->get();
        $vehiculos = Vehiculo::all();

        return view('combustible.index', compact('combustibles', 'vehiculos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_vehiculo' => 'required|exists:vehiculo,id_vehiculo',
            'fecha' => 'required|date',
            'cantidad_galones' => 'required|numeric|min:0',
            'costo_galon' => 'required|numeric|min:0',
        ]);

        $total = $request->cantidad_galones * $request->costo_galon;

        Combustible::create([
            'id_vehiculo' => $request->id_vehiculo,
            'fecha' => $request->fecha,
            'cantidad_galones' => $request->cantidad_galones,
            'costo_galon' => $request->costo_galon,
            'total' => $total,
        ]);

        return redirect()->route('combustible.index')->with('success', 'Registro de combustible creado.');
    }

    public function update(Request $request, $id)
    {
        $combustible = Combustible::findOrFail($id);

        $request->validate([
            'id_vehiculo' => 'required|exists:vehiculo,id_vehiculo',
            'fecha' => 'required|date',
            'cantidad_galones' => 'required|numeric|min:0',
            'costo_galon' => 'required|numeric|min:0',
        ]);

        $total = $request->cantidad_galones * $request->costo_galon;

        $combustible->update([
            'id_vehiculo' => $request->id_vehiculo,
            'fecha' => $request->fecha,
            'cantidad_galones' => $request->cantidad_galones,
            'costo_galon' => $request->costo_galon,
            'total' => $total,
        ]);

        return redirect()->route('combustible.index')->with('success', 'Registro actualizado.');
    }

    public function destroy($id)
    {
        Combustible::findOrFail($id)->delete();
        return redirect()->route('combustible.index')->with('success', 'Registro eliminado.');
    }
}
