<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT fc.id_factura_cabecera, fc.nro_factura, fc.fecha, fc.estado, CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente FROM factura_cabecera fc JOIN cliente cl ON cl.id_cliente=fc.id_cliente JOIN persona p ON p.id_persona=cl.id_persona ORDER BY fc.id_factura_cabecera DESC");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_activo'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT fc.id_factura_cabecera, fc.nro_factura, fc.fecha, fc.estado, fc.id_cliente, CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente FROM factura_cabecera fc JOIN cliente cl ON cl.id_cliente=fc.id_cliente JOIN persona p ON p.id_persona=cl.id_persona WHERE fc.estado='PENDIENTE' ORDER BY fc.id_factura_cabecera DESC");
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
    try {
        $query = $pdo->prepare("INSERT INTO factura_cabecera(nro_factura, fecha, id_cliente, condicion, tipo_pago, timbrado, estado, id_pedido, id_deposito) VALUES(:nro_factura,:fecha,:id_cliente,:condicion,:tipo_pago,:timbrado,:estado,:id_pedido,:id_deposito)");
        // Map only expected params to avoid invalid parameter errors
        $params = [
            'nro_factura' => isset($json['nro_factura']) ? $json['nro_factura'] : null,
            'fecha' => isset($json['fecha']) ? $json['fecha'] : null,
            'id_cliente' => isset($json['id_cliente']) ? $json['id_cliente'] : null,
            'condicion' => isset($json['condicion']) ? $json['condicion'] : null,
            'tipo_pago' => isset($json['tipo_pago']) ? $json['tipo_pago'] : null,
            'timbrado' => isset($json['timbrado']) ? $json['timbrado'] : null,
            'estado' => isset($json['estado']) ? $json['estado'] : null,
            'id_pedido' => isset($json['id_pedido']) ? $json['id_pedido'] : 0,
            'id_deposito' => isset($json['id_deposito']) ? $json['id_deposito'] : null
        ];
        $query->execute($params);
        if($query->rowCount() > 0){
            // Obtener el ID de la factura recién creada
            $id_factura = $pdo->lastInsertId();

            // Si es factura a credito y se enviaron cuotas, guardar cuenta a recibir
            if(isset($json['condicion']) && $json['condicion'] === 'CREDITO' && isset($json['credito_cuotas']) && is_array($json['credito_cuotas']) && count($json['credito_cuotas'])>0){
                try {
                    $pdo->beginTransaction();
                    $total_cuenta = isset($json['total_factura']) ? floatval($json['total_factura']) : 0;
                    $numero_cuotas = count($json['credito_cuotas']);
                    $frecuencia = isset($json['frecuencia']) ? $json['frecuencia'] : 'MENSUAL';
                    // determinar fecha_inicio como la mínima fecha de las cuotas
                    $fecha_inicio = null;
                    foreach($json['credito_cuotas'] as $c){
                        if(isset($c['fecha_vencimiento'])){
                            if($fecha_inicio === null || strtotime($c['fecha_vencimiento']) < strtotime($fecha_inicio)){
                                $fecha_inicio = $c['fecha_vencimiento'];
                            }
                        }
                    }
                    if($fecha_inicio === null) $fecha_inicio = date('Y-m-d');

                    $cabStmt = $pdo->prepare("INSERT INTO cuenta_recibir_cabecera(id_factura_cabecera, total, numero_cuotas, frecuencia, fecha_inicio, estado, observaciones) VALUES(:id_factura_cabecera, :total, :numero_cuotas, :frecuencia, :fecha_inicio, :estado, :observaciones)");
                    $cabStmt->execute([
                        'id_factura_cabecera' => $id_factura,
                        'total' => $total_cuenta,
                        'numero_cuotas' => $numero_cuotas,
                        'frecuencia' => $frecuencia,
                        'fecha_inicio' => $fecha_inicio,
                        'estado' => 'VIGENTE',
                        'observaciones' => isset($json['observaciones']) ? $json['observaciones'] : null
                    ]);
                    $id_cuenta = $pdo->lastInsertId();

                    $detStmt = $pdo->prepare("INSERT INTO cuenta_recibir_detalle(id_cuenta_recibir, cuota_num, fecha_vencimiento, monto, estado) VALUES(:id_cuenta_recibir, :cuota_num, :fecha_vencimiento, :monto, :estado)");
                    $i = 1;
                    foreach($json['credito_cuotas'] as $c){
                        $fv = isset($c['fecha_vencimiento']) ? $c['fecha_vencimiento'] : date('Y-m-d');
                        $monto = isset($c['monto']) ? floatval($c['monto']) : 0;
                        $detStmt->execute([
                            'id_cuenta_recibir' => $id_cuenta,
                            'cuota_num' => $i,
                            'fecha_vencimiento' => $fv,
                            'monto' => $monto,
                            'estado' => 'PENDIENTE'
                        ]);
                        $i++;
                    }
                    $pdo->commit();
                } catch (Exception $e) {
                    $pdo->rollBack();
                    echo 'Error: ' . $e->getMessage();
                    exit;
                }
            }

            // Insertar en libro_venta
            $libroQuery = $pdo->prepare("INSERT INTO libro_venta(id_factura_cabecera, fecha, nro_factura, total_factura, gravada_5, iva_5, gravada_10, iva_10, exento, total_iva) VALUES(:id_factura_cabecera, :fecha, :nro_factura, :total_factura, :gravada_5, :iva_5, :gravada_10, :iva_10, :exento, :total_iva)");

            // Calcular los valores del libro de ventas
            $valoresLibro = calcularValoresLibroVenta($pdo, $id_factura, $json['fecha'], $json['nro_factura']);
            $libroQuery->execute($valoresLibro);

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
    $query = $conexion->conectar()->prepare("SELECT MAX(id_factura_cabecera) AS id FROM factura_cabecera");
    $query->execute();
    $r = $query->fetch(PDO::FETCH_OBJ);
    echo $r ? $r->id : "0";
}

if(isset($_POST['guardar_detalle'])){
    $json = json_decode($_POST['guardar_detalle'], true);
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("INSERT INTO factura_detalle(id_factura_cabecera, id_producto, cantidad, precio) VALUES(:id_factura_cabecera,:id_producto,:cantidad,:precio)");
    $query->execute($json);
}

if(isset($_POST['leer_detalle'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT d.id_producto, p.descripcion, d.cantidad, d.precio, p.id_impuesto FROM factura_detalle d JOIN articulo p ON p.id_articulo=d.id_producto WHERE d.id_factura_cabecera=:id");
    $query->execute(['id'=>$_POST['leer_detalle']]);
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo '0';
    }
}

if(isset($_POST['leer_uno'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT fc.id_factura_cabecera, fc.nro_factura, fc.fecha, fc.condicion, fc.tipo_pago, fc.timbrado, fc.estado, fc.id_cliente, fc.id_pedido, fc.id_deposito, d.id_sucursal, CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente FROM factura_cabecera fc JOIN cliente cl ON cl.id_cliente=fc.id_cliente JOIN persona p ON p.id_persona=cl.id_persona JOIN deposito d ON d.id_deposito=fc.id_deposito WHERE fc.id_factura_cabecera=:id");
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
    try {
        $query = $pdo->prepare("UPDATE factura_cabecera SET nro_factura=:nro_factura, fecha=:fecha, id_cliente=:id_cliente, condicion=:condicion, tipo_pago=:tipo_pago, timbrado=:timbrado, id_pedido=:id_pedido, id_deposito=:id_deposito WHERE id_factura_cabecera=:id");
        $params = [
            'nro_factura' => isset($json['nro_factura']) ? $json['nro_factura'] : null,
            'fecha' => isset($json['fecha']) ? $json['fecha'] : null,
            'id_cliente' => isset($json['id_cliente']) ? $json['id_cliente'] : null,
            'condicion' => isset($json['condicion']) ? $json['condicion'] : null,
            'tipo_pago' => isset($json['tipo_pago']) ? $json['tipo_pago'] : null,
            'timbrado' => isset($json['timbrado']) ? $json['timbrado'] : null,
            'id_pedido' => isset($json['id_pedido']) ? $json['id_pedido'] : 0,
            'id_deposito' => isset($json['id_deposito']) ? $json['id_deposito'] : null,
            'id' => isset($json['id']) ? $json['id'] : null
        ];
        if($query->execute($params)){
            // Actualizar libro_venta
            $valoresLibro = calcularValoresLibroVenta($pdo, $json['id'], $json['fecha'], $json['nro_factura']);
            $libroQuery = $pdo->prepare("UPDATE libro_venta SET fecha=:fecha, nro_factura=:nro_factura, total_factura=:total_factura, gravada_5=:gravada_5, iva_5=:iva_5, gravada_10=:gravada_10, iva_10=:iva_10, exento=:exento, total_iva=:total_iva WHERE id_factura_cabecera=:id_factura_cabecera");
            $libroQuery->execute($valoresLibro);

            // Manejar cuenta a recibir en actualización: actualizar o insertar según corresponda
            if(isset($json['condicion']) && $json['condicion'] === 'CREDITO' && isset($json['credito_cuotas']) && is_array($json['credito_cuotas'])){
                try {
                    $pdo->beginTransaction();
                    // buscar si ya existe cabecera
                    $chk = $pdo->prepare("SELECT id_cuenta_recibir FROM cuenta_recibir_cabecera WHERE id_factura_cabecera = :id_factura LIMIT 1");
                    $chk->execute(['id_factura' => $json['id']]);
                    $total_cuenta = isset($json['total_factura']) ? floatval($json['total_factura']) : 0;
                    $numero_cuotas = count($json['credito_cuotas']);
                    $frecuencia = isset($json['frecuencia']) ? $json['frecuencia'] : 'MENSUAL';
                    $fecha_inicio = null;
                    foreach($json['credito_cuotas'] as $c){
                        if(isset($c['fecha_vencimiento'])){
                            if($fecha_inicio === null || strtotime($c['fecha_vencimiento']) < strtotime($fecha_inicio)){
                                $fecha_inicio = $c['fecha_vencimiento'];
                            }
                        }
                    }
                    if($fecha_inicio === null) $fecha_inicio = date('Y-m-d');

                    if($chk->rowCount() > 0){
                        $row = $chk->fetch(PDO::FETCH_ASSOC);
                        $id_cuenta = $row['id_cuenta_recibir'];
                        $upd = $pdo->prepare("UPDATE cuenta_recibir_cabecera SET total=:total, numero_cuotas=:numero_cuotas, frecuencia=:frecuencia, fecha_inicio=:fecha_inicio, estado=:estado, observaciones=:observaciones WHERE id_cuenta_recibir=:id_cuenta_recibir");
                        $upd->execute([
                            'total' => $total_cuenta,
                            'numero_cuotas' => $numero_cuotas,
                            'frecuencia' => $frecuencia,
                            'fecha_inicio' => $fecha_inicio,
                            'estado' => 'VIGENTE',
                            'observaciones' => isset($json['observaciones']) ? $json['observaciones'] : null,
                            'id_cuenta_recibir' => $id_cuenta
                        ]);
                        // eliminar detalles previos
                        $del = $pdo->prepare("DELETE FROM cuenta_recibir_detalle WHERE id_cuenta_recibir = :id_cuenta_recibir");
                        $del->execute(['id_cuenta_recibir' => $id_cuenta]);
                    } else {
                        $ins = $pdo->prepare("INSERT INTO cuenta_recibir_cabecera(id_factura_cabecera, total, numero_cuotas, frecuencia, fecha_inicio, estado, observaciones) VALUES(:id_factura_cabecera, :total, :numero_cuotas, :frecuencia, :fecha_inicio, :estado, :observaciones)");
                        $ins->execute([
                            'id_factura_cabecera' => $json['id'],
                            'total' => $total_cuenta,
                            'numero_cuotas' => $numero_cuotas,
                            'frecuencia' => $frecuencia,
                            'fecha_inicio' => $fecha_inicio,
                            'estado' => 'VIGENTE',
                            'observaciones' => isset($json['observaciones']) ? $json['observaciones'] : null
                        ]);
                        $id_cuenta = $pdo->lastInsertId();
                    }

                    // insertar detalles
                    $detStmt = $pdo->prepare("INSERT INTO cuenta_recibir_detalle(id_cuenta_recibir, cuota_num, fecha_vencimiento, monto, estado) VALUES(:id_cuenta_recibir, :cuota_num, :fecha_vencimiento, :monto, :estado)");
                    $i = 1;
                    foreach($json['credito_cuotas'] as $c){
                        $fv = isset($c['fecha_vencimiento']) ? $c['fecha_vencimiento'] : date('Y-m-d');
                        $monto = isset($c['monto']) ? floatval($c['monto']) : 0;
                        $detStmt->execute([
                            'id_cuenta_recibir' => $id_cuenta,
                            'cuota_num' => $i,
                            'fecha_vencimiento' => $fv,
                            'monto' => $monto,
                            'estado' => 'PENDIENTE'
                        ]);
                        $i++;
                    }
                    $pdo->commit();
                } catch (Exception $e) {
                    $pdo->rollBack();
                    echo 'Error: ' . $e->getMessage();
                    exit;
                }
            }
            echo '1';
        } else {
            echo '0';
        }
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

if(isset($_POST['actualizar_detalle'])){
    $json = json_decode($_POST['actualizar_detalle'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();
    // Primero borrar el detalle existente
    $delete = $pdo->prepare("DELETE FROM factura_detalle WHERE id_factura_cabecera=:id_factura_cabecera");
    $delete->execute(['id_factura_cabecera'=>$json['id_factura_cabecera']]);
    // Luego insertar el nuevo detalle
    foreach($json['detalles'] as $detalle){
        $insert = $pdo->prepare("INSERT INTO factura_detalle(id_factura_cabecera, id_producto, cantidad, precio) VALUES(:id_factura_cabecera,:id_producto,:cantidad,:precio)");
        $insert->execute([
            'id_factura_cabecera' => $json['id_factura_cabecera'],
            'id_producto' => $detalle['id_producto'],
            'cantidad' => $detalle['cantidad'],
            'precio' => $detalle['precio']
        ]);
    }
    echo '1';
}

if(isset($_POST['anular'])){
    $id = $_POST['anular'];
    $conexion = new DB();
    $pdo = $conexion->conectar();
    try {
        $pdo->beginTransaction();

        // Obtener deposito, fecha y nro_factura asociados a la cabecera
        $q = $pdo->prepare("SELECT id_deposito, fecha, nro_factura FROM factura_cabecera WHERE id_factura_cabecera = :id");
        $q->execute(['id' => $id]);
        $cab = $q->fetch(PDO::FETCH_ASSOC);
        $id_deposito = $cab ? $cab['id_deposito'] : null;
        $fecha_cab = $cab ? $cab['fecha'] : null;
        $nro_factura_cab = $cab ? $cab['nro_factura'] : null;

        // Marcar factura como CANCELADO
        $upd = $pdo->prepare("UPDATE factura_cabecera SET estado='CANCELADO' WHERE id_factura_cabecera=:id");
        $upd->execute(['id' => $id]);

        // Si hay deposito, restar stock según los detalles de la factura
        if($id_deposito !== null){
            $det = $pdo->prepare("SELECT id_producto, cantidad FROM factura_detalle WHERE id_factura_cabecera = :id");
            $det->execute(['id' => $id]);
            $detalles = $det->fetchAll(PDO::FETCH_ASSOC);

            // Al anular, se debe RESTAURAR el stock: sumar la cantidad
            $stockStmt = $pdo->prepare("UPDATE stock SET cantidad = cantidad + :cantidad WHERE id_articulo = :id_articulo AND id_deposito = :id_deposito");
            foreach($detalles as $d){
                $stockStmt->execute([
                    'cantidad' => $d['cantidad'],
                    'id_articulo' => $d['id_producto'],
                    'id_deposito' => $id_deposito
                ]);
            }
        }

        // Registrar en libro_venta los importes en negativo
        if($fecha_cab !== null){
            // Calcular valores positivos primero
            $valoresLibro = calcularValoresLibroVenta($pdo, $id, $fecha_cab, $nro_factura_cab);
            // Negativizar los valores numéricos
            $negValores = [
                'id_factura_cabecera' => $valoresLibro['id_factura_cabecera'],
                'fecha' => $valoresLibro['fecha'],
                'nro_factura' => $valoresLibro['nro_factura'],
                'total_factura' => -1 * (float)$valoresLibro['total_factura'],
                'gravada_5' => -1 * (float)$valoresLibro['gravada_5'],
                'iva_5' => -1 * (float)$valoresLibro['iva_5'],
                'gravada_10' => -1 * (float)$valoresLibro['gravada_10'],
                'iva_10' => -1 * (float)$valoresLibro['iva_10'],
                'exento' => -1 * (float)$valoresLibro['exento'],
                'total_iva' => -1 * (float)$valoresLibro['total_iva']
            ];

            // Verificar si ya existe registro en libro_venta
            $chkLibro = $pdo->prepare("SELECT id_libro_venta FROM libro_venta WHERE id_factura_cabecera = :id_factura_cabecera LIMIT 1");
            $chkLibro->execute(['id_factura_cabecera' => $id]);
            if($chkLibro->rowCount() > 0){
                // Actualizar con valores negativos
                $updLibro = $pdo->prepare("UPDATE libro_venta SET fecha=:fecha, nro_factura=:nro_factura, total_factura=:total_factura, gravada_5=:gravada_5, iva_5=:iva_5, gravada_10=:gravada_10, iva_10=:iva_10, exento=:exento, total_iva=:total_iva WHERE id_factura_cabecera=:id_factura_cabecera");
                $updLibro->execute(array_merge($negValores, ['id_factura_cabecera' => $id]));
            } else {
                $insLibro = $pdo->prepare("INSERT INTO libro_venta(id_factura_cabecera, fecha, nro_factura, total_factura, gravada_5, iva_5, gravada_10, iva_10, exento, total_iva) VALUES(:id_factura_cabecera, :fecha, :nro_factura, :total_factura, :gravada_5, :iva_5, :gravada_10, :iva_10, :exento, :total_iva)");
                $insLibro->execute(array_merge(['id_factura_cabecera' => $id], $negValores));
            }
        }

        $pdo->commit();
        echo '1';
    } catch (Exception $e) {
        $pdo->rollBack();
        echo 'Error: ' . $e->getMessage();
    }
}

if(isset($_POST['cambiar_estado'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("UPDATE factura_cabecera SET estado='FACTURADO' WHERE id_factura_cabecera=:id");
    $query->execute(['id'=>$_POST['cambiar_estado']]);
}

if(isset($_POST['restar_stock'])){
    $json = json_decode($_POST['restar_stock'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();

    try {
        // Para cada producto en el detalle, restar del stock
        foreach($json['productos'] as $producto){
            $query = $pdo->prepare("UPDATE stock SET cantidad = cantidad - :cantidad WHERE id_articulo = :id_articulo AND id_deposito = :id_deposito");
            $query->execute([
                'cantidad' => $producto['cantidad'],
                'id_articulo' => $producto['id_articulo'],
                'id_deposito' => $json['id_deposito']
            ]);
        }
        echo '1';
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

if(isset($_POST['recalcular_libro'])){
    $id_factura = $_POST['recalcular_libro'];
    $conexion = new DB();
    $pdo = $conexion->conectar();
    try {
        // Obtener fecha y nro_factura desde la cabecera
        $q = $pdo->prepare("SELECT fecha, nro_factura FROM factura_cabecera WHERE id_factura_cabecera = :id");
        $q->execute(['id' => $id_factura]);
        $cab = $q->fetch(PDO::FETCH_ASSOC);
        if(!$cab){
            echo '0';
            exit;
        }

        $valoresLibro = calcularValoresLibroVenta($pdo, $id_factura, $cab['fecha'], $cab['nro_factura']);

        // Verificar si ya existe un registro para esta factura
        $check = $pdo->prepare("SELECT id_libro_venta FROM libro_venta WHERE id_factura_cabecera = :id_factura_cabecera LIMIT 1");
        $check->execute(['id_factura_cabecera' => $id_factura]);
        if($check->rowCount() > 0){
            // Actualizar
            $libroQuery = $pdo->prepare("UPDATE libro_venta SET fecha=:fecha, nro_factura=:nro_factura, total_factura=:total_factura, gravada_5=:gravada_5, iva_5=:iva_5, gravada_10=:gravada_10, iva_10=:iva_10, exento=:exento, total_iva=:total_iva WHERE id_factura_cabecera=:id_factura_cabecera");
            $libroQuery->execute($valoresLibro);
        } else {
            // Insertar
            $libroQuery = $pdo->prepare("INSERT INTO libro_venta(id_factura_cabecera, fecha, nro_factura, total_factura, gravada_5, iva_5, gravada_10, iva_10, exento, total_iva) VALUES(:id_factura_cabecera, :fecha, :nro_factura, :total_factura, :gravada_5, :iva_5, :gravada_10, :iva_10, :exento, :total_iva)");
            $libroQuery->execute($valoresLibro);
        }
        echo '1';
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

function calcularValoresLibroVenta($pdo, $id_factura, $fecha, $nro_factura) {
    // Obtener detalles de la factura con información de impuestos
    $query = $pdo->prepare("
        SELECT fd.cantidad, fd.precio, a.id_impuesto
        FROM factura_detalle fd
        JOIN articulo a ON a.id_articulo = fd.id_producto
        WHERE fd.id_factura_cabecera = :id_factura
    ");
    $query->execute(['id_factura' => $id_factura]);
    $detalles = $query->fetchAll(PDO::FETCH_ASSOC);

    $total_factura = 0;
    $gravada_5 = 0;
    $iva_5 = 0;
    $gravada_10 = 0;
    $iva_10 = 0;
    $exento = 0;

    foreach($detalles as $detalle) {
        $subtotal = $detalle['cantidad'] * $detalle['precio'];
        $total_factura += $subtotal;

        // Clasificar según id_impuesto
        switch($detalle['id_impuesto']) {
            case 1: // IVA 5%
                $gravada_5 += $subtotal;
                break;
            case 2: // IVA 10%
                $gravada_10 += $subtotal;
                break;
            default: // Exento (0 o NULL)
                $exento += $subtotal;
                break;
        }
    }

    // Calcular IVA a partir de los totales gravados (precios sin IVA)
    // IVA 5%: gravada_5 * 0.05
    // IVA 10%: gravada_10 * 0.10
    $iva_5 = $gravada_5 > 0 ? ($gravada_5 * 0.05) : 0;
    $iva_10 = $gravada_10 > 0 ? ($gravada_10 * 0.10) : 0;

    $total_iva = $iva_5 + $iva_10;

    return [
        'id_factura_cabecera' => $id_factura,
        'fecha' => $fecha,
        'nro_factura' => $nro_factura,
        'total_factura' => round($total_factura),
        'gravada_5' => round($gravada_5),
        'iva_5' => round($iva_5),
        'gravada_10' => round($gravada_10),
        'iva_10' => round($iva_10),
        'exento' => round($exento),
        'total_iva' => round($total_iva)
    ];
}

?>
