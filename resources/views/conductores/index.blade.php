@extends('layouts.app')

@section('title', 'Gestión de Conductores')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/conductor.css') }}">
@endpush

@section('content')

<div class="conductores-container">

    <!-- ENCABEZADO -->
    <div class="conductores-header">
        <div>
            <h1 class="titulo">Gestión de Conductores</h1>
            <p class="subtitulo">Administra los datos de los conductores del sistema</p>
        </div>

        <button class="btn-nuevo" id="btnAbrirModal">
            + Nuevo Conductor
        </button>
    </div>

    <!-- TABLA -->
    <div class="tabla-conductores">
        <table>
            <thead>
                <tr>
                    <th>DNI</th>
                    <th>Nombre</th>
                    <th>Fecha Nacimiento</th>
                    <th>Teléfono</th>
                    <th>Licencia</th>
                    <th>SCTR</th>
                    <th>Record</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($conductores as $conductor)
                <tr>
                    <td>{{ $conductor->dni }}</td>
                    <td>{{ $conductor->nombre }}</td>
                    <td>{{ $conductor->fecha_nacimiento }}</td>
                    <td>{{ $conductor->telefono }}</td>
                    <td>{{ $conductor->licencia }}</td>
                    <td>{{ $conductor->sctr }}</td>
                    <td>{{ $conductor->record_conductor }}</td>

                    <td class="acciones">
                        <button class="btn-editar"
                            onclick="abrirModalEditar(
                                {{ $conductor->id_conductor }},
                                '{{ $conductor->dni }}',
                                '{{ $conductor->nombre }}',
                                '{{ $conductor->fecha_nacimiento }}',
                                '{{ $conductor->telefono }}',
                                '{{ $conductor->licencia }}',
                                '{{ $conductor->sctr }}',
                                `{{ $conductor->record_conductor }}`
                            )">✏️</button>

                        <form action="{{ route('conductores.destroy', $conductor->id_conductor) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn-eliminar" onclick="return confirm('¿Eliminar conductor?')">🗑️</button>
                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="8" style="text-align:center; padding:15px;">
                        No hay conductores registrados
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<!-- ========================================================= -->
<!-- ===================== MODAL REGISTRAR ==================== -->
<!-- ========================================================= -->

<div id="modalConductor" class="modal">
    <div class="modal-contenido">
        <h2>Registrar Conductor</h2>

        <form action="{{ route('conductores.store') }}" method="POST">
            @csrf

            <div class="campo">
                <label>DNI</label>
                <input type="text" name="dni" maxlength="8" required>
            </div>

            <div class="campo">
                <label>Nombre Completo</label>
                <input type="text" name="nombre" required>
            </div>

            <div class="campo">
                <label>Fecha de Nacimiento</label>
                <input type="date" name="fecha_nacimiento">
            </div>

            <div class="campo">
                <label>Teléfono</label>
                <input type="text" name="telefono">
            </div>

            <div class="campo">
                <label>Licencia</label>
                <input type="text" name="licencia">
            </div>

            <div class="campo">
                <label>SCTR</label>
                <input type="text" name="sctr">
            </div>

            <div class="campo">
                <label>Record del Conductor</label>
                <textarea name="record_conductor"></textarea>
            </div>

            <div class="acciones-modal">
                <button type="button" class="btn-cancelar" id="cerrarNuevo">Cancelar</button>
                <button type="submit" class="btn-guardar">Registrar</button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================= -->
<!-- ====================== MODAL EDITAR ===================== -->
<!-- ========================================================= -->

<div id="modalEditar" class="modal">
    <div class="modal-contenido">
        <h2>Editar Conductor</h2>

        <form id="formEditarConductor" method="POST">
            @csrf
            @method('PUT')

            <div class="campo">
                <label>DNI</label>
                <input type="text" id="edit_dni" name="dni" maxlength="8" required>
            </div>

            <div class="campo">
                <label>Nombre Completo</label>
                <input type="text" id="edit_nombre" name="nombre" required>
            </div>

            <div class="campo">
                <label>Fecha de Nacimiento</label>
                <input type="date" id="edit_fecha" name="fecha_nacimiento">
            </div>

            <div class="campo">
                <label>Teléfono</label>
                <input type="text" id="edit_telefono" name="telefono">
            </div>

            <div class="campo">
                <label>Licencia</label>
                <input type="text" id="edit_licencia" name="licencia">
            </div>

            <div class="campo">
                <label>SCTR</label>
                <input type="text" id="edit_sctr" name="sctr">
            </div>

            <div class="campo">
                <label>Record del Conductor</label>
                <textarea id="edit_record" name="record_conductor"></textarea>
            </div>

            <div class="acciones-modal">
                <button type="button" class="btn-cancelar" id="cerrarEditar">Cancelar</button>
                <button type="submit" class="btn-guardar">Actualizar</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    const modalNuevo = document.getElementById('modalConductor');
    const modalEditar = document.getElementById('modalEditar');

    document.getElementById('btnAbrirModal').onclick = () => modalNuevo.style.display = 'flex';
    document.getElementById('cerrarNuevo').onclick = () => modalNuevo.style.display = 'none';
    document.getElementById('cerrarEditar').onclick = () => modalEditar.style.display = 'none';

    window.abrirModalEditar = function(id, dni, nombre, fecha, telefono, licencia, sctr, record) {

        modalEditar.style.display = 'flex';

        document.getElementById('edit_dni').value = dni;
        document.getElementById('edit_nombre').value = nombre;
        document.getElementById('edit_fecha').value = fecha;
        document.getElementById('edit_telefono').value = telefono;
        document.getElementById('edit_licencia').value = licencia;
        document.getElementById('edit_sctr').value = sctr;
        document.getElementById('edit_record').value = record;

        document.getElementById('formEditarConductor').action = `/conductores/${id}`;
    };

    // Cerrar por click fuera
    window.onclick = (e) => {
        if (e.target === modalNuevo) modalNuevo.style.display = 'none';
        if (e.target === modalEditar) modalEditar.style.display = 'none';
    };

});
</script>
@endpush
