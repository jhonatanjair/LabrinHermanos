@extends('layouts.app')

@section('title', 'Gestión de Usuarios')

@section('content')

<link rel="stylesheet" href="{{ asset('css/usuario.css') }}">

<div class="usuarios-container">

    <!-- Encabezado -->
    <div class="usuarios-header">
        <div>
            <h1 class="titulo">Gestión de Usuarios</h1>
            <p class="subtitulo">Administra los usuarios del sistema</p>
        </div>
        <div>
            <button class="btn-nuevo" id="btnAbrirModal">+ Nuevo Usuario</button>
        </div>
    </div>

    <!-- Tabla -->
    <div class="tabla-usuarios">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->Nombre_Usuario }}</td>
                    <td>{{ $usuario->Correo }}</td>
                    <td>{{ $usuario->rol->Nombre_Rol ?? 'Sin rol' }}</td>
                    <td class="acciones">
                        <button type="button" class="btn-editar"
                            onclick="abrirModalEditar('{{ $usuario->ID_Usuario }}','{{ $usuario->Nombre_Usuario }}','{{ $usuario->Correo }}','{{ $usuario->ID_Rol }}')">✏️</button>
                        <form action="{{ route('usuarios.destroy', $usuario->ID_Usuario) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-eliminar" onclick="return confirm('¿Eliminar este usuario?')">🗑️</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL NUEVO USUARIO -->
<div id="modalUsuario" class="modal">
    <div class="modal-contenido">
        <h2>Registrar Usuario</h2>
        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf

            <div class="campo">
                <label>Nombre:</label>
                <input type="text" name="Nombre_Usuario" required>
            </div>

            <div class="campo">
                <label>Correo:</label>
                <input type="email" name="Correo" required>
            </div>

            <div class="campo">
                <label>Contraseña:</label>
                <input type="password" name="Contrasena" required>
            </div>

            <div class="campo">
                <label>Rol:</label>
                <select name="ID_Rol" required>
                    <option value="">Seleccione un rol</option>
                    @foreach(App\Models\Rol::all() as $rol)
                        <option value="{{ $rol->ID_Rol }}">{{ $rol->Nombre_Rol }}</option>
                    @endforeach
                </select>
            </div>

            <div class="acciones-modal">
                <button type="submit" class="btn-guardar">Guardar</button>
                <button type="button" id="btnCerrarModal" class="btn-cancelar">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDITAR USUARIO -->
<div id="modalEditar" class="modal">
    <div class="modal-contenido">
        <h2>Editar Usuario</h2>
        <form id="formEditar" method="POST">
            @csrf
            @method('PUT')

            <div class="campo">
                <label>Nombre:</label>
                <input type="text" id="edit_nombre" name="Nombre_Usuario" required>
            </div>

            <div class="campo">
                <label>Correo:</label>
                <input type="email" id="edit_correo" name="Correo" required>
            </div>

            <div class="campo">
                <label>Nueva Contraseña (opcional):</label>
                <input type="password" id="edit_contrasena" name="Contrasena" placeholder="Dejar en blanco si no desea cambiarla">
            </div>

            <div class="campo">
                <label>Rol:</label>
                <select id="edit_rol" name="ID_Rol" required>
                    <option value="">Seleccione un rol</option>
                    @foreach(App\Models\Rol::all() as $rol)
                        <option value="{{ $rol->ID_Rol }}">{{ $rol->Nombre_Rol }}</option>
                    @endforeach
                </select>
            </div>

            <div class="acciones-modal">
                <button type="submit" class="btn-guardar">Actualizar</button>
                <button type="button" id="btnCerrarEditar" class="btn-cancelar">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- JS de los modales -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Modal de creación
    const modalNuevo = document.getElementById('modalUsuario');
    const btnNuevo = document.getElementById('btnAbrirModal');
    const btnCerrarNuevo = document.getElementById('btnCerrarModal');

    btnNuevo.addEventListener('click', () => modalNuevo.style.display = 'flex');
    btnCerrarNuevo.addEventListener('click', () => modalNuevo.style.display = 'none');
    window.addEventListener('click', e => { if (e.target === modalNuevo) modalNuevo.style.display = 'none'; });

    // Modal de edición
    const modalEditar = document.getElementById('modalEditar');
    const btnCerrarEditar = document.getElementById('btnCerrarEditar');

    btnCerrarEditar.addEventListener('click', () => modalEditar.style.display = 'none');
    window.addEventListener('click', e => { if (e.target === modalEditar) modalEditar.style.display = 'none'; });
});

function abrirModalEditar(id, nombre, correo, idRol, estado) {
    const modal = document.getElementById('modalEditar');
    modal.style.display = 'flex';

    document.getElementById('edit_nombre').value = nombre;
    document.getElementById('edit_correo').value = correo;
    document.getElementById('edit_rol').value = idRol;

    document.getElementById('formEditar').action = `/usuarios/${id}`;
}
</script>

@endsection
