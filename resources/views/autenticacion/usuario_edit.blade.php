<form action="{{ route('usuarios.update', $usuario->ID_Usuario) }}" method="POST" class="form-editar">
    @csrf
    @method('PUT')

    <div class="campo">
        <label for="Nombre_Usuario">Nombre:</label>
        <input type="text" name="Nombre_Usuario" value="{{ old('Nombre_Usuario', $usuario->Nombre_Usuario) }}" required>
    </div>

    <div class="campo">
        <label for="Correo">Correo:</label>
        <input type="email" name="Correo" value="{{ old('Correo', $usuario->Correo) }}" required>
    </div>

    <div class="campo">
        <label for="Contrasena">Nueva Contraseña (opcional):</label>
        <input type="password" name="Contrasena" placeholder="Dejar en blanco si no desea cambiarla">
    </div>

    <div class="campo">
        <label for="ID_Rol">Rol:</label>
        <select name="ID_Rol" required>
            @foreach($roles as $rol)
                <option value="{{ $rol->ID_Rol }}" {{ $usuario->ID_Rol == $rol->ID_Rol ? 'selected' : '' }}>
                    {{ $rol->Nombre_Rol }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="acciones-modal">
        <button type="submit" class="btn-guardar">Actualizar</button>
        <a href="{{ route('usuarios.index') }}" class="btn-cancelar">Cancelar</a>
    </div>
</form>
