<?php
require_once 'conexion/db.php';
try {
    $db = new DB();
    $pdo = $db->conectar();
    
    // Probar la consulta principal de usuarios
    $query = $pdo->prepare("
        SELECT u.id_usuario, u.usuario, u.id_cargo, u.id_permiso, u.id_sucursal, 
               u.intentos, u.limite_intentos, u.estado,
               c.descripcion AS cargo_nombre,
               p.descripcion AS permiso_nombre,
               s.nombre AS sucursal_nombre
        FROM usuario u 
        LEFT JOIN cargo c ON u.id_cargo = c.id_cargo
        LEFT JOIN permiso p ON u.id_permiso = p.id_permiso
        LEFT JOIN sucursales s ON u.id_sucursal = s.id_sucursal
        ORDER BY u.id_usuario DESC
    ");
    
    if (!$query->execute()) {
        echo 'Error al ejecutar la consulta' . PHP_EOL;
        exit;
    }
    
    $resultados = $query->fetchAll(PDO::FETCH_OBJ);
    
    echo 'Usuarios encontrados: ' . count($resultados) . PHP_EOL;
    echo json_encode($resultados) . PHP_EOL;
    
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
?>