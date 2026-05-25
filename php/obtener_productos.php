<?php
require_once 'conexion.php';

try {
    // Consulta SQL
    $sql = "SELECT id, nombre, categoria, precio, cantidad, fecha_creacion 
            FROM productos 
            ORDER BY fecha_creacion DESC";
    
    $stmt = ejecutarConsulta($sql);
    
    if (is_array($stmt)) {
        http_response_code(500);
        echo json_encode($stmt);
        exit();
    }
    
    $productos = obtenerRegistros($stmt);
    
    // Convertir tipos de datos
    foreach ($productos as &$producto) {
        $producto['precio'] = floatval($producto['precio']);
        $producto['cantidad'] = intval($producto['cantidad']);
        $producto['id'] = intval($producto['id']);
        
        // Convertir fecha
        if ($producto['fecha_creacion'] instanceof DateTime) {
            $producto['fecha_creacion'] = $producto['fecha_creacion']->format('Y-m-d H:i:s');
        }
    }
    
    http_response_code(200);
    echo json_encode(array(
        'success' => true,
        'productos' => $productos,
        'total' => count($productos)
    ));
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array(
        'success' => false,
        'mensaje' => 'Error: ' . $e->getMessage()
    ));
}

sqlsrv_close($conexion);
?>