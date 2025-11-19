<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use App\Models\TipoVehiculo;
use App\Models\TipoUnidad;
use Illuminate\Http\Request;

class VehiculoController extends Controller
{
    public function index()
    {
        $vehiculos = Vehiculo::with(['tipoUnidad', 'tipoVehiculo'])->get();

        $activos = Vehiculo::where('estado', 'activo')->count();
        $mantenimiento = Vehiculo::where('estado', 'en mantenimiento')->count();
        $fueraServicio = Vehiculo::where('estado', 'fuera de servicio')->count();
        $total = Vehiculo::count();

        $tiposUnidad = TipoUnidad::all();
        $tiposVehiculo = TipoVehiculo::all();

        return view('vehiculos.index', compact(
            'vehiculos',
            'activos',
            'mantenimiento',
            'fueraServicio',
            'total',
            'tiposUnidad',
            'tiposVehiculo'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'placa' => 'required|string|max:20|unique:vehiculo,placa',
            'marca' => 'nullable|string|max:50',
            'modelo' => 'nullable|string|max:50',
            'anio_fabricacion' => 'nullable|digits:4|integer',
            'id_tipo_unidad' => 'required|exists:tipo_unidad,id_tipo_unidad',
            'id_tipo_vehiculo' => 'required|exists:tipo_vehiculo,id_tipo_vehiculo',
            'cantidad_asientos' => 'nullable|integer|min:1',
            'cantidad_toneladas' => 'nullable|numeric|min:0',
            'estado' => 'required|in:activo,fuera de servicio,en mantenimiento',
        ]);

        Vehiculo::create($request->all());

        return redirect()->route('vehiculos.index')->with('success', 'Vehículo registrado correctamente.');
    }

    public function update(Request $request, $id)
    {
        $vehiculo = Vehiculo::findOrFail($id);

        $request->validate([
            'placa' => 'required|string|max:20|unique:vehiculo,placa,' . $vehiculo->id_vehiculo . ',id_vehiculo',
            'marca' => 'nullable|string|max:50',
            'modelo' => 'nullable|string|max:50',
            'anio_fabricacion' => 'nullable|digits:4|integer',
            'id_tipo_unidad' => 'required|exists:tipo_unidad,id_tipo_unidad',
            'id_tipo_vehiculo' => 'required|exists:tipo_vehiculo,id_tipo_vehiculo',
            'cantidad_asientos' => 'nullable|integer|min:1',
            'cantidad_toneladas' => 'nullable|numeric|min:0',
            'estado' => 'required|in:activo,fuera de servicio,en mantenimiento',
        ]);

        $vehiculo->update($request->all());

        return redirect()->route('vehiculos.index')->with('success', 'Vehículo actualizado correctamente.');
    }

    public function destroy($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $vehiculo->delete();

        return redirect()->route('vehiculos.index')->with('success', 'Vehículo eliminado correctamente.');
    }
}
