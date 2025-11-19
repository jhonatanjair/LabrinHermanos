@extends('layouts.app')

@section('title', 'Gestión de Proveedores')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/proveedor.css') }}">
@endpush

@section('content')

<div class="proveedor-container">

    <div class="proveedor-header">
        <div>
            <h1 class="titulo">Gestión de Proveedores</h1>
            <p class="subtitulo">Administra los proveedores registrados</p>
        </div>
        <button class="btn-nuevo" id="abrirModalNuevo">+ Nuevo Proveedor</button>
    </div>

    <div class="tabla-proveedor">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Razón Social</th>
                    <th>RUC</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Email</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($proveedores as $p)
                <tr>
                    <td>{{ $p->nombre }}</td>
                    <td>{{ $p->razon_social }}</td>
                    <td>{{ $p->ruc }}</td>
                    <td>{{ $p->telefono }}</td>
                    <td>{{ $p->direccion }}</td>
                    <td>{{ $p->email }}</td>

                    <td class="acciones">
                        <button class="btn-editar"
                            onclick="abrirModalEditar('{{ $p->id_proveedor }}','{{ $p->nombre }}','{{ $p->razon_social }}','{{ $p->ruc }}','{{ $p->telefono }}','{{ $p->direccion }}','{{ $p->email }}')">
                            ✏️
                        </button>

                        <form action="{{ route('proveedores.destroy', $p->id_proveedor) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn-eliminar" onclick="return confirm('¿Eliminar este proveedor?')">🗑️</button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>


<!-- MODAL CREAR -->
<div id="modalNuevo" class="modal">
    <div class="modal-contenido">

        <h2>Registrar Proveedor</h2>

        <form action="{{ route('proveedores.store') }}" method="POST">
            @csrf

            <div class="campo">
                <label>Nombre </label>
                <input type="text" name="nombre" required>
            </div>

            <div class="campo">
                <label>Razón Social </label>
                <input type="text" name="razon_social">
            </div>

            <div class="campo">
                <label>RUC</label>
                <input type="text" name="ruc" required>
            </div>

            <div class="campo">
                <label>Teléfono</label>
                <input type="text" name="telefono">
            </div>

            <div class="campo">
                <label>Dirección</label>
                <input type="text" name="direccion">
            </div>

            <div class="campo">
                <label>Email</label>
                <input type="email" name="email">
            </div>

            <div class="acciones-modal">
                <button type="submit" class="btn-guardar">Guardar</button>
                <button type="button" class="btn-cancelar" id="cerrarModalNuevo">Cancelar</button>
            </div>
        </form>

    </div>
</div>


<!-- MODAL EDITAR -->
<div id="modalEditar" class="modal">
    <div class="modal-contenido">

        <h2>Editar Proveedor</h2>

        <form id="formEditar" method="POST">
            @csrf
            @method('PUT')

            <div class="campo">
                <label>Nombre</label>
                <input type="text" id="edit_nombre" name="nombre" required>
            </div>

            <div class="campo">
                <label>Razón Social</label>
                <input type="text" id="edit_razon" name="razon_social">
            </div>

            <div class="campo">
                <label>RUC</label>
                <input type="text" id="edit_ruc" name="ruc" required>
            </div>

            <div class="campo">
                <label>Teléfono</label>
                <input type="text" id="edit_telefono" name="telefono">
            </div>

            <div class="campo">
                <label>Dirección</label>
                <input type="text" id="edit_direccion" name="direccion">
            </div>

            <div class="campo">
                <label>Email</label>
                <input type="email" id="edit_email" name="email">
            </div>

            <div class="acciones-modal">
                <button type="submit" class="btn-guardar">Actualizar</button>
                <button type="button" id="cerrarModalEditar" class="btn-cancelar">Cancelar</button>
            </div>

        </form>
    </div>
</div>


<script>
    const modalNuevo = document.getElementById('modalNuevo');
    const modalEditar = document.getElementById('modalEditar');

    document.getElementById('abrirModalNuevo').onclick = () => modalNuevo.style.display = 'flex';
    document.getElementById('cerrarModalNuevo').onclick = () => modalNuevo.style.display = 'none';
    document.getElementById('cerrarModalEditar').onclick = () => modalEditar.style.display = 'none';

    // Cargar datos en modal editar
    function abrirModalEditar(id, nombre, razon, ruc, telefono, direccion, email) {

        modalEditar.style.display = 'flex';

        document.getElementById('edit_nombre').value = nombre;
        document.getElementById('edit_razon').value = razon;
        document.getElementById('edit_ruc').value = ruc;
        document.getElementById('edit_telefono').value = telefono;
        document.getElementById('edit_direccion').value = direccion;
        document.getElementById('edit_email').value = email;

        document.getElementById('formEditar').action = `/proveedores/${id}`;
    }

</script>

@endsection
