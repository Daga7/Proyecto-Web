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

    <!-- Sección General -->
    <h2 class="mb-4">Inteligencias Artificiales - General</h2>
    <div class="row g-4">
      <!-- ChatGPT -->
      <div class="col-md-6">
        <div class="card shadow h-100">
          <div class="row g-0">
            <div class="col-md-4">
              <img src="public/img/chat.jpeg" class="img-fluid rounded-start" alt="ChatGPT">
            </div>
            <div class="col-md-8">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title">ChatGPT</h5>
                <p class="card-text">Asistente de texto avanzado que responde preguntas, escribe y conversa de manera natural.</p>
                <a href="https://chat.openai.com" class="btn btn-primary mt-auto">Conoce más</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Gemini -->
      <div class="col-md-6">
        <div class="card shadow h-100">
          <div class="row g-0">
            <div class="col-md-4">
              <img src="public/img/gem.webp" class="img-fluid rounded-start" alt="Gemini">
            </div>
            <div class="col-md-8">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title">Gemini</h5>
                <p class="card-text">Modelo de Google enfocado en respuestas rápidas y conexión con herramientas de la nube.</p>
                <a href="https://gemini.google.com/app?hl=es" class="btn btn-primary mt-auto">Conoce más</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Mistral -->
      <div class="col-md-6">
        <div class="card shadow h-100">
          <div class="row g-0">
            <div class="col-md-4">
              <img src="public/img/OIP.webp" class="img-fluid rounded-start" alt="Mistral">
            </div>
            <div class="col-md-8">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title">Mistral</h5>
                <p class="card-text">Modelo de startup francesa enfocado en eficiencia y el código abierto disponible para cualquier proyecto.</p>
                <a href="https://mistral.ai/" class="btn btn-primary mt-auto">Conoce más</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div> <!-- fin row General -->

    <!-- Sección Imágenes y Videos -->
    <h2 class="mt-5 mb-4">Inteligencias Artificiales - Imágenes y Videos</h2>
    <div class="row g-4">
      <!-- DALL-E -->
      <div class="col-md-6">
        <div class="card shadow h-100">
          <div class="row g-0">
            <div class="col-md-4">
              <img src="public/img/dall.webp" class="img-fluid rounded-start" alt="DALL-E">
            </div>
            <div class="col-md-8">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title">DALL-E</h5>
                <p class="card-text">Generador de imágenes a partir de texto, desarrollado por OpenAI.</p>
                <a href="https://openai.com/index/dall-e-3/" class="btn btn-primary mt-auto">Conoce más</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- MidJourney -->
      <div class="col-md-6">
        <div class="card shadow h-100">
          <div class="row g-0">
            <div class="col-md-4">
              <img src="public/img/mid.webp" class="img-fluid rounded-start" alt="MidJourney">
            </div>
            <div class="col-md-8">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title">MidJourney</h5>
                <p class="card-text">IA especializada en la creación de imágenes artísticas con gran realismo y estilo.</p>
                <a href="https://www.midjourney.com/home" class="btn btn-primary mt-auto">Conoce más</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Stable Diffusion -->
      <div class="col-md-6">
        <div class="card shadow h-100">
          <div class="row g-0">
            <div class="col-md-4">
              <img src="public/img/stable.webp" class="img-fluid rounded-start" alt="Stable Diffusion">
            </div>
            <div class="col-md-8">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title">Stable Diffusion</h5>
                <p class="card-text">Generador de imágenes de código abierto, personalizable y muy versátil.</p>
                <a href="https://stabledifffusion.com/" class="btn btn-primary mt-auto">Conoce más</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div> 

<!-- Sección Matemáticas -->
<h2 class="mt-5 mb-4">Inteligencias Artificiales - Matemáticas</h2>
<div class="row g-4">
  <!-- Wolftam Alpha -->
  <div class="col-md-6">
    <div class="card shadow h-100">
      <div class="row g-0">
        <div class="col-md-4">
          <img src="public/img/wolf.webp" class="img-fluid rounded-start" alt="Stable Diffusion">
        </div>
        <div class="col-md-8">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Wolfram Alpha</h5>
            <p class="card-text">Motor de conocimiento computacional que va mucho más allá de un simple buscador. Responde a preguntas directas, resuelve problemas matemáticos de cualquier nivel.</p>
            <a href="https://www.wolframalpha.com/" class="btn btn-primary mt-auto">Conoce más</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Photomath -->
  <div class="col-md-6">
    <div class="card shadow h-100">
      <div class="row g-0">
        <div class="col-md-4">
          <img src="public/img/pho.webp" class="img-fluid rounded-start" alt="Stable Diffusion">
        </div>
        <div class="col-md-8">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Photomath</h5>
            <p class="card-text">Aplicación móvil (y también tiene versión web) que te permite escanear un problema matemático con la cámara de tu teléfono y te da la solución al instante.</p>
            <a href="https://photomath.es/" class="btn btn-primary mt-auto">Conoce más</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Mathway-->
  <div class="col-md-6">
    <div class="card shadow h-100">
      <div class="row g-0">
        <div class="col-md-4">
          <img src="public/img/math.webp" class="img-fluid rounded-start" alt="Stable Diffusion">
        </div>
        <div class="col-md-8">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Mathway</h5>
            <p class="card-text">Calculadora en línea y una aplicación móvil que resuelve problemas matemáticos.Se enfoca en la resolución paso a paso y es muy intuitiva.</p>
            <a href="https://www.mathway.com/auth" class="btn btn-primary mt-auto">Conoce más</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div> 

  </div> <!-- fin container -->

<?php include "includes/footer.php"; ?>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
