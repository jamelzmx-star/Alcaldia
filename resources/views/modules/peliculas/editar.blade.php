@extends('layouts.layout')
@extends('layouts.navbar')

@section('titulo', $titulo)
@section('content')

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
    }
    
    /* Animaciones */
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.1); }
      100% { transform: scale(1); }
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
    }
  </style>

  <header>
    <h1>N <i class="fa-solid fa-film"></i></h1>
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

    <form method="POST" action="{{ route('catalogo.update', $item->id)}}" id="peliculaForm">
        @csrf
        @method("PUT")
        <div class="container mt-4">
            <div class="row justify-content-center">
                <div class="col-md-12 col-lg-10">
                    <div class="glass-card">
                        <center><h2>Editar Película</h2></center>
                        
                        <div class="mb-3">
                            <label for="titulo">Título</label>
                            <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror" id="titulo" value="{{ old('titulo', $item->titulo) }}">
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
                            <textarea name="descripcion" id="descripcion" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $item->descripcion) }}</textarea>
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
                            <input type="text" name="genero" class="form-control @error('genero') is-invalid @enderror" id="genero" value="{{ old('genero', $item->genero) }}">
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
                            <input type="text" name="director" class="form-control @error('director') is-invalid @enderror" id="director" value="{{ old('director', $item->director) }}">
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
                            <input type="date" name="fecha_estreno" class="form-control @error('fecha_estreno') is-invalid @enderror" id="fecha_estreno" value="{{ old('fecha_estreno', $item->fecha_estreno) }}">
                            @error('fecha_estreno')
                                <div class="field-alert field-alert-error">
                                    <i class="fa-solid fa-circle-exclamation"></i>{{ $message }}
                                </div>
                            @enderror
                            <div class="field-alert field-alert-info" id="fechaEstrenoHelp" style="display: none;">
                                <i class="fa-solid fa-circle-info"></i>Selecciona la fecha de estreno oficial.
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-save me-2"></i>Guardar
                            </button>
                            <a href="{{ route('catalogo')}}" class="btn btn-warning">
                                <i class="fa-solid fa-ban me-2"></i>Cancelar
                            </a>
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



@endsection
