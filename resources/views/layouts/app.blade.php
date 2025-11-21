<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>@yield('title', 'Sistema')</title>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/usuario.css') }}">
    <link rel="stylesheet" href="{{ asset('css/valorizacion.css') }}">
    @stack('styles')
</head>
<body>
    <div class="sidebar">
        <h2>Sistema Gestión</h2>
        <p>Panel Administrativo</p>
        <nav>
            <a href="{{ route('dashboard.index') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('usuarios.index') }}" class="{{ request()->is('usuarios') ? 'active' : '' }}">Gestión de Usuarios</a>
            <a href="#">Ventas</a>
            <a href="#">Cotizaciones</a>
            <a href="#">Gastos y Compras</a>
            <a href="{{ route('valorizaciones.index') }}" class="{{ request()->is('valorizaciones') ? 'active' : '' }}">Valorizaciones</a>
            <a href="{{ route('empleados.index') }}" class="{{ request()->is('empleados') ? 'active' : '' }}">Sueldos</a>
            <a href="{{ route('vehiculos.index') }}" class="{{ request()->is('vehiculos') ? 'active' : '' }}">Vehículos</a>
            <a href="{{ route('conductores.index') }}" class="{{ request()->is('conductores') ? 'active' : '' }}">Conductores</a>
            <a href="{{ route('proveedores.index') }}" class="{{ request()->is('proveedores') ? 'active' : '' }}">Proveedores</a>
            <a href="{{ route('viajes.index') }}" class="{{ request()->is('viajes') ? 'active' : '' }}">Viajes</a>
            <a href="{{ route('combustible.index') }}" class="{{ request()->is('combustibles') ? 'active' : '' }}">Combustible</a>
            <a href="{{ route('mantenimientos.index') }}" class="{{ request()->is('mantenimientos') ? 'active' : '' }}">Mantenimiento</a>
        </nav>
    </div>

    <div class="content">
        @yield('content')
    </div>

    {{-- 🚀 Solo Bootstrap JS (no CSS) para los modales --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
