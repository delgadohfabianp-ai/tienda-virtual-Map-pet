<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Map-Pet</title>
    <style>
        /* ... (Todos tus estilos CSS anteriores) ... */
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Iniciar Sesión</h2>

        @if (session('success'))
            <div style="background-color: #d9ead3; color: #38761d; padding: 15px; border-radius: 4px; border: 1px solid #6aa84f; margin-bottom: 20px; text-align: center; font-weight: bold;">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            @if ($errors->any())
                <div style="padding: 10px; margin-bottom: 15px; border: 1px solid red; color: red;">
                    Verifica tus credenciales.
                </div>
            @endif

            <div class="form-group">
                <label for="email">Email:</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input id="password" type="password" name="password" required>
                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit">Iniciar Sesión</button>
        </form>

        <div class="register-link">
            ¿No tienes cuenta? <a href="{{ route('register') }}" style="color: #6aa84f;">Regístrate</a>
        </div>
    </div>
</body>
</html>
