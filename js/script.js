// URLs de las APIs PHP
const API_OBTENER = 'php/obtener_productos.php';
const API_AGREGAR = 'php/agregar_producto.php';
const API_ELIMINAR = 'php/eliminar_producto.php';

// Elementos del DOM
const formProducto = document.getElementById('formProducto');
const cuerpoTabla = document.getElementById('cuerpoTabla');
const totalProductos = document.getElementById('totalProductos');
const valorTotal = document.getElementById('valorTotal');

// Inicializar
document.addEventListener('DOMContentLoaded', () => {
    cargarProductos();
    formProducto.addEventListener('submit', agregarProducto);
});

/**
 * Cargar productos desde el servidor
 */
async function cargarProductos() {
    try {
        cuerpoTabla.innerHTML = '<tr class="cargando"><td colspan="8">⏳ Cargando productos...</td></tr>';
        
        const response = await fetch(API_OBTENER);
        
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        
        const data = await response.json();
        
        if (data.success) {
            mostrarProductos(data.productos);
            actualizarResumen(data.productos);
        } else {
            cuerpoTabla.innerHTML = '<tr class="vacio"><td colspan="8">❌ Error: ' + data.mensaje + '</td></tr>';
        }
    } catch (error) {
        console.error('Error al cargar productos:', error);
        cuerpoTabla.innerHTML = '<tr class="vacio"><td colspan="8">❌ Error de conexión. Verifica la consola.</td></tr>';
    }
}

/**
 * Mostrar productos en la tabla
 */
function mostrarProductos(productos) {
    if (productos.length === 0) {
        cuerpoTabla.innerHTML = '<tr class="vacio"><td colspan="8">📭 No hay productos en el inventario</td></tr>';
        return;
    }
    
    cuerpoTabla.innerHTML = '';
    
    productos.forEach(producto => {
        const fila = document.createElement('tr');
        const total = (producto.precio * producto.cantidad).toFixed(2);
        const fecha = new Date(producto.fecha_creacion).toLocaleDateString('es-ES');
        
        fila.innerHTML = `
            <td>${producto.id}</td>
            <td>${producto.nombre}</td>
            <td>${producto.categoria}</td>
            <td>$${parseFloat(producto.precio).toFixed(2)}</td>
            <td>${producto.cantidad}</td>
            <td>$${total}</td>
            <td>${fecha}</td>
            <td>
                <button class="btn-eliminar" onclick="eliminarProducto(${producto.id})">🗑️ Eliminar</button>
            </td>
        `;
        cuerpoTabla.appendChild(fila);
    });
}

/**
 * Agregar nuevo producto
 */
async function agregarProducto(e) {
    e.preventDefault();
    
    // Obtener valores
    const nombre = document.getElementById('nombre').value.trim();
    const categoria = document.getElementById('categoria').value;
    const precio = parseFloat(document.getElementById('precio').value);
    const cantidad = parseInt(document.getElementById('cantidad').value);
    
    // Validar
    if (!nombre || !categoria || precio < 0 || cantidad < 0) {
        alert('⚠️ Por favor completa todos los campos correctamente');
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('nombre', nombre);
        formData.append('categoria', categoria);
        formData.append('precio', precio);
        formData.append('cantidad', cantidad);
        
        const response = await fetch(API_AGREGAR, {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('✅ ' + data.mensaje);
            formProducto.reset();
            cargarProductos();
        } else {
            alert('❌ Error: ' + data.mensaje);
        }
    } catch (error) {
        console.error('Error al agregar producto:', error);
        alert('❌ Error de conexión');
    }
}

/**
 * Eliminar producto
 */
async function eliminarProducto(id) {
    if (!confirm('¿Estás seguro de que deseas eliminar este producto?')) {
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('id', id);
        
        const response = await fetch(API_ELIMINAR, {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('✅ Producto eliminado');
            cargarProductos();
        } else {
            alert('❌ Error: ' + data.mensaje);
        }
    } catch (error) {
        console.error('Error al eliminar producto:', error);
        alert('❌ Error de conexión');
    }
}

/**
 * Actualizar resumen de inventario
 */
function actualizarResumen(productos) {
    const total = productos.length;
    let valor = 0;
    
    productos.forEach(producto => {
        valor += parseFloat(producto.precio) * parseInt(producto.cantidad);
    });
    
    totalProductos.textContent = total;
    valorTotal.textContent = '$' + valor.toFixed(2);
}