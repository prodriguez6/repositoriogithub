<?php
session_start();
$score = $_SESSION['score'] ?? 0;
session_unset();
session_destroy();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Fin del Quiz</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Resultado final</h1>
    <p>Tu puntuación: <strong><?=htmlspecialchars($score)?></strong></p>
    <a class="btn" href="index.php">Volver a empezar</a>
  </div>
</body>
</html>
