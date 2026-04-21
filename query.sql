CREATE DATABASE IF NOT EXISTS flotaVehiculos;
USE flotaVehiculos;
CREATE TABLE flotaVehiculos (
    id INT AUTO_INCREMENT PRIMARY KEY, --
    tipoVehiculo ENUM('Coche', 'Motocicleta') NOT NULL, --
    marca VARCHAR(100), --
    modelo VARCHAR(100), --
    matricula VARCHAR(20) UNIQUE, --
    precioDia DECIMAL(10,2), --
    numeroPuertas INT NULL, --
    tipoCombustible VARCHAR(50) NULL, --
    cilindrada INT NULL, --
    incluyeCasco TINYINT(1) NULL --
);

CREATE TABLE `Usuario` (
    `id` int NOT NULL AUTO_INCREMENT,
    `email` varchar(255) NOT NULL,
    `password` varchar(255) NOT NULL,
    `remember_token` varchar(64) NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;