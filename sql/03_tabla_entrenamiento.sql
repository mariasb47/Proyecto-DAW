USE my_app;

CREATE TABLE entrenamiento (
    id_entrenamiento INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT UNSIGNED NOT NULL,
    fecha DATE NOT NULL,
    titulo VARCHAR(100) NOT NULL,
    intensidad ENUM('Alta','Media','Baja') NOT NULL DEFAULT 'Media',
    duracion_min SMALLINT UNSIGNED NOT NULL,
    distancia_km DECIMAL(5,2) NOT NULL,
    observaciones TEXT,
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario) ON DELETE CASCADE
);