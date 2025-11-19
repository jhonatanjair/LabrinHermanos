<?php

namespace App\Http\Controllers;

use App\Models\Valorizacion;
use App\Models\Vehiculo;
use App\Models\TipoUnidad;
use App\Models\TipoVehiculo;
use Illuminate\Http\Request;

class ValorizacionController extends Controller
{
    /**
     * Muestra todas las valorizaciones.
     */
    public function index()
    {
        $valorizaciones = Valorizacion::with(['vehiculo', 'tipoUnidad', 'tipoVehiculo'])->get();
        return view('valorizaciones.index', compact('valorizaciones'));
    }

    /**
     * Guarda una nueva valorización.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_tipo_unidad' => 'required|exists:tipo_unidad,id_tipo_unidad',
            'id_tipo_vehiculo' => 'required|exists:tipo_vehiculo,id_tipo_vehiculo',
            'id_vehiculo' => 'required|exists:vehiculo,id_vehiculo',
            'actividad' => 'required|string|max:100',
            'ruta' => 'required|string|max:100',
            'fecha' => 'required|date',
            'total_viaje' => 'required|numeric|min:0',
            'precio_unitario' => 'required|numeric|min:0',
        ]);

        $total = $request->total_viaje * $request->precio_unitario;

        Valorizacion::create([
            'id_tipo_unidad' => $request->id_tipo_unidad,
            'id_tipo_vehiculo' => $request->id_tipo_vehiculo,
            'id_vehiculo' => $request->id_vehiculo,
            'actividad' => $request->actividad,
            'ruta' => $request->ruta,
            'fecha' => $request->fecha,
            'total_viaje' => $request->total_viaje,
            'precio_unitario' => $request->precio_unitario,
            'total_general' => $total,
        ]);

        return redirect()->route('valorizaciones.index')->with('success', 'Valorización registrada correctamente.');
    }

    /**
     * Actualiza una valorización existente.
     */
    public function update(Request $request, $id)
    {
        $valorizacion = Valorizacion::findOrFail($id);

        $request->validate([
            'id_tipo_unidad' => 'required|exists:tipo_unidad,id_tipo_unidad',
            'id_tipo_vehiculo' => 'required|exists:tipo_vehiculo,id_tipo_vehiculo',
            'id_vehiculo' => 'required|exists:vehiculo,id_vehiculo',
            'actividad' => 'required|string|max:100',
            'ruta' => 'required|string|max:100',
            'fecha' => 'required|date',
            'total_viaje' => 'required|numeric|min:0',
            'precio_unitario' => 'required|numeric|min:0',
        ]);

        $total = $request->total_viaje * $request->precio_unitario;

        $valorizacion->update([
            'id_tipo_unidad' => $request->id_tipo_unidad,
            'id_tipo_vehiculo' => $request->id_tipo_vehiculo,
            'id_vehiculo' => $request->id_vehiculo,
            'actividad' => $request->actividad,
            'ruta' => $request->ruta,
            'fecha' => $request->fecha,
            'total_viaje' => $request->total_viaje,
            'precio_unitario' => $request->precio_unitario,
            'total_general' => $total,
        ]);

        return redirect()->route('valorizaciones.index')->with('success', 'Valorización actualizada correctamente.');
    }

    /**
     * Elimina una valorización.
     */
    public function destroy($id)
    {
        $valorizacion = Valorizacion::findOrFail($id);
        $valorizacion->delete();

        return redirect()->route('valorizaciones.index')->with('success', 'Valorización eliminada correctamente.');
    }
}
