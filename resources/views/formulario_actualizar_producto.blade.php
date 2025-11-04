<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Producto</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container py-5">
    <div class="card shadow-lg p-4 mx-auto" style="max-width: 600px;">
      <h3 class="text-center text-danger mb-4"><i class="bi bi-bag-plus-fill"></i> Editar Producto</h3>
      <form action="{{route('producto.update',$ids)}}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="precio" class="form-label fw-semibold">Precio</label>
            <input type="number" class="form-control" name="precio" placeholder="Ej: 249000" min="0" required>
          </div>
          <div class="col-md-6 mb-3">
            <label for="stock" class="form-label fw-semibold">Stock disponible</label>
            <input type="number" class="form-control" name="stock" placeholder="Ej: 10" min="0" required>
          </div>
        </div>
        <div class="d-flex justify-content-between">
          <button type="reset" class="btn btn-outline-secondary">
            <i class="bi bi-x-circle"></i> Limpiar
          </button>
          <button type="submit" class="btn btn-danger">
            <i class="bi bi-check-circle-fill"></i> Guardar Producto
          </button>
        </div>
      </form>
    </div>
  </div>

</body>
</html>
