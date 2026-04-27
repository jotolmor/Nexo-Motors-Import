DROP TABLE IF EXISTS coches;

CREATE TABLE coches (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  imagen_url VARCHAR(500) NOT NULL,
  marca VARCHAR(120) NOT NULL,
  modelo VARCHAR(120) NOT NULL,
  variante VARCHAR(150) NULL,
  fecha_primera_matriculacion DATE NULL,
  kilometros INT UNSIGNED NOT NULL,
  potencia INT UNSIGNED NULL,
  cilindrada INT UNSIGNED NULL,
  combustible ENUM('Gasoil','Gasolina','Electrico','Hibrido','Hibrido Enchufable') NOT NULL,
  transmision ENUM('Manual','Automatico') NULL,
  emisiones INT UNSIGNED NULL,
  precio DECIMAL(10,2) NOT NULL,
  iva_deducible TINYINT(1) DEFAULT 0,
  estado ENUM('Disponible','Reservado','Vendido') DEFAULT 'Disponible',
  pais_origen VARCHAR(80) NULL,
  descripcion TEXT NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  INDEX idx_marca (marca),
  INDEX idx_modelo (modelo),
  INDEX idx_precio (precio),
  INDEX idx_estado (estado),
  INDEX idx_combustible (combustible)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;