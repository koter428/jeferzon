<?php
// Iniciar sesión solo si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../conexion/db.php';

if(isset($_POST['leer'])){
    try {
        $conexion = new DB();
        $pdo = $conexion->conectar();

        $query = $pdo->prepare("SELECT t.id_timbrado, t.nro_timbrado, t.nro_sucursal, t.nro_expedicion, t.nro_inicio, t.nro_fin, t.nro_actual, t.fecha_emision, t.fecha_vencimiento, t.estado, t.tipo, u.usuario AS usuario FROM timbrado t LEFT JOIN usuario u ON t.id_usuario = u.id_usuario ORDER BY t.id_timbrado DESC");

        if (!$query->execute()) {
            echo json_encode(['error' => 'Error al ejecutar la consulta']);
            exit;
        }

        $resultados = $query->fetchAll(PDO::FETCH_OBJ);

        if(count($resultados) > 0){
            echo json_encode($resultados);
        }else{
            echo "0";
        }
    } catch (Exception $e) {
        echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
    }
}

if(isset($_POST['guardar'])){
    $json = json_decode($_POST['guardar'], true);
    $conexion = new DB();

    // Asegurar que el estado tenga un valor por defecto
    if(!isset($json['estado']) || empty($json['estado'])){
        $json['estado'] = 'ACTIVO';
    }

    // Asignar usuario actual
    if(!isset($_SESSION['usuario']['id_usuario'])){
        echo 'Usuario no autenticado';
        exit;
    }
    $json['id_usuario'] = $_SESSION['usuario']['id_usuario'];

    // Verificar duplicado antes de insertar (por nro_timbrado)
    $queryCheck = $conexion->conectar()->prepare("SELECT COUNT(*) as total FROM timbrado WHERE nro_timbrado = :nro_timbrado");
    $queryCheck->execute(['nro_timbrado' => $json['nro_timbrado']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);
    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $conexion->conectar()->prepare("INSERT INTO timbrado(nro_timbrado, nro_sucursal, nro_expedicion, nro_inicio, nro_fin, nro_actual, fecha_emision, fecha_vencimiento, estado, tipo, id_usuario) VALUES(:nro_timbrado, :nro_sucursal, :nro_expedicion, :nro_inicio, :nro_fin, :nro_actual, :fecha_emision, :fecha_vencimiento, :estado, :tipo, :id_usuario)");
        if($query->execute($json)){
            echo '1';
        } else {
            echo '0';
        }
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

if(isset($_POST['leer_uno'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT * FROM timbrado WHERE id_timbrado=:id");
    $query->execute(['id'=>$_POST['leer_uno']]);
    if($query->rowCount()){
        print_r(json_encode($query->fetch(PDO::FETCH_OBJ)));
    }else{
        echo '0';
    }
}

if(isset($_POST['actualizar'])){
    $json = json_decode($_POST['actualizar'], true);
    $conexion = new DB();

    try {
        $query = $conexion->conectar()->prepare("UPDATE timbrado SET nro_timbrado=:nro_timbrado, nro_sucursal=:nro_sucursal, nro_expedicion=:nro_expedicion, nro_inicio=:nro_inicio, nro_fin=:nro_fin, nro_actual=:nro_actual, fecha_emision=:fecha_emision, fecha_vencimiento=:fecha_vencimiento, estado=:estado, tipo=:tipo WHERE id_timbrado=:id_timbrado");
        if($query->execute($json)){
            echo '1';
        } else {
            echo '0';
        }
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

if(isset($_POST['anular'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("UPDATE timbrado SET estado='BAJA' WHERE id_timbrado=:id");
    if($query->execute(['id'=>$_POST['anular']])){
        echo '1';
    }else{
        echo '0';
    }
}

if(isset($_POST['obtener_timbrado_activo_factura'])){
    try {
        $conexion = new DB();
        $pdo = $conexion->conectar();

        // Obtener el usuario actual de la sesión
        if(!isset($_SESSION['usuario']['id_usuario'])){
            echo json_encode(['error' => 'Usuario no autenticado']);
            exit;
        }

        $id_usuario = $_SESSION['usuario']['id_usuario'];

        // Buscar timbrado activo del tipo FACTURA para el usuario actual
        $query = $pdo->prepare("SELECT id_timbrado, nro_timbrado, nro_sucursal, nro_expedicion, nro_actual, fecha_vencimiento
                                FROM timbrado
                                WHERE id_usuario = :id_usuario
                                AND estado = 'ACTIVO'
                                AND tipo = 'FACTURA'
                                ORDER BY id_timbrado DESC
                                LIMIT 1");

        $query->execute(['id_usuario' => $id_usuario]);
        $timbrado = $query->fetch(PDO::FETCH_OBJ);

        if($timbrado){
            // Generar el número de factura basado en el timbrado
            $nro_factura = sprintf("%03d-%03d-%07d",
                $timbrado->nro_sucursal,
                $timbrado->nro_expedicion,
                $timbrado->nro_actual
            );

            echo json_encode([
                'timbrado' => $timbrado->nro_timbrado,
                'nro_factura' => $nro_factura,
                'fecha_vencimiento' => $timbrado->fecha_vencimiento,
                'id_timbrado' => $timbrado->id_timbrado
            ]);
        } else {
            echo json_encode(['error' => 'No se encontró timbrado activo del tipo FACTURA para este usuario']);
        }
    } catch (Exception $e) {
        echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
    }
}

// Obtener timbrado activo por tipo (ej. CREDITO, DEBITO, NOTA, etc.) según usuario en sesión
if(isset($_POST['obtener_timbrado_activo_por_tipo'])){
    try {
        $conexion = new DB();
        $pdo = $conexion->conectar();

        // Obtener el usuario actual de la sesión
        if(!isset($_SESSION['usuario']['id_usuario'])){
            echo json_encode(['error' => 'Usuario no autenticado']);
            exit;
        }

        $id_usuario = $_SESSION['usuario']['id_usuario'];
        $tipo_buscar = $_POST['obtener_timbrado_activo_por_tipo'];

        // Logging de valores enviados
        error_log("TIMBRADO - obtener_timbrado_activo_por_tipo - Tipo enviado: " . $tipo_buscar);
        error_log("TIMBRADO - obtener_timbrado_activo_por_tipo - ID Usuario sesión: " . $id_usuario);

        // Buscar timbrado activo del tipo solicitado para el usuario actual
        $sql = "SELECT id_timbrado, nro_timbrado, nro_sucursal, nro_expedicion, nro_actual, fecha_vencimiento
                                FROM timbrado
                                WHERE id_usuario = :id_usuario
                                AND estado = 'ACTIVO'
                                AND tipo = :tipo
                                ORDER BY id_timbrado DESC
                                LIMIT 1";

        error_log("TIMBRADO - obtener_timbrado_activo_por_tipo - SQL generado: " . $sql);
        error_log("TIMBRADO - obtener_timbrado_activo_por_tipo - Parámetros: id_usuario=" . $id_usuario . ", tipo=" . $tipo_buscar);

        $query = $pdo->prepare($sql);
        $query->execute(['id_usuario' => $id_usuario, 'tipo' => $tipo_buscar]);
        $timbrado = $query->fetch(PDO::FETCH_OBJ);

        if($timbrado){
            // Generar el número basado en el timbrado
            $nro_generado = sprintf("%03d-%03d-%07d",
                $timbrado->nro_sucursal,
                $timbrado->nro_expedicion,
                $timbrado->nro_actual
            );

            error_log("TIMBRADO - obtener_timbrado_activo_por_tipo - Timbrado encontrado:");
            error_log("TIMBRADO - obtener_timbrado_activo_por_tipo - id_timbrado: " . $timbrado->id_timbrado);
            error_log("TIMBRADO - obtener_timbrado_activo_por_tipo - nro_timbrado: " . $timbrado->nro_timbrado);
            error_log("TIMBRADO - obtener_timbrado_activo_por_tipo - nro_sucursal: " . $timbrado->nro_sucursal);
            error_log("TIMBRADO - obtener_timbrado_activo_por_tipo - nro_expedicion: " . $timbrado->nro_expedicion);
            error_log("TIMBRADO - obtener_timbrado_activo_por_tipo - nro_actual: " . $timbrado->nro_actual);
            error_log("TIMBRADO - obtener_timbrado_activo_por_tipo - Número generado: " . $nro_generado);

            echo json_encode([
                'timbrado' => $timbrado->nro_timbrado,
                'nro' => $nro_generado,
                'fecha_vencimiento' => $timbrado->fecha_vencimiento,
                'id_timbrado' => $timbrado->id_timbrado
            ]);
        } else {
            error_log("TIMBRADO - obtener_timbrado_activo_por_tipo - No se encontró timbrado activo para tipo: " . $tipo_buscar . " y usuario: " . $id_usuario);
            echo json_encode(['error' => 'No se encontró timbrado activo del tipo solicitado para este usuario']);
        }
    } catch (Exception $e) {
        error_log("TIMBRADO - obtener_timbrado_activo_por_tipo - Excepción: " . $e->getMessage());
        echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
    }
}

if(isset($_POST['incrementar_nro_actual'])){
    try {
        $conexion = new DB();
        $pdo = $conexion->conectar();

        $nro_timbrado = $_POST['incrementar_nro_actual'];

        // Incrementar el nro_actual del timbrado
        $query = $pdo->prepare("UPDATE timbrado SET nro_actual = nro_actual + 1 WHERE nro_timbrado = :nro_timbrado AND estado = 'ACTIVO'");
        $query->execute(['nro_timbrado' => $nro_timbrado]);

        if($query->rowCount() > 0){
            echo '1';
        } else {
            echo '0';
        }
    } catch (Exception $e) {
        echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
    }
}
?>