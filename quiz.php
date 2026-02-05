<?php
session_start();
require_once __DIR__ . '/config.php';
if ($db_type === 'sqlite') {
    require_once __DIR__ . '/create_db.php';
    $pdo = new PDO('sqlite:' . $sqlite_path);
} else {
    $pdo = new PDO($mysql_dsn, $mysql_user, $mysql_pass);
}
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$total = (int)$pdo->query('SELECT COUNT(*) FROM questions')->fetchColumn();

if (!isset($_SESSION['q_index'])) {
    $_SESSION['q_index'] = 1;
    $_SESSION['score'] = 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected = $_POST['answer'] ?? '';
    $qid = (int)$_POST['qid'];
    $row = $pdo->prepare('SELECT correct FROM questions WHERE id = ?');
    $row->execute([$qid]);
    $correct = $row->fetchColumn();
    if ($correct && strtolower($selected) === strtolower($correct)) {
        $_SESSION['score'] += 1;
        $feedback = '¡Correcto!';
    } else {
        $feedback = 'Incorrecto.';
    }
    $_SESSION['q_index'] = $qid + 1;
    if ($_SESSION['q_index'] > $total) {
        header('Location: finish.php');
        exit;
    }
}

// get current question
$qid = $_SESSION['q_index'];
$stmt = $pdo->prepare('SELECT * FROM questions WHERE id = ?');
$stmt->execute([$qid]);
$q = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$q) {
    // no hay más preguntas
    header('Location: finish.php');
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Pregunta <?=htmlspecialchars($qid)?> — Quiz PHP</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Pregunta <?=$qid?> / <?=$total?></h2>
    <p class="question"><?=htmlspecialchars($q['question'])?></p>
    <?php if (!empty($feedback)): ?>
      <p class="feedback"><?=htmlspecialchars($feedback)?></p>
    <?php endif; ?>
    <form method="post" action="quiz.php">
      <input type="hidden" name="qid" value="<?=htmlspecialchars($q['id'])?>">
      <label><input type="radio" name="answer" value="a" required> A) <?=htmlspecialchars($q['a'])?></label><br>
      <label><input type="radio" name="answer" value="b" required> B) <?=htmlspecialchars($q['b'])?></label><br>
      <label><input type="radio" name="answer" value="c" required> C) <?=htmlspecialchars($q['c'])?></label><br>
      <label><input type="radio" name="answer" value="d" required> D) <?=htmlspecialchars($q['d'])?></label><br>
      <button class="btn" type="submit">Enviar</button>
    </form>
    <p class="small">Puntuación actual: <?=htmlspecialchars($_SESSION['score'])?></p>
  </div>
</body>
</html>
