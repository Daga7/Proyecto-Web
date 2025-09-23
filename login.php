<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NeuroByte IA - Login</title>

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
  <main class="login-container">
  <div class="login-card">
    <h1>Inicio de sesión</h1>
    <form method="post">
      <div class="form-floating mb-3">
        <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Usuario" required>
        <label for="usuario">Nombre de usuario</label>
      </div>

      <div class="form-floating mb-3">
        <input type="password" class="form-control" id="contraseña" name="contraseña" placeholder="Contraseña" required>
        <label for="contraseña">Contraseña</label>
      </div>

      <!-- Olvidé contraseña centrado -->
      <div class="text-center mb-3">
        <a href="recuperar.php" class="forgot-password">¿Olvidaste tu contraseña?</a>
      </div>

      <!-- Botones en la misma línea con mismo estilo -->
      <div class="auth-buttons">
        <button type="submit" class="btn-auth btn-login">Ingresar</button>
        <a href="registrar.php" class="btn-auth btn-registrar">Registrar</a>
      </div>



    </form>
  </div>
</main>
  <!-- Footer reutilizable -->
  <?php include "includes/footer.php"; ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
