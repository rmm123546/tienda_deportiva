<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión | SportZone</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }

    .container-login {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #dc3545, #ffffff);
    }

    .login-card {
      background-color: #fff;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      width: 400px;
      padding: 30px;
    }

    .btn-red {
      background-color: #dc3545;
      color: #fff;
      font-weight: 600;
    }

    .btn-red:hover {
      background-color: #b72c39;
      color: #fff;
    }

    .toggle-btns button {
      width: 50%;
      border-radius: 0;
    }

    .form-vendedor {
      display: none;
    }

    .logo {
      text-align: center;
      margin-bottom: 20px;
    }

    .logo h2 {
      color: #dc3545;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="container-login">
      	@if($errors->any())
	<div class="login-card">
		<ul>
		@foreach ($errors->all() as $error)
		<li>{{$error}}</li>
		@endforeach
		</ul>
	</div>
	@endif
  <br><br>
    <div class="login-card">
      <div class="logo">
        <h2>🏅 SportZone</h2>
        <p class="text-muted">Tu tienda deportiva favorita</p>
      </div>
      <form class="form-cliente" action="{{route('loginpost')}}" method="POST">
        @csrf
        <div class="mb-3">
          <label for="emailCliente" class="form-label">Correo electrónico</label>
          <input type="email" name="email" class="form-control" id="emailCliente" required>
        </div>
        <div class="mb-3">
          <label for="passwordCliente" class="form-label">Contraseña</label>
          <input type="password" name="password" class="form-control" id="passwordCliente" required>
        </div>
        <button type="submit" class="btn btn-red w-100">Iniciar sesión</button>
        <div class="text-center mt-3">
          <a href="/registro" class="text-danger text-decoration-none">¿No tienes cuenta? Regístrate</a>
        </div>
      </form>
    </div>
  </div>
</body>
<script>
    window.addEventListener("pageshow", function (event) {
        if (event.persisted || window.performance.getEntriesByType("navigation")[0].type === "back_forward") {
            window.location.href = "{{ route('login') }}";
        }
    });
</script>
</html>
