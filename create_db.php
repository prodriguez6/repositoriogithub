<?php
// create_db.php - crea la base de datos SQLite y carga preguntas de ejemplo si no existen.
require_once __DIR__ . '/config.php';
if ($db_type !== 'sqlite') return;

if (!file_exists(dirname($sqlite_path))) {
    mkdir(dirname($sqlite_path), 0755, true);
}

if (file_exists($sqlite_path)) {
    // Ya existe
    return;
}

try {
    $pdo = new PDO('sqlite:' . $sqlite_path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE TABLE questions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        question TEXT NOT NULL,
        a TEXT NOT NULL,
        b TEXT NOT NULL,
        c TEXT NOT NULL,
        d TEXT NOT NULL,
        correct CHAR(1) NOT NULL
    );");

    $questions = [
        ['question'=>'¿Cuál es la capital de Francia?','a'=>'Madrid','b'=>'Londres','c'=>'París','d'=>'Berlín','correct'=>'c'],
        ['question'=>'¿En qué año llegó el hombre a la Luna?','a'=>'1959','b'=>'1969','c'=>'1979','d'=>'1989','correct'=>'b'],
        ['question'=>'¿Cuál es el lenguaje de programación principal usado para páginas dinámicas en este proyecto?','a'=>'Python','b'=>'Ruby','c'=>'Java','d'=>'PHP','correct'=>'d'],
        ['question'=>'¿Cuál es el resultado de 3 + 4 * 2?','a'=>'14','b'=>'11','c'=>'10','d'=>'7','correct'=>'b'],
        ['question'=>'¿Qué elemento tiene el símbolo químico O?','a'=>'Oro','b'=>'Oxígeno','c'=>'Plata','d'=>'Hidrógeno','correct'=>'b'],
    ];

    $stmt = $pdo->prepare('INSERT INTO questions (question,a,b,c,d,correct) VALUES (:q,:a,:b,:c,:d,:correct)');
    foreach ($questions as $q) {
        $stmt->execute([
            ':q'=>$q['question'], ':a'=>$q['a'], ':b'=>$q['b'], ':c'=>$q['c'], ':d'=>$q['d'], ':correct'=>$q['correct']
        ]);
    }

    // Create empty DB file permissions
    chmod($sqlite_path, 0644);
} catch (Exception $e) {
    error_log('DB create failed: ' . $e->getMessage());
    // No die() to avoid breaking page on shared hosts
}
