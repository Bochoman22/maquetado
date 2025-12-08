DROP DATABASE IF EXISTS sistema_escritura;
CREATE DATABASE sistema_escritura;
USE sistema_escritura;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE rol (
  id_rol INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50),
  descripcion TEXT
);

CREATE TABLE grupos (
  id_grupo INT AUTO_INCREMENT PRIMARY KEY,
  nombre_grupo VARCHAR(50) NOT NULL,
  grado INT NOT NULL,
  seccion VARCHAR(10),
  turno ENUM('Matutino','Vespertino') DEFAULT 'Matutino',
  ciclo_escolar VARCHAR(20) DEFAULT '2024-2025',
  activo TINYINT(1) DEFAULT 1,
  fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  apematerno VARCHAR(100) NOT NULL,
  apepaterno VARCHAR(100) NOT NULL,
  correo VARCHAR(150) UNIQUE NOT NULL,
  contrasena VARCHAR(255) NOT NULL,
  id_rol INT NOT NULL,
  fecha DATE,
  estado ENUM('Activo','Inactivo','Egresado') DEFAULT 'Activo',
  FOREIGN KEY (id_rol) REFERENCES rol(id_rol)
);

CREATE TABLE alumnos_grupos (
  id_alumno_grupo INT AUTO_INCREMENT PRIMARY KEY,
  id_alumno INT NOT NULL,
  id_grupo INT NOT NULL,
  fecha_inscripcion DATE,
  estado ENUM('Activo','Inactivo','Egresado') DEFAULT 'Activo'
);

CREATE TABLE examen (
  id_examen INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(200),
  descripcion TEXT,
  tipo ENUM('Caligrafia','Ortografia'),
  archivo TEXT,
  intentos INT,
  calificacion_general FLOAT,
  notificacion TEXT,
  id_usuario INT,
  id_grupo INT,
  fecha_inicio DATETIME,
  fecha_fin DATETIME,
  hora_entrega TIME,
  puntaje_maximo DECIMAL(5,2) DEFAULT 10.00,
  estado ENUM('Activo','Cerrado','Borrador') DEFAULT 'Activo',
  fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  duracion_minutos INT
);

CREATE TABLE tarea (
  id_tarea INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(200),
  descripcion TEXT,
  id_usuario INT,
  id_grupo INT,
  fecha_asignacion DATETIME DEFAULT CURRENT_TIMESTAMP,
  fecha_entrega DATETIME,
  puntaje_maximo DECIMAL(5,2) DEFAULT 10.00,
  estado ENUM('Activa','Cerrada') DEFAULT 'Activa'
);

CREATE TABLE ejercicio (
  id_ejercicio INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(200),
  descripcion TEXT,
  id_usuario INT,
  id_grupo INT,
  respuesta_ejer TEXT,
  estado_ejer ENUM('Pendiente','Completado','Revisado'),
  notificacion TEXT,
  id_realizacionejer INT,
  calificacion_general FLOAT,
  tipo ENUM('Caligrafia','Ortografia'),
  fecha_asignacion DATETIME DEFAULT CURRENT_TIMESTAMP,
  fecha_entrega DATETIME,
  puntaje_maximo DECIMAL(5,2) DEFAULT 10.00,
  archivo_ejercicio TEXT
);

