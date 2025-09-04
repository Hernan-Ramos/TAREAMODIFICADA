<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <style>
    body { 
      font-family: Arial, sans-serif; 
      padding: 2rem; 
      background: linear-gradient(135deg, #b388ff, #82b1ff, #b3e5fc); 
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    form { 
      max-width: 510px; 
      margin: auto; 
      padding: 2.2rem; 
      border: none; 
      border-radius: 15px; 
      background: white; 
      display: grid; 
      gap: 1.2rem; 
      box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }

    label { 
      font-weight: bold; 
      font-size: 1.05rem;
    }

    input { 
      padding: .9rem; 
      border: 1px solid #ccc; 
      border-radius: 8px; 
      font-size: 1.1rem;
    }

    button { 
      padding: 1rem; 
      background: linear-gradient(135deg, #b388ff, #82b1ff); 
      color: white; 
      border: none; 
      border-radius: 10px; 
      cursor: pointer; 
      font-size: 1.15rem;  
      transition: transform 0.2s ease, opacity 0.2s ease;
    }

    button:hover { 
      transform: scale(1.05); 
      opacity: 0.9; 
    }

    .error { 
      color: red; 
      text-align: center; 
      margin-bottom: 1rem; 
    }

    .img-container {
      text-align: center;
      margin-bottom: 1rem;
    }

    .img-container img {
      width: 200px;
      height: 200px;
      border-radius: 50%;
      box-shadow: 0 6px 14px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body>

<?php if (isset($_GET['error'])): ?>
  <div class="error">Usuario o contraseña incorrectos.</div>
<?php endif; ?>

<form method="post" action="validarlogin.php">
  <div class="img-container">
    <img src="img/img5.png" alt="Usuario">
  </div>

  <label for="usuario">Usuario:</label>
  <input type="text" name="usuario" id="usuario" required>

  <label for="clave">Contraseña:</label>
  <input type="password" name="clave" id="clave" required>

  <button type="submit">Entrar</button>
</form>

</body>
</html>
