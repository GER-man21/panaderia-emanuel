<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión | Panadería Emanuel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #fff8ed;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: white;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(0,0,0,.10);
        }

        .brand {
            color: #713f2b;
            font-weight: bold;
        }

        .btn-login {
            background: #713f2b;
            color: white;
            padding: 12px;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #542c1e;
            color: white;
        }

        .form-control:focus {
            border-color: #d99a42;
            box-shadow: 0 0 0 .2rem rgba(217,154,66,.2);
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">
        <h2 class="brand">🥖 Panadería Emanuel</h2>
        <p class="text-muted">Sistema de Gestión Integral</p>
        <hr>
        <h4>Iniciar sesión</h4>
        <p class="text-secondary small">
            Ingresa tus credenciales para continuar.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Correo electrónico</label>
            <input
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email') }}"
                placeholder="Ingresa tu correo"
                autocomplete="username"
                required
                autofocus
            >
        </div>

        <div class="mb-4">
            <label class="form-label">Contraseña</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Ingresa tu contraseña"
                autocomplete="current-password"
                required
            >
        </div>

        <div class="form-check mb-4">
            <input
                type="checkbox"
                name="remember"
                value="1"
                class="form-check-input"
                id="remember"
            >
            <label class="form-check-label" for="remember">
                Recordar mi sesión
            </label>
        </div>

        <button type="submit" class="btn btn-login w-100">
            Ingresar al sistema
        </button>
    </form>

    <div class="text-center mt-4">
        <small class="text-muted">
            Panadería Emanuel · Cusco - Perú · 2026
        </small>
    </div>

</div>

</body>
</html>
