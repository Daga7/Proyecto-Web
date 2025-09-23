<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contacto - NeuroByte IA</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Estilos propios -->
  <link rel="stylesheet" href="public/css/styles.css">
</head>
<body class="d-flex flex-column min-vh-100">

  <?php include "includes/header.php"; ?>

  <main class="container my-5 flex-grow-1">

    <!-- Título centrado -->
    <div class="text-center mb-5">
      <h5 class="contact-title">Contacto</h5>
    </div>

    <!-- Formulario con tarjetas -->
    <form action="procesar_contacto.php" method="POST">
      <div class="row g-4 justify-content-center contact-row">

        <!-- Nombre -->
        <div class="col-md-6 d-flex">
          <div class="contact-card shadow flex-fill h-100">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">Escribe tu nombre</h5>
              <input type="text" name="nombre" class="contact-input mt-2" placeholder="Tu nombre" required>
            </div>
          </div>
        </div>

        <!-- Correo -->
        <div class="col-md-6 d-flex">
          <div class="contact-card shadow flex-fill h-100">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">Escribe tu correo</h5>
              <input type="email" name="correo" class="contact-input mt-2" placeholder="Tu correo" required>
            </div>
          </div>
        </div>

        <!-- Interés -->
        <div class="col-md-12 d-flex">
          <div class="contact-card shadow flex-fill h-100">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">Cuéntanos en qué estás interesado</h5>
              <textarea name="interes" class="contact-input mt-2" rows="4" placeholder="Escribe tu mensaje" required></textarea>
            </div>
          </div>
        </div>

      </div>

      <!-- Botón enviar centrado -->
      <div class="mt-4 text-center">
        <button type="submit" class="btn-custom">Enviar</button>
      </div>
    </form>

  </main>

  <?php include "includes/footer.php"; ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
