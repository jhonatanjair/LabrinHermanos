<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | L.H.</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <div class="login-container">
        <div class="login-left">
            <img src="{{ asset('logo.png') }}" alt="Logo L.H." class="logo">
            <h2>Hola, Bienvenido!</h2>
        </div>
        <div class="login-right">
            <h2>INICIAR SESIÓN</h2>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <input type="text" name="Correo" placeholder="Username" required>
                <input type="password" name="Contrasena" placeholder="Password" required>
                <button type="submit">Ingresar</button>
            </form>
        </div>
    </div>
</body>
</html>
