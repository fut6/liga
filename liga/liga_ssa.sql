USE liga_ssa;

-- Desactivar revisión de llaves foráneas temporalmente para evitar errores de orden
SET FOREIGN_KEY_CHECKS = 0;

-- 1. Tabla de Usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'super_admin') DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Insertar de forma segura el usuario administrador (o actualizarlo si ya existe)
INSERT INTO usuarios (email, password, rol) 
VALUES ('admin@liga.com', '123456', 'super_admin')
ON DUPLICATE KEY UPDATE rol = 'super_admin';

-- 2. Tabla de Configuración General (Fase Regular vs Playoffs)
CREATE TABLE IF NOT EXISTS configuracion_liga (
    id INT PRIMARY KEY,
    fase_actual ENUM('regular', 'playoffs') DEFAULT 'regular',
    nombre_liga VARCHAR(100) DEFAULT 'Liga SSA',
    temporada_activa VARCHAR(20) DEFAULT '2025-1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

INSERT INTO configuracion_liga (id, fase_actual) 
VALUES (1, 'regular') 
ON DUPLICATE KEY UPDATE id=1;

-- 3. Tabla de Banners (Portada)
CREATE TABLE IF NOT EXISTS banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    imagen VARCHAR(255),
    titulo VARCHAR(100),
    subtitulo VARCHAR(150),
    orden INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- 4. Tabla de Socios (Sponsors)
CREATE TABLE IF NOT EXISTS socios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    logo VARCHAR(255),
    tipo ENUM('oro', 'plata', 'bronce') DEFAULT 'bronce'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- 5. Tabla de Avisos (Noticias)
CREATE TABLE IF NOT EXISTS avisos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150),
    contenido TEXT,
    fecha_publicacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- 6. Tabla de Equipos (Requerida para las llaves foráneas)
CREATE TABLE IF NOT EXISTS equipos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    logo VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- 7. Tabla de Jugadores (Requerida para las llaves foráneas de MVPs)
CREATE TABLE IF NOT EXISTS jugadores (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    equipo_id INT UNSIGNED NULL,
    nombre VARCHAR(100) NOT NULL,
    numero_playera INT,
    FOREIGN KEY (equipo_id) REFERENCES equipos(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- 8. Tabla de MVPs
CREATE TABLE IF NOT EXISTS mvps (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jugador_id INT UNSIGNED NULL, 
    jornada_id INT NULL, 
    descripcion VARCHAR(255),
    FOREIGN KEY (jugador_id) REFERENCES jugadores(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- 9. Estructura Básica de Playoffs (Soportar Horarios)
CREATE TABLE IF NOT EXISTS playoff_partidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    etapa ENUM('final', 'semifinal', 'cuartos', 'octavos') NOT NULL, 
    equipo_local_id INT UNSIGNED NULL,
    equipo_visitante_id INT UNSIGNED NULL,
    goles_local INT DEFAULT 0,
    goles_visitante INT DEFAULT 0,
    fecha_hora DATETIME, 
    lugar VARCHAR(100),
    estado ENUM('pendiente', 'jugado', 'suspendido', 'cancelado') DEFAULT 'pendiente',
    FOREIGN KEY (equipo_local_id) REFERENCES equipos(id) ON DELETE SET NULL ON UPDATE CASCADE,
    FOREIGN KEY (equipo_visitante_id) REFERENCES equipos(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Reactivar la revisión de llaves foráneas
SET FOREIGN_KEY_CHECKS = 1;