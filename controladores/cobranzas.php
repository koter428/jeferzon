<?php
session_start();
require_once '../conexion/db.php';

// Obtener apertura activa para el usuario actual
if(isset($_POST['obtener_apertura_activa'])){
    $conexion = new DB();
    $pdo = $conexion->conectar();

    // Obtener el usuario actual de la sesión
    if(!isset($_SESSION['usuario']['id_usuario'])){
        echo json_encode(['error' => 'Usuario no autenticado']);
        exit;
    }

    $id_usuario = $_SESSION['usuario']['id_usuario'];

    // Buscar apertura activa del usuario actual
    $query = $pdo->prepare("
        SELECT cac.id_apertura_cierre, cac.id_caja, c.descripcion as caja_descripcion
        FROM caja_apertura_cierre cac
        JOIN caja c ON c.id_caja = cac.id_caja
        WHERE cac.id_usuario = :id_usuario AND cac.estado = 'ABIERTA'
        ORDER BY cac.id_apertura_cierre DESC
        LIMIT 1
    ");
    $query->execute(['id_usuario' => $id_usuario]);
    $apertura = $query->fetch(PDO::FETCH_ASSOC);

    if($apertura){
        echo json_encode($apertura);
    } else {
        echo '0';
    }
}

// Leer todas las cobranzas
if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT 
            c.id_cobranza, 
            c.fecha, 
            fc.nro_factura, 
            CONCAT(p.nombre, ' ', p.apellido) as cliente,
            c.monto, 
            c.tipo_pago, 
            c.referencia,
            c.estado,
            fc.id_factura_cabecera
        FROM cobranzas c
        JOIN factura_cabecera fc ON fc.id_factura_cabecera = c.id_factura
        JOIN cliente cl ON cl.id_cliente = fc.id_cliente
        JOIN persona p ON p.id_persona = cl.id_persona
        ORDER BY c.fecha DESC
    ");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    } else {
        echo "0";
    }
}

