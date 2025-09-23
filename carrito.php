<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Carrito - NeuroByte IA</title>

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

    <!-- Título de página -->
    <div class="text-center mb-5">
      <h5 class="card-title">Tu Carrito de Compras</h5>
    </div>

    <!-- Tabla de productos en carrito -->
    <div class="row g-4 justify-content-center">

      <!-- Producto 1 -->
      <div class="col-md-8">
        <div class="card shadow d-flex flex-row align-items-center p-3">
          <img src="public/img/producto1.webp" alt="Producto 1" class="img-fluid rounded me-3" style="width: 120px; height: auto;">
          <div class="flex-fill">
            <h6 class="card-title">Producto 1</h6>
            <p class="card-text">Descripción corta del producto.</p>
            <div class="d-flex justify-content-between align-items-center mt-2">
              <input type="number" min="1" value="1" class="contact-input" style="width: 80px;">
              <span class="fw-bold">$50.000</span>
              <button class="btn btn-outline-custom"><i class="bi bi-trash"></i> Eliminar</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Producto 2 -->
      <div class="col-md-8">
        <div class="card shadow d-flex flex-row align-items-center p-3">
          <img src="public/img/producto2.webp" alt="Producto 2" class="img-fluid rounded me-3" style="width: 120px; height: auto;">
          <div class="flex-fill">
            <h6 class="card-title">Producto 2</h6>
            <p class="card-text">Descripción corta del producto.</p>
            <div class="d-flex justify-content-between align-items-center mt-2">
              <input type="number" min="1" value="2" class="contact-input" style="width: 80px;">
              <span class="fw-bold">$120.000</span>
              <button class="btn btn-outline-custom"><i class="bi bi-trash"></i> Eliminar</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Totales -->
      <div class="col-md-8 mt-4">
        <div class="card shadow p-3">
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold">Subtotal:</span>
            <span class="fw-bold">$170.000</span>
          </div>
          <hr>
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold">Total:</span>
            <span class="fw-bold">$170.000</span>
          </div>
          <div class="text-end mt-3">
            <button class="btn-custom">Proceder al Pago</button>
          </div>
        </div>
      </div>

    </div>

  </main>

  <?php include "includes/footer.php"; ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
