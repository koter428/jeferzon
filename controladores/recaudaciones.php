<?php
// Iniciar sesión solo si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../conexion/db.php';

// Función helper para determinar si es admin
function esAdmin() {
    return isset($_SESSION['usuario']['id_permiso']) && $_SESSION['usuario']['id_permiso'] == 1;
}

// Función helper para obtener filtro de usuario
function getFiltroUsuario($alias = 'ac') {
    if (!isset($_SESSION['usuario']['id_usuario'])) {
        return "";
    }
    if (esAdmin()) {
        return "";
    } else {
        $id_usuario = $_SESSION['usuario']['id_usuario'];
        return " AND $alias.id_usuario = $id_usuario";
    }
}

// Leer todas las recaudaciones
if(isset($_POST['leer'])){
    try {
        $conexion = new DB();
        $pdo = $conexion->conectar();
        $filtro_usuario = getFiltroUsuario('ac');
        
        $sql = "
            SELECT r.*, 
                   ac.fecha_apertura, 
                   c.descripcion AS caja,
                   u.usuario
            FROM recaudaciones_depositar r
            LEFT JOIN caja_apertura_cierre ac ON r.id_apertura_cierre = ac.id_apertura_cierre
            LEFT JOIN caja c ON ac.id_caja = c.id_caja
            LEFT JOIN usuario u ON ac.id_usuario = u.id_usuario
            WHERE 1=1 $filtro_usuario
            ORDER BY r.id_recaudacion DESC
        ";
        
        error_log("SQL generado en recaudaciones.php - leer: " . $sql);
        
        $query = $pdo->prepare($sql);
        $query->execute();
        
        if($query->rowCount() > 0){
            $result = $query->fetchAll(PDO::FETCH_OBJ);
            echo json_encode($result);
        } else {
            echo "0";
        }
    } catch (Exception $e) {
        echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
    }
}

