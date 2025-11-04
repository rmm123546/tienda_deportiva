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
            <h5 class="mb-3 text-center text-danger">Resumen de Compra</h5>
            <ul class="list-group mb-4">
              <li class="list-group-item d-flex justify-content-between fw-bold">
                <span>{{$detalle->productos->nombre_producto}}</span>
                <span>Cantidad {{$detalle->cantidad}}</span>
                <span>Total: {{$detalle->subtotal}}</span>
              </li>
              <li class="list-group-item d-flex justify-content-between fw-bold">
                <span>Dueño del Producto: {{$detalle->productos->vendedores->user->name}}</span>
                <span>Direccion Local: {{$detalle->productos->vendedores->direccion_local}}</span>
                <br>
                <span>Nombre del Local: {{$detalle->productos->vendedores->nombre_local}}</span>

              </li>
            </ul>
            <form action="{{route('ventaspost',['id'=>$detalle->id,'subtotal'=>$detalle->subtotal])}}" method="POST">
              @csrf
            <h6 class="text-danger">Método de Pago</h6>
            <input type="hidden" value="{{$detalle->subtotal}}" name ="total">
            <div class="mb-3">
              <select class="form-select" name ="Metodo_Pago">
                <option selected>Tarjeta de crédito o débito</option>
                <option value="PSE - Pago en línea">PSE - Pago en línea</option>
                <option value="Paypal">PayPal</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Número de Tarjeta</label>
              <input type="text" class="form-control" placeholder="1234 5678 9012 3456">
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Fecha de Expiración</label>
                <input type="text" class="form-control" placeholder="MM/AA">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Código CVV</label>
                <input type="text" class="form-control" placeholder="123">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Nombre del Titular</label>
              <input type="text" class="form-control" placeholder="Nombre Apellido">
            </div>

            <div class="d-grid mt-4">
              <button type="submit" class="btn btn-danger btn-lg">
                <i class="bi bi-lock-fill"></i> Pagar Ahora
              </button>
            </div>
            </form>
          </div>
        </div>

        <div class="text-center mt-3 text-muted small">
          <p>🔒 Pago 100% seguro con cifrado SSL</p>
          <p>© 2025 SportZone | Todos los derechos reservados</p>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
