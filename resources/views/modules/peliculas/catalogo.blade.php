@extends('layouts.layout')
@extends('layouts.navbar')

@section('titulo', $titulo)


@section('content')


<style>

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

/* Formulario */
form label {
    font-weight: 600;
    color: #444;
    margin-bottom: 0.5rem;
    display: block;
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

textarea.form-control {
    min-height: 120px;
}

/* Botón */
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

.glass-card {
    padding: 1.5rem;
}

body {
    margin: 0;
    font-family: 'Poppins', 'Segoe UI', sans-serif;
    background-color: #f8f9fa;
    color: #333;
    line-height: 1.6;
}

header {
    background: linear-gradient(135deg, #7c4dff 0%, #5e35b1 100%);
    color: white;
    padding: 30px 0;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    margin-bottom: 40px;
}

.logo-container {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

header h1 {
    margin: 0;
    font-size: 2.4rem;
    font-weight: 700;
    letter-spacing: 1px;
}

.fa-film {
    font-size: 1.8rem;
    animation: spin 10s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

main {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px 40px;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e9ecef;
}

h2 {
    color: #5e35b1;
    margin: 0;
    font-size: 1.8rem;
    font-weight: 600;
}

.btn {
    display: inline-block;
    padding: 10px 20px;
    font-size: 0.95rem;
    font-weight: 500;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.btn-success {
    background: linear-gradient(to right, #43a047, #2e7d32);
    color: white;
}

.btn-success:hover {
    background: linear-gradient(to right, #2e7d32, #1b5e20);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.btn-warning {
    background: linear-gradient(to right, #fb8c00, #ef6c00);
    color: white;
}

.btn-warning:hover {
    background: linear-gradient(to right, #ef6c00, #e65100);
    transform: translateY(-2px);
}

.btn-danger {
    background: linear-gradient(to right, #e53935, #c62828);
    color: white;
}

.btn-danger:hover {
    background: linear-gradient(to right, #c62828, #b71c1c);
    transform: translateY(-2px);
}

.btn-sm {
    font-size: 0.85rem;
    padding: 8px 14px;
}

.btn i {
    margin-right: 5px;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    padding: 12px 15px;
    border-left: 5px solid #4CAF50;
    margin-bottom: 25px;
    border-radius: 6px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    animation: fadeIn 0.5s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.table-container {
    background-color: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

table {
    width: 100%;
    border-collapse: collapse;
    background-color: transparent;
}

th, td {
    padding: 15px 18px;
    text-align: left;
}

th {
    background: linear-gradient(135deg, #7c4dff 0%, #5e35b1 100%);
    color: white;
    font-weight: 500;
    letter-spacing: 0.5px;
    border: none;
}

td {
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

tr:last-child td {
    border-bottom: none;
}

tr:hover {
    background-color: #f5f3ff;
}

.actions {
    display: flex;
    gap: 8px;
}

form {
    display: inline;
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #777;
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 15px;
    color: #ccc;
}

.empty-state p {
    font-size: 1.1rem;
    margin-bottom: 20px;
}

.description-cell {
    max-width: 250px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

footer {
    background-color: #f1f1f1;
    text-align: center;
    padding: 20px 0;
    font-size: 0.9rem;
    color: #666;
    margin-top: 40px;
    border-top: 1px solid #e0e0e0;
}

/* Animación para nuevas filas */
@keyframes highlightRow {
    from { background-color: #f0f7ff; }
    to { background-color: transparent; }
}

.new-row {
    animation: highlightRow 2s ease-out;
}

/* Responsive */
@media (max-width: 768px) {
    .table-container {
        overflow-x: auto;
    }
    
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    th, td {
        padding: 12px 10px;
    }
    
    .description-cell {
        max-width: 150px;
    }
}

</style>


<header>
  <div class="logo-container">
    <h1>CineAdmin</h1>
    <i class="fa-solid fa-film"></i>
  </div>
</header>

<main>
  <div class="page-header">
    <h2>Catálogo de Películas</h2>
    <a href="{{ route('catalogo.agregar')}}" class="btn btn-success">
      <i class="fa-solid fa-plus"></i> Agregar Nueva
    </a>
  </div>

 
    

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

    

{{--   @if(session('success'))
    <div class="alert-success">
      <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
    </div>
  @endif --}}

              <div class="table-responsive">
                    <table class="table table-hover table-bordered text-white">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Descripción</th>
                                <th>Género</th>
                                <th>Director</th>
                                <th>Fecha</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            <tr>
                                <td>{{ $item->titulo}}</td>
                                <td>{{ $item->descripcion}}</td>
                                <td>{{ $item->genero}}</td>
                                <td>{{ $item->director}}</td>
                                <td>{{ $item->fecha_estreno}}</td>
                                <td>

                                    <a href="{{ route('catalogo.editar', $item->id )}}" class="btn btn-warning">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="{{ route('catalogo.eliminar', $item->id)}}" class="btn btn-danger">
                                    <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        
                    </table>
                </div>
</main>




<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">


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
        });
    </script>
@endsection