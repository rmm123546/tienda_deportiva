<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tienda Deportiva</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fff;
      color: #333;
      font-family: 'Poppins', sans-serif;
    }
    header {
      background-color: #b40000;
      color: white;
      padding: 1rem 0;
    }
    .navbar-brand {
      font-weight: bold;
      font-size: 1.5rem;
    }
    .hero {
      background: url('https://images.unsplash.com/photo-1599058917212-d750089bc07d?auto=format&fit=crop&w=1500&q=80') center/cover no-repeat;
      color:black;
      text-align: center;
      padding: 100px 20px;
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: 700;
      text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.5);
    }
    .categories {
      padding: 60px 20px;
      background-color: #f8f8f8;
    }
    .category-card {
      border: none;
      border-radius: 15px;
      overflow: hidden;
      transition: transform 0.3s ease;
    }
    .category-card:hover {
      transform: scale(1.05);
    }
    .category-card img {
      height: 250px;
      object-fit: cover;
    }
    .btn-custom {
      background-color: #b40000;
      color: white;
      border: none;
      transition: 0.3s;
    }
    .btn-custom:hover {
      background-color: #ff2e2e;
      color: #fff;
    }
  </style>
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg navbar-dark container">
      <a class="navbar-brand" href="#">SportZone</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link active" href="#">Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Comprar</a></li>
          <li class="nav-item"><a class="nav-link" href="/login">Iniciar Sesion</a></li>
          <li class="nav-item"><a class="nav-link" href="/registro">Registrarse</a></li>
        </ul>
      </div>
    </nav>
  </header>

  <section class="hero">
    <h1>Supera tus límites con el mejor equipo deportivo</h1>
    <p>Encuentra lo que necesitas para rendir al máximo</p>
    <a href="#categorias" class="btn btn-custom mt-3">Ver productos</a>
  </section>

  <section id="categorias" class="categories text-center">
    <div class="container">
      <h2 class="mb-5">Categorías destacadas</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card category-card">
            <img src="{{asset('imagenes/ropa_deportiva.png')}}" class="card-img-top" alt="Ropa deportiva">
            <div class="card-body">
              <h5 class="card-title">Ropa deportiva</h5>
              <a href="#" class="btn btn-custom">Ver más</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card category-card">
            <img src="{{asset('imagenes/zapatos_deportivos.jpg')}}" class="card-img-top" alt="Calzado">
            <div class="card-body">
              <h5 class="card-title">Calzado</h5>
              <a href="#" class="btn btn-custom">Ver más</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card category-card">
            <img src="{{asset('imagenes/accesorios_deportivos.png')}}" class="card-img-top" alt="Accesorios">
            <div class="card-body">
              <h5 class="card-title">Accesorios</h5>
              <a href="#" class="btn btn-custom">Ver más</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>