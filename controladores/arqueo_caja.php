<?php
session_start();
require_once '../conexion/db.php';

// Función helper para determinar si es admin
function esAdmin() {
    return isset($_SESSION['usuario']['id_permiso']) && $_SESSION['usuario']['id_permiso'] == 1;
}

// Función helper para obtener filtro de usuario
function getFiltroUsuario($alias = 'a') {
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

// Leer todos los arqueos
if(isset($_POST['leer'])){
    $conexion = new DB();
    $filtro_usuario = getFiltroUsuario('a');
    $query = $conexion->conectar()->prepare("
        SELECT a.*, 
               ac.fecha_apertura, 
               c.descripcion AS caja,
               u.usuario AS usuario
        FROM arqueo_caja a
        LEFT JOIN caja_apertura_cierre ac ON ac.id_apertura_cierre = a.id_apertura_cierre
        LEFT JOIN caja c ON c.id_caja = ac.id_caja
        LEFT JOIN usuario u ON u.id_usuario = a.id_usuario
        WHERE 1=1 $filtro_usuario
        ORDER BY a.id_arqueo DESC
    ");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    } else {
        echo "0";
    }
}

// Leer un arqueo específico con sus denominaciones
if(isset($_POST['leer_uno'])){
    $conexion = new DB();
    $pdo = $conexion->conectar();
    $filtro_usuario = getFiltroUsuario('a');
    
    // Obtener cabecera
    $query = $pdo->prepare("
        SELECT a.*, 
               ac.fecha_apertura,
               ac.saldo_inicial,
               c.descripcion AS caja,
               u.usuario AS usuario
        FROM arqueo_caja a
        LEFT JOIN caja_apertura_cierre ac ON ac.id_apertura_cierre = a.id_apertura_cierre
        LEFT JOIN caja c ON c.id_caja = ac.id_caja
        LEFT JOIN usuario u ON u.id_usuario = a.id_usuario
        WHERE a.id_arqueo = :id $filtro_usuario
    ");
    $query->execute(['id' => $_POST['leer_uno']]);
    
    if($query->rowCount()){
        $arqueo = $query->fetch(PDO::FETCH_OBJ);
        
        // Obtener denominaciones
        $queryDenom = $pdo->prepare("
            SELECT ad.*, d.valor, d.tipo
            FROM arqueo_caja_denominacion ad
            LEFT JOIN caja_denominacion d ON d.id_denominacion = ad.id_denominacion
            WHERE ad.id_arqueo = :id
            ORDER BY d.tipo DESC, d.valor DESC
        ");
        $queryDenom->execute(['id' => $_POST['leer_uno']]);
        $arqueo->denominaciones = $queryDenom->fetchAll(PDO::FETCH_OBJ);
        
        print_r(json_encode($arqueo));
    } else {
        echo '0';
    }
}

// Obtener denominaciones activas
if(isset($_POST['obtener_denominaciones'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT id_denominacion, valor, tipo
        FROM caja_denominacion
        WHERE estado = 'ACTIVO'
        ORDER BY tipo DESC, valor DESC
    ");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    } else {
        echo "0";
    }
}

// Obtener aperturas activas (abiertas)
if(isset($_POST['leer_aperturas_activas'])){
    $conexion = new DB();
    $filtro_usuario = getFiltroUsuario('a');
    $query = $conexion->conectar()->prepare("
        SELECT a.id_apertura_cierre, a.fecha_apertura, a.saldo_inicial, 
               c.descripcion AS caja, u.usuario
        FROM caja_apertura_cierre a
        LEFT JOIN caja c ON c.id_caja = a.id_caja
        LEFT JOIN usuario u ON u.id_usuario = a.id_usuario
        WHERE a.estado = 'ABIERTA' $filtro_usuario
        ORDER BY a.fecha_apertura DESC
    ");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    } else {
        echo '0';
    }
}

// Obtener total del sistema para una apertura
if(isset($_POST['obtener_total_sistema'])){
    $conexion = new DB();
    $pdo = $conexion->conectar();
    $idApertura = $_POST['obtener_total_sistema'];
    
    // Obtener saldo inicial
    $querySaldo = $pdo->prepare("SELECT saldo_inicial FROM caja_apertura_cierre WHERE id_apertura_cierre = :id");
    $querySaldo->execute(['id' => $idApertura]);
    $saldoInicial = $querySaldo->fetch(PDO::FETCH_OBJ)->saldo_inicial ?? 0;
    
    // Obtener total de cobranzas en efectivo
    $queryCobranzas = $pdo->prepare("
        SELECT COALESCE(SUM(monto), 0) AS total
        FROM cobranzas
        WHERE id_apertura_cierre = :id AND estado = 'COBRADO' AND tipo_pago = 'EFECTIVO'
    ");
    $queryCobranzas->execute(['id' => $idApertura]);
    $totalCobranzas = $queryCobranzas->fetch(PDO::FETCH_OBJ)->total ?? 0;
    
    // Obtener total de compras en efectivo (egresos)
    // Nota: la relación entre cabecera y detalle usa `id_compra` en este esquema
    $queryCompras = $pdo->prepare("
        SELECT COALESCE(SUM(cd.cantidad * cd.precio_unitario), 0) AS total
        FROM compra_cabecera cc
        INNER JOIN compra_detalle cd ON cd.id_compra = cc.id_compra
        WHERE cc.id_apertura_cierre = :id AND cc.estado = 'ACTIVO' AND cc.id_tipo_pago = 1
    ");
    $queryCompras->execute(['id' => $idApertura]);
    $totalCompras = $queryCompras->fetch(PDO::FETCH_OBJ)->total ?? 0;
    
    // Obtener total recaudado (salidas de efectivo)
    // Sumamos recaudaciones_depositar y, por compatibilidad, cualquier tabla `recaudaciones` si existe
    $totalRecaudadoDeposit = 0;
    $totalRecaudadoOther = 0;

    // recaudaciones_depositar
    $queryRecaudadoDep = $pdo->prepare("SELECT COALESCE(SUM(monto), 0) AS total FROM recaudaciones_depositar WHERE id_apertura_cierre = :id AND estado != 'ANULADO'");
    $queryRecaudadoDep->execute(['id' => $idApertura]);
    $totalRecaudadoDeposit = $queryRecaudadoDep->fetch(PDO::FETCH_OBJ)->total ?? 0;

    // Si existe tabla `recaudaciones`, sumar también (compatibilidad con esquemas antiguos)
    try {
        $colCheck = $pdo->query("SHOW TABLES LIKE 'recaudaciones'");
        if ($colCheck && $colCheck->rowCount() > 0) {
            $queryRecaudadoOtherQ = $pdo->prepare("SELECT COALESCE(SUM(monto), 0) AS total FROM recaudaciones WHERE id_apertura_cierre = :id AND estado != 'ANULADO'");
            $queryRecaudadoOtherQ->execute(['id' => $idApertura]);
            $totalRecaudadoOther = $queryRecaudadoOtherQ->fetch(PDO::FETCH_OBJ)->total ?? 0;
        }
    } catch (Exception $e) {
        error_log('Error comprobando tabla recaudaciones: ' . $e->getMessage());
    }

    $totalRecaudado = floatval($totalRecaudadoDeposit) + floatval($totalRecaudadoOther);
    
    // Total sistema = Saldo inicial + Cobranzas efectivo - Compras efectivo - Recaudado
    $totalSistema = floatval($saldoInicial) + floatval($totalCobranzas) - floatval($totalCompras) - floatval($totalRecaudado);
    
    echo json_encode([
        'saldo_inicial' => floatval($saldoInicial),
        'cobranzas_efectivo' => floatval($totalCobranzas),
        'compras_efectivo' => floatval($totalCompras),
        'total_recaudado' => floatval($totalRecaudado),
        'total_sistema' => $totalSistema
    ]);
}

// Guardar arqueo con denominaciones
if(isset($_POST['guardar'])){
    $json = json_decode($_POST['guardar'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();

    if(!isset($_SESSION['usuario']['id_usuario'])){
        echo 'Usuario no autenticado';
        exit;
    }

    $idUsuario = $_SESSION['usuario']['id_usuario'];

    try {
        $pdo->beginTransaction();

        // Insertar cabecera del arqueo
        $query = $pdo->prepare("INSERT INTO arqueo_caja (fecha, id_apertura_cierre, efectivo_contado, total_sistema, diferencia, observacion, id_usuario) VALUES (COALESCE(:fecha, NOW()), :id_apertura_cierre, :efectivo_contado, :total_sistema, :diferencia, :observacion, :id_usuario)");
        $query->execute([
            'fecha' => $json['fecha'] ?? null,
            'id_apertura_cierre' => $json['id_apertura_cierre'],
            'efectivo_contado' => $json['efectivo_contado'],
            'total_sistema' => $json['total_sistema'],
            'diferencia' => $json['diferencia'],
            'observacion' => $json['observacion'] ?? null,
            'id_usuario' => $idUsuario
        ]);

        // Obtener el ID del arqueo recién insertado
        $idArqueo = $pdo->lastInsertId();

        // Insertar denominaciones
        if (isset($json['denominaciones']) && is_array($json['denominaciones'])) {
            $queryDenom = $pdo->prepare("INSERT INTO arqueo_caja_denominacion (id_arqueo, id_denominacion, cantidad, subtotal) VALUES (:id_arqueo, :id_denominacion, :cantidad, :subtotal)");

            foreach ($json['denominaciones'] as $denom) {
                if (!empty($denom['cantidad']) && $denom['cantidad'] > 0) {
                    $queryDenom->execute([
                        'id_arqueo' => $idArqueo,
                        'id_denominacion' => $denom['id_denominacion'],
                        'cantidad' => $denom['cantidad'],
                        'subtotal' => $denom['subtotal']
                    ]);
                }
            }
        }

        $pdo->commit();
        echo '1';

    } catch (Exception $e) {
        $pdo->rollBack();
        echo 'Error: ' . $e->getMessage();
    }
}

// Actualizar arqueo con denominaciones
if(isset($_POST['actualizar'])){
    $json = json_decode($_POST['actualizar'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();
    
    $filtro_usuario = esAdmin() ? "" : " AND id_usuario = " . ($_SESSION['usuario']['id_usuario'] ?? 0);
    
    try {
        $pdo->beginTransaction();
        
        // Actualizar cabecera
        $query = $pdo->prepare("
            UPDATE arqueo_caja 
            SET fecha = COALESCE(:fecha, fecha),
                id_apertura_cierre = :id_apertura_cierre,
                efectivo_contado = :efectivo_contado,
                total_sistema = :total_sistema,
                diferencia = :diferencia,
                observacion = :observacion
            WHERE id_arqueo = :id $filtro_usuario
        ");
        $query->execute([
            'fecha' => $json['fecha'] ?? null,
            'id_apertura_cierre' => $json['id_apertura_cierre'],
            'efectivo_contado' => $json['efectivo_contado'],
            'total_sistema' => $json['total_sistema'],
            'diferencia' => $json['diferencia'],
            'observacion' => $json['observacion'] ?? null,
            'id' => $json['id']
        ]);
        
        // Eliminar denominaciones existentes
        $queryDelete = $pdo->prepare("DELETE FROM arqueo_caja_denominacion WHERE id_arqueo = :id");
        $queryDelete->execute(['id' => $json['id']]);
        
        // Insertar nuevas denominaciones
        if (isset($json['denominaciones']) && is_array($json['denominaciones'])) {
            $queryDenom = $pdo->prepare("INSERT INTO arqueo_caja_denominacion (id_arqueo, id_denominacion, cantidad, subtotal) VALUES (:id_arqueo, :id_denominacion, :cantidad, :subtotal)");
            
            foreach ($json['denominaciones'] as $denom) {
                if ($denom['cantidad'] > 0) {
                    $queryDenom->execute([
                        'id_arqueo' => $json['id'],
                        'id_denominacion' => $denom['id_denominacion'],
                        'cantidad' => $denom['cantidad'],
                        'subtotal' => $denom['subtotal']
                    ]);
                }
            }
        }
        
        $pdo->commit();
        echo '1';
        
    } catch (Exception $e) {
        $pdo->rollBack();
        echo 'Error: ' . $e->getMessage();
    }
}

// Eliminar arqueo
if(isset($_POST['eliminar'])){
    $conexion = new DB();
    $pdo = $conexion->conectar();
    $filtro_usuario = esAdmin() ? "" : " AND id_usuario = " . ($_SESSION['usuario']['id_usuario'] ?? 0);
    
    try {
        // Las denominaciones se eliminan automáticamente por CASCADE
        $query = $pdo->prepare("DELETE FROM arqueo_caja WHERE id_arqueo = :id $filtro_usuario");
        $query->execute(['id' => $_POST['eliminar']]);
        echo '1';
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

// Obtener último ID
if(isset($_POST['dameUltimoId'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT MAX(id_arqueo) AS id FROM arqueo_caja");
    $query->execute();
    $r = $query->fetch(PDO::FETCH_OBJ);
    echo $r ? $r->id : "0";
}
?>
