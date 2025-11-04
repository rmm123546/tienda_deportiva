<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Cliente | SportZone</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Íconos -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }

    .navbar {
      background-color: #dc3545;
    }

    .navbar-brand {
      color: white;
      font-weight: bold;
      font-size: 1.5rem;
    }

    .navbar .nav-link {
      color: white;
      font-weight: 500;
    }

    .navbar .nav-link:hover {
      color: #ffd6d6;
    }

    .search-bar {
      max-width: 500px;
    }

    .category-bar {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      padding: 10px 20px;
      margin: 20px 0;
    }

    .category-bar button {
      border-radius: 20px;
      margin: 5px;
      transition: 0.3s;
    }

    .category-bar button.active,
    .category-bar button:hover {
      background-color: #dc3545;
      color: white;
    }

    .product-card {
      border: 1px solid #eee;
      border-radius: 10px;
      overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s;
      background: white;
    }

    .product-card:hover {
      transform: scale(1.03);
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .product-img {
      height: 180px;
      object-fit: cover;
      width: 100%;
    }

    .price-old {
      text-decoration: line-through;
      color: #888;
      font-size: 0.9rem;
    }

    .price-new {
      color: #dc3545;
      font-weight: bold;
      font-size: 1.1rem;
    }

    footer {
      background-color: #dc3545;
      color: white;
      padding: 15px;
      text-align: center;
      margin-top: 40px;
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand" href="#">🏅 SportZone</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/compras/historial"><i class="bi bi-heart-fill"></i></a></li>
        <li class="nav-item">
          <a class="nav-link" href="/carrito_productos">
            <i class="bi bi-cart-fill"></i> <span id="contadorCarrito" class="badge bg-light text-danger"></span>
          </a>
        </li>
        <form action="{{route('logout')}}" method="POST">
          @csrf
          <li class="nav-item"><button type="submit" class="btn btn-light ms-2">Cerrar Sesión</button></li>
        </form>
      </ul>
    </div>
  </nav>

  <!-- CATEGORÍAS -->
  <div class="container">
    <div class="category-bar d-flex justify-content-center flex-wrap">
      <button class="btn btn-outline-danger active" data-category="all">Todos</button>
      @foreach($tipos as $tipo)
        <button class="btn btn-outline-danger" data-category="{{$tipo->categoria}}">{{$tipo->categoria}}</button>
      @endforeach
    </div>

    <!-- PRODUCTOS EN OFERTA -->
    <h4 class="text-danger fw-bold mb-4 text-center">🔥 Productos en Oferta</h4>

    <div class="row g-4" id="productosContainer">
      @foreach($productos as $producto)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 producto-item" data-category="{{$producto->tipo_producto->categoria}}">
          <div class="product-card p-2">
            <img src="{{asset('storage/productos/'.$producto->imagen)}}" class="product-img" alt="Producto">
            <div class="p-3">
              <h6>{{$producto->nombre_producto}}</h6>
              <h6>Lo Ofrece: {{$producto->vendedores->user->name}}</h6>
              <h6>Cantidad Disponible: {{$producto->stock}}</h6>
              <p class="mb-1">
                <span class="price-old">$320.000</span>
                <span class="price-new">{{$producto->precio}}</span>
              </p>
              <form action="{{route('info_producto', $producto->id)}}">
                <button type="submit" class="btn btn-outline-danger w-100">
                  <i class="bi bi-cart-plus-fill"></i> Añadir al carrito
                </button>
              </form>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>

  <!-- FOOTER -->
  <footer>
    © 2025 SportZone | Todos los derechos reservados
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // --- FILTRADO DE PRODUCTOS ---
    const botones = document.querySelectorAll('.category-bar button');
    const productos = document.querySelectorAll('.producto-item');

    botones.forEach(boton => {
      boton.addEventListener('click', () => {
        botones.forEach(b => b.classList.remove('active'));
        boton.classList.add('active');

        const categoria = boton.getAttribute('data-category');

        productos.forEach(p => {
          if (categoria === 'all' || p.getAttribute('data-category') === categoria) {
            p.style.display = 'block';
          } else {
            p.style.display = 'none';
          }
        });
      });
    });
  </script>

</body>
</html>
