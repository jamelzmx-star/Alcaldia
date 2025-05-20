@extends('layouts.layout')
@extends('layouts.navbar')

@section('titulo', $titulo)

@section('content')

<style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #ffffff;
      color: #333;
    }

    header {
      background-color: #6c4bc1;
      color: white;
      padding: 20px 0;
      text-align: center;
    }

    header h1 {
      margin: 0;
      font-size: 2.2rem;
    }

    .hero {
      text-align: center;
      padding: 60px 20px;
      background: #f5f3ff;
    }

    .hero h2 {
      font-size: 1.8rem;
      color: #6c4bc1;
      margin-bottom: 10px;
    }

    .hero p {
      font-size: 1rem;
      color: #555;
      max-width: 600px;
      margin: 0 auto;
    }

    .btn {
      display: inline-block;
      padding: 12px 25px;
      margin-top: 20px;
      font-size: 1rem;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      text-decoration: none;
      transition: background 0.3s ease;
    }

    .btn-primary {
      background-color: #6c4bc1;
      color: white;
    }

    .btn-primary:hover {
      background-color: #5a39a1;
    }

    .movies-section {
      padding: 40px 20px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .movies-section h3 {
      text-align: center;
      font-size: 1.6rem;
      color: #6c4bc1;
      margin-bottom: 30px;
    }

    .movie-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 20px;
    }

    .movie-card {
      border: 1px solid #e0dff0;
      border-radius: 8px;
      overflow: hidden;
      background-color: #fff;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
      transition: transform 0.2s;
    }

    .movie-card:hover {
      transform: scale(1.03);
    }

    .movie-card img {
      width: 100%;
      display: block;
    }

    .movie-card .info {
      padding: 10px;
    }

    .movie-card .info h4 {
      margin: 0;
      font-size: 1rem;
      color: #333;
    }

    .movie-card .info p {
      font-size: 0.85rem;
      color: #777;
      margin: 5px 0 0;
    }

    footer {
      background-color: #eee;
      text-align: center;
      padding: 15px 0;
      font-size: 0.9rem;
      color: #777;
      margin-top: 40px;
    }

    @media (max-width: 600px) {
      .hero h2 {
        font-size: 1.5rem;
      }

      .btn {
        width: 80%;
      }
    }
  </style>

</head>
<body>

  <header>
    <h1>N <i class="fa-solid fa-film"></i></h1>
  </header>

  <section class="hero">
    <h2>Tu universo de entretenimiento en un solo lugar</h2>
    <p>Explora miles de series, películas, documentales y más. Disfruta cuando quieras, donde quieras.</p>
    <a href="{{ route('catalogo')}}" class="btn btn-primary">Ver catálogo</a>
  </section>

  <section class="movies-section">
    <h3>Películas destacadas</h3>
    <div class="movie-grid">
      <div class="movie-card">
        <img src="https://tse4.mm.bing.net/th/id/OIP.h2gUOuTtbwX4U1p2z3abQgHaKf?rs=1&pid=ImgDetMain" alt="Película 1">
        <div class="info">
          <h4>El Origen</h4>
          <p>Ciencia ficción • 2010</p>
        </div>
      </div>
      <div class="movie-card">
        <img src="https://tse1.mm.bing.net/th/id/OIP.5oeKvXeJ6szf4go0IUwE2gHaJ4?rs=1&pid=ImgDetMain" alt="Película 2">
        <div class="info">
          <h4>Avengers: Endgame</h4>
          <p>Acción • 2019</p>
        </div>
      </div>
      <div class="movie-card">
        <img src="https://tse4.mm.bing.net/th/id/OIP.4SzxxHd6AhrJIjmE39oKZwHaKe?rs=1&pid=ImgDetMain" alt="Película 3">
        <div class="info">
          <h4>Joker</h4>
          <p>Drama • 2019</p>
        </div>
      </div>
      <div class="movie-card">
        <img src="https://tse2.mm.bing.net/th/id/OIP.jFWga73Vye9w2gQvqWJX6gHaLH?rs=1&pid=ImgDetMain" alt="Película 4">
        <div class="info">
          <h4>Spider-Man: No Way Home</h4>
          <p>Aventura • 2021</p>
        </div>
      </div>
    </div>
  </section>
  <section class="movies-section">
    <div class="movie-grid">
      <div class="movie-card">
        <img src="https://i.pinimg.com/originals/b7/6c/8c/b76c8c1a165c057609773fe5f350344b.jpg" alt="Película 1">
        <div class="info">
          <h4>El Padrino</h4>
          <p>Crimen, Drama • 1972</p>
        </div>
      </div>
      <div class="movie-card">
        <img src="https://th.bing.com/th/id/OIP.724ecbcE4gNbv-V14cpsuQHaK9?cb=iwp2&rs=1&pid=ImgDetMain" alt="Película 2">
        <div class="info">
          <h4>La lista de Schindler</h4>
          <p>Historia, Drama • 1993</p>
        </div>
      </div>
      <div class="movie-card">
        <img src="https://th.bing.com/th/id/OIP.CojvKYzSnnaeaz-waYjA-gHaLH?cb=iwp2&rs=1&pid=ImgDetMain" alt="Película 3">
        <div class="info">
          <h4>Tiempos violentos</h4>
          <p>Crimen, Thriller • 1994</p>
        </div>
      </div>
      <div class="movie-card">
        <img src="https://mx.web.img3.acsta.net/pictures/19/07/30/21/54/2985567.jpg" alt="Película 4">
        <div class="info">
          <h4>Sueño de fuga</h4>
          <p>	Drama • 1994</p>
        </div>
      </div>
    </div>
  </section>


</body>



@endsection
