@extends('layouts.layout')

@section('titulo', $titulo)
@section('content')

<style>
    :root {
        --purple-dark: #6a0dad;
        --purple-medium: #9370DB;
        --purple-light: #D8BFD8;
        --purple-accent: #8A2BE2;
        --white: #ffffff;
        --light-gray: #f5f5f5;
        --red: #dc3545;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .centered-content {
        width: 50%;
        margin: 0 auto;
        text-align: center;
        position: relative;
        z-index: 10;
    }

    .login-container {
        position: relative;
        width: 360px;
        padding: 40px 30px;
        background-color: var(--white);
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        z-index: 1;
    }

    /* Animación de colores girando */
    .login-container::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: conic-gradient(
            transparent, 
            var(--purple-dark), 
            var(--purple-medium), 
            var(--purple-light), 
            var(--purple-accent),
            transparent
        );
        animation: rotate 4s linear infinite;
        z-index: -2;
    }

    .login-container::after {
        content: '';
        position: absolute;
        inset: 5px;
        background-color: var(--white);
        border-radius: 16px;
        z-index: -1;
    }

    @keyframes rotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .login-icon {
        display: flex;
        justify-content: center;
        margin-bottom: 20px;
    }

    .login-icon img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background-color: var(--light-gray);
        padding: 5px;
        border: 3px solid var(--purple-medium);
    }

    .welcome-text {
        color: var(--purple-dark);
        font-size: 28px;
        margin-bottom: 25px;
        font-weight: 600;
    }

    .input-group {
        position: relative;
        margin-bottom: 25px;
        text-align: left;
    }

    input[type="email"], 
    input[type="password"] {
        width: 100%;
        padding: 15px;
        border: 2px solid var(--light-gray);
        border-radius: 10px;
        background-color: var(--light-gray);
        font-size: 16px;
        transition: all 0.3s ease;
        outline: none;
        box-sizing: border-box;
    }

    input[type="email"]:focus, 
    input[type="password"]:focus {
        border-color: var(--purple-medium);
        box-shadow: 0 0 0 3px rgba(147, 112, 219, 0.2);
    }

    input[type="email"].is-invalid, 
    input[type="password"].is-invalid {
        border-color: var(--red);
    }

    .signin-btn {
        width: 100%;
        padding: 15px;
        border: none;
        border-radius: 10px;
        background: linear-gradient(to right, var(--purple-dark), var(--purple-accent));
        color: var(--white);
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.3s, box-shadow 0.3s;
        margin-bottom: 20px;
    }

    .signin-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 15px rgba(106, 13, 173, 0.3);
    }

    .google-signin {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 13px;
        border: 2px solid var(--light-gray);
        border-radius: 10px;
        background-color: var(--white);
        color: #444;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        margin-bottom: 25px;
        gap: 10px;
    }

    .google-signin:hover {
        background-color: var(--light-gray);
    }

    .signup-text {
        color: #666;
        font-size: 14px;
        line-height: 1.6;
    }

    .signup-text a {
        color: var(--purple-accent);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s;
    }

    .signup-text a:hover {
        color: var(--purple-dark);
        text-decoration: underline;
    }

    /* Estilos para las alertas */
    .input-error {
        color: var(--red);
        font-size: 12px;
        margin-top: 5px;
        text-align: left;
        display: block;
        font-weight: 500;
    }

    .alert {
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 500;
    }

    .alert-danger {
        background-color: rgba(220, 53, 69, 0.1);
        color: var(--red);
        border: 1px solid rgba(220, 53, 69, 0.3);
    }

    .alert-success {
        background-color: rgba(40, 167, 69, 0.1);
        color: #28a745;
        border: 1px solid rgba(40, 167, 69, 0.3);
    }

    /* Responsividad */
    @media (max-width: 768px) {
        .centered-content {
            width: 90%;
        }
        
        .login-container {
            width: 100%;
            max-width: 360px;
            padding: 30px 20px;
        }
    }
</style>
<div class="d-flex justify-content-center align-items-center vh-100">
    <div style="width: 100%; max-width: 400px;" class="centered-content">
        <div class="login-container">
            <div class="login-icon">
                <img src="{{ asset('img/2.jpeg') }}" alt="User Icon" width="64" height="64">
            </div>
            <h2 class="welcome-text">¡Bienvenido, ¿qué haremos el día de hoy!</h2>

            <!-- @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif -->

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('logear') }}" method="POST">
                @csrf
                @method('post')
                <div class="input-group">
                    <label for="email" class="form-label mb-2"><i class="fa-solid fa-user me-2"></i>Correo electrónico</label>
                    <div class="mb-2">
                        <input type="email" name="email" id="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" 
                               placeholder="Correo Electrónico" value="{{ old('email') }}">
                    </div>
                    @error('email')
                        <div class="mb-3">
                            <span class="input-error">{{ $message }}</span>
                        </div>
                    @enderror
                </div>
                
                <div class="input-group">
                    <label for="password" class="form-label mb-2"><i class="fa-solid fa-lock me-2"></i>Contraseña</label>
                    <div class="mb-2">
                        <input type="password" name="password" id="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" 
                               placeholder="Contraseña">
                    </div>
                    @error('password')
                        <div class="mb-3">
                            <span class="input-error">{{ $message }}</span>
                        </div>
                    @enderror
                </div>
                <button type="submit" class="signin-btn">Iniciar sesión</button>
                <button type="button" class="google-signin">
                    <img src="https://th.bing.com/th/id/ODLS.725e57fe-9afa-41f0-9bd9-4526719280ed?w=32&h=32&qlt=90&pcl=fffffc&o=6&pid=1.2" alt="Google Logo">
                    Iniciar sesión con Google
                </button>
            </form>
            <div class="signup-text">
                ¿No tienes una cuenta? <a href="{{ route('registro') }}">¡Regístrate aquí!</a> | <a href="#">¿Olvidaste tu contraseña?</a>
            </div>
        </div>
    </div>
</div>

@endsection