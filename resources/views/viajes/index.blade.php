@extends('layouts.app')

@section('title', 'Gestión de Viajes')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/viajes.css') }}">
@endpush

@section('content')
<div class="proveedor-container">

    <!-- ENCABEZADO -->
    <div class="proveedor-header">
        <div>
            <h1 class="titulo">Gestión de Viajes</h1>
            <p class="subtitulo">Administra todos los viajes realizados</p>
        </div>
        <button class="btn-nuevo" id="btnAbrirModal">
            + Nuevo Viaje
        </button>
    </div>

    <!-- TABLA -->
    <div class="tabla-proveedor">
        <table>
            <thead>
                <tr>
                    <th>Placa</th>
                    <th>Conductor</th>
                    <th>Fecha</th>
                    <th>Partida</th>
                    <th>Llegada</th>
                    <th>Horas</th>
                    <th>Costo</th>
                    <th>N° Viajes</th>
                    <th>Observaciones</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($viajes as $viaje)
                <tr>
                    <td>{{ $viaje->vehiculo->placa ?? '-' }}</td>
                    <td>{{ $viaje->conductor->nombre ?? '-' }}</td>
                    <td>{{ $viaje->fecha }}</td>
                    <td>{{ $viaje->punto_partida }}</td>
                    <td>{{ $viaje->punto_llegada }}</td>
                    <td>{{ $viaje->horas_viaje }}</td>
                    <td>S/ {{ $viaje->costo_viaje }}</td>
                    <td>{{ $viaje->numero_viajes }}</td>
                    <td>{{ $viaje->observaciones }}</td>

                    <td class="acciones">
                        <button class="btn-editar"
                            onclick="abrirModalEditar(
                                '{{ $viaje->id_viaje }}',
                                '{{ $viaje->id_vehiculo }}',
                                '{{ $viaje->id_conductor }}',
                                '{{ $viaje->fecha }}',
                                '{{ $viaje->punto_partida }}',
                                '{{ $viaje->punto_llegada }}',
                                '{{ $viaje->horas_viaje }}',
                                '{{ $viaje->costo_viaje }}',
                                '{{ $viaje->numero_viajes }}',
                                `{{ $viaje->observaciones }}`
                            )">✏️</button>

                        <form action="{{ route('viajes.destroy', $viaje->id_viaje) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn-eliminar" onclick="return confirm('¿Eliminar este viaje?')">🗑️</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10">No hay viajes registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL REGISTRAR -->
<div id="modalViaje" class="modal">
    <div class="modal-card">
        <h2 class="modal-title">Registrar Viaje</h2>

        <form action="{{ route('viajes.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="campo">
                    <label>Vehículo (Placa)</label>
                    <select name="id_vehiculo" required>
                        <option value="">Seleccione...</option>
                        @foreach($vehiculos as $v)
                            <option value="{{ $v->id_vehiculo }}">{{ $v->placa }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="campo">
                    <label>Conductor</label>
                    <select name="id_conductor" required>
                        <option value="">Seleccione...</option>
                        @foreach($conductores as $c)
                            <option value="{{ $c->id_conductor }}">{{ $c->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="campo">
                    <label>Fecha</label>
                    <input type="date" name="fecha">
                </div>

                <div class="campo">
                    <label>Punto de Partida</label>
                    <input type="text" name="punto_partida">
                </div>

                <div class="campo">
                    <label>Punto de Llegada</label>
                    <input type="text" name="punto_llegada">
                </div>

                <div class="campo">
                    <label>Horas de Viaje</label>
                    <input type="number" step="0.01" name="horas_viaje">
                </div>

                <div class="campo">
                    <label>Costo del Viaje</label>
                    <input type="number" step="0.01" name="costo_viaje">
                </div>

                <div class="campo">
                    <label>Número de Viajes</label>
                    <input type="number" name="numero_viajes">
                </div>

                <div class="campo-full">
                    <label>Observaciones</label>
                    <textarea name="observaciones"></textarea>
                </div>

            </div>

            <div class="acciones-form">
                <button type="button" class="btn-cancelar" id="cerrarModal">Cancelar</button>
                <button type="submit" class="btn-crear">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDITAR -->
<div id="modalEditar" class="modal">
    <div class="modal-card">
        <h2 class="modal-title">Editar Viaje</h2>

        <form id="formEditar" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="campo">
                    <label>Vehículo</label>
                    <select name="id_vehiculo" id="edit_vehiculo">
                        @foreach($vehiculos as $v)
                            <option value="{{ $v->id_vehiculo }}">{{ $v->placa }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="campo">
                    <label>Conductor</label>
                    <select name="id_conductor" id="edit_conductor">
                        @foreach($conductores as $c)
                            <option value="{{ $c->id_conductor }}">{{ $c->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="campo">
                    <label>Fecha</label>
                    <input type="date" id="edit_fecha" name="fecha">
                </div>

                <div class="campo">
                    <label>Partida</label>
                    <input type="text" id="edit_partida" name="punto_partida">
                </div>

                <div class="campo">
                    <label>Llegada</label>
                    <input type="text" id="edit_llegada" name="punto_llegada">
                </div>

                <div class="campo">
                    <label>Horas</label>
                    <input type="number" step="0.01" id="edit_horas" name="horas_viaje">
                </div>

                <div class="campo">
                    <label>Costo</label>
                    <input type="number" step="0.01" id="edit_costo" name="costo_viaje">
                </div>

                <div class="campo">
                    <label>N° Viajes</label>
                    <input type="number" id="edit_numviajes" name="numero_viajes">
                </div>

                <div class="campo-full">
                    <label>Observaciones</label>
                    <textarea id="edit_observaciones" name="observaciones"></textarea>
                </div>

            </div>

            <div class="acciones-form">
                <button type="button" class="btn-cancelar" id="cerrarEditar">Cancelar</button>
                <button type="submit" class="btn-crear">Actualizar</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('btnAbrirModal').onclick = () =>
    document.getElementById('modalViaje').style.display = 'flex';

document.getElementById('cerrarModal').onclick = () =>
    document.getElementById('modalViaje').style.display = 'none';

document.getElementById('cerrarEditar').onclick = () =>
    document.getElementById('modalEditar').style.display = 'none';

function abrirModalEditar(id, vehiculo, conductor, fecha, partida, llegada, horas, costo, num, obs) {
    document.getElementById('edit_vehiculo').value = vehiculo;
    document.getElementById('edit_conductor').value = conductor;
    document.getElementById('edit_fecha').value = fecha;
    document.getElementById('edit_partida').value = partida;
    document.getElementById('edit_llegada').value = llegada;
    document.getElementById('edit_horas').value = horas;
    document.getElementById('edit_costo').value = costo;
    document.getElementById('edit_numviajes').value = num;
    document.getElementById('edit_observaciones').value = obs;

    document.getElementById('formEditar').action = `/viajes/${id}`;
    document.getElementById('modalEditar').style.display = 'flex';
}
</script>
@endpush

@endsection
