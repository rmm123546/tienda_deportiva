<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Agregar Producto</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container py-5">
    <div class="card shadow-lg p-4 mx-auto" style="max-width: 600px;">
      <h3 class="text-center text-danger mb-4"><i class="bi bi-bag-plus-fill"></i> Agregar Nuevo Producto</h3>
      <form action="{{route('post_productos')}}" enctype="multipart/form-data" method="POST">
        @csrf
        <div class="mb-3">
          <label for="nombre" class="form-label fw-semibold">Nombre del producto</label>
          <input type="text" class="form-control" name="nombre_producto" placeholder="Ej: Zapatillas Nike Air" required>
        </div>

        <div class="mb-3">
          <label for="descripcion" class="form-label fw-semibold">Descripción</label>
          <textarea class="form-control" name="descripcion" rows="3" placeholder="Describe brevemente el producto" required></textarea>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="precio" class="form-label fw-semibold">Precio</label>
            <input type="number" class="form-control" name="precio" placeholder="Ej: 249000" required>
          </div>
          <div class="col-md-6 mb-3">
            <label for="stock" class="form-label fw-semibold">Stock disponible</label>
            <input type="number" class="form-control" name="stock" placeholder="Ej: 10" required>
          </div>
        </div>

        <div class="mb-3">
          <label for="categoria" class="form-label fw-semibold">Categoría</label>
          <select name="fk_id_tipo_producto" class="form-select" required>
            @forEach($ids as $id)
            <option value="{{$id->id}}">{{$id->categoria}}</option>
            @endForeach
          </select>
        </div>

        <div class="mb-3">
          <label for="imagen" class="form-label fw-semibold">Imagen del producto</label>
          <input type="file" class="form-control" name="imagen" accept="image/*">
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
