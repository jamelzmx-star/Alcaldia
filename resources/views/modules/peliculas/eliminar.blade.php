@extends('layouts.layout')
@extends('layouts.navbar')

@section('titulo', $titulo)


@section('content')


<style>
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

      .alert-danger {
    background-color: #f2dede;
    color: #a94442;
    border-color: #ebccd1;
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    border-radius: 4px;
}

.alert-danger ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.alert-danger li {
    padding: 5px;
    margin-bottom: 5px;
    border-bottom: 1px solid #ccc;
}

.alert-danger li:last-child {
    border-bottom: none;
}



.alert-danger {
    background-color: #f2dede;
    color: #a94442;
    border-color: #ebccd1;
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    border-radius: 4px;
}

.alert-danger ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.alert-danger li {
    padding: 5px;
    margin-bottom: 5px;
    border-bottom: 1px solid #ccc;
}

.alert-danger li:last-child {
    border-bottom: none;
}
    }
</style>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-12 col-lg-10">
            <div class="glass-card">
                <h2 class="mb-4">Eliminar Pelicula</h2>
                
                <h5 class="card-tittle">¿Estas seguro de eliminar esta pelicula?</h5>
                <p>Una vez eliminada la pelicula no podrá ser eliminada.</p>



    <div class="table-responsive">
        <table class="table table-hover table-bordered text-white">
            <thead>
                <tr>
                    <th class="text-center">Título</th>
                    <th class="text-center">Descripción</th>
                    <th class="text-center">Género</th>
                    <th class="text-center">Director</th>
                    <th class="text-center">Fecha</th>
                </tr>
            </thead>
            <tbody>
                
                <tr class="text-center">
                    <td>{{ $item->titulo}}</td>
                    <td>{{ $item->descripcion}}</td>
                    <td>{{ $item->genero}}</td>
                    <td>{{ $item->director}}</td>
                    <td>{{ $item->fecha_estreno}}</td>
                </tr>
            </tbody>
            
        </table>
        <br>
        <form action="{{ route('catalogo.destroy', $item->id )}}" method="POST">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger mt-3"><i class="fa-solid fa-trash-can"></i>Elimiar pelicula</button>
            <a href="{{ route('catalogo')}}" class="btn btn-warning mt-3"><i class="fa-solid fa-ban me-2"></i>Cancelar</a>  
        </form>      
    </div>



    <!-- <a href="{{ route('catalogo')}}" class="btn btn-warning">
                                <i class="fa-solid fa-ban me-2"></i>Cancelar
                            </a> -->
            </div>
        </div>
    </div>
</div>


<!-- Asegúrate de incluir Font Awesome para los iconos -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Añadir fuente Poppins -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">



@endsection