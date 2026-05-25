<?php
// Configuración de conexión a Azure SQL Database

// Datos de conexión
define('DB_SERVER', 'tcp:pruebase.database.windows.net,1433');
define('DB_USER', 'si');
define('DB_PASSWORD', '{your_password_here}');
define('DB_NAME', 'prueba');

// Opciones de conexión
$opciones = array(
    "UID" => DB_USER,
    "pwd" => DB_PASSWORD,
    "Database" => DB_NAME,
    "LoginTimeout" => 30,
    "Encrypt" => 1,
    "TrustServerCertificate" => 0,
    "Connection Timeout" => 10
);

try {
    // Conectar a la base de datos
    $conexion = sqlsrv_connect(DB_SERVER, $opciones);
    
    if ($conexion === false) {
        throw new Exception(print_r(sqlsrv_errors(), true));
    }
    
    // Configurar para que devuelva arrays asociativos
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
    
    // Encabezados para CORS y JSON
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array(
        'success' => false,
        'mensaje' => 'Error de conexión a la base de datos: ' . $e->getMessage()
    ));
    exit();
}

/**
 * Función para ejecutar consultas seguras
 */
function ejecutarConsulta($sql, $parametros = array()) {
    global $conexion;
    
    try {
        $stmt = sqlsrv_query($conexion, $sql, $parametros);
        
        if ($stmt === false) {
            throw new Exception(print_r(sqlsrv_errors(), true));
        }
        
        return $stmt;
    } catch (Exception $e) {
        return array(
            'success' => false,
            'mensaje' => 'Error en la consulta: ' . $e->getMessage()
        );
    }
}

/**
 * Función para obtener todos los registros
 */
function obtenerRegistros($stmt) {
    $registros = array();
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $registros[] = $row;
    }
    return $registros;
}

?>