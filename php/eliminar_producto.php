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
    
    // Obtener ID
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    
    // Validar ID
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(array(
            'success' => false,
            'mensaje' => 'ID de producto inválido'
        ));
        exit();
    }
    
    // Preparar consulta con parámetro
    $sql = "DELETE FROM productos WHERE id = ?";
    $parametros = array($id);
    
    $stmt = ejecutarConsulta($sql, $parametros);
    
    if (is_array($stmt)) {
        http_response_code(500);
        echo json_encode($stmt);
        exit();
    }
    
    // Verificar si se eliminó algo
    $filasAfectadas = sqlsrv_rows_affected($stmt);
    
    if ($filasAfectadas == 0) {
        http_response_code(404);
        echo json_encode(array(
            'success' => false,
            'mensaje' => 'Producto no encontrado'
        ));
        exit();
    }
    
    http_response_code(200);
    echo json_encode(array(
        'success' => true,
        'mensaje' => 'Producto eliminado correctamente'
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