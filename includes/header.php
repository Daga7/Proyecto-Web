<!-- includes/header.php -->
<header class="header d-flex justify-content-between align-items-center px-4">
  <!-- Izquierda: Nombre de la empresa -->
  <div class="logo">
    <a href="index.php" class="text-decoration-none"><h1 class="m-0">NeuroByte IA</h1></a>
  </div>

  <!-- Derecha: iconos (carrito + burger menu) -->
  <div class="icons d-flex align-items-center gap-3">
    <!-- Icono carrito -->
    <a href="carrito.php" class="btn btn-link p-0 text-white" aria-label="Ver carrito">
      <i class="bi bi-cart3 fs-3"></i>
    </a>

    <!-- Icono menú (abre el offcanvas a la derecha) -->
    <button class="btn btn-link p-0 text-white" type="button"
            data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu"
            aria-controls="sidebarMenu" aria-label="Abrir menú">
      <i class="bi bi-list fs-3"></i>
    </button>
  </div>
</header>

<!-- Offcanvas (sidebar a la derecha) -->
<div class="offcanvas offcanvas-end text-bg-dark" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="sidebarMenuLabel">Menú</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="nav flex-column">
      <li class="nav-item"><a class="nav-link text-light" href="login.php">Login</a></li>
      <li class="nav-item"><a class="nav-link text-light" href="index.php">Inicio</a></li>
      <li class="nav-item"><a class="nav-link text-light" href="productos.php">Productos</a></li>
      <li class="nav-item"><a class="nav-link text-light" href="nosotros.php">Nosotros</a></li>
      <li class="nav-item"><a class="nav-link text-light" href="contacto.php">Contacto</a></li>
      <li class="nav-item"><a class="nav-link text-light" href="carrito.php">Carrito</a></li>
    </ul>
  </div>
</div>
