<?php
// config.php - configuración de la aplicación.
// Por defecto usa SQLite (sencillo para pruebas locales).
$db_type = 'sqlite'; // 'sqlite' o 'mysql'

// SQLite config
$sqlite_path = __DIR__ . '/data/quiz.db';

// MySQL config (si cambia a mysql, edite estas variables)
$mysql_dsn = 'mysql:host=localhost;dbname=quizdb;charset=utf8mb4';
$mysql_user = 'root';
$mysql_pass = '';
