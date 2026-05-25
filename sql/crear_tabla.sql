-- Crear tabla de productos en Azure SQL Database
-- Ejecutar este script en tu base de datos Azure

CREATE TABLE productos (
    id INT PRIMARY KEY IDENTITY(1,1),
    nombre NVARCHAR(150) NOT NULL,
    categoria NVARCHAR(50) NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    cantidad INT NOT NULL,
    fecha_creacion DATETIME DEFAULT GETDATE()
);

-- Crear índices para mejorar el rendimiento
CREATE INDEX IX_categoria ON productos(categoria);
CREATE INDEX IX_fecha ON productos(fecha_creacion);

-- Insertar algunos productos de prueba
INSERT INTO productos (nombre, categoria, precio, cantidad) VALUES
('Leche Integral 1L', 'Lácteos', 2.50, 50),
('Pan Francés', 'Panadería', 1.80, 30),
('Carne Molida kg', 'Carnes', 8.99, 20),
('Manzana Roja kg', 'Frutas y Verduras', 3.50, 45),
('Agua Embotellada 1.5L', 'Bebidas', 1.20, 100),
('Queso Fresco 500g', 'Lácteos', 4.99, 25),
('Tomate Rojo kg', 'Frutas y Verduras', 2.80, 35),
('Pollo Entero kg', 'Carnes', 6.50, 15),
('Aceite de Oliva 500ml', 'Despensa', 7.99, 20),
('Pizza Congelada', 'Congelados', 5.50, 18);

-- Verificar que todo se creó correctamente
SELECT COUNT(*) as total_productos FROM productos;