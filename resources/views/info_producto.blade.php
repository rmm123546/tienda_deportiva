<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pasarela de Pagos | SportZone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
    }
    .navbar-brand:hover {
      color: #fff;
    }
    .card-header {
      background-color: #dc3545;
      color: white;
      font-weight: bold;
    }
    .btn-danger {
      background-color: #dc3545;
      border: none;
    }
    .btn-danger:hover {
      background-color: #b02a37;
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg px-4">
    <a class="navbar-brand" href="#">🏅 SportZone</a>
  </nav>

  <!-- CONTENEDOR PRINCIPAL -->
  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card shadow-sm">
          <div class="card-header text-center">
            🧾 Pasarela de Pagos
          </div>
          <div class="card-body">
            <h5 class="mb-3 text-center text-danger">Info Producto de Compra</h5>
            <ul class="list-group mb-4">
              <li class="list-group-item d-flex justify-content-between">
                <span>Nombre_Producto: {{$id->nombre_producto}}</span>
                <span>Precio: {{$id->precio}}</span>
              </li>
              <li class="list-group-item d-flex justify-content-between">
                <span>Vendedor Que Lo Ofrece</span>
                <span>{{$id->vendedores->user->name}}</span>
              </li>
              <li class="list-group-item d-flex justify-content-between">
                <span>Cantidad Disponible: </span>
                <span>{{$id->stock}}</span>
              </li>
              <form action="{{route('carritopost',$id->id)}}" method="POST">
                @csrf
              <li class="list-group-item d-flex justify-content-between fw-bold">
                <span>Cantidad que deseas llevar</span>
                <input id="cantidad" name="cantidad" type="number" min="1" max="{{$id->stock}}">
              </li>
            </ul> 
            <button class="btn btn-success">Enviar al Carrito</button>
            </form>
            <button class="btn btn-danger">Cancelar</button>
      </div>
    </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const inputCantidad = document.getElementById('cantidad');
    const stockMaximo = parseInt(inputCantidad.max);

    inputCantidad.addEventListener('input',() => {
      const valor = parseInt(inputCantidad.value);
      if(valor > stockMaximo){
        alert('No puedes superar la cantidad maxima de los productos, actual stock: ('+stockMaximo+')');
        inputCantidad.value = stockMaximo
      }else if(valor < 1){
        alert('la cantidad minima es 1');
        inputCantidad.value = 1;
      }
    })

  </script>
</body>
</html>
