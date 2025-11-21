<?php

namespace App\Http\Controllers;

use App\Models\Conductor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ConductorController extends Controller
{
    // Mostrar lista
    public function index()
    {
        $conductores = Conductor::all();
        return view('conductores.index', compact('conductores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dni' => 'nullable|file|mimes:pdf|max:2048',
            'nombre' => 'required|string|max:100',
            'fecha_nacimiento' => 'nullable|date',
            'telefono' => 'nullable|string|max:20',
            'licencia' => 'nullable|file|mimes:pdf|max:2048',
            'sctr' => 'nullable|file|mimes:pdf|max:2048',
            'record_conductor' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $data = $request->all();

        // Guardar archivos PDF
        if ($request->hasFile('dni')) {
            $data['dni'] = $request->file('dni')->store('dni', 'public');
        }

        if ($request->hasFile('licencia')) {
            $data['licencia'] = $request->file('licencia')->store('licencias', 'public');
        }

        if ($request->hasFile('sctr')) {
            $data['sctr'] = $request->file('sctr')->store('sctr', 'public');
        }

        if ($request->hasFile('record_conductor')) {
            $data['record_conductor'] = $request->file('record_conductor')->store('records', 'public');
        }

        Conductor::create($data);

        return redirect()->route('conductores.index')
            ->with('success', 'Conductor registrado correctamente.');
    }


    // ================================
    //      ACTUALIZAR CONDUCTOR
    // ================================
    public function update(Request $request, $id)
    {
        $conductor = Conductor::findOrFail($id);

        $request->validate([
            'dni' => 'nullable|file|mimes:pdf|max:2048',
            'nombre' => 'required|string|max:100',
            'fecha_nacimiento' => 'nullable|date',
            'telefono' => 'nullable|string|max:20',
            'licencia' => 'nullable|file|mimes:pdf|max:2048',
            'sctr' => 'nullable|file|mimes:pdf|max:2048',
            'record_conductor' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $data = $request->all();

        // DNI
        if ($request->hasFile('dni')) {
            if ($conductor->dni && Storage::disk('public')->exists($conductor->dni)) {
                Storage::disk('public')->delete($conductor->dni);
            }
            $data['dni'] = $request->file('dni')->store('dni', 'public');
        }

        // LICENCIA
        if ($request->hasFile('licencia')) {
            if ($conductor->licencia && Storage::disk('public')->exists($conductor->licencia)) {
                Storage::disk('public')->delete($conductor->licencia);
            }
            $data['licencia'] = $request->file('licencia')->store('licencias', 'public');
        }

        // SCTR
        if ($request->hasFile('sctr')) {
            if ($conductor->sctr && Storage::disk('public')->exists($conductor->sctr)) {
                Storage::disk('public')->delete($conductor->sctr);
            }
            $data['sctr'] = $request->file('sctr')->store('sctr', 'public');
        }

        // RECORD
        if ($request->hasFile('record_conductor')) {
            if ($conductor->record_conductor && Storage::disk('public')->exists($conductor->record_conductor)) {
                Storage::disk('public')->delete($conductor->record_conductor);
            }
            $data['record_conductor'] = $request->file('record_conductor')->store('records', 'public');
        }

        $conductor->update($data);

        return redirect()->route('conductores.index')
            ->with('success', 'Conductor actualizado correctamente.');
    }
}
