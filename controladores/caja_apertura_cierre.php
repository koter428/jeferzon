<?php
session_start();
require_once '../conexion/db.php';

// Función helper para determinar si es admin
function esAdmin() {
    return isset($_SESSION['usuario']['id_permiso']) && $_SESSION['usuario']['id_permiso'] == 1;
}

// Función helper para obtener filtro de usuario
function getFiltroUsuario() {
    // Si no hay usuario logueado, mostrar todos los registros (para debugging)
    if (!isset($_SESSION['usuario']['id_usuario'])) {
        return ""; // Mostrar todo si no hay sesión
    }

    if (esAdmin()) {
        return ""; // Admin ve todo
    } else {
        $id_usuario = $_SESSION['usuario']['id_usuario'];
        return " AND a.id_usuario = $id_usuario"; // Usuario normal solo ve sus registros
    }
}

if(isset($_POST['leer'])){
    $conexion = new DB();
    $filtro_usuario = getFiltroUsuario();
    $query = $conexion->conectar()->prepare("SELECT a.*, c.descripcion AS caja, u.usuario AS usuario FROM caja_apertura_cierre a LEFT JOIN caja c ON c.id_caja=a.id_caja LEFT JOIN usuario u ON u.id_usuario=a.id_usuario WHERE 1=1 $filtro_usuario ORDER BY a.id_apertura_cierre DESC");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_activo'])){
    $conexion = new DB();
    $filtro_usuario = getFiltroUsuario();
    $query = $conexion->conectar()->prepare("SELECT a.*, c.descripcion AS caja, u.usuario AS usuario FROM caja_apertura_cierre a LEFT JOIN caja c ON c.id_caja=a.id_caja LEFT JOIN usuario u ON u.id_usuario=a.id_usuario WHERE a.estado='ABIERTA' $filtro_usuario ORDER BY a.id_apertura_cierre DESC");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo '0';
    }
}

