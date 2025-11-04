<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Vendedor | SportZone</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Íconos -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .contenido {
      display: none;
    }
    .contenido.activo{
      display: block;
    }

    .sidebar {
      background-color: #dc3545;
      min-height: 100vh;
      color: white;
      padding-top: 20px;
    }

    .sidebar h3 {
      font-weight: bold;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: block;
      color: white;
      text-decoration: none;
      padding: 10px 15px;
      border-radius: 8px;
      margin-bottom: 10px;
      transition: background 0.3s;
    }

    .sidebar a:hover, .sidebar a.active {
      background-color: white;
      color: #dc3545;
      font-weight: 600;
    }

    .main-content {
      padding: 30px;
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

    .navbar {
      background-color: white;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .navbar .nav-item a {
      color: #dc3545;
      font-weight: 600;
    }
  </style>
</head>
<body>

  <div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar p-3">
      <h3 class="text-center">🏪 SportZone</h3>
      <a href="#" class="active" onclick="mostrarSeccion('productos')"><i class="bi bi-tag-fill me-2"></i> Productos en oferta</a>
      <a href="#" onclick="mostrarSeccion('ventas')"><i class="bi bi-bar-chart-line-fill me-2"></i> Ventas</a>
      <a href="#" onclick="mostrarSeccion('movimientos')"><i class="bi bi-person-fill me-2"></i> Movimientos</a>
      <hr class="bg-light">
      <form action="{{route('logout')}}" method="POST">
        @csrf
        <button type="submit" class="btn" style="background-color:#dc3545; color:white">Cerrar Sesion</button>
    </form>
    </div>

    <!-- Contenido principal -->
    <div id="productos" class="main-content flex-grow-1 contenido activo">
      <nav class="navbar navbar-expand-lg mb-4">
        <div class="container-fluid">
          <span class="navbar-brand fw-bold text-danger">Panel de {{auth()->user()->name}}</span>
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="#"><i class="bi bi-bell-fill"></i></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#"><i class="bi bi-person-circle"></i> {{auth()->user()->name}}</a>
            </li>
          </ul>
        </div>
      </nav>

      <h4 class="mb-4 text-danger">🛍️ Productos en Oferta</h4>
      <form action="{{route('form_productos')}}">
      <button class="btn btn-danger" style="background-color: #dc3545: color:#888">Agregar Producto</button>
      </form>
      <br><br>
      <div class="row g-4">
        @forEach($producto as $productos)
        <div class="col-md-4">
          <div class="product-card p-2">
            <img src="{{asset('storage/productos/'.$productos->imagen)}}" class="product-img" alt="Zapatillas">
            <div class="p-3">
              <h5>{{$productos->nombre_producto}}</h5>
              <p class="mb-1"><span class="price-old">$320.000</span> <span class="price-new">{{$productos->precio}}</span></p>
              <div class="d-flex justify-content-between">
                <form action="{{route('actualizar_producto',$productos->id)}}" method="POST">
                  @csrf
                <button class="btn btn-outline-danger btn-sm" type="submit"><i class="bi bi-pencil-fill"></i> Editar</button>
                </form>
                <form action="{{route('producto.block',$productos->id)}}" method="POST" onclick="alerta_bloqueo()">
                  @csrf
                  @method('PUT')
                <button class="btn btn-danger btn-sm" type="submit"><i class="bi bi-trash-fill"></i> Eliminar</button>
                </form>
              </div>
            </div>
          </div>
        </div>
        @endForeach
      </div>
    </div>
    <div id="ventas" class="contenido main-content flex-grow-1">
      <nav class="navbar navbar-expand-lg mb-4">
        <div class="container-fluid">
          <span class="navbar-brand fw-bold text-danger">Control de Ventas</span>
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="#"><i class="bi bi-bell-fill"></i></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#"><i class="bi bi-person-circle"></i> {{auth()->user()->name}}</a>
            </li>
          </ul>
        </div>
      </nav>
     <table class="table align-middle shadow-sm border-0">
  <thead class="text-white" style="background-color:#c1121f;">
    <tr>
      <th scope="col">🛍️ Producto</th>
      <th scope="col">📅 Fecha Venta</th>
      <th scope="col">📦 Cantidad</th>
      <th scope="col">👤 Cliente</th>
      <th scope="col">💰 Total Recaudado</th>
    </tr>
  </thead>
  <tbody class="table-white">
    @foreach($venta as $v)
    <tr class="border-bottom">
      <td class="fw-semibold">{{$v->detalle_venta->productos->nombre_producto}}</td>
      <td>{{ $v->created_at->format('d/m/Y H:i') }}</td>
      <td>{{$v->detalle_venta->cantidad}}</td>
      <td>{{$v->detalle_venta->clientes->user->name}}</td>
      <td class="text-success fw-bold">${{ number_format($v->total, 0, ',', '.') }}</td>
    </tr>
    @endforeach
  </tbody>
</table>

    </div>
    <div id="movimientos" class="contenido main-content flex-grow-1">
      <nav class="navbar navbar-expand-lg mb-4">
        <div class="container-fluid">
          <span class="navbar-brand fw-bold text-danger">Panel de Movimientos</span>
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="#"><i class="bi bi-bell-fill"></i></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#"><i class="bi bi-person-circle"></i> {{auth()->user()->name}}</a>
            </li>
          </ul>
        </div>
      </nav>
       <table class="table align-middle shadow-sm border-0">
  <thead class="text-white" style="background-color:#c1121f;">
    <tr>
      <th scope="col">Producto</th>
      <th scope="col">Fecha Movimiento</th>
      <th scope="col">Tipo De Movimiento</th>
      <th scope="col">Cantidad</th>
      <th scope="col">Descripcion</th>
      <th scope="col">Total Recaudado</th>
    </tr>
  </thead>
  <tbody class="table-white">
    @foreach($movimiento as $m)
    <tr class="border-bottom">
      <td class="fw-semibold">{{$m->productos->nombre_producto}}</td>
      <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
      <td>{{$m->tipo_movimientos}}</td>
      <td>{{$m->cantidad}}</td>
      <td>{{$m->descripcion}}</td>
      <td class="text-success fw-bold">${{ number_format($m->dinero_venta, 0, ',', '.') }}</td>
    </tr>
    @endforeach
  </tbody>
</table>
    </div>

  </div>
 
</body>
<script>
  function mostrarSeccion(id){
    const secciones = document.querySelectorAll('.contenido');
    secciones.forEach(sec => sec.classList.remove('activo'));
    document.getElementById(id).classList.add('activo');
  }
</script>
<script>
    window.addEventListener("pageshow", function (event) {
        if (event.persisted || window.performance.getEntriesByType("navigation")[0].type === "back_forward") {
            window.location.href = "{{ route('login') }}";
        }
    });
    const links = document.querySelectorAll('.sidebar a');
    links.forEach(link => link.classList.remove('active'));
    event.target.classList.add('active');
</script>
<script>
  function alerta_bloqueo(){
    alert('desea_bloquear este producto?');
  }
</script>
</html>
