<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrar - NeuroByte IA</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Estilos propios -->
  <link rel="stylesheet" href="public/css/styles.css">
</head>
<body>
  <!-- Header reutilizable -->
  <?php include "includes/header.php"; ?>

  <!-- Contenedor central -->
  <div class="login-container">
    <div class="login-card">
      <h1>Crear Cuenta</h1>

      <form action="procesar-registro.php" method="post">
        <!-- Nombre -->
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre" required>
          <label for="nombre">Nombre</label>
        </div>

        <!-- Apellido -->
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Apellido" required>
          <label for="apellido">Apellido</label>
        </div>

        <!-- Teléfono -->
        <div class="form-floating mb-3">
          <input type="tel" class="form-control" id="telefono" name="telefono" placeholder="Teléfono" required>
          <label for="telefono">Teléfono</label>
        </div>

        <!-- Nombre de usuario -->
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Nombre de usuario" required>
          <label for="usuario">Nombre de usuario</label>
        </div>

        <!-- Correo electrónico -->
        <div class="form-floating mb-3">
          <input type="email" class="form-control" id="correo" name="correo" placeholder="Correo electrónico" required>
          <label for="correo">Correo electrónico</label>
        </div>

        <!-- Contraseña -->
        <div class="form-floating mb-4">
          <input type="password" class="form-control" id="contrasenia" name="contrasenia" placeholder="Contraseña" required>
          <label for="contrasenia">Contraseña</label>
        </div>

        <!-- Botón Registrar -->
        <button type="submit" class="btn-auth btn-login w-100">Registrar</button>
      </form>

      <!-- Link al login -->
      <p class="mt-3 text-center">¿Ya tienes cuenta? <a href="login.php" class="forgot-password">Inicia sesión</a></p>
    </div>
  </div>

  <!-- Footer reutilizable -->
  <?php include "includes/footer.php"; ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
