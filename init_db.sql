-- init_db.sql - Script para MySQL
CREATE TABLE IF NOT EXISTS questions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  question TEXT NOT NULL,
  a VARCHAR(255) NOT NULL,
  b VARCHAR(255) NOT NULL,
  c VARCHAR(255) NOT NULL,
  d VARCHAR(255) NOT NULL,
  correct CHAR(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO questions (question,a,b,c,d,correct) VALUES
('¿Cuál es la capital de Francia?','Madrid','Londres','París','Berlín','c'),
('¿En qué año llegó el hombre a la Luna?','1959','1969','1979','1989','b'),
('¿Cuál es el lenguaje de programación principal usado para páginas dinámicas en este proyecto?','Python','Ruby','Java','PHP','d'),
('¿Cuál es el resultado de 3 + 4 * 2?','14','11','10','7','b'),
('¿Qué elemento tiene el símbolo químico O?','Oro','Oxígeno','Plata','Hidrógeno','b');
