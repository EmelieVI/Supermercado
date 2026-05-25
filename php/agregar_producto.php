<?php
require_once 'conexion.php';

try {
    // Validar que sea POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(array(
            'success' => false,
            'mensaje' => 'Método no permitido'
        ));
        exit();
    }
    
    // Obtener datos
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $categoria = isset($_POST['categoria']) ? trim($_POST['categoria']) : '';
    $precio = isset($_POST['precio']) ? floatval($_POST['precio']) : 0;
    $cantidad = isset($_POST['cantidad']) ? intval($_POST['cantidad']) : 0;
    
    // Validar datos
    if (empty($nombre) || strlen($nombre) > 150) {
        http_response_code(400);
        echo json_encode(array(
            'success' => false,
            'mensaje' => 'El nombre del producto es inválido'
        ));
        exit();
    }
    
    if (empty($categoria) || strlen($categoria) > 50) {
        http_response_code(400);
        echo json_encode(array(
            'success' => false,
            'mensaje' => 'La categoría es inválida'
        ));
        exit();
    }
    
    if ($precio < 0) {
        http_response_code(400);
        echo json_encode(array(
            'success' => false,
            'mensaje' => 'El precio no puede ser negativo'
        ));
        exit();
    }
    
    if ($cantidad < 0) {
        http_response_code(400);
        echo json_encode(array(
            'success' => false,
            'mensaje' => 'La cantidad no puede ser negativa'
        ));
        exit();
    }
    
    // Preparar consulta con parámetros
    $sql = "INSERT INTO productos (nombre, categoria, precio, cantidad) 
            VALUES (?, ?, ?, ?)";
    
    $parametros = array($nombre, $categoria, $precio, $cantidad);
    
    $stmt = ejecutarConsulta($sql, $parametros);
    
    if (is_array($stmt)) {
        http_response_code(500);
        echo json_encode($stmt);
        exit();
    }
    
    // Obtener ID del producto insertado
    $sqlId = "SELECT @@IDENTITY as id";
    $stmtId = sqlsrv_query($conexion, $sqlId);
    $row = sqlsrv_fetch_array($stmtId, SQLSRV_FETCH_ASSOC);
    $id = $row['id'];
    
    http_response_code(201);
    echo json_encode(array(
        'success' => true,
        'mensaje' => 'Producto agregado correctamente',
        'id' => $id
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