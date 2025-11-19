@extends('layouts.app')

@section('title', 'Gestión de Vehículos')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/vehiculo.css') }}">
@endpush

@section('content')
<div class="vehiculos-container">

    <!-- ENCABEZADO -->
    <div class="vehiculos-header">
        <div>
            <h1 class="titulo">Gestión de Vehículos</h1>
            <p class="subtitulo">Administra la flota de vehículos del sistema</p>
        </div>
        <button class="btn-nuevo" data-bs-toggle="modal" data-bs-target="#modalVehiculo">
            + Nuevo Vehículo
        </button>
    </div>

    <!-- TARJETAS RESUMEN -->
    <div class="tarjetas-resumen">
        <div class="tarjeta tarjeta-activos"><p>Activos</p><h2>{{ $activos ?? 0 }}</h2></div>
        <div class="tarjeta tarjeta-mantenimiento"><p>En Mantenimiento</p><h2>{{ $mantenimiento ?? 0 }}</h2></div>
        <div class="tarjeta tarjeta-fuera"><p>Fuera de Servicio</p><h2>{{ $fueraServicio ?? 0 }}</h2></div>
        <div class="tarjeta tarjeta-total"><p>Total Vehículos</p><h2>{{ $total ?? 0 }}</h2></div>
    </div>

    <!-- BUSCADOR -->
    <div class="buscador">
        <input type="text" id="buscarVehiculo" placeholder="Buscar vehículos...">
    </div>

    <!-- TABLA -->
    <div class="tabla-vehiculos">
        <table>
            <thead>
                <tr>
                    <th>Placa</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Año</th>
                    <th>Tipo Unidad</th>
                    <th>Tipo Vehículo</th>
                    <th>Asientos</th>
                    <th>Toneladas</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($vehiculos as $vehiculo)
                    <tr>
                        <td>{{ $vehiculo->placa }}</td>
                        <td>{{ $vehiculo->marca }}</td>
                        <td>{{ $vehiculo->modelo }}</td>
                        <td>{{ $vehiculo->anio_fabricacion }}</td>
                        <td>{{ $vehiculo->tipoUnidad->nombre ?? '-' }}</td>
                        <td>{{ $vehiculo->tipoVehiculo->nombre ?? '-' }}</td>
                        <td>{{ $vehiculo->cantidad_asientos }}</td>
                        <td>{{ $vehiculo->cantidad_toneladas }}</td>
                        <td>
                            <span class="estado {{ strtolower(str_replace(' ', '-', $vehiculo->estado)) }}">
                                {{ ucfirst($vehiculo->estado) }}
                            </span>
                        </td>
                        <td class="acciones">
                            <a href="{{ route('vehiculos.edit', $vehiculo->id_vehiculo) }}" class="btn-accion editar">✏️</a>
                            <form action="{{ route('vehiculos.destroy', $vehiculo->id_vehiculo) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-accion eliminar" onclick="return confirm('¿Deseas eliminar este vehículo?')">🗑️</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="sin-registros">No hay vehículos registrados</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL NUEVO VEHÍCULO -->
