Quiz PHP - Juego de preguntas (Simple)
======================================

Descripción
-----------
Esta es una pequeña aplicación web en PHP que implementa un juego de preguntas (quiz) con almacenamiento SQLite.
Es original en su diseño simple y pensada para ser fácil de desplegar y versionar en un repositorio GitHub.

Archivos incluidos
------------------
- index.php         : Página principal (inicia el quiz).
- quiz.php          : Lógica y presentación de las preguntas.
- finish.php        : Muestra el resultado final.
- create_db.php     : Script que crea/inyecta la base de datos SQLite con preguntas de ejemplo.
- config.php        : Configuración (por defecto usa SQLite). Incluye plantillas para usar MySQL si lo desea.
- init_db.sql       : Script SQL para crear la tabla y datos de ejemplo en MySQL.
- style.css         : Estilos básicos.
- data/              : Carpeta donde se crea automaticamente quiz.db (SQLite).
- README.TXT        : Este archivo.

Requisitos
----------
- PHP 7.4+ con PDO SQLite habilitado (ext-pdo_sqlite).
  Para usar MySQL en lugar de SQLite necesitará ext-pdo_mysql y crear la base de datos importando init_db.sql.

Cómo ejecutar localmente (modo rápido)
-------------------------------------
1. Desde la carpeta del proyecto (donde está index.php), ejecute:
   php -S localhost:8000

2. Abra en su navegador:
   http://localhost:8000/

3. El archivo create_db.php crea la base de datos SQLite en data/quiz.db la primera vez que carga la app.

Cómo configurar para MySQL (opcional)
------------------------------------
1. Cree una base de datos en su servidor MySQL (por ejemplo, 'quizdb').
2. Importe init_db.sql en esa base de datos:
   mysql -u usuario -p quizdb < init_db.sql

3. Edite config.php:
   - Cambie $db_type = 'mysql';
   - Ajuste $mysql_dsn, $mysql_user y $mysql_pass con sus credenciales.

4. Asegúrese de que ext-pdo_mysql esté habilitado en PHP.

Cómo crear un repositorio GitHub y subir el proyecto
---------------------------------------------------
1. Cree un repositorio nuevo en GitHub usando su cuenta (GitHub UI).
2. En su máquina local, desde la carpeta del proyecto:
   git init
   git add .
   git commit -m "Initial commit - PHP Quiz"
   git branch -M main
   git remote add origin https://github.com/<usuario>/<repo>.git
   git push -u origin main

(Reemplace <usuario> y <repo> por los suyos. GitHub le dará la URL del repositorio; esa será la "URL del repositorio" que usted puede entregar.)

Limitaciones / notas
--------------------
- No puedo crear el repositorio en GitHub por usted porque no tengo acceso a su cuenta.
- Puedo, si lo desea, guiarle paso a paso para crear el repo en GitHub o ayudarle a preparar el repo desde su cuenta (sin manejar credenciales).
- Si prefiere, cree el repositorio y comparta la URL; puedo revisar los archivos y proponer mejoras desde ahí.

Licencia
--------
MIT (incluida en el README del repositorio si lo desea).

¡Disfrute y dígame si quiere que añada funcionalidades (autenticación, temporizador, backend MySQL, Docker, CI/CD, etc.)!
