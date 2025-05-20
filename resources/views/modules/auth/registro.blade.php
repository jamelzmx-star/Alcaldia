@extends('layouts.layout')

@section('titulo', $titulo)
@section('content')

<style>
    :root {
        --purple-dark: #663399;
        --purple-medium: #7952B3;
        --purple-light: #E6E6F4;
        --purple-lighter: #F4F4FF;
        --white: #ffffff;
        --gray: #888;
        --gray-light: #E6E6F4;
        --gray-dark: #666;
    }

    .registration-container {
        background-color: var(--white);
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 15px 35px rgba(102, 51, 153, 0.15);
        border: 1px solid var(--gray-light);
        width: 100%;
        max-width: 600px;
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }

    .registration-container:hover {
        transform: scale(1.02);
        box-shadow: 0 20px 50px rgba(102, 51, 153, 0.2);
    }

    .registration-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .registration-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--purple-dark), var(--purple-medium));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        box-shadow: 0 10px 20px rgba(102, 51, 153, 0.2);
        transition: transform 0.2s ease-in-out;
    }

    .registration-icon:hover {
        transform: scale(1.1);
    }

    .registration-icon i {
        font-size: 36px;
        color: var(--white);
    }

    .registration-header h2 {
        color: var(--purple-dark);
        font-size: 28px;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .registration-header p {
        color: var(--gray);
        font-size: 16px;
    }

    .form-row {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }

    .form-row > * {
        flex: 1;
    }

    .input-group {
        margin-bottom: 20px;
        position: relative;
    }

    .input-group label {
        display: block;
        margin-bottom: 8px;
        color: var(--purple-dark);
        font-weight: 500;
    }

    .input-with-icon {
        position: relative;
    }

    .input-with-icon i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--purple-medium);
        font-size: 16px;
    }

    .input-with-icon input {
        padding-left: 45px !important;
    }

    .input-group input {
        width: 100%;
        padding: 14px 16px;
        background-color: var(--purple-lighter);
        border: 2px solid var(--gray-light);
        border-radius: 10px;
        color: #333;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .input-group input:focus {
        outline: none;
        border-color: var(--purple-dark);
        box-shadow: 0 0 0 3px rgba(102, 51, 153, 0.1);
        background-color: var(--white);
    }

    .toggle-password {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--gray-dark);
        cursor: pointer;
        padding: 0;
    }

    .toggle-password:focus,
    .toggle-password:hover {
        color: var(--purple-dark);
        outline: none;
    }

    .password-strength-meter {
        height: 4px;
        background: #eee;
        margin-top: 8px;
        border-radius: 2px;
        overflow: hidden;
        transition: background-color 0.3s ease-in-out;
    }

    .strength-bar {
        height: 100%;
        width: 0;
        background-color: #ddd;
        transition: width 0.3s, background-color 0.3s;
    }

    .signup-btn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(to right, var(--purple-dark), var(--purple-medium));
        color: var(--white);
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 20px;
        box-shadow: 0 5px 15px rgba(102, 51, 153, 0.2);
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
    }

    .signup-btn:hover {
        background: linear-gradient(to right, #52287A, var(--purple-dark));
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 51, 153, 0.3);
    }

    .login-link {
        text-align: center;
        margin-top: 20px;
        color: var(--gray);
        font-size: 14px;
    }

    .login-link a {
        color: var(--purple-dark);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .login-link a:hover {
        color: var(--purple-medium);
        text-decoration: underline;
    }

    .input-error-message {
        background-color: #FFF5F5;
        border-left: 4px solid #E53E3E;
        padding: 8px 12px;
        border-radius: 6px;
        color: #E53E3E;
        font-size: 13px;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
        animation: fadeIn 0.3s ease-in-out;
    }

    .input-error-message i {
        font-size: 13px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-4px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 600px) {
        .form-row {
            flex-direction: column;
            gap: 20px;
        }
        
        .registration-container {
            padding: 30px 20px;
            margin: 0 15px;
        } 
        
        .signup-btn {
            font-size: 18px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .signup-btn:hover {
            transform: none;
        }
    }
</style>

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="registration-container">
        <div class="registration-header">
            <div class="registration-icon">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h2>Crear Cuenta</h2>
            <p>Regístrate para ver contenido exclusivo</p>
        </div>

        <form action="{{ route('registrar')}}" method="POST">
            @csrf
            @method('POST')
            <div class="form-row">
                <div class="input-group">
                    <label for="name" class="form-label">
                        <i class="fa-solid fa-user"></i> Nombre
                    </label>
                    <div class="input-with-icon">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Tu nombre completo" value="{{old('name')}}">
                    </div>
                    @error('name')
                        <div class="input-error-message">
                            <i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>
            
            <div class="input-group">
                <label for="email" class="form-label">
                    <i class="fa-solid fa-envelope"></i> Correo electrónico
                </label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Correo Electrónico" value="{{old('email')}}">
                </div>
                @error('email')
                    <div class="input-error-message">
                        <i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}
                    </div>
                @enderror
            </div>
            
            <div class="input-group">
                <label for="password" class="form-label">
                    <i class="fa-solid fa-lock"></i> Contraseña
                </label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" id="password" class="form-control" placeholder="**********">
                    <button type="button" class="toggle-password" tabindex="-1">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                <div class="password-strength-meter">
                    <div class="strength-bar"></div>
                </div>
                
                @error('password')
                    <div class="input-error-message">
                        <i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}
                    </div>
                @enderror
            </div>
                <small class="password-hint">La contraseña debe tener al menos 8 caracteres</small>


            <button type="submit" class="signup-btn">
                <i class="fa-solid fa-user-check"></i> Regístrate
            </button>
            
            <div class="login-link">
                ¿Ya cuentas con una cuenta? <a href="{{ route('login') }}"><i class="fa-solid fa-right-to-bracket"></i> Inicia Sesión</a>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mostrar/ocultar contraseña
        const toggleBtn = document.querySelector('.toggle-password');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
                const passwordInput = document.getElementById('password');
                const icon = this.querySelector('i');
                
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        }
        
        // Medidor de fuerza de contraseña
        const passwordInput = document.getElementById('password');
        const strengthBar = document.querySelector('.strength-bar');
        
        if (passwordInput && strengthBar) {
            passwordInput.addEventListener('input', function() {
                const value = this.value;
                let strength = 0;
                
                if (value.length >= 8) strength += 25;
                if (/[A-Z]/.test(value)) strength += 25;
                if (/[0-9]/.test(value)) strength += 25;
                if (/[^A-Za-z0-9]/.test(value)) strength += 25;
                
                strengthBar.style.width = strength + '%';
                
                if (strength <= 25) {
                    strengthBar.style.backgroundColor = '#e53e3e';
                } else if (strength <= 50) {
                    strengthBar.style.backgroundColor = '#ed8936';
                } else if (strength <= 75) {
                    strengthBar.style.backgroundColor = '#ecc94b';
                } else {
                    strengthBar.style.backgroundColor = '#48bb78';
                }
            });
        }
    });
</script>
@endsection