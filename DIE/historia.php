<?php
session_start();
$usuario = $_SESSION["usuario"] ?? null;

// Redirigir al login si no hay sesión
if (!$usuario) {
    header("Location:index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cita con Sydney Sweeney</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #b388ff, #82b1ff, #b3e5fc);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 2rem;
      color: #333;
    }
    .historia-container {
      background: white;
      border-radius: 15px;
      padding: 3rem;
      max-width: 900px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.25);
      transition: transform 0.5s ease, box-shadow 0.5s ease;
      margin-bottom: 2rem;
    }
    .historia-container:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 35px rgba(0,0,0,0.3);
    }
    h1 {
      text-align: center;
      color: #6a11cb;
      margin-bottom: 2.5rem;
      font-size: 2.2rem;
    }
    p {
      line-height: 1.7;
      margin-bottom: 1.2rem;
      font-size: 1.05rem;
    }
    .personaje {
      font-weight: bold;
      color: #2575fc;
    }
    .btn-cerrar {
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      color: white;
      border: none;
      border-radius: 10px;
      padding: 0.8rem 1.5rem;
      font-size: 1rem;
      cursor: pointer;
      transition: transform 0.2s ease, opacity 0.2s ease;
    }
    .btn-cerrar:hover {
      transform: scale(1.05);
      opacity: 0.9;
    }
    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    .historia-container {
      opacity: 0;
      transform: translateY(30px);
      animation: fadeInUp 1s forwards;
    }
  </style>
</head>
<body>

<!-- Botón Cerrar sesión -->
<form action="index.php" method="post">
  <button type="submit" class="btn-cerrar mb-4">Cerrar Sesión</button>
</form>

<div class="historia-container">
    <center><img src="img/img5.png" alt="" height="400pxS"></center>
    <br>
  <h1>Cita con <span class="personaje">Sydney Sweeney</span></h1>

  <p>Era una tarde dorada cuando <span class="personaje">Diego</span> recibió un mensaje inesperado: una invitación para asistir a un exclusivo evento de cine en la ciudad. Lo que no sabía era que entre los invitados estaría <span class="personaje">Sydney Sweeney</span>. Su corazón latía con fuerza mientras se preparaba, sin imaginar que aquel encuentro cambiaría su vida.</p>

  <p>Al llegar al evento, la multitud de luces y cámaras parecía envolverlos en un mundo aparte. Cuando <span class="personaje">Diego</span> vio a <span class="personaje">Sydney</span> de cerca, quedó impresionado por su sonrisa natural y su mirada profunda. Una conexión silenciosa surgió al instante, como si se conocieran de toda la vida.</p>

  <p>Durante la velada, caminaron juntos entre alfombras rojas y exposiciones de películas, compartiendo historias de su infancia y sueños futuros. <span class="personaje">Sydney</span> relataba anécdotas de rodajes y momentos detrás de cámaras, mientras <span class="personaje">Diego</span> contaba aventuras de su vida cotidiana y pasiones escondidas que nunca había compartido con nadie.</p>

  <p>La noche continuó y decidieron salir del bullicio del evento para dar un paseo por un parque cercano. Los árboles se mecían suavemente con la brisa, y las luces de la ciudad creaban un efecto mágico sobre el sendero. Entre risas y confidencias, sus manos se rozaron accidentalmente y una chispa eléctrica recorrió todo su cuerpo.</p>

  <p>Con el paso de las semanas, sus encuentros se hicieron frecuentes. Paseos por museos, cafés escondidos, noches de cine bajo las estrellas y conversaciones interminables sobre sus sueños y miedos. Cada momento estaba cargado de emociones y pequeñas aventuras que los acercaban cada vez más.</p>

  <p>Un día, mientras caminaban por la playa al atardecer, <span class="personaje">Sydney</span> compartió sus pensamientos sobre la importancia de vivir con pasión y autenticidad. <span class="personaje">Diego</span>, conmovido, le confesó cómo cada día a su lado le hacía sentir vivo y feliz. La brisa del mar y los tonos cálidos del cielo parecían celebrar su conexión.</p>

  <p>Con el tiempo, descubrieron que su vínculo iba más allá de la atracción; era un entendimiento profundo, un apoyo mutuo y un amor silencioso que crecía en cada sonrisa compartida. Cada paseo, cada conversación, cada momento juntos se convirtió en un recuerdo imborrable que los unía más allá de cualquier circunstancia.</p>

  <p>Finalmente, una noche estrellada, <span class="personaje">Sydney</span> y <span class="personaje">Diego</span> se sentaron junto a un lago iluminado por la luna, tomados de la mano. En ese instante, supieron que habían encontrado algo especial: un amor que no necesitaba palabras, solo miradas y gestos que hablaban por sí mismos. Una verdadera cita mágica que marcaría el inicio de una historia inolvidable.</p>
</div>

</body>
</html>