CREATE TABLE archivos_ejercicio (
  id_archivo INT AUTO_INCREMENT PRIMARY KEY,
  id_ejercicio INT NOT NULL,
  nombre_archivo VARCHAR(255) NOT NULL,
  ruta_archivo VARCHAR(500) NOT NULL,
  tipo_archivo VARCHAR(100),
  tamano_bytes INT,
  fecha_subida TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE archivos_entrega_examen (
  id_archivo_entrega INT AUTO_INCREMENT PRIMARY KEY,
  id_entrega_examen INT NOT NULL,
  nombre_archivo VARCHAR(255) NOT NULL,
  ruta_archivo VARCHAR(500) NOT NULL,
  tipo_archivo VARCHAR(100),
  tamano_bytes INT,
  fecha_subida TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE archivos_entrega_tarea (
  id_archivo_entrega INT AUTO_INCREMENT PRIMARY KEY,
  id_entrega INT NOT NULL,
  nombre_archivo VARCHAR(255) NOT NULL,
  ruta_archivo VARCHAR(500) NOT NULL,
  tipo_archivo VARCHAR(100),
  tamano_bytes INT,
  fecha_subida TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE archivos_examen (
  id_archivo INT AUTO_INCREMENT PRIMARY KEY,
  id_examen INT NOT NULL,
  nombre_archivo VARCHAR(255) NOT NULL,
  ruta_archivo VARCHAR(500) NOT NULL,
  tipo_archivo VARCHAR(100),
  tamano_bytes INT,
  fecha_subida TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE archivos_tarea (
  id_archivo INT AUTO_INCREMENT PRIMARY KEY,
  id_tarea INT NOT NULL,
  nombre_archivo VARCHAR(255) NOT NULL,
  ruta_archivo VARCHAR(500) NOT NULL,
  tipo_archivo VARCHAR(100),
  tamano_bytes INT,
  fecha_subida TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE criterios_calificacion (
  id_criterio INT AUTO_INCREMENT PRIMARY KEY,
  tipo_recurso ENUM('Tarea','Examen','Ejercicio') NOT NULL,
  id_recurso INT NOT NULL,
  nombre_criterio VARCHAR(200) NOT NULL,
  descripcion TEXT,
  puntaje_maximo DECIMAL(5,2) NOT NULL,
  orden INT DEFAULT 0,
  fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE enlaces_recursos (
  id_enlace INT AUTO_INCREMENT PRIMARY KEY,
  tipo_recurso ENUM('Tarea','Examen','Ejercicio') NOT NULL,
  id_recurso INT NOT NULL,
  tipo_enlace ENUM('Formulario','Video','Documento','Otro') NOT NULL,
  titulo_enlace VARCHAR(200) NOT NULL,
  url VARCHAR(1000) NOT NULL,
  descripcion TEXT,
  fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE entregas_examenes (
  id_entrega_examen INT AUTO_INCREMENT PRIMARY KEY,
  id_examen INT NOT NULL,
  id_alumno INT NOT NULL,
  respuesta_texto TEXT,
  fecha_inicio DATETIME,
  fecha_entrega DATETIME,
  calificacion DECIMAL(5,2),
  retroalimentacion TEXT,
  estado_entrega ENUM('Pendiente','En_Progreso','Entregada','Calificada') DEFAULT 'Pendiente',
  tiempo_usado_minutos INT
);

CREATE TABLE entregas_tareas (
  id_entrega INT AUTO_INCREMENT PRIMARY KEY,
  id_tarea INT NOT NULL,
  id_alumno INT NOT NULL,
  respuesta_texto TEXT,
  fecha_entrega DATETIME DEFAULT CURRENT_TIMESTAMP,
  calificacion DECIMAL(5,2),
  retroalimentacion TEXT,
  estado_entrega ENUM('Pendiente','Entregada','Calificada','Retrasada') DEFAULT 'Pendiente',
  calificacion_ortografia DECIMAL(5,2),
  calificacion_caligrafia DECIMAL(5,2)
);

CREATE TABLE notificaciones (
  id_notificacion INT AUTO_INCREMENT PRIMARY KEY,
  id_usuario INT NOT NULL,
  tipo_notificacion ENUM('Tarea','Examen','Ejercicio','Calificacion','Sistema') NOT NULL,
  titulo VARCHAR(200) NOT NULL,
  mensaje TEXT NOT NULL,
  enlace VARCHAR(500),
  leida TINYINT(1) DEFAULT 0,
  fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DELIMITER $$
CREATE TRIGGER notificar_tarea_calificada 
AFTER UPDATE ON entregas_tareas 
FOR EACH ROW 
BEGIN
    IF OLD.calificacion IS NULL AND NEW.calificacion IS NOT NULL THEN
        INSERT INTO notificaciones (id_usuario, tipo_notificacion, titulo, mensaje, enlace)
        VALUES (
            NEW.id_alumno,
            'Calificacion',
            'Tarea calificada',
            CONCAT('Tu tarea ha sido calificada. Calificacion: ', NEW.calificacion),
            CONCAT('/AMESWEP/cliente/vistas/ver_calificacion.php?id=', NEW.id_entrega)
        );
    END IF;
END$$
DELIMITER ;

CREATE TABLE presenta (
  id_usuario INT NOT NULL,
  id_tarea INT NOT NULL,
  notificacion TEXT
);

CREATE TABLE realiza (
  id_usuario INT NOT NULL,
  id_examen INT NOT NULL
);

CREATE TABLE reclama (
  id_usuario INT NOT NULL,
  id_ejercicio INT NOT NULL
);

CREATE TABLE respuestas_formulario (
  id_respuesta INT AUTO_INCREMENT PRIMARY KEY,
  id_formulario INT NOT NULL,
  id_alumno INT NOT NULL,
  json_respuestas TEXT NOT NULL,
  fecha_respuesta TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  calificacion DECIMAL(5,2)
);

CREATE TABLE formularios_dinamicos (
  id_formulario INT AUTO_INCREMENT PRIMARY KEY,
  tipo_recurso ENUM('Tarea','Examen','Ejercicio') NOT NULL,
  id_recurso INT NOT NULL,
  titulo_formulario VARCHAR(200) NOT NULL,
  descripcion TEXT,
  json_estructura TEXT NOT NULL,
  fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  activo TINYINT(1) DEFAULT 1
);

CREATE TABLE historial_de_calificacion (
  id_historial INT AUTO_INCREMENT PRIMARY KEY,
  id_calificacionejer INT,
  id_calificacionexam INT,
  id_usuario INT,
  calificacion_anterior FLOAT,
  calificacion_nueva FLOAT,
  fecha_modificacion DATETIME,
  motivo_cambio TEXT
);

CREATE TABLE insignia (
  id_insignia INT AUTO_INCREMENT PRIMARY KEY,
  nombre_insignia VARCHAR(50),
  descripcion_insignia TEXT,
  id_usuario INT
);

-- ============================
--   INSERT DATA
-- ============================

INSERT INTO grupos VALUES
(1,'1A',1,'A','Matutino','2024-2025',1,'2025-10-27 01:49:08'),
(2,'1B',1,'B','Matutino','2024-2025',1,'2025-10-27 01:49:08'),
(3,'1A',2,'A','Vespertino','2024-2025',1,'2025-10-27 01:49:08'),
(4,'1B',2,'B','Matutino','2024-2025',1,'2025-10-27 01:49:08'),
(5,'1A',3,'A','Matutino','2024-2025',1,'2025-10-27 01:49:08'),
(6,'1B',3,'B','Vespertino','2024-2025',1,'2025-10-27 01:49:08');

INSERT INTO rol VALUES
(1,'Administrador','Control total del sistema'),
(2,'Profesor','Gestiona clases y tareas'),
(3,'Alumno','Acceso a ejercicios y tareas');

INSERT INTO usuarios (nombre, apematerno, apepaterno, correo, contrasena, id_rol) VALUES
('Admin', 'Principal', 'System', 'admin@sistema.com', 'admin123', 1),
('Profe', 'Ejemplo', 'Docente', 'profe@sistema.com',  'profe123', 2),
('Alumno', 'Demo', 'Estudiante', 'alumno@sistema.com', 'alumno123', 3);


-- =================================
--    FOREING KEYS SECTION
-- =================================

ALTER TABLE alumnos_grupos
  ADD CONSTRAINT fk_alumno_grupo_alumno FOREIGN KEY (id_alumno) REFERENCES usuarios(id),
  ADD CONSTRAINT fk_alumno_grupo_grupo FOREIGN KEY (id_grupo) REFERENCES grupos(id_grupo);

ALTER TABLE examen
  ADD CONSTRAINT fk_examen_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id),
  ADD CONSTRAINT fk_examen_grupo FOREIGN KEY (id_grupo) REFERENCES grupos(id_grupo);

ALTER TABLE tarea
  ADD CONSTRAINT fk_tarea_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id),
  ADD CONSTRAINT fk_tarea_grupo FOREIGN KEY (id_grupo) REFERENCES grupos(id_grupo);

ALTER TABLE ejercicio
  ADD CONSTRAINT fk_ejercicio_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id),
  ADD CONSTRAINT fk_ejercicio_grupo FOREIGN KEY (id_grupo) REFERENCES grupos(id_grupo);

ALTER TABLE archivos_ejercicio
  ADD CONSTRAINT fk_archivo_ejercicio FOREIGN KEY (id_ejercicio) REFERENCES ejercicio(id_ejercicio);

ALTER TABLE archivos_entrega_examen
  ADD CONSTRAINT fk_archivo_entrega_examen FOREIGN KEY (id_entrega_examen) REFERENCES entregas_examenes(id_entrega_examen);

ALTER TABLE archivos_entrega_tarea
  ADD CONSTRAINT fk_archivo_entrega_tarea FOREIGN KEY (id_entrega) REFERENCES entregas_tareas(id_entrega);

ALTER TABLE archivos_examen
  ADD CONSTRAINT fk_archivo_examen FOREIGN KEY (id_examen) REFERENCES examen(id_examen);

ALTER TABLE archivos_tarea
  ADD CONSTRAINT fk_archivo_tarea FOREIGN KEY (id_tarea) REFERENCES tarea(id_tarea);

ALTER TABLE entregas_examenes
  ADD CONSTRAINT fk_entrega_examen_examen FOREIGN KEY (id_examen) REFERENCES examen(id_examen),
  ADD CONSTRAINT fk_entrega_examen_alumno FOREIGN KEY (id_alumno) REFERENCES usuarios(id);

ALTER TABLE entregas_tareas
  ADD CONSTRAINT fk_entrega_tarea_tarea FOREIGN KEY (id_tarea) REFERENCES tarea(id_tarea),
  ADD CONSTRAINT fk_entrega_tarea_alumno FOREIGN KEY (id_alumno) REFERENCES usuarios(id);

ALTER TABLE notificaciones
  ADD CONSTRAINT fk_notificacion_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id);

ALTER TABLE presenta
  ADD CONSTRAINT fk_presenta_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id),
  ADD CONSTRAINT fk_presenta_tarea FOREIGN KEY (id_tarea) REFERENCES tarea(id_tarea);

ALTER TABLE realiza
  ADD CONSTRAINT fk_realiza_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id),
  ADD CONSTRAINT fk_realiza_examen FOREIGN KEY (id_examen) REFERENCES examen(id_examen);

ALTER TABLE reclama
  ADD CONSTRAINT fk_reclama_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id),
  ADD CONSTRAINT fk_reclama_ejercicio FOREIGN KEY (id_ejercicio) REFERENCES ejercicio(id_ejercicio);

ALTER TABLE respuestas_formulario
  ADD CONSTRAINT fk_respuesta_formulario_form FOREIGN KEY (id_formulario) REFERENCES formularios_dinamicos(id_formulario),
  ADD CONSTRAINT fk_respuesta_formulario_alumno FOREIGN KEY (id_alumno) REFERENCES usuarios(id);

ALTER TABLE formularios_dinamicos
  ADD CONSTRAINT fk_formularios_dinamicos_recurso FOREIGN KEY (id_recurso) REFERENCES tarea(id_tarea);

ALTER TABLE historial_de_calificacion
  ADD CONSTRAINT fk_historial_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id);

ALTER TABLE insignia
  ADD CONSTRAINT fk_insignia_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id);

COMMIT;
