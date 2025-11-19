@extends('layouts.app')

@section('title', 'Módulo de Sueldos')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/empleados.css') }}">
@endpush

@section('content')
<div class="empleados-container">
    <div class="empleados-header">
        <h1 class="titulo">Módulo de Sueldos</h1>
        <button class="btn-nuevo" id="btnAbrirModal">+ Registrar</button>
    </div>

    <div class="buscador">
        <input type="text" id="buscarEmpleado" placeholder="Buscar empleados...">
    </div>

    <div class="tabla-empleados">
        <table>
            <thead>
                <tr>
                    <th>Nombres Completos</th>
                    <th>DNI</th>
                    <th>Cargo</th>
                    <th>Área</th>
                    <th>Fecha de Pago</th>
                    <th>Aporte</th>
                    <th>Sueldo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tablaCuerpo">
                @forelse($empleados as $empleado)
                    <tr>
                        <td>{{ $empleado->nombre_empleado }}</td>
                        <td>{{ $empleado->dni }}</td>
                        <td>{{ $empleado->cargo }}</td>
                        <td>{{ $empleado->area }}</td>
                        <td style="color:#e74c3c;">{{ $empleado->fecha_pago }}</td>
                        <td>{{ $empleado->aporte }}</td>
                        <td style="color:#27ae60;">S/. {{ number_format($empleado->sueldo, 2) }}</td>
                        <td class="acciones">
                            <button class="btn-editar" onclick="abrirModalEditar({{ $empleado->id_empleado }}, '{{ $empleado->nombre_empleado }}', '{{ $empleado->dni }}', '{{ $empleado->cargo }}', '{{ $empleado->area }}', '{{ $empleado->fecha_pago }}', '{{ $empleado->aporte }}', '{{ $empleado->sueldo }}')">✏️</button>
                            <form action="{{ route('empleados.destroy', $empleado->id_empleado) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-eliminar" onclick="return confirm('¿Eliminar este registro?')">🗑️</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="sin-registros">No hay empleados registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL -->
<div class="modal" id="modalEmpleado">
    <div class="modal-contenido">
        <h2 id="tituloModal">Registrar Empleado</h2>
        <form id="formEmpleado" method="POST">
            @csrf
            <input type="hidden" id="metodo" name="_method" value="POST">

            <div class="campo">
                <label>Nombres Completos</label>
                <input type="text" id="nombre_empleado" name="nombre_empleado" required>
            </div>

            <div class="campo">
                <label>DNI</label>
                <input type="text" id="dni" name="dni" required>
            </div>

            <div class="campo">
                <label>Cargo</label>
                <input type="text" id="cargo" name="cargo" required>
            </div>

            <div class="campo">
                <label>Área</label>
                <input type="text" id="area" name="area" required>
            </div>

            <div class="campo">
                <label>Fecha de Pago</label>
                <input type="text" id="fecha_pago" name="fecha_pago" required>
            </div>

            <div class="campo">
                <label>Aporte</label>
                <input type="text" id="aporte" name="aporte" required>
            </div>

            <div class="campo">
                <label>Sueldo</label>
                <input type="number" id="sueldo" name="sueldo" step="0.01" required>
            </div>

            <div class="acciones-modal">
                <button type="button" class="btn-cancelar" id="cerrarModal">Cancelar</button>
                <button type="submit" class="btn-guardar" id="btnGuardar">Guardar</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const modal = document.getElementById('modalEmpleado');
    const form = document.getElementById('formEmpleado');
    const tituloModal = document.getElementById('tituloModal');
    const metodoInput = document.getElementById('metodo');

    // Abrir modal para registrar
    document.getElementById('btnAbrirModal').addEventListener('click', () => {
        modal.style.display = 'flex';
        tituloModal.textContent = 'Registrar Empleado';
        form.action = "{{ route('empleados.store') }}";
        metodoInput.value = 'POST';
        form.reset();
    });

    // Cerrar modal
    document.getElementById('cerrarModal').addEventListener('click', () => modal.style.display = 'none');
    window.addEventListener('click', e => { if (e.target === modal) modal.style.display = 'none'; });

    // Abrir modal para editar
    function abrirModalEditar(id, nombre, dni, cargo, area, fecha_pago, aporte, sueldo) {
        modal.style.display = 'flex';
        tituloModal.textContent = 'Editar Empleado';
        form.action = `/empleados/${id}`;
        metodoInput.value = 'PUT';

        document.getElementById('nombre_empleado').value = nombre;
        document.getElementById('dni').value = dni;
        document.getElementById('cargo').value = cargo;
        document.getElementById('area').value = area;
        document.getElementById('fecha_pago').value = fecha_pago;
        document.getElementById('aporte').value = aporte;
        document.getElementById('sueldo').value = sueldo;
    }

    // Buscador
    document.getElementById('buscarEmpleado').addEventListener('keyup', function() {
        const valor = this.value.toLowerCase();
        document.querySelectorAll('#tablaCuerpo tr').forEach(fila => {
            fila.style.display = fila.textContent.toLowerCase().includes(valor) ? '' : 'none';
        });
    });
</script>
@endpush
@endsection