// Guardar nueva recaudación
if(isset($_POST['guardar'])){
    try {
        $json = json_decode($_POST['guardar'], true);
        $conexion = new DB();
        $pdo = $conexion->conectar();
        // Verificar si la columna tipo_pago existe en la tabla (para compatibilidad de esquemas)
        $colCheck = $pdo->query("SHOW COLUMNS FROM recaudaciones_depositar LIKE 'tipo_pago'");
        $hasTipoPago = $colCheck && $colCheck->rowCount() > 0;

        if ($hasTipoPago) {
            $sql = "
                INSERT INTO recaudaciones_depositar 
                (fecha, monto, tipo_pago, referencia, estado, id_apertura_cierre)
                VALUES (:fecha, :monto, :tipo_pago, :referencia, :estado, :id_apertura_cierre)
            ";
            $params = [
                'fecha' => $json['fecha'],
                'monto' => $json['monto'],
                'tipo_pago' => $json['tipo_pago'] ?? null,
                'referencia' => $json['referencia'] ?? null,
                'estado' => $json['estado'] ?? 'PENDIENTE',
                'id_apertura_cierre' => $json['id_apertura_cierre']
            ];
        } else {
            // Versión antigua de la tabla sin tipo_pago
            $sql = "
                INSERT INTO recaudaciones_depositar 
                (fecha, monto, referencia, estado, id_apertura_cierre)
                VALUES (:fecha, :monto, :referencia, :estado, :id_apertura_cierre)
            ";
            $params = [
                'fecha' => $json['fecha'],
                'monto' => $json['monto'],
                'referencia' => $json['referencia'] ?? null,
                'estado' => $json['estado'] ?? 'PENDIENTE',
                'id_apertura_cierre' => $json['id_apertura_cierre']
            ];
        }

        error_log("SQL generado en recaudaciones.php - guardar: " . $sql);
        error_log("Parámetros: " . json_encode($params));

        $query = $pdo->prepare($sql);
        if($query->execute($params)){
            echo '1';
        } else {
            // Devolver error explícito con información básica para depuración
            $err = $query->errorInfo();
            error_log('Error PDO execute: ' . json_encode($err));
            echo '0';
        }
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

// Leer una recaudación
if(isset($_POST['leer_uno'])){
    try {
        $conexion = new DB();
        $pdo = $conexion->conectar();
        
        $sql = "
            SELECT r.*, 
                   ac.fecha_apertura, 
                   c.descripcion AS caja,
                   u.usuario
            FROM recaudaciones_depositar r
            LEFT JOIN caja_apertura_cierre ac ON r.id_apertura_cierre = ac.id_apertura_cierre
            LEFT JOIN caja c ON ac.id_caja = c.id_caja
            LEFT JOIN usuario u ON ac.id_usuario = u.id_usuario
            WHERE r.id_recaudacion = :id
        ";
        
        error_log("SQL generado en recaudaciones.php - leer_uno: " . $sql);
        error_log("Parámetro id: " . $_POST['leer_uno']);
        
        $query = $pdo->prepare($sql);
        $query->execute(['id' => $_POST['leer_uno']]);
        
        if($query->rowCount() > 0){
            echo json_encode($query->fetch(PDO::FETCH_OBJ));
        } else {
            echo '0';
        }
    } catch (Exception $e) {
        echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
    }
}

// Marcar como depositado
if(isset($_POST['marcar_depositado'])){
    try {
        $conexion = new DB();
        $pdo = $conexion->conectar();
        
        $sql = "UPDATE recaudaciones_depositar SET estado = 'DEPOSITADO' WHERE id_recaudacion = :id";
        
        error_log("SQL generado en recaudaciones.php - marcar_depositado: " . $sql);
        error_log("Parámetro id: " . $_POST['marcar_depositado']);
        
        $query = $pdo->prepare($sql);
        if($query->execute(['id' => $_POST['marcar_depositado']])){
            echo '1';
        } else {
            echo '0';
        }
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

// Anular recaudación
if(isset($_POST['anular'])){
    try {
        $conexion = new DB();
        $pdo = $conexion->conectar();
        
        $sql = "UPDATE recaudaciones_depositar SET estado = 'ANULADO' WHERE id_recaudacion = :id";
        
        error_log("SQL generado en recaudaciones.php - anular: " . $sql);
        error_log("Parámetro id: " . $_POST['anular']);
        
        $query = $pdo->prepare($sql);
        if($query->execute(['id' => $_POST['anular']])){
            echo '1';
        } else {
            echo '0';
        }
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

// Obtener último ID insertado
if(isset($_POST['ultimo_id'])){
    try {
        $conexion = new DB();
        $pdo = $conexion->conectar();
        
        $sql = "SELECT MAX(id_recaudacion) AS id FROM recaudaciones_depositar";
        
        error_log("SQL generado en recaudaciones.php - ultimo_id: " . $sql);
        
        $query = $pdo->prepare($sql);
        $query->execute();
        $r = $query->fetch(PDO::FETCH_OBJ);
        echo $r ? $r->id : "0";
    } catch (Exception $e) {
        echo '0';
    }
}

// Leer aperturas de caja activas (abiertas) del usuario
if(isset($_POST['leer_aperturas_activas'])){
    try {
        $conexion = new DB();
        $pdo = $conexion->conectar();
        $filtro_usuario = getFiltroUsuario('ac');
        
        $sql = "
            SELECT ac.id_apertura_cierre, 
                   ac.fecha_apertura, 
                   ac.saldo_inicial,
                   c.descripcion AS caja,
                   u.usuario
            FROM caja_apertura_cierre ac
            LEFT JOIN caja c ON ac.id_caja = c.id_caja
            LEFT JOIN usuario u ON ac.id_usuario = u.id_usuario
            WHERE ac.estado = 'ABIERTA' $filtro_usuario
            ORDER BY ac.id_apertura_cierre DESC
        ";
        
        error_log("SQL generado en recaudaciones.php - leer_aperturas_activas: " . $sql);
        error_log("Filtro usuario aplicado: " . $filtro_usuario);
        
        $query = $pdo->prepare($sql);
        $query->execute();
        
        if($query->rowCount() > 0){
            echo json_encode($query->fetchAll(PDO::FETCH_OBJ));
        } else {
            echo '0';
        }
    } catch (Exception $e) {
        echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
    }
}

// Obtener total de ventas en efectivo de una apertura de caja
if(isset($_POST['obtener_total_efectivo'])){
    try {
        $conexion = new DB();
        $pdo = $conexion->conectar();
        $id_apertura = $_POST['obtener_total_efectivo'];
        
        // Sumar cobranzas en efectivo de la apertura
        $sqlEfectivo = "
            SELECT COALESCE(SUM(c.monto), 0) AS total_efectivo
            FROM cobranzas c
            WHERE c.id_apertura_cierre = :id_apertura
            AND c.tipo_pago = 'EFECTIVO'
            AND c.estado = 'COBRADO'
        ";
        
        error_log("SQL generado en recaudaciones.php - obtener_total_efectivo (efectivo): " . $sqlEfectivo);
        error_log("Parámetro id_apertura: " . $id_apertura);
        
        $query = $pdo->prepare($sqlEfectivo);
        $query->execute(['id_apertura' => $id_apertura]);
        $resultado = $query->fetch(PDO::FETCH_OBJ);
        
        // También obtener recaudaciones ya registradas para esta apertura
        $sqlRecaudado = "
            SELECT COALESCE(SUM(monto), 0) AS total_recaudado
            FROM recaudaciones_depositar
            WHERE id_apertura_cierre = :id_apertura
            AND estado != 'ANULADO'
        ";
        
        error_log("SQL generado en recaudaciones.php - obtener_total_efectivo (recaudado): " . $sqlRecaudado);
        
        $queryRecaudado = $pdo->prepare($sqlRecaudado);
        $queryRecaudado->execute(['id_apertura' => $id_apertura]);
        $recaudado = $queryRecaudado->fetch(PDO::FETCH_OBJ);
        
        echo json_encode([
            'total_efectivo' => $resultado->total_efectivo,
            'total_recaudado' => $recaudado->total_recaudado,
            'disponible' => $resultado->total_efectivo - $recaudado->total_recaudado
        ]);
    } catch (Exception $e) {
        echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
    }
}
?>
