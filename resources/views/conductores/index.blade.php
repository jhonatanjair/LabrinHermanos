@extends('layouts.app')

@section('title', 'Gestión de Conductores')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/conductor.css') }}">
@endpush

@section('content')
<div class="conductor-container">

    <!-- ENCABEZADO -->
    <div class="conductor-header">
        <div>
            <h1 class="titulo">Gestión de Conductores</h1>
            <p class="subtitulo">Administra los conductores registrados</p>
        </div>
        <button class="btn-nuevo" id="btnAbrirModal">
            + Nuevo Conductor
        </button>
    </div>

    <!-- TABLA -->
    <div class="tabla-conductor">
        <table>
            <thead>
                <tr>
                    <th>DNI</th>
                    <th>Nombre</th>
                    <th>Fecha Nac.</th>
                    <th>Teléfono</th>
                    <th>Licencia</th>
                    <th>SCTR</th>
                    <th>Record</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($conductores as $c)
                    <tr>
                        <!-- DNI -->
                        <td>
                            @if($c->dni)
                                <a href="{{ asset('storage/'.$c->dni) }}" target="_blank" class="btn-pdf">
                                    <i class="fas fa-file-pdf"></i> Ver PDF
                                </a>
                            @else
                                <span class="sin-pdf">Sin archivo</span>
                            @endif
                        </td>

                        <!-- Nombre -->
                        <td>{{ $c->nombre }}</td>
                        <td>{{ $c->fecha_nacimiento }}</td>
                        <td>{{ $c->telefono }}</td>

                        <!-- Licencia -->
                        <td>
                            @if($c->licencia)
                                <a href="{{ asset('storage/'.$c->licencia) }}" target="_blank" class="btn-pdf">
                                    <i class="fas fa-file-pdf"></i> Ver PDF
                                </a>
                            @else
                                <span class="sin-pdf">Sin archivo</span>
                            @endif
                        </td>

                        <!-- SCTR -->
                        <td>
                            @if($c->sctr)
                                <a href="{{ asset('storage/'.$c->sctr) }}" target="_blank" class="btn-pdf">
                                    <i class="fas fa-file-pdf"></i> Ver PDF
                                </a>
                            @else
                                <span class="sin-pdf">Sin archivo</span>
                            @endif
                        </td>

                        <!-- Record -->
                        <td>
                            @if($c->record_conductor)
                                <a href="{{ asset('storage/'.$c->record_conductor) }}" target="_blank" class="btn-pdf">
                                    <i class="fas fa-file-pdf"></i> Ver PDF
                                </a>
                            @else
                                <span class="sin-pdf">Sin archivo</span>
                            @endif
                        </td>

                        <!-- Acciones -->
                        <td class="acciones">
                            <button class="btn-editar"
                                onclick="abrirModalEditar(
                                    '{{ $c->id_conductor }}',
                                    '{{ $c->nombre }}',
                                    '{{ $c->fecha_nacimiento }}',
                                    '{{ $c->telefono }}',
                                    '{{ $c->dni }}',
                                    '{{ $c->licencia }}',
                                    '{{ $c->sctr }}',
                                    '{{ $c->record_conductor }}'
                                )">
                                <i class="fas fa-edit"></i>
                            </button>

                            <form action="{{ route('conductores.destroy', $c->id_conductor) }}"
                                method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn-eliminar"
                                        onclick="return confirm('¿Eliminar este conductor?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>

                    </tr>
                @empty
                    <tr><td colspan="8">No hay conductores registrados.</td></tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>


<!-- MODAL REGISTRAR -->
<div id="modalConductor" class="modal">
    <div class="modal-contenido">
        <h2>Registrar Conductor</h2>

        <form action="{{ route('conductores.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="campo">
                <label>DNI (PDF)</label>
                <input type="file" name="dni" accept="application/pdf">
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
                <label>Licencia (PDF)</label>
                <input type="file" name="licencia" accept="application/pdf">
            </div>

            <div class="campo">
                <label>SCTR (PDF)</label>
                <input type="file" name="sctr" accept="application/pdf">
            </div>

            <div class="campo">
                <label>Record del Conductor (PDF)</label>
                <input type="file" name="record_conductor" accept="application/pdf">
            </div>

            <div class="acciones-modal">
                <button type="button" class="btn-cancelar" id="cerrarModal">Cancelar</button>
                <button type="submit" class="btn-guardar">Guardar</button>
            </div>
        </form>
    </div>
</div>


<!-- MODAL EDITAR -->
<div id="modalEditar" class="modal">
    <div class="modal-contenido">
        <h2>Editar Conductor</h2>

        <form id="formEditar" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="campo">
                <label>Nueva Licencia (PDF)</label>
                <input type="file" name="licencia" accept="application/pdf">
            </div>

            <div class="campo">
                <label>Nuevo SCTR (PDF)</label>
                <input type="file" name="sctr" accept="application/pdf">
            </div>

            <div class="campo">
                <label>Nuevo DNI (PDF)</label>
                <input type="file" name="dni" accept="application/pdf">
            </div>

            <div class="campo">
                <label>Nuevo Record (PDF)</label>
                <input type="file" name="record_conductor" accept="application/pdf">
            </div>

            <div class="acciones-modal">
                <button type="button" class="btn-cancelar" id="cerrarEditar">Cancelar</button>
                <button type="submit" class="btn-guardar">Actualizar</button>
            </div>

        </form>
    </div>
</div>



@push('scripts')
<script>
document.getElementById('btnAbrirModal').onclick = () =>
    document.getElementById('modalConductor').style.display = 'flex';

document.getElementById('cerrarModal').onclick = () =>
    document.getElementById('modalConductor').style.display = 'none';

document.getElementById('cerrarEditar').onclick = () =>
    document.getElementById('modalEditar').style.display = 'none';


function abrirModalEditar(id, nombre, fecha, telefono, dni, licencia, sctr, record) {
    document.getElementById('formEditar').action = `/conductores/${id}`;
    document.getElementById('modalEditar').style.display = 'flex';
}
</script>
@endpush

@endsection
