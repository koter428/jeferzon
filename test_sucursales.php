<?php
require_once 'conexion/db.php';
try {
    $db = new DB();
    $pdo = $db->conectar();
    
    // Probar la consulta de sucursales
    $query = $pdo->prepare("SELECT id_sucursal, nombre AS descripcion FROM sucursales WHERE estado = 'ACTIVO' ORDER BY nombre ASC");
    $query->execute();
    $resultados = $query->fetchAll(PDO::FETCH_OBJ);
    
    echo 'Sucursales encontradas: ' . count($resultados) . PHP_EOL;
    echo json_encode($resultados) . PHP_EOL;
    
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
?>