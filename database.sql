CREATE DATABASE IF NOT EXISTS ecommerce_cartas;
USE ecommerce_cartas;

CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    precio DECIMAL(8,2) NOT NULL,
    imagen VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    subtotal DECIMAL(10,2) NOT NULL,
    iva DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    stripe_session_id VARCHAR(255),
    estado VARCHAR(20) DEFAULT 'completado'
);

CREATE TABLE IF NOT EXISTS pedido_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_nombre VARCHAR(100) NOT NULL,
    precio DECIMAL(8,2) NOT NULL,
    cantidad INT NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id)
);

INSERT INTO productos (nombre, categoria, precio, imagen) VALUES
('Schierke - Foil', 'Berserk', 60.99, 'cartas/berserk-1.jpg'),
('Casca', 'Berserk', 20.99, 'cartas/berserk-2.jpg'),
('Zodd', 'Berserk', 20.99, 'cartas/berserk-3.jpg'),
('Guts', 'Berserk', 10.49, 'cartas/berserk-4.jpg'),
('Guts - Foil', 'Berserk', 99.99, 'cartas/berserk-5.jpg'),
('Zodd Transformado', 'Berserk', 30.99, 'cartas/berserk-6.jpg'),
('Rock Lee & Might Guy', 'Naruto', 20.99, 'cartas/naruto-1.jpg'),
('Minato & Kushina', 'Naruto', 5.49, 'cartas/naruto-2.jpg'),
('Team 7 Naruto', 'Naruto', 4.99, 'cartas/naruto-3.jpg'),
('Naruto Sage Mode', 'Naruto', 150.00, 'cartas/naruto-4.jpg'),
('Madara', 'Naruto', 120.00, 'cartas/naruto-5.jpg'),
('Hokages', 'Naruto', 12.99, 'cartas/naruto-6.jpg');