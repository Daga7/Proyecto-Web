<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NeuroByte IA</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Estilos propios -->
  <link rel="stylesheet" href="public/css/styles.css">
</head>
<body>
  <!-- Reutilizar encabezado -->
  <?php include "includes/header.php"; ?>

  <div class="container my-5">
  <h2 class="mb-4">Nosotros</h2>

  <div class="row g-4"> <!-- row con gutter para espacio entre tarjetas -->

    <!-- Quiénes somos -->
    <div class="col-md-6">
      <div class="card shadow h-100">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">Quiénes somos</h5>
          <p class="card-text">
            En NeuroByte IA nos especializamos en ofrecer acceso a las mejores Inteligencias Artificiales del mercado. Nuestra misión es acercar la tecnología de vanguardia a cualquier persona, para que pueda experimentar, aprender y potenciar sus proyectos.
          </p>
        </div>
      </div>
    </div>

    <!-- Misión -->
    <div class="col-md-6">
      <div class="card shadow h-100">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">Misión</h5>
          <p class="card-text">
            Facilitar el acceso a herramientas de inteligencia artificial de alta calidad, promoviendo la innovación, la creatividad y la productividad.
          </p>
        </div>
      </div>
    </div>

    <!-- Funcionamiento -->
    <div class="col-md-6">
      <div class="card shadow h-100">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">Funcionamiento</h5>
          <p class="card-text">
            1. Explora las opciones de IAs que manejamos.<br>
            2. Conoce sus características y beneficios.<br>
            3. Selecciona un plan premium si quieres desblo
            </p>
        </div>
      </div>
    </div>

  </div>
  <!-- Botón -->
<div class="mt-4">
    <a href="productos.php" class="btn-custom">Comenzar</a>
  </div>
</div>

<?php include "includes/footer.php"; ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

