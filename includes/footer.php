<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>

<footer>
  <div class="footer-container">
    <div class="footer-content">
      <p class="footer-text">&copy; 2025 NeuroByte IA. Todos los derechos reservados.</p>
      <div class="footer-links">
      <?php if($currentPage != 'index.php'): ?>
          <a href="index.php">Inicio</a>
        <?php endif; ?>

        <?php if($currentPage != 'productos.php'): ?>
          <a href="productos.php">Productos</a>
        <?php endif; ?>

        <?php if($currentPage != 'nosotros.php'): ?>
          <a href="nosotros.php">Nosotros</a>
        <?php endif; ?>
        
        <?php if($currentPage != 'contacto.php'): ?>
          <a href="contacto.php">Contacto</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</footer>
