<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('titulo') </title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
  <style>
    :root {
      --primary-color: #6a5acd;
      --primary-light: #9c8df1;
      --primary-dark: #483d8b;
      --text-color: #333;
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
    
    /* Navbar mejorado */
    nav.navbar {
      background-color: var(--white);
      box-shadow: 0 2px 15px rgba(108, 75, 193, 0.1);
      padding: 12px 0;
      position: sticky;
      top: 0;
      z-index: 1000;
      transition: var(--transition);
    }
    
    nav.navbar.scrolled {
      padding: 8px 0;
    }
    
    .navbar-brand {
      font-weight: 700;
      font-size: 1.8rem;
      color: var(--primary-color) !important;
      display: flex;
      align-items: center;
      letter-spacing: 0.5px;
      transition: var(--transition);
    }
    
    .navbar-brand:hover {
      transform: translateY(-2px);
    }
    
    .navbar-brand i {
      margin-left: 5px;
      background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-size: 1.6rem;
    }
    
    .nav-link {
      color: var(--text-color) !important;
      font-weight: 500;
      position: relative;
      margin-left: 25px;
      padding: 8px 5px !important;
      transition: var(--transition);
      font-size: 1.05rem;
    }
    
    .nav-link::before {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--primary-light), var(--primary-color));
      transition: width 0.4s cubic-bezier(0.58, 0.3, 0.005, 1);
      border-radius: 5px;
    }
    
    .nav-link:hover {
      color: var(--primary-color) !important;
      transform: translateY(-2px);
    }
    
    .nav-link:hover::before {
      width: 100%;
    }
    
    .nav-link.active {
      color: var(--primary-color) !important;
      font-weight: 600;
    }
    
    .nav-link.active::before {
      width: 100%;
    }
    
    .navbar-toggler {
      border: none;
      padding: 8px;
      border-radius: 8px;
      transition: var(--transition);
      background-color: rgba(108, 75, 193, 0.1);
    }
    
    .navbar-toggler:focus {
      outline: none;
      box-shadow: 0 0 0 3px rgba(108, 75, 193,.25);
    }
    
    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3e%3cpath stroke='rgba(108,75,193,1)' stroke-width='2' stroke-linecap='round' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
      width: 24px;
      height: 24px;
    }
    
    /* Buscador mejorado */
    .search-box {
      position: relative;
      margin-left: 15px;
    }
    
    .search-box input {
      padding: 10px 15px 10px 40px;
      border: 2px solid rgba(108, 75, 193, 0.2);
      border-radius: 30px;
      font-size: 0.95rem;
      width: 220px;
      outline: none;
      transition: var(--transition);
      background-color: rgba(108, 75, 193, 0.05);
    }
    
    .search-box input:focus {
      border-color: var(--primary-light);
      box-shadow: 0 0 0 3px rgba(108, 75, 193, 0.1);
      background-color: var(--white);
      width: 240px;
    }
    
    .search-box input::placeholder {
      color: #999;
      transition: var(--transition);
    }
    
    .search-box input:focus::placeholder {
      opacity: 0.5;
    }
    
    .search-icon {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--primary-color);
      opacity: 0.7;
      pointer-events: none;
      transition: var(--transition);
    }
    
    .search-box input:focus + .search-icon {
      opacity: 1;
    }
    
    /* Añadimos animación con hover */
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.1); }
      100% { transform: scale(1); }
    }
    
    .navbar-brand i:hover {
      animation: pulse 1s infinite;
    }
    
    /* Botón de acciones en navbar */
    .nav-profile {
  display: flex;
  align-items: center;
  color: var(--text-color);
  cursor: default; /* Cambia el cursor para que no parezca un botón */
}
.btn-navbar {
  background: linear-gradient(to right, var(--primary-color), var(--primary-dark));
  color: var(--white);
  border: none;
  border-radius: 8px;
  padding: 8px 15px;
  font-weight: 500;
  margin-left: 15px;
  transition: var(--transition);
  display: flex;
  align-items: center;
  gap: 6px;
}
.btn-navbar:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(108, 75, 193, 0.3);
  color: var(--white);
}

    
    /* Responsive fixes */
    @media (max-width: 991px) {
      .navbar-collapse {
        background-color: var(--white);
        border-radius: 10px;
        padding: 15px;
        margin-top: 15px;
        box-shadow: var(--shadow);
      }
      
      .nav-link {
        margin-left: 0;
        padding: 10px !important;
        margin-bottom: 5px;
      }
      
      .search-box {
        margin: 15px 0 5px 0;
        width: 100%;
      }
      
      .search-box input {
        width: 100%;
      }
      
      .search-box input:focus {
        width: 100%;
      }
      
      .btn-navbar {
        margin: 10px 0 0 0;
        width: 100%;
        justify-content: center;
      }
     

    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home')}}">
      CineWorld <i class="fa-solid fa-film"></i>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">

        <li class="nav-item"><a class="nav-link active" href="{{ route('home')}}"><i class="fas fa-home me-1"></i> Inicio</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ route('catalogo')}}"><i class="fas fa-film me-1"></i> Catalogo</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ route('catalogo.agregar')}}"><i class="fas fa-plus me-1"></i> Nueva</a></li>

        <li class="nav-item search-box">
          <input type="text" placeholder="Buscar películas...">
          <i class="fas fa-search search-icon"></i>
        </li>

        <li class="nav-item dropdown">
          <span class="nav-link nav-profile d-flex align-items-center pe-0" style="color: var(--text-color);">
            <i class="fa-regular fa-circle-user" style="color: var(--primary-color);"></i>
            <span class="d-none d-md-block ps-2">{{ Auth::user()->name }}</span>
          </span>
        </li>

        <li class="nav-item"> <!-- Alinea el botón a la derecha -->
          <a class="btn-navbar" href="{{ route('logout') }}">
            Cerrar sesión
          </a>
        </li>

      </ul>
    </div>
  </div>
</nav>




<!-- Scripts de Bootstrap -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>

  window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  });
  

  document.addEventListener('DOMContentLoaded', function() {
    const currentLocation = location.pathname;
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
      link.classList.remove('active');
      

      const linkPath = link.getAttribute('href');
      
      
      if (currentLocation.includes('inicio') && linkPath.includes('inicio')) {
        link.classList.add('active');
      }
      else if (currentLocation.includes('peliculas') && linkPath.includes('peliculas')) {

        if (currentLocation.includes('create') && linkPath.includes('create')) {
          link.classList.add('active');
        }
        else if (!linkPath.includes('create') && currentLocation.includes('index')) {
          link.classList.add('active');
        }
      }
    });
  });
</script>

</body>
</html>