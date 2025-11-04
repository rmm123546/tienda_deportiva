<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro | SportZone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fff;
      font-family: 'Poppins', sans-serif;
      color: #333;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 20px;
    }
    .register-container {
      background-color: #f8f8f8;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      padding: 40px;
      width: 100%;
      max-width: 500px;
      text-align: center;
    }
    h2 {
      color: #b40000;
      margin-bottom: 20px;
      font-weight: bold;
    }
    .btn-toggle {
      border: 2px solid #b40000;
      color: #b40000;
      background: transparent;
      margin: 0 10px;
      width: 45%;
      transition: 0.3s;
    }
    .btn-toggle.active,
    .btn-toggle:hover {
      background-color: #b40000;
      color: #fff;
    }
    .btn-custom {
      background-color: #b40000;
      color: #fff;
      border: none;
      width: 100%;
      margin-top: 15px;
      transition: 0.3s;
    }
    .btn-custom:hover {
      background-color: #ff2e2e;
    }
    .form-section {
      display: none;
      margin-top: 20px;
    }
    .form-section.active {
      display: block;
    }
    .login-link {
      display: block;
      margin-top: 15px;
    }
  </style>
</head>
<body>
  @if($errors->any())
  <div class="alert alert-danger">
    <ul>
      @foreach($errors->all() as $error)
      <li>{{$error}}</li>
      @endforeach
    </ul>
  </div>
  @endif
  <div class="register-container">
    <h2>Registrarse en SportZone</h2>

    <div class="mb-3 d-flex justify-content-center">
      <button id="btnCliente" class="btn btn-toggle active">Cliente</button>
      <button id="btnVendedor" class="btn btn-toggle">Vendedor</button>
    </div>

    <form id="formCliente" action="{{route('registroPost')}}" class="form-section active" method="POST">
      @csrf
      <div class="mb-3 text-start">
        <label class="form-label">Nombre completo</label>
        <input type="text" name="name" class="form-control" placeholder="Tu nombre" required>
      </div>
      <div class="mb-3 text-start">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="email" class="form-control" placeholder="Tu correo" required>
      </div>
      <div class="mb-3 text-start">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" placeholder="Tu contraseña" required>
      </div>
       <div class="mb-3 text-start">
        <label for="form-label">Telefono:</label>
        <input type="text" name="telefono" class="form-control" placeholder="Ej: +57 1234567890" required>
          <input type="hidden" name="rol" value="cliente">
      </div>
      <button type="submit" class="btn btn-custom">Registrarme como Cliente</button>
    </form>

    <!-- Formulario Vendedor -->
    <form id="formVendedor" action="{{route('registroPost')}}" class="form-section" method="POST">
      @csrf
      <div class="mb-3 text-start">
        <label class="form-label">Nombre completo</label>
        <input type="text" name="name" class="form-control" placeholder="Tu nombre" required>
      </div>
      <div class="mb-3 text-start">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="email" class="form-control" placeholder="Tu correo" required>
      </div>
      <div class="mb-3 text-start">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password"class="form-control" placeholder="Tu contraseña" required>
      </div>
      <div class="mb-3 text-start">
        <label class="form-label">Nombre del local</label>
        <input type="text" name="Nombre_local"class="form-control" placeholder="Ej: PowerFit" required>
      </div>
      <div class="mb-3 text-start">
        <label class="form-label">Dirección del local</label>
        <input type="text" name="Direccion_local" class="form-control" placeholder="Ej: Calle 123 #45-67" required>
        <input type="hidden" name="rol" value="vendedor">
      </div>
      <div class="mb-3 text-start">
        <label for="form-label">Telefono:</label>
        <input type="text" name="telefono" class="form-control" placeholder="Ej: +57 1234567890" required>
      </div>
      <button type="submit" class="btn btn-custom">Registrarme como Vendedor</button>
    </form>

    <a href="/login" class="login-link text-decoration-none">
      ¿Ya tienes cuenta? <span style="color:#b40000;">Inicia sesión</span>
    </a>
  </div>

  <script>
    const btnCliente = document.getElementById('btnCliente');
    const btnVendedor = document.getElementById('btnVendedor');
    const formCliente = document.getElementById('formCliente');
    const formVendedor = document.getElementById('formVendedor');

    btnCliente.addEventListener('click', () => {
      btnCliente.classList.add('active');
      btnVendedor.classList.remove('active');
      formCliente.classList.add('active');
      formVendedor.classList.remove('active');
    });

    btnVendedor.addEventListener('click', () => {
      btnVendedor.classList.add('active');
      btnCliente.classList.remove('active');
      formVendedor.classList.add('active');
      formCliente.classList.remove('active');
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
<script>
    window.addEventListener("pageshow", function (event) {
        if (event.persisted || window.performance.getEntriesByType("navigation")[0].type === "back_forward") {
            window.location.href = "{{ route('login') }}";
        }
    });
</script>
</html>
