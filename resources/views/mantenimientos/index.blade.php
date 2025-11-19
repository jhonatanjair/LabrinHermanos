@extends('layouts.app')

@section('title', 'Gestión de Mantenimientos')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/proveedor.css') }}">
@endpush

@section('content')
<div class="proveedor-container">

    <!-- ENCABEZADO -->
    <div class="proveedor-header">
        <div>
            <h1 class="titulo">Gestión de Mantenimientos</h1>
            <p class="subtitulo">Administra todos los mantenimientos realizados</p>
        </div>
        <button class="btn-nuevo" id="btnAbrirModal">+ Nuevo Mantenimiento</button>
    </div>

    <!-- TABLA -->
    <div class="tabla-proveedor">
        <table>
            <thead>
                <tr>
                    <th>Vehículo</th>
                    <th>Proveedor</th>
                    <th>Tipo</th>
                    <th>Fecha</th>
                    <th>Descripción</th>
                    <th>Observaciones</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($mantenimientos as $m)
                <tr>
                    <td>{{ $m->vehiculo->placa ?? '-' }}</td>
                    <td>{{ $m->proveedor->nombre ?? '-' }}</td>
                    <td>{{ $m->tipo }}</td>
                    <td>{{ $m->fecha }}</td>
                    <td>{{ $m->descripcion }}</td>
                    <td>{{ $m->observaciones }}</td>

                    <td class="acciones">
                        <button class="btn-editar"
                            onclick="abrirEditar(
                                '{{ $m->id_mantenimiento }}',
                                '{{ $m->id_vehiculo }}',
                                '{{ $m->id_proveedor }}',
                                '{{ $m->tipo }}',
                                '{{ $m->fecha }}',
                                `{{ $m->descripcion }}`,
                                `{{ $m->observaciones }}`
                            )">✏️</button>

                        <form action="{{ route('mantenimientos.destroy', $m->id_mantenimiento) }}"
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn-eliminar" onclick="return confirm('¿Eliminar mantenimiento?')">🗑️</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10">No hay mantenimientos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


{{-- MODAL REGISTRAR --}}
<div id="modalNuevo" class="modal">
    <div class="modal-contenido">
        <h2>Registrar Mantenimiento</h2>

        <form action="{{ route('mantenimientos.store') }}" method="POST">
            @csrf

            <div class="campo">
                <label>Vehículo</label>
                <select name="id_vehiculo" required>
                    <option value="">Seleccione…</option>
                    @foreach($vehiculos as $v)
                    <option value="{{ $v->id_vehiculo }}">{{ $v->placa }}</option>
                    @endforeach
                </select>
            </div>

            <div class="campo">
                <label>Proveedor</label>
                <select name="id_proveedor">
                    <option value="">Sin proveedor</option>
                    @foreach($proveedores as $p)
                    <option value="{{ $p->id_proveedor }}">{{ $p->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div class="campo">
                <label>Tipo</label>
                <select name="tipo" required>
                    <option value="Preventivo">Preventivo</option>
                    <option value="Correctivo">Correctivo</option>
                </select>
            </div>

            <div class="campo">
                <label>Fecha</label>
                <input type="date" name="fecha">
            </div>

            <div class="campo">
                <label>Descripción</label>
                <textarea name="descripcion"></textarea>
            </div>

            <div class="campo">
                <label>Observaciones</label>
                <textarea name="observaciones"></textarea>
            </div>

            <div class="acciones-modal">
                <button type="button" id="cerrarNuevo" class="btn-cancelar">Cancelar</button>
                <button type="submit" class="btn-guardar">Guardar</button>
            </div>
        </form>
    </div>
</div>


{{-- MODAL EDITAR --}}
<div id="modalEditar" class="modal">
    <div class="modal-contenido">

        <h2>Editar Mantenimiento</h2>

        <form id="formEditar" method="POST">
            @csrf
            @method('PUT')

            <div class="campo">
                <label>Vehículo</label>
                <select id="edit_vehiculo" name="id_vehiculo" required>
                    @foreach($vehiculos as $v)
                    <option value="{{ $v->id_vehiculo }}">{{ $v->placa }}</option>
                    @endforeach
                </select>
            </div>

            <div class="campo">
                <label>Proveedor</label>
                <select id="edit_proveedor" name="id_proveedor">
                    <option value="">Sin proveedor</option>
                    @foreach($proveedores as $p)
                    <option value="{{ $p->id_proveedor }}">{{ $p->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div class="campo">
                <label>Tipo</label>
                <select id="edit_tipo" name="tipo">
                    <option value="Preventivo">Preventivo</option>
                    <option value="Correctivo">Correctivo</option>
                </select>
            </div>

            <div class="campo">
                <label>Fecha</label>
                <input type="date" id="edit_fecha" name="fecha">
            </div>

            <div class="campo">
                <label>Descripción</label>
                <textarea id="edit_descripcion" name="descripcion"></textarea>
            </div>

            <div class="campo">
                <label>Observaciones</label>
                <textarea id="edit_observaciones" name="observaciones"></textarea>
            </div>

            <div class="acciones-modal">
                <button type="button" id="cerrarEditar" class="btn-cancelar">Cancelar</button>
                <button type="submit" class="btn-guardar">Actualizar</button>
            </div>
        </form>
    </div>
</div>


@push('scripts')
<script>
document.getElementById('btnAbrirModal').onclick = () =>
    document.getElementById('modalNuevo').style.display = 'flex';

document.getElementById('cerrarNuevo').onclick = () =>
    document.getElementById('modalNuevo').style.display = 'none';

document.getElementById('cerrarEditar').onclick = () =>
    document.getElementById('modalEditar').style.display = 'none';

function abrirEditar(id, vehiculo, proveedor, tipo, fecha, descripcion, observaciones) {

    document.getElementById('edit_vehiculo').value = vehiculo;
    document.getElementById('edit_proveedor').value = proveedor || "";
    document.getElementById('edit_tipo').value = tipo;
    document.getElementById('edit_fecha').value = fecha;
    document.getElementById('edit_descripcion').value = descripcion;
    document.getElementById('edit_observaciones').value = observaciones;

    document.getElementById('formEditar').action = `/mantenimientos/${id}`;
    document.getElementById('modalEditar').style.display = 'flex';
}
</script>
@endpush

@endsection