<div id="modalVehiculo" class="modal-personalizado">
    <div class="modal-contenido">
        <h2>Nuevo Vehículo</h2>
        <form action="{{ route('vehiculos.store') }}" method="POST">
            @csrf
            <div class="grid-datos">
                <div class="campo"><label>Placa</label><input type="text" name="placa" required></div>
                <div class="campo"><label>Marca</label><input type="text" name="marca"></div>
                <div class="campo"><label>Modelo</label><input type="text" name="modelo"></div>
                <div class="campo"><label>Año de Fabricación</label><input type="number" name="anio_fabricacion" min="1900" max="{{ date('Y') }}"></div>

                <div class="campo">
                    <label>Tipo de Unidad</label>
                    <select id="tipo_unidad" name="id_tipo_unidad" required>
                        <option value="">Seleccione...</option>
                        @foreach(App\Models\TipoUnidad::all() as $unidad)
                            <option value="{{ $unidad->id_tipo_unidad }}">{{ $unidad->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="campo">
                    <label>Tipo de Vehículo</label>
                    <select id="tipo_vehiculo" name="id_tipo_vehiculo" required>
                        <option value="">Seleccione...</option>
                        @foreach(App\Models\TipoVehiculo::all() as $vehiculo)
                            <option value="{{ $vehiculo->id_tipo_vehiculo }}" data-unidad="{{ $vehiculo->id_tipo_unidad }}" style="display:none;">
                                {{ $vehiculo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="campo"><label>Asientos</label><input type="number" name="cantidad_asientos"></div>
                <div class="campo"><label>Toneladas</label><input type="number" step="0.01" name="cantidad_toneladas"></div>
                <div class="campo">
                    <label>Estado</label>
                    <select name="estado">
                        <option value="activo">Activo</option>
                        <option value="en mantenimiento">En Mantenimiento</option>
                        <option value="fuera de servicio">Fuera de Servicio</option>
                    </select>
                </div>
            </div>
            <div class="acciones-form">
                <button type="button" class="btn-cancelar" id="cerrarModal">Cancelar</button>
                <button type="submit" class="btn-nuevo">Crear</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDITAR VEHÍCULO -->
<div id="modalEditarVehiculo" class="modal-personalizado">
    <div class="modal-contenido">
        <h2>Editar Vehículo</h2>
        <form id="formEditarVehiculo" method="POST">
            @csrf
            @method('PUT')

            <div class="grid-datos">
                <div class="campo"><label>Placa</label><input type="text" name="placa" id="edit_placa" required></div>
                <div class="campo"><label>Marca</label><input type="text" name="marca" id="edit_marca"></div>
                <div class="campo"><label>Modelo</label><input type="text" name="modelo" id="edit_modelo"></div>
                <div class="campo"><label>Año de Fabricación</label><input type="number" name="anio_fabricacion" id="edit_anio" min="1900" max="{{ date('Y') }}"></div>

                <div class="campo">
                    <label>Tipo de Unidad</label>
                    <select id="edit_tipo_unidad" name="id_tipo_unidad" required>
                        <option value="">Seleccione...</option>
                        @foreach(App\Models\TipoUnidad::all() as $unidad)
                            <option value="{{ $unidad->id_tipo_unidad }}">{{ $unidad->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="campo">
                    <label>Tipo de Vehículo</label>
                    <select id="edit_tipo_vehiculo" name="id_tipo_vehiculo" required>
                        <option value="">Seleccione...</option>
                        @foreach(App\Models\TipoVehiculo::all() as $vehiculo)
                            <option value="{{ $vehiculo->id_tipo_vehiculo }}" data-unidad="{{ $vehiculo->id_tipo_unidad }}" style="display:none;">
                                {{ $vehiculo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="campo"><label>Asientos</label><input type="number" name="cantidad_asientos" id="edit_asientos"></div>
                <div class="campo"><label>Toneladas</label><input type="number" step="0.01" name="cantidad_toneladas" id="edit_toneladas"></div>
                <div class="campo">
                    <label>Estado</label>
                    <select name="estado" id="edit_estado">
                        <option value="activo">Activo</option>
                        <option value="en mantenimiento">En Mantenimiento</option>
                        <option value="fuera de servicio">Fuera de Servicio</option>
                    </select>
                </div>
            </div>

            <div class="acciones-form">
                <button type="button" class="btn-cancelar" id="cerrarModalEditar">Cancelar</button>
                <button type="submit" class="btn-nuevo">Actualizar</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {

    // === MODAL NUEVO VEHÍCULO ===
    const btnNuevo = document.querySelector('.btn-nuevo');
    const modalNuevo = document.getElementById('modalVehiculo');
    const cerrarModalNuevo = document.getElementById('cerrarModal');
    const tipoUnidadSelect = document.getElementById('tipo_unidad');
    const tipoVehiculoSelect = document.getElementById('tipo_vehiculo');

    btnNuevo.addEventListener('click', () => {
        modalNuevo.style.display = 'flex';
        tipoUnidadSelect.value = '';
        tipoVehiculoSelect.value = '';
        tipoVehiculoSelect.querySelectorAll('option').forEach(op => {
            if (!op.value) return;
            op.style.display = 'none';
        });
    });

    cerrarModalNuevo.addEventListener('click', () => modalNuevo.style.display = 'none');
    window.addEventListener('click', e => { if (e.target === modalNuevo) modalNuevo.style.display = 'none'; });

    tipoUnidadSelect.addEventListener('change', function() {
        const unidadSeleccionada = this.value;
        tipoVehiculoSelect.value = '';
        tipoVehiculoSelect.querySelectorAll('option').forEach(op => {
            if (!op.value) return;
            op.style.display = (op.dataset.unidad === unidadSeleccionada) ? 'block' : 'none';
        });
    });


    // === MODAL EDITAR VEHÍCULO ===
    const modalEditar = document.getElementById('modalEditarVehiculo');
    const cerrarModalEditar = document.getElementById('cerrarModalEditar');
    const tipoUnidadEditar = document.getElementById('edit_tipo_unidad');
    const tipoVehiculoEditar = document.getElementById('edit_tipo_vehiculo');

    // Abrir modal de edición
    document.querySelectorAll('.btn-accion.editar').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();

            const row = this.closest('tr');
            const url = this.getAttribute('href');
            const id = url.split('/')[4];

            // Rellenar campos
            document.getElementById('edit_placa').value = row.children[0].textContent.trim();
            document.getElementById('edit_marca').value = row.children[1].textContent.trim();
            document.getElementById('edit_modelo').value = row.children[2].textContent.trim();
            document.getElementById('edit_anio').value = row.children[3].textContent.trim();
            document.getElementById('edit_asientos').value = row.children[6].textContent.trim();
            document.getElementById('edit_toneladas').value = row.children[7].textContent.trim();

            const estadoTexto = row.children[8].textContent.trim().toLowerCase();
            document.getElementById('edit_estado').value = estadoTexto;

            document.getElementById('formEditarVehiculo').action = `/vehiculos/${id}`;
            modalEditar.style.display = 'flex';
        });
    });

    // Cerrar modal de edición
    cerrarModalEditar.addEventListener('click', () => modalEditar.style.display = 'none');
    window.addEventListener('click', (e) => { if (e.target === modalEditar) modalEditar.style.display = 'none'; });

    // 🔹 FILTRAR tipo de vehículo al cambiar tipo de unidad (en edición)
    tipoUnidadEditar.addEventListener('change', function() {
        const unidadSeleccionada = this.value;
        tipoVehiculoEditar.value = '';

        tipoVehiculoEditar.querySelectorAll('option').forEach(op => {
            if (!op.value) return;
            op.style.display = (op.dataset.unidad === unidadSeleccionada) ? 'block' : 'none';
        });
    });
});
</script>
@endpush
@endsection

