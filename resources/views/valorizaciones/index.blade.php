@extends('layouts.app')

@section('title', 'Gestión de Valorizaciones')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/valorizacion.css') }}">
@endpush

@section('content')
<div class="vehiculos-container">

    <!-- ENCABEZADO -->
    <div class="vehiculos-header">
        <div>
            <h1 class="titulo">Gestión de Valorizaciones</h1>
            <p class="subtitulo">Administra las valorizaciones registradas</p>
        </div>
        <button class="btn-nuevo" id="btnAbrirModal">+ Nueva Valorización</button>
    </div>

    <!-- TABLA -->
    <div class="tabla-vehiculos">
        <table>
            <thead>
                <tr>
                    <th>Tipo Unidad</th>
                    <th>Tipo Vehículo</th>
                    <th>Placa</th>
                    <th>Actividad</th>
                    <th>Ruta</th>
                    <th>Fecha</th>
                    <th>Total Viajes</th>
                    <th>Precio Unitario (S/)</th>
                    <th>Total (S/)</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($valorizaciones as $val)
                    <tr>
                        <td>{{ $val->tipoUnidad->nombre ?? '-' }}</td>
                        <td>{{ $val->tipoVehiculo->nombre ?? '-' }}</td>
                        <td>{{ $val->vehiculo->placa ?? '-' }}</td>
                        <td>{{ $val->actividad }}</td>
                        <td>{{ $val->ruta }}</td>
                        <td>{{ $val->fecha }}</td>
                        <td>{{ $val->total_viaje }}</td>
                        <td>{{ $val->precio_unitario }}</td>
                        <td>{{ number_format($val->total_general, 2) }}</td>
                        <td class="acciones">
                            <!-- Botón EDITAR con data-* -->
                            <button
                                type="button"
                                class="btn-editar"
                                data-id="{{ $val->id_valorizacion }}"
                                data-id_tipo_unidad="{{ $val->id_tipo_unidad }}"
                                data-id_tipo_vehiculo="{{ $val->id_tipo_vehiculo }}"
                                data-id_vehiculo="{{ $val->id_vehiculo }}"
                                data-actividad="{{ $val->actividad }}"
                                data-ruta="{{ $val->ruta }}"
                                data-fecha="{{ $val->fecha }}"
                                data-total_viaje="{{ $val->total_viaje }}"
                                data-precio_unitario="{{ $val->precio_unitario }}"
                                data-total_general="{{ $val->total_general }}"
                            >✏️</button>

                            <!-- ELIMINAR -->
                            <form action="{{ route('valorizaciones.destroy', $val->id_valorizacion) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-eliminar" onclick="return confirm('¿Eliminar esta valorización?')">🗑️</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="sin-registros">No hay valorizaciones registradas</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL CREAR / EDITAR -->