// Leer facturas pendientes de pago por tipo
if(isset($_POST['leer_facturas_pendientes'])){
    $tipo = isset($_POST['tipo']) ? $_POST['tipo'] : 'CONTADO'; // default CONTADO
    $estado = 'PENDIENTE'; // Estado para facturas pendientes es PENDIENTE para ambos tipos
    $conexion = new DB();
    $pdo = $conexion->conectar();
    $sql = "
        SELECT
            fc.id_factura_cabecera,
            fc.nro_factura,
            fc.fecha,
            fc.condicion,
            CONCAT(p.nombre, ' ', p.apellido) as cliente,
            lv.total_factura,
            COALESCE(SUM(CASE WHEN c.estado='COBRADO' THEN c.monto ELSE 0 END), 0) as total_cobrado,
            (lv.total_factura - COALESCE(SUM(CASE WHEN c.estado='COBRADO' THEN c.monto ELSE 0 END), 0)) as pendiente
        FROM factura_cabecera fc
        JOIN cliente cl ON cl.id_cliente = fc.id_cliente
        JOIN persona p ON p.id_persona = cl.id_persona
        JOIN libro_venta lv ON lv.id_factura_cabecera = fc.id_factura_cabecera
        LEFT JOIN cobranzas c ON c.id_factura = fc.id_factura_cabecera
        WHERE fc.condicion = :tipo AND fc.estado = :estado
        GROUP BY fc.id_factura_cabecera, fc.nro_factura, fc.fecha, fc.condicion, p.nombre, p.apellido, lv.total_factura
        HAVING (lv.total_factura - COALESCE(SUM(CASE WHEN c.estado='COBRADO' THEN c.monto ELSE 0 END),0)) > 0
        ORDER BY fc.fecha DESC
    ";
    try {
        $query = $pdo->prepare($sql);
        $query->execute(['tipo' => $tipo, 'estado' => $estado]);
        if($query->rowCount()){
            print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
        } else {
            echo "0";
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Leer cuotas pendientes de cuentas a recibir (para tipo CREDITO)
if(isset($_POST['leer_cuotas_pendientes'])){
    $conexion = new DB();
    $pdo = $conexion->conectar();
    $sql = "
        SELECT
            crd.id_cuenta_recibir_detalle,
            crd.id_cuenta_recibir,
            crd.cuota_num,
            crd.fecha_vencimiento,
            crd.monto,
            crd.estado,
            fc.id_factura_cabecera,
            fc.nro_factura,
            fc.fecha as fecha_factura,
            CONCAT(p.nombre, ' ', p.apellido) as cliente,
            crc.total as total_cuenta,
            crc.numero_cuotas,
            crc.frecuencia
        FROM cuenta_recibir_detalle crd
        JOIN cuenta_recibir_cabecera crc ON crc.id_cuenta_recibir = crd.id_cuenta_recibir
        JOIN factura_cabecera fc ON fc.id_factura_cabecera = crc.id_factura_cabecera
        JOIN cliente cl ON cl.id_cliente = fc.id_cliente
        JOIN persona p ON p.id_persona = cl.id_persona
        WHERE crd.estado = 'PENDIENTE'
        ORDER BY fc.fecha DESC, crd.fecha_vencimiento ASC, crd.cuota_num ASC
    ";
    try {
        $query = $pdo->prepare($sql);
        $query->execute();
        if($query->rowCount()){
            print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
        } else {
            echo "0";
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Leer una cobranza específica
if(isset($_POST['leer_uno'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT 
            c.*, 
            fc.nro_factura,
            CONCAT(p.nombre, ' ', p.apellido) as cliente
        FROM cobranzas c
        JOIN factura_cabecera fc ON fc.id_factura_cabecera = c.id_factura
        JOIN cliente cl ON cl.id_cliente = fc.id_cliente
        JOIN persona p ON p.id_persona = cl.id_persona
        WHERE c.id_cobranza = :id
    ");
    $query->execute(['id' => $_POST['leer_uno']]);
    if($query->rowCount()){
        print_r(json_encode($query->fetch(PDO::FETCH_OBJ)));
    } else {
        echo '0';
    }
}

// Guardar cobranza
if(isset($_POST['guardar'])){
    $json = json_decode($_POST['guardar'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();
    try {
        $pdo->beginTransaction();
        
        $id_factura = isset($json['id_factura']) ? $json['id_factura'] : null;
        $id_apertura_cierre = isset($json['id_apertura_cierre']) ? $json['id_apertura_cierre'] : null;
        
        if (isset($json['formas_pago']) && is_array($json['formas_pago'])) {
            // Múltiples formas de pago
            foreach ($json['formas_pago'] as $forma) {
                $query = $pdo->prepare("
                    INSERT INTO cobranzas(id_factura, monto, tipo_pago, referencia, tarjeta_tipo, cheque_tipo, cheque_vencimiento, estado, id_apertura_cierre)
                    VALUES(:id_factura, :monto, :tipo_pago, :referencia, :tarjeta_tipo, :cheque_tipo, :cheque_vencimiento, :estado, :id_apertura_cierre)
                ");
                $params = [
                    'id_factura' => $id_factura,
                    'monto' => floatval($forma['monto']),
                    'tipo_pago' => $forma['tipo_pago'],
                    'referencia' => isset($forma['referencia']) ? $forma['referencia'] : null,
                    'tarjeta_tipo' => (isset($forma['tipo_pago']) && $forma['tipo_pago'] === 'TARJETA') ? ($forma['tarjeta_tipo'] ?? null) : null,
                    'cheque_tipo' => (isset($forma['tipo_pago']) && $forma['tipo_pago'] === 'CHEQUE') ? ($forma['cheque_tipo'] ?? null) : null,
                    'cheque_vencimiento' => (isset($forma['tipo_pago']) && $forma['tipo_pago'] === 'CHEQUE') ? ($forma['cheque_vencimiento'] ?? null) : null,
                    'estado' => 'COBRADO',
                    'id_apertura_cierre' => $id_apertura_cierre
                ];
                $query->execute($params);
            }
        } else {
            // Forma única (compatibilidad)
            $query = $pdo->prepare("
                INSERT INTO cobranzas(id_factura, monto, tipo_pago, referencia, tarjeta_tipo, cheque_tipo, cheque_vencimiento, estado, id_apertura_cierre)
                VALUES(:id_factura, :monto, :tipo_pago, :referencia, :tarjeta_tipo, :cheque_tipo, :cheque_vencimiento, :estado, :id_apertura_cierre)
            ");
            $params = [
                'id_factura' => $id_factura,
                'monto' => isset($json['monto']) ? floatval($json['monto']) : 0,
                'tipo_pago' => isset($json['tipo_pago']) ? $json['tipo_pago'] : 'EFECTIVO',
                'referencia' => isset($json['referencia']) ? $json['referencia'] : null,
                'tarjeta_tipo' => (isset($json['tipo_pago']) && $json['tipo_pago'] === 'TARJETA') ? ($json['tarjeta_tipo'] ?? null) : null,
                'cheque_tipo' => (isset($json['tipo_pago']) && $json['tipo_pago'] === 'CHEQUE') ? ($json['cheque_tipo'] ?? null) : null,
                'cheque_vencimiento' => (isset($json['tipo_pago']) && $json['tipo_pago'] === 'CHEQUE') ? ($json['cheque_vencimiento'] ?? null) : null,
                'estado' => 'COBRADO',
                'id_apertura_cierre' => $id_apertura_cierre
            ];
            $query->execute($params);
        }
        
        // Verificar si la factura está completamente cobrada para CONTADO
        // Obtener la condición de la factura
        $query_condicion = $pdo->prepare("
            SELECT fc.condicion
            FROM factura_cabecera fc
            WHERE fc.id_factura_cabecera = :id_factura
        ");
        $query_condicion->execute(['id_factura' => $id_factura]);
        $condicion = $query_condicion->fetchColumn();
        
        if ($condicion === 'CONTADO') {
            // Obtener el total de la factura
            $query_total = $pdo->prepare("
                SELECT lv.total_factura
                FROM libro_venta lv
                WHERE lv.id_factura_cabecera = :id_factura
            ");
            $query_total->execute(['id_factura' => $id_factura]);
            $total_factura = $query_total->fetchColumn();
            
            // Obtener el total cobrado
            $query_cobrado = $pdo->prepare("
                SELECT COALESCE(SUM(c.monto), 0) as total_cobrado
                FROM cobranzas c
                WHERE c.id_factura = :id_factura AND c.estado = 'COBRADO'
            ");
            $query_cobrado->execute(['id_factura' => $id_factura]);
            $total_cobrado = $query_cobrado->fetchColumn();
            
            // Si el total cobrado es mayor o igual al total de la factura, marcar como COBRADO
            if ($total_cobrado >= $total_factura) {
                $query_update_factura = $pdo->prepare("
                    UPDATE factura_cabecera
                    SET estado = 'COBRADO'
                    WHERE id_factura_cabecera = :id_factura
                ");
                $query_update_factura->execute(['id_factura' => $id_factura]);
            }
        }
        
        $pdo->commit();
        echo '1';
    } catch (Exception $e) {
        $pdo->rollBack();
        echo 'Error: ' . $e->getMessage();
    }
}

// Guardar pago de cuota (para tipo CREDITO)
if(isset($_POST['guardar_cuota'])){
    $json = json_decode($_POST['guardar_cuota'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();
    try {
        $pdo->beginTransaction();

        $id_cuota_detalle = isset($json['id_cuota_detalle']) ? $json['id_cuota_detalle'] : null;
        $id_apertura_cierre = isset($json['id_apertura_cierre']) ? $json['id_apertura_cierre'] : null;

        // Obtener información de la cuota y factura
        $query_cuota = $pdo->prepare("
            SELECT crd.*, crc.id_factura_cabecera
            FROM cuenta_recibir_detalle crd
            JOIN cuenta_recibir_cabecera crc ON crc.id_cuenta_recibir = crd.id_cuenta_recibir
            WHERE crd.id_cuenta_recibir_detalle = :id_cuota
        ");
        $query_cuota->execute(['id_cuota' => $id_cuota_detalle]);
        $cuota = $query_cuota->fetch(PDO::FETCH_ASSOC);

        if (!$cuota) {
            throw new Exception('Cuota no encontrada');
        }

        $id_factura = $cuota['id_factura_cabecera'];
        $monto_cuota = $cuota['monto'];

        // Calcular total pagado
        $total_pagado = 0;
        if (isset($json['formas_pago']) && is_array($json['formas_pago'])) {
            foreach ($json['formas_pago'] as $forma) {
                $total_pagado += floatval($forma['monto']);
            }
        } else {
            $total_pagado = isset($json['monto']) ? floatval($json['monto']) : 0;
        }

        // Insertar registros de cobranza
        if (isset($json['formas_pago']) && is_array($json['formas_pago'])) {
            // Múltiples formas de pago
            foreach ($json['formas_pago'] as $forma) {
                $query = $pdo->prepare("
                    INSERT INTO cobranzas(id_factura, monto, tipo_pago, referencia, tarjeta_tipo, cheque_tipo, cheque_vencimiento, estado, id_apertura_cierre)
                    VALUES(:id_factura, :monto, :tipo_pago, :referencia, :tarjeta_tipo, :cheque_tipo, :cheque_vencimiento, :estado, :id_apertura_cierre)
                ");
                $params = [
                    'id_factura' => $id_factura,
                    'monto' => floatval($forma['monto']),
                    'tipo_pago' => $forma['tipo_pago'],
                    'referencia' => isset($forma['referencia']) ? $forma['referencia'] : null,
                    'tarjeta_tipo' => (isset($forma['tipo_pago']) && $forma['tipo_pago'] === 'TARJETA') ? ($forma['tarjeta_tipo'] ?? null) : null,
                    'cheque_tipo' => (isset($forma['tipo_pago']) && $forma['tipo_pago'] === 'CHEQUE') ? ($forma['cheque_tipo'] ?? null) : null,
                    'cheque_vencimiento' => (isset($forma['tipo_pago']) && $forma['tipo_pago'] === 'CHEQUE') ? ($forma['cheque_vencimiento'] ?? null) : null,
                    'estado' => 'COBRADO',
                    'id_apertura_cierre' => $id_apertura_cierre
                ];
                $query->execute($params);
            }
        } else {
            // Forma única (compatibilidad)
            $query = $pdo->prepare("
                INSERT INTO cobranzas(id_factura, monto, tipo_pago, referencia, tarjeta_tipo, cheque_tipo, cheque_vencimiento, estado, id_apertura_cierre)
                VALUES(:id_factura, :monto, :tipo_pago, :referencia, :tarjeta_tipo, :cheque_tipo, :cheque_vencimiento, :estado, :id_apertura_cierre)
            ");
            $params = [
                'id_factura' => $id_factura,
                'monto' => isset($json['monto']) ? floatval($json['monto']) : 0,
                'tipo_pago' => isset($json['tipo_pago']) ? $json['tipo_pago'] : 'EFECTIVO',
                'referencia' => isset($json['referencia']) ? $json['referencia'] : null,
                'tarjeta_tipo' => (isset($json['tipo_pago']) && $json['tipo_pago'] === 'TARJETA') ? ($json['tarjeta_tipo'] ?? null) : null,
                'cheque_tipo' => (isset($json['tipo_pago']) && $json['tipo_pago'] === 'CHEQUE') ? ($json['cheque_tipo'] ?? null) : null,
                'cheque_vencimiento' => (isset($json['tipo_pago']) && $json['tipo_pago'] === 'CHEQUE') ? ($json['cheque_vencimiento'] ?? null) : null,
                'estado' => 'COBRADO',
                'id_apertura_cierre' => $id_apertura_cierre
            ];
            $query->execute($params);
        }

        // Determinar si el pago es total o parcial
        if ($total_pagado >= $monto_cuota) {
            // Pago total - marcar cuota como PAGADO
            $query_update_cuota = $pdo->prepare("
                UPDATE cuenta_recibir_detalle
                SET estado = 'PAGADO', pago_id = LAST_INSERT_ID()
                WHERE id_cuenta_recibir_detalle = :id_cuota
            ");
            $query_update_cuota->execute(['id_cuota' => $id_cuota_detalle]);
        } else {
            // Pago parcial - crear nuevo registro con saldo pendiente
            $saldo_pendiente = $monto_cuota - $total_pagado;
            
            // Marcar la cuota original como PAGADO (ya que se pagó parcialmente)
            $query_update_cuota = $pdo->prepare("
                UPDATE cuenta_recibir_detalle
                SET estado = 'PAGADO', pago_id = LAST_INSERT_ID()
                WHERE id_cuenta_recibir_detalle = :id_cuota
            ");
            $query_update_cuota->execute(['id_cuota' => $id_cuota_detalle]);
            
            // Crear nuevo registro con el saldo pendiente
            $query_nueva_cuota = $pdo->prepare("
                INSERT INTO cuenta_recibir_detalle (
                    id_cuenta_recibir, 
                    nro_cuota, 
                    fecha_vencimiento, 
                    monto, 
                    estado, 
                    descripcion
                ) 
                SELECT 
                    id_cuenta_recibir, 
                    nro_cuota, 
                    DATE_ADD(fecha_vencimiento, INTERVAL 30 DAY), 
                    :saldo_pendiente, 
                    'PENDIENTE', 
                    CONCAT('Saldo pendiente cuota ', nro_cuota)
                FROM cuenta_recibir_detalle 
                WHERE id_cuenta_recibir_detalle = :id_cuota
            ");
            $query_nueva_cuota->execute([
                'saldo_pendiente' => $saldo_pendiente,
                'id_cuota' => $id_cuota_detalle
            ]);
        }

        // Verificar si todas las cuotas están pagadas para marcar la factura como COBRADO
        $query_check_cuotas = $pdo->prepare("
            SELECT COUNT(*) as cuotas_pendientes
            FROM cuenta_recibir_detalle crd
            JOIN cuenta_recibir_cabecera crc ON crc.id_cuenta_recibir = crd.id_cuenta_recibir
            WHERE crc.id_factura_cabecera = :id_factura AND crd.estado = 'PENDIENTE'
        ");
        $query_check_cuotas->execute(['id_factura' => $id_factura]);
        $cuotas_pendientes = $query_check_cuotas->fetchColumn();
        
        // Si no hay cuotas pendientes, marcar la factura como COBRADO
        if ($cuotas_pendientes == 0) {
            $query_update_factura = $pdo->prepare("
                UPDATE factura_cabecera
                SET estado = 'COBRADO'
                WHERE id_factura_cabecera = :id_factura
            ");
            $query_update_factura->execute(['id_factura' => $id_factura]);
        }

        $pdo->commit();
        echo '1';
    } catch (Exception $e) {
        $pdo->rollBack();
        echo 'Error: ' . $e->getMessage();
    }
}

// Actualizar cobranza
if(isset($_POST['actualizar'])){
    $json = json_decode($_POST['actualizar'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();
    try {
        $query = $pdo->prepare("
            UPDATE cobranzas 
            SET monto=:monto, tipo_pago=:tipo_pago, referencia=:referencia, tarjeta_tipo=:tarjeta_tipo, cheque_tipo=:cheque_tipo, cheque_vencimiento=:cheque_vencimiento, id_apertura_cierre=:id_apertura_cierre
            WHERE id_cobranza=:id
        ");
        $params = [
            'monto' => isset($json['monto']) ? floatval($json['monto']) : 0,
            'tipo_pago' => isset($json['tipo_pago']) ? $json['tipo_pago'] : 'EFECTIVO',
            'referencia' => isset($json['referencia']) ? $json['referencia'] : null,
            'tarjeta_tipo' => (isset($json['tipo_pago']) && $json['tipo_pago'] === 'TARJETA') ? ($json['tarjeta_tipo'] ?? null) : null,
            'cheque_tipo' => (isset($json['tipo_pago']) && $json['tipo_pago'] === 'CHEQUE') ? ($json['cheque_tipo'] ?? null) : null,
            'cheque_vencimiento' => (isset($json['tipo_pago']) && $json['tipo_pago'] === 'CHEQUE') ? ($json['cheque_vencimiento'] ?? null) : null,
            'id_apertura_cierre' => isset($json['id_apertura_cierre']) ? $json['id_apertura_cierre'] : null,
            'id' => isset($json['id']) ? $json['id'] : null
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

// Anular cobranza
if(isset($_POST['anular'])){
    $conexion = new DB();
    $pdo = $conexion->conectar();
    try {
        $pdo->beginTransaction();
        
        // Obtener información de la cobranza antes de anular
        $query_info = $pdo->prepare("
            SELECT c.id_factura, fc.condicion
            FROM cobranzas c
            JOIN factura_cabecera fc ON fc.id_factura_cabecera = c.id_factura
            WHERE c.id_cobranza = :id_cobranza
        ");
        $query_info->execute(['id_cobranza' => $_POST['anular']]);
        $cobranza_info = $query_info->fetch(PDO::FETCH_ASSOC);
        
        // Anular la cobranza
        $query = $pdo->prepare("UPDATE cobranzas SET estado='ANULADO' WHERE id_cobranza=:id");
        $query->execute(['id' => $_POST['anular']]);
        
        // Verificar si la factura debe volver a estado PENDIENTE
        if ($cobranza_info) {
            $id_factura = $cobranza_info['id_factura'];
            $condicion = $cobranza_info['condicion'];
            
            if ($condicion === 'CONTADO') {
                // Para CONTADO, verificar si el total cobrado es menor al total de la factura
                $query_total = $pdo->prepare("
                    SELECT lv.total_factura
                    FROM libro_venta lv
                    WHERE lv.id_factura_cabecera = :id_factura
                ");
                $query_total->execute(['id_factura' => $id_factura]);
                $total_factura = $query_total->fetchColumn();
                
                $query_cobrado = $pdo->prepare("
                    SELECT COALESCE(SUM(c.monto), 0) as total_cobrado
                    FROM cobranzas c
                    WHERE c.id_factura = :id_factura AND c.estado = 'COBRADO'
                ");
                $query_cobrado->execute(['id_factura' => $id_factura]);
                $total_cobrado = $query_cobrado->fetchColumn();
                
                if ($total_cobrado < $total_factura) {
                    $query_update_factura = $pdo->prepare("
                        UPDATE factura_cabecera
                        SET estado = 'PENDIENTE'
                        WHERE id_factura_cabecera = :id_factura
                    ");
                    $query_update_factura->execute(['id_factura' => $id_factura]);
                }
            } else if ($condicion === 'CREDITO') {
                // Para CREDITO, verificar si hay cuotas pendientes
                $query_check_cuotas = $pdo->prepare("
                    SELECT COUNT(*) as cuotas_pendientes
                    FROM cuenta_recibir_detalle crd
                    JOIN cuenta_recibir_cabecera crc ON crc.id_cuenta_recibir = crd.id_cuenta_recibir
                    WHERE crc.id_factura_cabecera = :id_factura AND crd.estado = 'PENDIENTE'
                ");
                $query_check_cuotas->execute(['id_factura' => $id_factura]);
                $cuotas_pendientes = $query_check_cuotas->fetchColumn();
                
                if ($cuotas_pendientes > 0) {
                    $query_update_factura = $pdo->prepare("
                        UPDATE factura_cabecera
                        SET estado = 'PENDIENTE'
                        WHERE id_factura_cabecera = :id_factura
                    ");
                    $query_update_factura->execute(['id_factura' => $id_factura]);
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

// Obtener apertura cierre activa
if(isset($_POST['obtener_apertura_activa2'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT cac.id_apertura_cierre, cac.fecha_apertura
        FROM caja_apertura_cierre cac
        WHERE cac.fecha_cierre IS NULL
        LIMIT 1
    ");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetch(PDO::FETCH_OBJ)));
    } else {
        echo '0';
    }
}

?>
