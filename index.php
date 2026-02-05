<?php
session_start();
require_once __DIR__ . '/config.php';
if ($db_type === 'sqlite') {
    require_once __DIR__ . '/create_db.php';
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Quiz PHP - Juego de preguntas</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Quiz PHP</h1>
    <p>Bienvenido/a al juego de preguntas. Hay varias preguntas de ejemplo. ¡Buena suerte!</p>
    <a class="btn" href="quiz.php">Empezar Quiz</a>
    <p class="small">Si es la primera vez, se creará la base de datos SQLite en <code>data/quiz.db</code>.</p>
  </div>
</body>
</html>
