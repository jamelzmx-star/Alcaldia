@extends('layouts.layout')
@extends('layouts.navbar')

@section('titulo', $titulo)
@section('content')

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Estreno - CineWorld</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS (opcional, mantengo compatibilidad con tus clases) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    
  <style>
    :root {
      --primary-color: #6a5acd;
      --primary-light: #9c8df1;
      --primary-dark: #483d8b;
      --secondary-color: #f8f9fa;
      --text-color: #333;
      --light-gray: #e9ecef;
      --white: #ffffff;
      --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      --transition: all 0.3s ease;
      --danger-color: #dc3545;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    body {
      background-color: #f7f7ff;
      color: var(--text-color);
      line-height: 1.6;
    }
    
    header {
      background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
      color: var(--white);
      padding: 1.5rem 0;
      text-align: center;
      box-shadow: var(--shadow);
      position: relative;
      overflow: hidden;
    }
    
    header::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(45deg, transparent 49%, rgba(255,255,255,0.1) 50%, transparent 51%);
      background-size: 10px 10px;
    }
    
    header h1 {
      margin: 0;
      font-size: 2.5rem;
      font-weight: 700;
      letter-spacing: 1px;
      position: relative;
      z-index: 1;
    }
    
    header h1 i {
      margin-left: 0.3rem;
      animation: pulse 2s infinite;
    }
    
    main {
      max-width: 700px;
      margin: 3rem auto;
      padding: 2.5rem;
      background-color: var(--white);
      border-radius: 12px;
      box-shadow: var(--shadow);
      position: relative;
    }
    
    main::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: linear-gradient(90deg, var(--primary-light), var(--primary-color), var(--primary-dark));
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
    }
    
    h2 {
      text-align: center;
      color: var(--primary-dark);
      margin-bottom: 2rem;
      font-size: 1.8rem;
      position: relative;
      padding-bottom: 0.8rem;
    }
    
    h2::after {
      content: '';
      position: absolute;
      width: 80px;
      height: 3px;
      background-color: var(--primary-light);
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      border-radius: 3px;
    }
    
    .form-group {
      margin-bottom: 1.5rem;
    }
    
    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 600;
      color: var(--primary-dark);
      font-size: 1rem;
      transition: var(--transition);
    }
    
    .form-control {
      width: 100%;
      padding: 0.8rem 1rem;
      font-size: 1rem;
      border: 2px solid var(--light-gray);
      border-radius: 8px;
      background-color: var(--secondary-color);
      transition: var(--transition);
    }
    
    .form-control:focus {
      outline: none;
      border-color: var(--primary-light);
      background-color: var(--white);
      box-shadow: 0 0 0 3px rgba(106, 90, 205, 0.2);
    }
    
    .form-control.is-invalid {
      border-color: var(--danger-color);
      padding-right: calc(1.5em + 0.75rem);
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
      background-repeat: no-repeat;
      background-position: right calc(0.375em + 0.1875rem) center;
      background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }
    
    .form-control.is-invalid:focus {
      box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.25);
    }
    
    textarea.form-control {
      resize: vertical;
      min-height: 120px;
    }
    
    .btn {
      display: inline-block;
      padding: 0.8rem 1.8rem;
      font-size: 1rem;
      font-weight: 600;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      text-decoration: none;
      transition: var(--transition);
      text-align: center;
    }
    
    .btn-primary {
      background: linear-gradient(to right, var(--primary-color), var(--primary-dark));
      color: var(--white);
      box-shadow: 0 4px 10px rgba(106, 90, 205, 0.3);
    }
    
    .btn-primary:hover {
      background: linear-gradient(to right, var(--primary-dark), var(--primary-color));
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(106, 90, 205, 0.4);
    }
    
    .btn-block {
      display: block;
      width: 100%;
    }
    
    .form-actions {
      display: flex;
      justify-content: center;
      margin-top: 2rem;
    }
    
    /* Añadimos feedback visual a los campos */
    .form-control:hover {
      border-color: #bbb;
    }
    
    /* Mensajes de error para la validación */
    .invalid-feedback {
      color: #dc3545;
      font-size: 0.875rem;
      margin-top: 0.25rem;
      display: block;
      animation: fadeIn 0.3s ease-in-out;
    }
    
    /* Alerta de campo */
    .field-alert {
      font-size: 0.85rem;
      padding: 0.5rem;
      margin-top: 0.25rem;
      border-radius: 4px;
      animation: fadeIn 0.3s ease-in-out;
      display: flex;
      align-items: center;
    }
    
    .field-alert i {
      margin-right: 8px;
    }
    
    .field-alert-error {
      background-color: rgba(220, 53, 69, 0.1);
      color: #dc3545;
      border-left: 3px solid #dc3545;
    }
    
    .field-alert-warning {
      background-color: rgba(255, 193, 7, 0.1);
      color: #856404;
      border-left: 3px solid #ffc107;
    }
    
    .field-alert-success {
      background-color: rgba(40, 167, 69, 0.1);
      color: #28a745;
      border-left: 3px solid #28a745;
    }
    
    .field-alert-info {
      background-color: rgba(13, 202, 240, 0.1);
      color: #0dcaf0;
      border-left: 3px solid #0dcaf0;
    }
    
    /* Animaciones */
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.1); }
      100% { transform: scale(1); }
    }
    
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-5px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    /* Alertas */
    .alert {
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 25px;
        border-left: 5px solid;
        position: relative;
        animation: slideDown 0.4s ease-out;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }
    
    .alert-danger {
        background-color: #fff5f5;
        border-left-color: #e53935;
        color: #d32f2f;
    }
    
    .alert-success {
        background-color: #f0f8f1;
        border-left-color: #43a047;
        color: #2e7d32;
    }
    
    .alert-warning {
        background-color: #fffde7;
        border-left-color: #ffb300;
        color: #ff8f00;
    }
    
    .alert::before {
        margin-right: 10px;
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        font-size: 1.1em;
    }
    
    .alert-danger::before {
        content: "\f071"; /* Icono de advertencia */
        color: #e53935;
    }
    
    .alert-success::before {
        content: "\f058"; /* Icono de check círculo */
        color: #43a047;
    }
    
    .alert-warning::before {
        content: "\f06a"; /* Icono de info */
        color: #ffb300;
    }
    
    .alert .close-btn {
        position: absolute;
        right: 15px;
        top: 15px;
        background: none;
        border: none;
        color: inherit;
        font-size: 18px;
        cursor: pointer;
        opacity: 0.7;
        transition: opacity 0.2s;
    }
    
    .alert .close-btn:hover {
        opacity: 1;
    }
    
    .alert ul {
        padding-left: 35px;
        margin: 10px 0 5px;
    }
    
    .alert li {
        margin-bottom: 6px;
        position: relative;
    }
    
    .alert-danger li::before {
        content: "\f057"; /* Icono de X en círculo */
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        color: #e53935;
        position: absolute;
        left: -25px;
    }
    
    /* Animaciones */
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-15px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Responsividad */
    @media (max-width: 768px) {
      main {
        padding: 1.5rem;
        margin: 2rem 1rem;
      }
      
      .btn {
        padding: 0.7rem 1.5rem;
      }

      header h1 {
          font-size: 2rem;
          margin: 0;
          display: flex;
          align-items: center;
          justify-content: center;
          gap: 10px;
      }
      
      header h1 i {
          font-size: 1.8rem;
          animation: pulse 2s infinite;
      }
      
      /* Contenido principal */
      main {
          max-width: 1200px;
          margin: 0 auto;
          padding: 0 1rem;
      }
      
      main h2 {
          color: #303f9f;
          margin-bottom: 1.5rem;
          text-align: center;
          font-weight: 600;
          position: relative;
      }
      
      main h2:after {
          content: '';
          display: block;
          width: 80px;
          height: 4px;
          background: linear-gradient(to right, #1a237e, #5c6bc0);
          margin: 8px auto 0;
          border-radius: 2px;
      }
      
      /* Tarjeta de cristal */
      .glass-card {
          background: rgba(255, 255, 255, 0.9);
          backdrop-filter: blur(10px);
          border-radius: 15px;
          box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
          padding: 2rem;
          border: 1px solid rgba(255, 255, 255, 0.18);
          margin-bottom: 2rem;
      }
      
      .form-control {
          border-radius: 8px;
          border: 1px solid #ddd;
          padding: 10px 15px;
          transition: all 0.3s ease;
      }
      
      .form-control:focus {
          border-color: #3f51b5;
          box-shadow: 0 0 0 0.2rem rgba(63, 81, 181, 0.25);
      }
      
      .btn-primary {
          background: linear-gradient(to right, #3949ab, #5c6bc0);
          border: none;
          border-radius: 8px;
          padding: 12px 25px;
          font-weight: 600;
          letter-spacing: 0.5px;
          box-shadow: 0 4px 6px rgba(57, 73, 171, 0.3);
          transition: all 0.3s ease;
          margin-top: 1rem;
      }
      
      .btn-primary:hover {
          background: linear-gradient(to right, #303f9f, #3949ab);
          transform: translateY(-2px);
          box-shadow: 0 6px 8px rgba(57, 73, 171, 0.4);
      }
      
      .glass-card {
          padding: 1.5rem;
      }
      
      header h1 {
          font-size: 1.7rem;
      }
    }
  </style>
</head>
  
<body>
    <header>
        <h1>Agregar estreno a CineWorld <i class="fa-solid fa-film"></i></h1>
    </header>
    
    <main>
        <!-- Alertas generales -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <button class="close-btn" onclick="this.parentElement.style.display='none';">×</button>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        @if (session('error'))
            <div class="alert alert-danger">
                <button class="close-btn" onclick="this.parentElement.style.display='none';">×</button>
                {{ session('error') }}
            </div>
        @endif
        
        @if (session('warning'))
            <div class="alert alert-warning">
                <button class="close-btn" onclick="this.parentElement.style.display='none';">×</button>
                {{ session('warning') }}
            </div>
        @endif
        
        @if (session('success'))
            <div class="alert alert-success">
                <button class="close-btn" onclick="this.parentElement.style.display='none';">×</button>
                {{ session('success') }}
            </div>
        @endif
        
        <h2>Nueva Película</h2>
        <form method="POST" action="{{ route('catalogo.store')}}" id="peliculaForm">
            @csrf
            <div class="container mt-4">
                <div class="row justify-content-center">
                    <div class="col-md-12 col-lg-10">
                        <div class="glass-card">
                            <div class="mb-3">
                                <label for="titulo">Título</label>
                                <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror" id="titulo" value="{{ old('titulo') }}" >
                                @error('titulo')
                                    <div class="field-alert field-alert-error">
                                        <i class="fa-solid fa-circle-exclamation"></i>{{ $message }}
                                    </div>
                                @enderror
                                <div class="field-alert field-alert-info" id="tituloHelp" style="display: none;">
                                    <i class="fa-solid fa-circle-info"></i>Ingresa el título completo de la película.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="descripcion">Descripción</label>
                                <textarea name="descripcion" id="descripcion" class="form-control @error('descripcion') is-invalid @enderror" >{{ old('descripcion') }}</textarea>
                                @error('descripcion')
                                    <div class="field-alert field-alert-error">
                                        <i class="fa-solid fa-circle-exclamation"></i>{{ $message }}
                                    </div>
                                @enderror
                                <div class="field-alert field-alert-info" id="descripcionHelp" style="display: none;">
                                    <i class="fa-solid fa-circle-info"></i>Escribe una breve sinopsis de la película.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="genero">Género</label>
                                <input type="text" name="genero" class="form-control @error('genero') is-invalid @enderror" id="genero" value="{{ old('genero') }}" >
                                @error('genero')
                                    <div class="field-alert field-alert-error">
                                        <i class="fa-solid fa-circle-exclamation"></i>{{ $message }}
                                    </div>
                                @enderror
                                <div class="field-alert field-alert-info" id="generoHelp" style="display: none;">
                                    <i class="fa-solid fa-circle-info"></i>Ejemplo: Acción, Comedia, Drama, Ciencia Ficción.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="director">Director</label>
                                <input type="text" name="director" class="form-control @error('director') is-invalid @enderror" id="director" value="{{ old('director') }}" >
                                @error('director')
                                    <div class="field-alert field-alert-error">
                                        <i class="fa-solid fa-circle-exclamation"></i>{{ $message }}
                                    </div>
                                @enderror
                                <div class="field-alert field-alert-info" id="directorHelp" style="display: none;">
                                    <i class="fa-solid fa-circle-info"></i>Nombre completo del director.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="fecha_estreno">Fecha de Estreno</label>
                                <input type="date" name="fecha_estreno" class="form-control @error('fecha_estreno') is-invalid @enderror" id="fecha_estreno" value="{{ old('fecha_estreno') }}" >
                                @error('fecha_estreno')
                                    <div class="field-alert field-alert-error">
                                        <i class="fa-solid fa-circle-exclamation"></i>{{ $message }}
                                    </div>
                                @enderror
                                <div class="field-alert field-alert-info" id="fechaEstrenoHelp" style="display: none;">
                                    <i class="fa-solid fa-circle-info"></i>Selecciona la fecha de estreno oficial.</div>
                            </div>
                            
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa-solid fa-save me-2"></i>Guardar
                                </button>
                            </div>
                        </div>
                    </div>
                </div> 
            </div>
        </form>
    </main>
    
    <script>
        // Script para cerrar las alertas
        document.addEventListener('DOMContentLoaded', function() {
            const closeButtons = document.querySelectorAll('.close-btn');
            closeButtons.forEach(button => {
                button.addEventListener('click', function() {
                    this.parentElement.style.display = 'none';
                });
            });
            
            // Auto-ocultar alertas de éxito después de 5 segundos
            const successAlerts = document.querySelectorAll('.alert-success');
            successAlerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    alert.style.transition = 'opacity 1s ease';
                    setTimeout(() => {
                        alert.style.display = 'none';
                    }, 1000);
                }, 5000);
            });
            
            // Mostrar ayuda al enfocar los campos
            const tituloInput = document.getElementById('titulo');
            const descripcionInput = document.getElementById('descripcion');
            const generoInput = document.getElementById('genero');
            const directorInput = document.getElementById('director');
            const fechaEstrenoInput = document.getElementById('fecha_estreno');
            
            // Función para mostrar/ocultar los mensajes de ayuda
            function setupHelpText(inputField, helpTextId) {
                if (inputField && document.getElementById(helpTextId)) {
                    inputField.addEventListener('focus', function() {
                        document.getElementById(helpTextId).style.display = 'flex';
                    });
                    
                    inputField.addEventListener('blur', function() {
                        if (!this.value) {
                            document.getElementById(helpTextId).style.display = 'none';
                        }
                    });
                }
            }
            
            // Configurar la ayuda para cada campo
            setupHelpText(tituloInput, 'tituloHelp');
            setupHelpText(descripcionInput, 'descripcionHelp');
            setupHelpText(generoInput, 'generoHelp');
            setupHelpText(directorInput, 'directorHelp');
            setupHelpText(fechaEstrenoInput, 'fechaEstrenoHelp');
            
            // Validación en tiempo real
            const form = document.getElementById('peliculaForm');
            
            // Función para validar campos individuales
            function validateField(input, minLength, errorMessage) {
                const fieldAlert = input.nextElementSibling.nextElementSibling;
                
                if (input.value.length > 0 && input.value.length < minLength) {
                    if (!fieldAlert.classList.contains('field-alert-error')) {
                        // Crear nuevo mensaje de error si no existe
                        const errorAlert = document.createElement('div');
                        errorAlert.className = 'field-alert field-alert-error';
                        errorAlert.innerHTML = `<i class="fa-solid fa-circle-exclamation"></i>${errorMessage}`;
                        
                        // Insertar después del input
                        if (input.nextElementSibling && input.nextElementSibling.classList.contains('field-alert-error')) {
                            input.parentNode.replaceChild(errorAlert, input.nextElementSibling);
                        } else {
                            input.parentNode.insertBefore(errorAlert, input.nextElementSibling);
                        }
                        
                        input.classList.add('is-invalid');
                    }
                    return false;
                } else if (input.value.length >= minLength) {
                    // Eliminar mensaje de error si existe
                    if (input.nextElementSibling && input.nextElementSibling.classList.contains('field-alert-error')) {
                        input.parentNode.removeChild(input.nextElementSibling);
                    }
                    
                    input.classList.remove('is-invalid');
                    return true;
                }
                
                return input.value.length === 0;
            }
            
            // Validar título mientras se escribe
            if (tituloInput) {
                tituloInput.addEventListener('input', function() {
                    validateField(this, 2, 'El título debe tener al menos 2 caracteres');
                });
            }
            
            // Validar descripción mientras se escribe
            if (descripcionInput) {
                descripcionInput.addEventListener('input', function() {
                    validateField(this, 10, 'La descripción debe tener al menos 10 caracteres');
                });
            }
            
            // Validar género mientras se escribe
            if (generoInput) {
                generoInput.addEventListener('input', function() {
                    validateField(this, 3, 'El género debe tener al menos 3 caracteres');
                });
            }
            
            // Validar director mientras se escribe
            if (directorInput) {
                directorInput.addEventListener('input', function() {
                    validateField(this, 3, 'El nombre del director debe tener al menos 3 caracteres');
                });
            }
            
            // Validación al enviar el formulario
            if (form) {
                form.addEventListener('submit', function(event) {
                    let isValid = true;
                    
                    // Validar título
                    if (!validateField(tituloInput, 2, 'El título debe tener al menos 2 caracteres')) {
                        isValid = false;
                    }
                    
                    // Validar descripción
                    if (!validateField(descripcionInput, 10, 'La descripción debe tener al menos 10 caracteres')) {
                        isValid = false;
                    }
                    
                    // Validar género
                    if (!validateField(generoInput, 3, 'El género debe tener al menos 3 caracteres')) {
                        isValid = false;
                    }
                    
                    // Validar director
                    if (!validateField(directorInput, 3, 'El nombre del director debe tener al menos 3 caracteres')) {
                        isValid = false;
                    }
                    
                    // Validar fecha
                    if (!fechaEstrenoInput.value) {
                        const errorAlert = document.createElement('div');
                        errorAlert.className = 'field-alert field-alert-error';
                        errorAlert.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i>La fecha de estreno es obligatoria';
                        
                        if (fechaEstrenoInput.nextElementSibling && fechaEstrenoInput.nextElementSibling.classList.contains('field-alert-error')) {
                            fechaEstrenoInput.parentNode.replaceChild(errorAlert, fechaEstrenoInput.nextElementSibling);
                        } else {
                            fechaEstrenoInput.parentNode.insertBefore(errorAlert, fechaEstrenoInput.nextElementSibling);
                        }
                        
                        fechaEstrenoInput.classList.add('is-invalid');
                        isValid = false;
                    }
                    
                    if (!isValid) {
                        event.preventDefault();
                    }
                });
            }
        });
    </script>
</body>
@endsection