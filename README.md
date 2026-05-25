# 🛒 Sistema de Inventario Supermercado

Mini proyecto web de supermercado con conexión a **Azure SQL Database**.

## 📋 Características

✅ **Frontend Moderno**
- Interfaz responsive y atractiva
- Formulario para agregar productos
- Tabla de inventario en tiempo real
- Diseño minimalista con gradientes

✅ **Backend Seguro**
- API PHP con validaciones
- Protección contra inyección SQL con parámetros preparados
- Conexión segura a Azure SQL

✅ **Base de Datos**
- Azure SQL Database
- Tabla de productos con índices
- Campos: ID, nombre, categoría, precio, cantidad, fecha

## 🚀 Instalación

### 1️⃣ Crear la tabla en Azure SQL Database

Ejecuta este script en tu Azure SQL Database:

```sql
CREATE TABLE productos (
    id INT PRIMARY KEY IDENTITY(1,1),
    nombre NVARCHAR(150) NOT NULL,
    categoria NVARCHAR(50) NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    cantidad INT NOT NULL,
    fecha_creacion DATETIME DEFAULT GETDATE()
);
```

### 2️⃣ Actualizar credenciales

Edita `php/conexion.php` y cambia:

```php
define('DB_PASSWORD', 'TU_CONTRASEÑA_REAL');
```

### 3️⃣ Alojamiento

- Sube los archivos a tu servidor web (Apache, Nginx, IIS)
- Requiere PHP 7.0+ con extensión `sqlsrv`
- Accede a `http://tuservidor/supermercado/`

## 📁 Estructura del Proyecto

```
supermercado/
├── index.html                  # Página principal
├── css/
│   └── style.css              # Estilos CSS
├── js/
│   └── script.js              # Lógica del cliente
├── php/
│   ├── conexion.php           # Conexión a Azure
│   ├── obtener_productos.php  # API GET
│   ├── agregar_producto.php   # API POST
│   └── eliminar_producto.php  # API DELETE
├── sql/
│   └── crear_tabla.sql        # Script de BD
└── README.md                  # Este archivo
```

## 🔌 Endpoints PHP

| Método | Archivo | Descripción |
|--------|---------|-------------|
| GET | `obtener_productos.php` | Obtiene todos los productos |
| POST | `agregar_producto.php` | Agrega nuevo producto |
| POST | `eliminar_producto.php` | Elimina producto por ID |

## 🛡️ Seguridad

- ✅ Consultas parametrizadas contra inyección SQL
- ✅ Validación de datos en cliente y servidor
- ✅ Conexión encriptada a Azure (SSL/TLS)
- ✅ Encabezados CORS configurados

## 💾 Requisitos

- **PHP** 7.0+
- **Extensión PHP**: `sqlsrv`
- **Azure SQL Database** configurada
- **Navegador moderno** con soporte ES6

## 🐛 Solución de problemas

### Error: "Could not find driver"
Instala la extensión PHP sqlsrv:
```bash
pecl install sqlsrv
```

### Error: "Login failed for user"
Verifica usuario y contraseña en `conexion.php`

### Error: "Table does not exist"
Ejecuta el script `sql/crear_tabla.sql` en tu Azure SQL Database

## 📝 Ejemplo de uso

1. Abre `index.html` en tu navegador
2. Completa el formulario con los datos del producto
3. Haz clic en "Agregar Producto"
4. Los productos aparecerán en la tabla
5. Usa el botón "Eliminar" para remover productos

## 📦 Datos de ejemplo

El script SQL incluye algunos productos de prueba:
- Leche Integral 1L
- Pan Francés
- Carne Molida
- Manzana Roja
- Agua Embotellada

## 🔧 Personalización

### Agregar más categorías
Edita el `<select>` en `index.html`:
```html
<option value="MiCategoria">Mi Categoría</option>
```

### Cambiar colores
Modifica los valores de gradiente en `css/style.css`:
```css
background: linear-gradient(135deg, #NUEVO_COLOR1 0%, #NUEVO_COLOR2 100%);
```

## 📄 Licencia

Libre para usar y modificar

## 👨‍💻 Autor

Creado con ❤️ para EmelieVI

---

**¡Listo para usar! 🚀 Cualquier duda, contacta al equipo de desarrollo.**