<div id="modalValorizacion" class="modal-personalizado">
    <div class="modal-contenido">
        <h2 id="tituloModal">Nueva Valorización</h2>

        <form id="formValorizacion" action="{{ route('valorizaciones.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id_valorizacion" id="id_valorizacion">

            <div class="grid-datos">
                <div class="campo">
                    <label>Tipo de Unidad</label>
                    <select id="id_tipo_unidad" name="id_tipo_unidad" required>
                        <option value="">Seleccione...</option>
                        @foreach(App\Models\TipoUnidad::all() as $unidad)
                            <option value="{{ $unidad->id_tipo_unidad }}">{{ $unidad->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="campo">
                    <label>Tipo de Vehículo</label>
                    <select id="id_tipo_vehiculo" name="id_tipo_vehiculo" required>
                        <option value="">Seleccione...</option>
                        @foreach(App\Models\TipoVehiculo::all() as $tv)
                            <option value="{{ $tv->id_tipo_vehiculo }}"
                                    data-unidad="{{ $tv->id_tipo_unidad }}"
                                    style="display:none;">
                                {{ $tv->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="campo">
                    <label>Placa (Vehículo)</label>
                    <select id="id_vehiculo" name="id_vehiculo" required>
                        <option value="">Seleccione...</option>
                        @foreach(App\Models\Vehiculo::all() as $v)
                            <option value="{{ $v->id_vehiculo }}"
                                    data-tipo="{{ $v->id_tipo_vehiculo }}">
                                {{ $v->placa }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="campo">
                    <label>Actividad</label>
                    <input type="text" name="actividad" id="actividad" required>
                </div>

                <div class="campo">
                    <label>Ruta</label>
                    <input type="text" name="ruta" id="ruta" required>
                </div>

                <div class="campo">
                    <label>Fecha</label>
                    <input type="date" name="fecha" id="fecha" required>
                </div>

                <div class="campo">
                    <label>Total de Viajes</label>
                    <input type="number" step="1" name="total_viaje" id="total_viaje" required>
                </div>

                <div class="campo">
                    <label>Precio Unitario (S/)</label>
                    <input type="number" step="0.01" name="precio_unitario" id="precio_unitario" required>
                </div>

                <div class="campo">
                    <label>Total (S/)</label>
                    <input type="text" id="total_general" name="total_general" readonly>
                </div>
            </div>

            <div class="acciones-form">
                <button type="button" class="btn-cancelar" id="btnCerrarModal">Cancelar</button>
                <button type="submit" class="btn-nuevo" id="btnGuardar">Guardar</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('modalValorizacion');
    const btnAbrir = document.getElementById('btnAbrirModal');
    const btnCerrar = document.getElementById('btnCerrarModal');
    const form = document.getElementById('formValorizacion');

    const selectUnidad = document.getElementById('id_tipo_unidad');
    const selectTipoVehiculo = document.getElementById('id_tipo_vehiculo');
    const selectVehiculo = document.getElementById('id_vehiculo');

    const inputActividad = document.getElementById('actividad');
    const inputRuta = document.getElementById('ruta');
    const inputFecha = document.getElementById('fecha');
    const inputTotalViaje = document.getElementById('total_viaje');
    const inputPrecioUnitario = document.getElementById('precio_unitario');
    const inputTotalGeneral = document.getElementById('total_general');

    // ---------- UTILIDADES ----------
    function mostrarModal() {
        modal.style.display = 'flex';
    }

    function ocultarModal() {
        modal.style.display = 'none';
    }

    function limpiarMetodoPut() {
        const methodInput = form.querySelector('input[name="_method"]');
        if (methodInput) methodInput.remove();
    }

    function setMetodoPut() {
        let methodInput = form.querySelector('input[name="_method"]');
        if (!methodInput) {
            methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            form.appendChild(methodInput);
        }
        methodInput.value = 'PUT';
    }

    function recalcularTotal() {
        const viajes = parseFloat(inputTotalViaje.value) || 0;
        const precio = parseFloat(inputPrecioUnitario.value) || 0;
        inputTotalGeneral.value = (viajes * precio).toFixed(2);
    }

    // Filtra tipos de vehículo según unidad
    function filtrarTiposVehiculo(idUnidad) {
        selectTipoVehiculo.value = '';
        [...selectTipoVehiculo.options].forEach(op => {
            if (!op.value) return;
            op.style.display = (op.dataset.unidad === idUnidad) ? 'block' : 'none';
        });
    }

    // Filtra vehículos según tipo de vehículo
    function filtrarVehiculos(idTipoVehiculo) {
        selectVehiculo.value = '';
        [...selectVehiculo.options].forEach(op => {
            if (!op.value) return;
            op.style.display = (op.dataset.tipo === idTipoVehiculo) ? 'block' : 'none';
        });
    }

    // ---------- NUEVA VALORIZACIÓN ----------
    btnAbrir.addEventListener('click', () => {
        document.getElementById('tituloModal').innerText = "Nueva Valorización";
        form.action = "{{ route('valorizaciones.store') }}";
        form.reset();
        limpiarMetodoPut();
        inputTotalGeneral.value = '';
        // Mostrar todos los selects limpios
        [...selectTipoVehiculo.options].forEach(op => { if (op.value) op.style.display = 'none'; });
        [...selectVehiculo.options].forEach(op => { if (op.value) op.style.display = 'none'; });
        mostrarModal();
    });

    // ---------- EDITAR (CARGAR DATOS EN MODAL) ----------
    document.querySelectorAll('.btn-editar').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;

            document.getElementById('tituloModal').innerText = "Editar Valorización";
            form.action = `/valorizaciones/${id}`;
            setMetodoPut();

            // Set valores base
            document.getElementById('id_valorizacion').value = id;

            const idUnidad = this.dataset.id_tipo_unidad;
            const idTipoVehiculo = this.dataset.id_tipo_vehiculo;
            const idVehiculo = this.dataset.id_vehiculo;

            selectUnidad.value = idUnidad;
            filtrarTiposVehiculo(idUnidad);
            selectTipoVehiculo.value = idTipoVehiculo;
            filtrarVehiculos(idTipoVehiculo);
            selectVehiculo.value = idVehiculo;

            inputActividad.value = this.dataset.actividad || '';
            inputRuta.value = this.dataset.ruta || '';
            inputFecha.value = this.dataset.fecha || '';
            inputTotalViaje.value = this.dataset.total_viaje || 0;
            inputPrecioUnitario.value = this.dataset.precio_unitario || 0;
            inputTotalGeneral.value = (this.dataset.total_general || 0).toString();

            mostrarModal();
        });
    });

    // ---------- EVENTOS ----------
    btnCerrar.addEventListener('click', ocultarModal);
    window.addEventListener('click', e => { if (e.target === modal) ocultarModal(); });

    selectUnidad.addEventListener('change', function () {
        filtrarTiposVehiculo(this.value);
        selectVehiculo.value = '';
        [...selectVehiculo.options].forEach(op => { if (op.value) op.style.display = 'none'; });
    });

    selectTipoVehiculo.addEventListener('change', function () {
        filtrarVehiculos(this.value);
    });

    inputTotalViaje.addEventListener('input', recalcularTotal);
    inputPrecioUnitario.addEventListener('input', recalcularTotal);
});
</script>
@endpush
@endsection
