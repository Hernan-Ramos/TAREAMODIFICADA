<?php
session_start();
$usuario = $_SESSION["usuario"] ?? null;
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    .navbar-gradient {
      background: linear-gradient(135deg, #b388ff, #82b1ff, #b3e5fc);
    }
    body {
      background: linear-gradient(135deg, #b3e5fc, #e3f2fd);
      min-height: 100vh;
      margin: 0;
      color: #333;
    }
    .navbar-brand, .nav-link {
      font-weight: bold;
    }
    .nav-link {
      color: #fff !important;
      transition: transform 0.2s ease, opacity 0.2s ease;
    }
    .nav-link:hover {
      transform: scale(1.05);
      opacity: 0.85;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.15);
      transition: transform 0.2s ease;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .card img {
      width: 100%;
      height: 500px; /* Altura aumentada a 500px */
      object-fit: cover;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
    }
  </style>
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-dark navbar-gradient shadow">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#">PROGRAMACION WEB 3</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo03">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarTogglerDemo03">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="index.php">
              <i class="bi bi-house-door"></i> Inicio
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="login.php">
              <i class="bi bi-person"></i> Sesión
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container my-5">
    <h2 class="text-center mb-4">Historia y Datos de Sydney Sweeney</h2>
    <div class="row g-4">
      
      <div class="col-md-4">
        <div class="card">
          <img src="img/img2.png" class="card-img-top" alt="Sydney Sweeney">
          <div class="card-body">
            <h5 class="card-title">Biografía</h5>
            <p class="card-text">
              Sydney Sweeney (nacida el 12 de septiembre de 1997) es una actriz estadounidense conocida por sus papeles en series como "Euphoria" y "The White Lotus".
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card">
          <img src="img/img3.png" class="card-img-top" alt="Sydney Sweeney">
          <div class="card-body">
            <h5 class="card-title">Carrera</h5>
            <p class="card-text">
              Comenzó su carrera con pequeños papeles en televisión y películas independientes, y rápidamente ganó notoriedad por su talento versátil y roles dramáticos.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card">
          <img src="img/img4.png" class="card-img-top" alt="Sydney Sweeney">
          <div class="card-body">
            <h5 class="card-title">Curiosidades</h5>
            <p class="card-text">
              Además de actuar, Sydney se interesa en la producción y ha expresado su deseo de dirigir en el futuro. También es conocida por su activismo en temas de bienestar mental.
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>

</body>
</html>