if(isset($_POST['guardar'])){
    $json = json_decode($_POST['guardar'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();

    if(!isset($_SESSION['usuario']['id_usuario'])){
        echo 'Usuario no autenticado';
        exit;
    }
    $json['id_usuario'] = $_SESSION['usuario']['id_usuario'];

    // Verificar si el usuario ya tiene una caja abierta
    $queryCheck = $pdo->prepare("SELECT COUNT(*) as cajas_abiertas FROM caja_apertura_cierre WHERE id_usuario = :id_usuario AND estado = 'ABIERTA'");
    $queryCheck->execute(['id_usuario' => $json['id_usuario']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);

    if($result['cajas_abiertas'] > 0){
        echo 'Ya tienes una caja abierta. Debes cerrar la caja actual antes de abrir una nueva.';
        exit;
    }

    // fecha_apertura opcional: si no viene, usar NOW() en la consulta
    try {
        $query = $pdo->prepare("INSERT INTO caja_apertura_cierre(id_caja, fecha_apertura, saldo_inicial, estado, observacion, id_usuario) VALUES(:id_caja, COALESCE(:fecha_apertura, NOW()), :saldo_inicial, :estado, :observacion, :id_usuario)");
        $params = [
            'id_caja' => $json['id_caja'],
            'fecha_apertura' => $json['fecha_apertura'] ?? null,
            'saldo_inicial' => $json['saldo_inicial'],
            'estado' => $json['estado'] ?? 'ABIERTA',
            'observacion' => $json['observacion'] ?? null,
            'id_usuario' => $json['id_usuario']
        ];
        $query->execute($params);
        if($query->rowCount() > 0){
            echo '1';
        } else {
            echo '0';
        }
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

if(isset($_POST['dameUltimoId'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT MAX(id_apertura_cierre) AS id FROM caja_apertura_cierre");
    $query->execute();
    $r = $query->fetch(PDO::FETCH_OBJ);
    echo $r ? $r->id : "0";
}

if(isset($_POST['leer_uno'])){
    $conexion = new DB();
    $filtro_usuario = getFiltroUsuario();
    $query = $conexion->conectar()->prepare("SELECT a.*, c.descripcion AS caja, u.usuario AS usuario FROM caja_apertura_cierre a LEFT JOIN caja c ON c.id_caja=a.id_caja LEFT JOIN usuario u ON u.id_usuario=a.id_usuario WHERE a.id_apertura_cierre=:id $filtro_usuario");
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
    $pdo = $conexion->conectar();

    // Verificar permisos: solo admin puede actualizar cualquier registro, usuarios normales solo los suyos
    $filtro_usuario = esAdmin() ? "" : " AND id_usuario = " . (isset($_SESSION['usuario']['id_usuario']) ? $_SESSION['usuario']['id_usuario'] : 0);

    try {
        $query = $pdo->prepare("UPDATE caja_apertura_cierre SET id_caja=:id_caja, fecha_apertura=COALESCE(:fecha_apertura, fecha_apertura), saldo_inicial=:saldo_inicial, observacion=:observacion WHERE id_apertura_cierre=:id $filtro_usuario");
        $params = [
            'id_caja' => $json['id_caja'],
            'fecha_apertura' => $json['fecha_apertura'] ?? null,
            'saldo_inicial' => $json['saldo_inicial'],
            'observacion' => $json['observacion'] ?? null,
            'id' => $json['id']
        ];
        if($query->execute($params)){
            echo '1';
        } else {
            echo '0';
        }
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

if(isset($_POST['cerrar'])){
    $json = json_decode($_POST['cerrar'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();

    // Verificar permisos: solo admin puede cerrar cualquier registro, usuarios normales solo los suyos
    $filtro_usuario = esAdmin() ? "" : " AND id_usuario = " . (isset($_SESSION['usuario']['id_usuario']) ? $_SESSION['usuario']['id_usuario'] : 0);

    try{
        $query = $pdo->prepare("UPDATE caja_apertura_cierre SET fecha_cierre = COALESCE(:fecha_cierre, NOW()), saldo_final = :saldo_final, estado = 'CERRADA' WHERE id_apertura_cierre = :id $filtro_usuario");
        $params = [
            'fecha_cierre' => $json['fecha_cierre'] ?? null,
            'saldo_final' => $json['saldo_final'],
            'id' => $json['id']
        ];
        if($query->execute($params)){
            echo '1';
        } else {
            echo '0';
        }
    } catch(Exception $e){
        echo 'Error: ' . $e->getMessage();
    }
}

if(isset($_POST['anular'])){
    $conexion = new DB();
    // Verificar permisos: solo admin puede anular cualquier registro, usuarios normales solo los suyos
    $filtro_usuario = esAdmin() ? "" : " AND id_usuario = " . (isset($_SESSION['usuario']['id_usuario']) ? $_SESSION['usuario']['id_usuario'] : 0);

    $query = $conexion->conectar()->prepare("UPDATE caja_apertura_cierre SET estado='ANULADA' WHERE id_apertura_cierre=:id $filtro_usuario");
    $query->execute(['id'=>$_POST['anular']]);
}

if(isset($_POST['eliminar'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("DELETE FROM caja_apertura_cierre WHERE id_apertura_cierre=:id");
    $query->execute(['id'=>$_POST['eliminar']]);
}

if(isset($_POST['verificar_caja_abierta'])){
    if(!isset($_SESSION['usuario']['id_usuario'])){
        echo '0';
        exit;
    }

    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT COUNT(*) as cajas_abiertas FROM caja_apertura_cierre WHERE id_usuario = :id_usuario AND estado = 'ABIERTA'");
    $query->execute(['id_usuario' => $_SESSION['usuario']['id_usuario']]);
    $result = $query->fetch(PDO::FETCH_ASSOC);

    echo ($result['cajas_abiertas'] > 0) ? '1' : '0';
}

if(isset($_POST['obtener_tipos_pago'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT id_tipo_pago, descripcion FROM tipo_pago WHERE estado = 'ACTIVO' ORDER BY descripcion");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['compras_totales'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT
SUM(cd.cantidad * cd.precio_unitario) AS total
FROM compra_cabecera cc
JOIN compra_detalle cd
ON cd.id_compra =  cc.id_compra
WHERE cc.id_apertura_cierre = :id_apertura_cierre AND cc.id_tipo_pago = 1");
    $query->execute(['id_apertura_cierre' => $_POST['compras_totales']]);
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['cobranzas_detalle'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT
        c.id_cobranza,
        c.fecha as fecha_cobranza,
        c.monto as monto_cobrado,
        c.tipo_pago,
        c.referencia,
        c.estado,
        fc.nro_factura as numero_factura,
        CONCAT(p.nombre, ' ', p.apellido) as cliente,
        c.id_apertura_cierre
    FROM cobranzas c
    LEFT JOIN factura_cabecera fc ON fc.id_factura_cabecera = c.id_factura
    LEFT JOIN cliente cl ON cl.id_cliente = fc.id_cliente
    LEFT JOIN persona p ON p.id_persona = cl.id_persona
    WHERE c.id_apertura_cierre = :id_apertura_cierre
    ORDER BY c.fecha DESC");
    $query->execute(['id_apertura_cierre' => $_POST['cobranzas_detalle']]);
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

// Obtener totales de cobranzas agrupados por tipo de pago
if(isset($_POST['cobranzas_totales_por_tipo'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT
        tipo_pago,
        SUM(monto) as total
    FROM cobranzas
    WHERE id_apertura_cierre = :id_apertura_cierre AND estado = 'COBRADO'
    GROUP BY tipo_pago");
    $query->execute(['id_apertura_cierre' => $_POST['cobranzas_totales_por_tipo']]);
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

// Resumen para reporte de apertura/cierre
if(isset($_POST['reporte_resumen'])){
    $conexion = new DB();
    $pdo = $conexion->conectar();
    $idApertura = $_POST['reporte_resumen'];

    // Saldo inicial
    $querySaldo = $pdo->prepare("SELECT saldo_inicial FROM caja_apertura_cierre WHERE id_apertura_cierre = :id");
    $querySaldo->execute(['id' => $idApertura]);
    $saldoInicial = $querySaldo->fetch(PDO::FETCH_OBJ)->saldo_inicial ?? 0;

    // Cobranzas (total y efectivo)
    $queryCobranzasTotal = $pdo->prepare("
        SELECT COALESCE(SUM(monto), 0) AS total, COUNT(*) AS cantidad
        FROM cobranzas
        WHERE id_apertura_cierre = :id AND estado = 'COBRADO'
    ");
    $queryCobranzasTotal->execute(['id' => $idApertura]);
    $cobranzasTotal = $queryCobranzasTotal->fetch(PDO::FETCH_OBJ);

    $queryCobranzasEfe = $pdo->prepare("
        SELECT COALESCE(SUM(monto), 0) AS total
        FROM cobranzas
        WHERE id_apertura_cierre = :id AND estado = 'COBRADO' AND tipo_pago = 'EFECTIVO'
    ");
    $queryCobranzasEfe->execute(['id' => $idApertura]);
    $cobranzasEfectivo = $queryCobranzasEfe->fetch(PDO::FETCH_OBJ)->total ?? 0;

    // Totales por tipo de pago
    $queryCobranzasTipo = $pdo->prepare("
        SELECT tipo_pago, COALESCE(SUM(monto), 0) AS total
        FROM cobranzas
        WHERE id_apertura_cierre = :id AND estado = 'COBRADO'
        GROUP BY tipo_pago
    ");
    $queryCobranzasTipo->execute(['id' => $idApertura]);
    $cobranzasPorTipo = $queryCobranzasTipo->rowCount() ? $queryCobranzasTipo->fetchAll(PDO::FETCH_OBJ) : [];

    // Compras en efectivo (egresos)
    $queryCompras = $pdo->prepare("
        SELECT COALESCE(SUM(cd.cantidad * cd.precio_unitario), 0) AS total, COUNT(DISTINCT cc.id_compra) AS cantidad
        FROM compra_cabecera cc
        INNER JOIN compra_detalle cd ON cd.id_compra = cc.id_compra
        WHERE cc.id_apertura_cierre = :id AND cc.estado = 'ACTIVO' AND cc.id_tipo_pago = 1
    ");
    $queryCompras->execute(['id' => $idApertura]);
    $compras = $queryCompras->fetch(PDO::FETCH_OBJ);

    // Recaudaciones (salidas de efectivo)
    $totalRecaudadoDeposit = 0;
    $totalRecaudadoOther = 0;
    $cantidadRecaudadoDeposit = 0;
    $cantidadRecaudadoOther = 0;

    $queryRecaudadoDep = $pdo->prepare("
        SELECT COALESCE(SUM(monto), 0) AS total, COUNT(*) AS cantidad
        FROM recaudaciones_depositar
        WHERE id_apertura_cierre = :id AND estado != 'ANULADO'
    ");
    $queryRecaudadoDep->execute(['id' => $idApertura]);
    $recaudadoDep = $queryRecaudadoDep->fetch(PDO::FETCH_OBJ);
    $totalRecaudadoDeposit = $recaudadoDep->total ?? 0;
    $cantidadRecaudadoDeposit = $recaudadoDep->cantidad ?? 0;

    try {
        $colCheck = $pdo->query("SHOW TABLES LIKE 'recaudaciones'");
        if ($colCheck && $colCheck->rowCount() > 0) {
            $queryRecaudadoOtherQ = $pdo->prepare("
                SELECT COALESCE(SUM(monto), 0) AS total, COUNT(*) AS cantidad
                FROM recaudaciones
                WHERE id_apertura_cierre = :id AND estado != 'ANULADO'
            ");
            $queryRecaudadoOtherQ->execute(['id' => $idApertura]);
            $recaudadoOther = $queryRecaudadoOtherQ->fetch(PDO::FETCH_OBJ);
            $totalRecaudadoOther = $recaudadoOther->total ?? 0;
            $cantidadRecaudadoOther = $recaudadoOther->cantidad ?? 0;
        }
    } catch (Exception $e) {
        error_log('Error comprobando tabla recaudaciones: ' . $e->getMessage());
    }

    $totalRecaudado = floatval($totalRecaudadoDeposit) + floatval($totalRecaudadoOther);
    $cantidadRecaudado = intval($cantidadRecaudadoDeposit) + intval($cantidadRecaudadoOther);

    // Saldo total (efectivo)
    $saldoTotal = floatval($saldoInicial) + floatval($cobranzasEfectivo) - floatval($compras->total ?? 0) - floatval($totalRecaudado);

    echo json_encode([
        'saldo_inicial' => floatval($saldoInicial),
        'cobranzas_total' => floatval($cobranzasTotal->total ?? 0),
        'cobranzas_cantidad' => intval($cobranzasTotal->cantidad ?? 0),
        'cobranzas_efectivo' => floatval($cobranzasEfectivo),
        'cobranzas_por_tipo' => $cobranzasPorTipo,
        'compras_total' => floatval($compras->total ?? 0),
        'compras_cantidad' => intval($compras->cantidad ?? 0),
        'recaudaciones_total' => floatval($totalRecaudado),
        'recaudaciones_cantidad' => intval($cantidadRecaudado),
        'saldo_total' => floatval($saldoTotal)
    ]);
}

?>
