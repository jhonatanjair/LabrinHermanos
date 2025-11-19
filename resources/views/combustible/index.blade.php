@extends('layouts.app')

@section('title', 'Registro de Combustible')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/proveedor.css') }}">
@endpush

@section('content')
<div class="proveedor-container">

    <div class="proveedor-header">
        <div>
            <h1 class="titulo">Registro de Combustible</h1>
            <p class="subtitulo">Control de consumo por vehículo</p>
        </div>

        <button class="btn-nuevo" id="btnAbrirModal">+ Registrar</button>
    </div>

    <div class="tabla-proveedor">
        <table>
            <thead>
                <tr>
                    <th>Vehículo</th>
                    <th>Fecha</th>
                    <th>Galones</th>
                    <th>Costo/Galón</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($combustibles as $c)
                <tr>
                    <td>{{ $c->vehiculo->placa }}</td>
                    <td>{{ $c->fecha }}</td>
                    <td>{{ $c->cantidad_galones }}</td>
                    <td>S/ {{ $c->costo_galon }}</td>
                    <td><b>S/ {{ $c->total }}</b></td>

                    <td class="acciones">

                        <button class="btn-editar"
                            onclick="editarCombustible(
                                '{{ $c->id_combustible }}',
                                '{{ $c->id_vehiculo }}',
                                '{{ $c->fecha }}',
                                '{{ $c->cantidad_galones }}',
                                '{{ $c->costo_galon }}'
                            )">✏️</button>

                        <form action="{{ route('combustible.destroy', $c->id_combustible) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn-eliminar" onclick="return confirm('¿Eliminar registro?')">🗑️</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6">Sin registros</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL REGISTRAR -->
<div id="modalNuevo" class="modal">
    <div class="modal-contenido">
        <h2>Registrar Combustible</h2>

        <form action="{{ route('combustible.store') }}" method="POST">
            @csrf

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
                <label>Fecha</label>
                <input type="date" name="fecha" required>
            </div>

            <div class="campo">
                <label>Cantidad Galones</label>
                <input type="number" step="0.01" name="cantidad_galones" id="galones" required>
            </div>

            <div class="campo">
                <label>Costo por Galón</label>
                <input type="number" step="0.01" name="costo_galon" id="costo_galon" required>
            </div>

            <div class="campo">
                <label>Total (Automático)</label>
                <input type="text" id="total_calc" disabled>
            </div>

            <div class="acciones-modal">
                <button type="button" class="btn-cancelar" onclick="cerrarNuevo()">Cancelar</button>
                <button type="submit" class="btn-guardar">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDITAR -->
<div id="modalEditar" class="modal">
    <div class="modal-contenido">
        <h2>Editar Registro</h2>

        <form id="formEditar" method="POST">
            @csrf @method('PUT')

            <div class="campo">
                <label>Vehículo</label>
                <select name="id_vehiculo" id="edit_vehiculo"></select>
            </div>

            <div class="campo">
                <label>Fecha</label>
                <input type="date" id="edit_fecha" name="fecha">
            </div>

            <div class="campo">
                <label>Galones</label>
                <input type="number" step="0.01" id="edit_galones" name="cantidad_galones">
            </div>

            <div class="campo">
                <label>Costo/Galón</label>
                <input type="number" step="0.01" id="edit_costo" name="costo_galon">
            </div>

            <div class="acciones-modal">
                <button type="button" class="btn-cancelar" onclick="cerrarEditar()">Cancelar</button>
                <button type="submit" class="btn-guardar">Actualizar</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('btnAbrirModal').onclick = () =>
    document.getElementById('modalNuevo').style.display = 'flex';

function cerrarNuevo() {
    document.getElementById('modalNuevo').style.display = 'none';
}

function cerrarEditar() {
    document.getElementById('modalEditar').style.display = 'none';
}

// CALCULAR TOTAL AUTOMÁTICO
document.querySelectorAll('#galones, #costo_galon').forEach(input => {
    input.addEventListener('input', () => {
        let g = parseFloat(document.getElementById('galones').value) || 0;
        let c = parseFloat(document.getElementById('costo_galon').value) || 0;
        document.getElementById('total_calc').value = (g * c).toFixed(2);
    });
});

// EDITAR
function editarCombustible(id, vehiculo, fecha, galones, costo) {
    document.getElementById('edit_vehiculo').innerHTML = `{!! 
        $vehiculos->map(fn($v) => "<option value='$v->id_vehiculo'>$v->placa</option>")->implode('') 
    !!}`;

    document.getElementById('edit_vehiculo').value = vehiculo;
    document.getElementById('edit_fecha').value = fecha;
    document.getElementById('edit_galones').value = galones;
    document.getElementById('edit_costo').value = costo;

    document.getElementById('formEditar').action = `/combustible/${id}`;
    document.getElementById('modalEditar').style.display = 'flex';
}
</script>
@endpush

@endsection
