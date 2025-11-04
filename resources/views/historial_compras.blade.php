<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mis Compras | SportZone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
    }
    .navbar {
      background-color: #b30000;
    }
    .search-bar input {
      border-radius: 20px;
      border: none;
    }
    .search-bar button {
      border-radius: 50%;
    }
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      transition: transform 0.2s;
    }
    .card:hover {
      transform: scale(1.03);
    }
    .card-title {
      color: #b30000;
      font-weight: bold;
    }
    .precio {
      color: #dc3545;
      font-weight: 600;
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

  <!-- CONTENIDO -->
  <div class="container mt-5">
    <h2 class="text-center mb-4 text-danger">🛍️ Mis Compras</h2>
    <div class="row g-4">

      @forEach($compra as $com)
      <div class="col-md-4">
        <div class="card">
          <img src="{{asset('storage/productos/'.$com->detalle_venta->productos->imagen)}}" class="card-img-top">
          <div class="card-body text-center">
            <h5 class="card-title">{{$com->detalle_venta->productos->nombre_producto}}</h5>
            <p class="card-text">Cantidad: {{$com->detalle_venta->cantidad}}</p>
            <p class="precio">Total: {{$com->total}}</p>
        </div>
      </div>
      @endForeach
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
