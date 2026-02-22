<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT c.id_compra, c.fecha, c.nro_factura, c.timbrado, c.fecha_timbrado, c.total_compra, c.estado, c.condicion, p.nombre_proveedor FROM compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor ORDER BY c.id_compra DESC");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_ordenes_activas'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT c.id_orden, c.fecha, p.nombre_proveedor FROM orden_compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor WHERE c.estado IN ('PENDIENTE', 'APROBADO') ORDER BY c.id_orden DESC");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo '0';
    }
}

if(isset($_POST['verificar_factura'])){
    $nro_factura = $_POST['nro_factura'];
    $id_proveedor = $_POST['id_proveedor'];
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT COUNT(*) as count FROM compra_cabecera WHERE nro_factura = :nro_factura AND id_proveedor = :id_proveedor");
    $query->execute(['nro_factura' => $nro_factura, 'id_proveedor' => $id_proveedor]);
    $result = $query->fetch(PDO::FETCH_ASSOC);
    echo $result['count'] > 0 ? '1' : '0';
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

if(isset($_POST['cargar_desde_orden'])){
    $id_orden = $_POST['cargar_desde_orden'];
    $conexion = new DB();
    
    // Cargar cabecera de la orden
    $query_cab = $conexion->conectar()->prepare("SELECT c.id_orden, c.fecha, c.id_proveedor, c.id_deposito, p.nombre_proveedor FROM orden_compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor WHERE c.id_orden=:id AND c.estado IN ('PENDIENTE', 'APROBADO')");
    $query_cab->execute(['id'=>$id_orden]);
    $cab = $query_cab->fetch(PDO::FETCH_OBJ);
    
    if(!$cab){
        echo '0';
        exit;
    }
    
    // Cargar detalle de la orden
    $query_det = $conexion->conectar()->prepare("SELECT d.id_producto, p.descripcion, d.cantidad, d.precio FROM orden_compra_detalle d JOIN articulo p ON p.id_articulo=d.id_producto WHERE d.id_orden=:id");
    $query_det->execute(['id'=>$id_orden]);
    $det = $query_det->fetchAll(PDO::FETCH_OBJ);
    
    $resultado = [
        'cabecera' => $cab,
        'detalle' => $det
    ];
    
    print_r(json_encode($resultado));
}

if(isset($_POST['guardar_con_plan'])){
    $json = json_decode($_POST['guardar_con_plan'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();
    
    // Validaciones
    if (!isset($json['nro_factura']) || !preg_match('/^\d{3}-\d{3}-\d{7}$/', $json['nro_factura'])) {
        echo 'Error: El número de factura debe tener el formato 001-002-0000048 (15 caracteres)';
        exit;
    }
    if (!isset($json['timbrado']) || strlen($json['timbrado']) !== 8) {
        echo 'Error: El timbrado debe tener exactamente 8 caracteres';
        exit;
    }
    if (!isset($json['fecha_timbrado']) || empty($json['fecha_timbrado'])) {
        echo 'Error: La fecha de timbrado es obligatoria';
        exit;
    }
    if (!isset($json['condicion']) || !in_array($json['condicion'], ['CONTADO', 'CREDITO'])) {
        echo 'Error: La condición debe ser CONTADO o CREDITO';
        exit;
    }
    if (!isset($json['id_tipo_pago']) || empty($json['id_tipo_pago'])) {
        echo 'Error: El tipo de pago es obligatorio';
        exit;
    }
    
    // Verificar si el número de factura ya existe para este proveedor
    $stmt_check = $pdo->prepare("SELECT COUNT(*) as count FROM compra_cabecera WHERE nro_factura = :nro_factura AND id_proveedor = :id_proveedor");
    $stmt_check->execute(['nro_factura' => $json['nro_factura'], 'id_proveedor' => $json['id_proveedor']]);
    $result = $stmt_check->fetch(PDO::FETCH_ASSOC);
    if ($result['count'] > 0) {
        echo 'Error: El número de factura ya está registrado para este proveedor';
        exit;
    }
    
    if(!isset($_SESSION['usuario']['id_usuario'])){
        $stmt = $pdo->prepare("SELECT id_usuario FROM usuario WHERE usuario = :usuario");
        $stmt->execute(['usuario' => $_SESSION['usuario']['usuario']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if($user){
            $_SESSION['usuario']['id_usuario'] = $user['id_usuario'];
        }else{
            echo 'Usuario no encontrado';
            exit;
        }
    }
    $json['id_usuario'] = $_SESSION['usuario']['id_usuario'];
    
    // Obtener la caja abierta del usuario
    $stmt_caja = $pdo->prepare("SELECT id_apertura_cierre FROM caja_apertura_cierre WHERE id_usuario = :id_usuario AND estado = 'ABIERTA' ORDER BY id_apertura_cierre DESC LIMIT 1");
    $stmt_caja->execute(['id_usuario' => $json['id_usuario']]);
    $caja_abierta = $stmt_caja->fetch(PDO::FETCH_ASSOC);
    $json['id_apertura_cierre'] = $caja_abierta ? $caja_abierta['id_apertura_cierre'] : null;
    
    try {
        $pdo->beginTransaction();
        
        // Insertar cabecera - filtrar solo los campos necesarios
        $cabecera_data = array_intersect_key($json, array_flip(['fecha', 'nro_factura', 'timbrado', 'fecha_timbrado', 'id_proveedor', 'id_deposito', 'total_compra', 'estado', 'id_usuario', 'id_orden_compra', 'condicion', 'id_apertura_cierre', 'id_tipo_pago']));
        $query = $pdo->prepare("INSERT INTO compra_cabecera(fecha, nro_factura, timbrado, fecha_timbrado, id_proveedor, id_deposito, total_compra, estado, id_usuario, id_orden_compra, condicion, id_apertura_cierre, id_tipo_pago) VALUES(:fecha,:nro_factura,:timbrado,:fecha_timbrado,:id_proveedor,:id_deposito,:total_compra,:estado,:id_usuario,:id_orden_compra,:condicion,:id_apertura_cierre,:id_tipo_pago)");
        $query->execute($cabecera_data);
        $id_compra = $pdo->lastInsertId();
        
        if($query->rowCount() > 0){
            // Si se basó en una orden, marcar la orden como utilizada
            if(isset($json['id_orden_compra']) && $json['id_orden_compra'] > 0){
                $update_orden = $pdo->prepare("UPDATE orden_compra_cabecera SET estado='UTILIZADO' WHERE id_orden=:id");
                $update_orden->execute(['id'=>$json['id_orden_compra']]);
            }
            
            // Si es CREDITO, guardar plan de pago
            if($json['condicion'] === 'CREDITO' && isset($json['cuotas'])){
                // Insertar cuenta_pagar_cabecera
                $stmt_cab_pagar = $pdo->prepare("INSERT INTO cuenta_pagar_cabecera(id_compra, id_proveedor, total, estado) VALUES(:id_compra, :id_proveedor, :total, 'PENDIENTE')");
                $stmt_cab_pagar->execute([
                    'id_compra' => $id_compra,
                    'id_proveedor' => $json['id_proveedor'],
                    'total' => $json['total_compra']
                ]);
                $id_cuenta_pagar = $pdo->lastInsertId();
                
                // Insertar detalles
                $stmt_det_pagar = $pdo->prepare("INSERT INTO cuenta_pagar_detalle(id_cuenta_pagar, fecha_vencimiento, monto, estado) VALUES(:id_cuenta_pagar, :fecha_vencimiento, :monto, 'PENDIENTE')");
                foreach($json['cuotas'] as $cuota){
                    $stmt_det_pagar->execute([
                        'id_cuenta_pagar' => $id_cuenta_pagar,
                        'fecha_vencimiento' => $cuota['fecha_vencimiento'],
                        'monto' => $cuota['monto']
                    ]);
                }
            }
            
            $pdo->commit();
            echo '1';
        } else {
            $pdo->rollBack();
            echo '0';
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        echo 'Error: ' . $e->getMessage();
    }
}

if(isset($_POST['guardar'])){
    $json = json_decode($_POST['guardar'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();
    
    // Validaciones
    if (!isset($json['nro_factura']) || !preg_match('/^\d{3}-\d{3}-\d{7}$/', $json['nro_factura'])) {
        echo 'Error: El número de factura debe tener el formato 001-002-0000048 (15 caracteres)';
        exit;
    }
    if (!isset($json['timbrado']) || strlen($json['timbrado']) !== 8) {
        echo 'Error: El timbrado debe tener exactamente 8 caracteres';
        exit;
    }
    if (!isset($json['fecha_timbrado']) || empty($json['fecha_timbrado'])) {
        echo 'Error: La fecha de timbrado es obligatoria';
        exit;
    }
    if (!isset($json['condicion']) || !in_array($json['condicion'], ['CONTADO', 'CREDITO'])) {
        echo 'Error: La condición debe ser CONTADO o CREDITO';
        exit;
    }
    if (!isset($json['id_tipo_pago']) || empty($json['id_tipo_pago'])) {
        echo 'Error: El tipo de pago es obligatorio';
        exit;
    }
    
    // Verificar si el número de factura ya existe para este proveedor
    $stmt_check = $pdo->prepare("SELECT COUNT(*) as count FROM compra_cabecera WHERE nro_factura = :nro_factura AND id_proveedor = :id_proveedor");
    $stmt_check->execute(['nro_factura' => $json['nro_factura'], 'id_proveedor' => $json['id_proveedor']]);
    $result = $stmt_check->fetch(PDO::FETCH_ASSOC);
    if ($result['count'] > 0) {
        echo 'Error: El número de factura ya está registrado para este proveedor';
        exit;
    }
    
    if(!isset($_SESSION['usuario']['id_usuario'])){
        $stmt = $pdo->prepare("SELECT id_usuario FROM usuario WHERE usuario = :usuario");
        $stmt->execute(['usuario' => $_SESSION['usuario']['usuario']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if($user){
            $_SESSION['usuario']['id_usuario'] = $user['id_usuario'];
        }else{
            echo 'Usuario no encontrado';
            exit;
        }
    }
    $json['id_usuario'] = $_SESSION['usuario']['id_usuario'];
    
    // Obtener la caja abierta del usuario
    $stmt_caja = $pdo->prepare("SELECT id_apertura_cierre FROM caja_apertura_cierre WHERE id_usuario = :id_usuario AND estado = 'ABIERTA' ORDER BY id_apertura_cierre DESC LIMIT 1");
    $stmt_caja->execute(['id_usuario' => $json['id_usuario']]);
    $caja_abierta = $stmt_caja->fetch(PDO::FETCH_ASSOC);
    $json['id_apertura_cierre'] = $caja_abierta ? $caja_abierta['id_apertura_cierre'] : null;
    
    try {
        $pdo->beginTransaction();
        
        // Insertar cabecera - filtrar solo los campos necesarios
        $cabecera_data = array_intersect_key($json, array_flip(['fecha', 'nro_factura', 'timbrado', 'fecha_timbrado', 'id_proveedor', 'id_deposito', 'total_compra', 'estado', 'id_usuario', 'id_orden_compra', 'condicion', 'id_apertura_cierre', 'id_tipo_pago']));
        $query = $pdo->prepare("INSERT INTO compra_cabecera(fecha, nro_factura, timbrado, fecha_timbrado, id_proveedor, id_deposito, total_compra, estado, id_usuario, id_orden_compra, condicion, id_apertura_cierre, id_tipo_pago) VALUES(:fecha,:nro_factura,:timbrado,:fecha_timbrado,:id_proveedor,:id_deposito,:total_compra,:estado,:id_usuario,:id_orden_compra,:condicion,:id_apertura_cierre,:id_tipo_pago)");
        $query->execute($cabecera_data);
        $id_compra = $pdo->lastInsertId();
        
        if($query->rowCount() > 0){
            // Si se basó en una orden, marcar la orden como utilizada
            if(isset($json['id_orden_compra']) && $json['id_orden_compra'] > 0){
                $update_orden = $pdo->prepare("UPDATE orden_compra_cabecera SET estado='UTILIZADO' WHERE id_orden=:id");
                $update_orden->execute(['id'=>$json['id_orden_compra']]);
            }
            
            $pdo->commit();
            echo '1';
        } else {
            $pdo->rollBack();
            echo '0';
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        echo 'Error: ' . $e->getMessage();
    }
}

if(isset($_POST['dameUltimoId'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT MAX(id_compra) AS id FROM compra_cabecera");
    $query->execute();
    $r = $query->fetch(PDO::FETCH_OBJ);
    echo $r ? $r->id : "0";
}

if(isset($_POST['guardar_detalle'])){
    $json = json_decode($_POST['guardar_detalle'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();
    $query = $pdo->prepare("INSERT INTO compra_detalle(id_compra, id_producto, cantidad, precio_unitario) VALUES(:id_compra,:id_articulo,:cantidad,:precio_unitario)");
    $query->execute($json);
}

if(isset($_POST['calcular_libro'])){
    $id_compra = $_POST['calcular_libro'];
    $conexion = new DB();
    $pdo = $conexion->conectar();
    
    // Obtener cabecera
    $stmt_cab = $pdo->prepare("SELECT fecha, nro_factura, timbrado, fecha_timbrado, id_proveedor, total_compra FROM compra_cabecera WHERE id_compra = :id");
    $stmt_cab->execute(['id' => $id_compra]);
    $cab = $stmt_cab->fetch(PDO::FETCH_ASSOC);
    
    if(!$cab){
        echo '0';
        exit;
    }
    
    // Calcular para libro_compra
    $gravada_10 = 0;
    $iva_10 = 0;
    $gravada_5 = 0;
    $iva_5 = 0;
    $exenta = 0;
    
    // Obtener proveedor
    $stmt_prov = $pdo->prepare("SELECT nombre_proveedor, ruc FROM proveedor WHERE id_proveedor = :id");
    $stmt_prov->execute(['id' => $cab['id_proveedor']]);
    $prov = $stmt_prov->fetch(PDO::FETCH_ASSOC);
    
    // Obtener detalles
    $stmt_det = $pdo->prepare("SELECT id_producto as id_articulo, cantidad, precio_unitario FROM compra_detalle WHERE id_compra = :id");
    $stmt_det->execute(['id' => $id_compra]);
    $detalles = $stmt_det->fetchAll(PDO::FETCH_ASSOC);
    
    // Para cada detalle, calcular impuestos
    foreach($detalles as $det){
        $stmt_prod = $pdo->prepare("SELECT id_impuesto as iva FROM articulo WHERE id_articulo = :id");
        $stmt_prod->execute(['id' => $det['id_articulo']]);
        $prod = $stmt_prod->fetch(PDO::FETCH_ASSOC);
        $iva = $prod['iva'];
        $subtotal = $det['cantidad'] * $det['precio_unitario'];
        
        if($iva == 10){
            $gravada_10 += $subtotal;
            $iva_10 += $subtotal * 0.1;
        } elseif($iva == 5){
            $gravada_5 += $subtotal;
            $iva_5 += $subtotal * 0.05;
        } else {
            $exenta += $subtotal;
        }
    }
    
    // Insertar en libro_compra
    $stmt_libro = $pdo->prepare("INSERT INTO libro_compra(fecha, id_compra, nro_factura, timbrado, fecha_timbrado, ruc, nombre_proveedor, importe_total, gravada_10, iva_10, gravada_5, iva_5, exenta, estado) VALUES(:fecha, :id_compra, :nro_factura, :timbrado, :fecha_timbrado, :ruc, :nombre_proveedor, :importe_total, :gravada_10, :iva_10, :gravada_5, :iva_5, :exenta, 'ACTIVO')");
    $stmt_libro->execute([
        'fecha' => $cab['fecha'],
        'id_compra' => $id_compra,
        'nro_factura' => $cab['nro_factura'],
        'timbrado' => $cab['timbrado'],
        'fecha_timbrado' => $cab['fecha_timbrado'],
        'ruc' => $prov['ruc'],
        'nombre_proveedor' => $prov['nombre_proveedor'],
        'importe_total' => $cab['total_compra'],
        'gravada_10' => $gravada_10,
        'iva_10' => $iva_10,
        'gravada_5' => $gravada_5,
        'iva_5' => $iva_5,
        'exenta' => $exenta
    ]);
    
    echo '1';
}

if(isset($_POST['leer_detalle'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT d.id_producto as id_articulo, p.descripcion, d.cantidad, d.precio_unitario FROM compra_detalle d JOIN articulo p ON p.id_articulo=d.id_producto WHERE d.id_compra=:id");
    $query->execute(['id'=>$_POST['leer_detalle']]);
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo '0';
    }
}

if(isset($_POST['anular'])){
    $conexion = new DB();
    $pdo = $conexion->conectar();
    
    try {
        // Anular la compra
        $query = $pdo->prepare("UPDATE compra_cabecera SET estado='ANULADO' WHERE id_compra=:id");
        $query->execute(['id'=>$_POST['anular']]);
        
        // Anular en libro_compra
        $query_libro = $pdo->prepare("UPDATE libro_compra SET estado='ANULADO' WHERE id_compra=:id");
        $query_libro->execute(['id'=>$_POST['anular']]);
        
        // Si tenía una orden asociada, cambiar la orden a PENDIENTE
        $query_select = $pdo->prepare("SELECT id_orden_compra FROM compra_cabecera WHERE id_compra=:id");
        $query_select->execute(['id'=>$_POST['anular']]);
        $compra = $query_select->fetch(PDO::FETCH_OBJ);
        
        if($compra && $compra->id_orden_compra > 0){
            $update_orden = $pdo->prepare("UPDATE orden_compra_cabecera SET estado='PENDIENTE' WHERE id_orden=:id");
            $update_orden->execute(['id'=>$compra->id_orden_compra]);
        }
        
        echo '1'; // Success
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

if(isset($_POST['sumar_compras_efectivo'])){
    $id_apertura_cierre = $_POST['id_apertura_cierre'];
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT COALESCE(SUM(cd.cantidad * cd.precio_unitario), 0) AS total_compras_efectivo
        FROM compra_cabecera cc
        JOIN compra_detalle cd ON cd.id_compra = cc.id_compra
        WHERE cc.id_apertura_cierre = :id_apertura_cierre
        AND cc.id_tipo_pago = 1
        AND cc.estado = 'ACTIVO'
    ");
    $query->execute(['id_apertura_cierre' => $id_apertura_cierre]);
    $result = $query->fetch(PDO::FETCH_ASSOC);
    echo $result['total_compras_efectivo'];
}
?>