<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Íconos -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <title>Productos en Espera</title>
</head>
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
      margin-right: 10px;
      transition: 0.3s;
    }

    .category-bar button:hover {
      background-color: #dc3545;
      color: white;
    }

    .product-card {
      border: 1px solid #eee;
      border-radius: 10px;
      overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s;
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
<body>
    <nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand" href="#">🏅 SportZone</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
<div class="collapse navbar-collapse" id="navbarNav">
  <ul class="navbar-nav ms-auto">
    <!-- Ícono de favoritos -->
    <li class="nav-item">
      <a class="nav-link" href="#">
        <i class="bi bi-heart-fill"></i>
      </a>
    </li>

    <!-- Ícono de moneda -->
    <li class="nav-item">
      <a class="nav-link" href="/Cliente/dashboard">
        <i class="bi bi-currency-dollar"></i>
      </a>
    </li>

    <!-- Ícono del carrito -->
    <li class="nav-item">
      <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#modalCarrito">
        <i class="bi bi-cart-fill"></i>
        <span id="contadorCarrito" class="badge bg-light text-danger"></span>
      </a>
    </li>

    <!-- Botón cerrar sesión -->
    <li class="nav-item">
      <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-outline-light ms-2">Cerrar Sesión</button>
      </form>
    </li>
  </ul>
</div>

  </nav>
    <div class="container">
      <br>
      <h2>Carrito De Compras</h2>
       <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Dueño</th>
                <th>Subtotal</th>
                <th>Accion</th>
            </tr>
        </thead>
        <tbody>
         @foreach($carritos as $car)
            <tr>
              <td>{{$car->productos->nombre_producto}}</td>
              <td>{{$car->cantidad}}</td>
              <td>{{$car->productos->precio}}</td>
              <td>{{$car->productos->vendedores->user->name}}</td>
              <td>{{$car->subtotal}}</td>
              <td>
                <form action="{{route('show_pasarela',$car->id)}}" method="POST">
                  @csrf
                <button type="submit" class="btn btn-success">Comprar</button>
                </form>
                <form action="{{route('detalle.block',$car->id)}}" method="POST">
                  @csrf
                  @method('PUT') 
                <button class="btn btn-danger" type="submit">Cancelar</button>
                </form>
              </td>
            </tr>
            @endforeach
        </tbody>
    </table> 
    </div>
</body>
</html>