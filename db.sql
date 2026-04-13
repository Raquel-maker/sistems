CREATE DATABASE ferreteria;

USE ferreteria;

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    precio DECIMAL(10,2)
);

INSERT INTO productos (nombre, precio) VALUES
('Martillo', 10.50),
('Taladro', 55.00),
('Destornillador', 5.25),
('Llave inglesa', 8.75);
('Pala', 12.50),
('Sierra', 20.00),
('Nivel', 15.00),
('Alicate', 7.50),
('Serrucho', 18.00),
('pintura', 21.00),
('Cemento', 30.00),
('Tornillo', 0.10);
