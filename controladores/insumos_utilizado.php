<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer_ordenes_servicio'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT os.id_orden_servicio,
               CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
               CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo
        FROM orden_servicio os
        JOIN presupuesto_servicio ps ON os.id_presupuesto_servicio = ps.id_presupuesto_servicio
        JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
        JOIN cliente c ON d.id_cliente = c.id_cliente
        JOIN persona p ON c.id_persona = p.id_persona
        JOIN equipo e ON d.id_equipo = e.id_equipo
        LEFT JOIN marca m ON e.id_marca = m.id_marca
        LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
        WHERE os.estado = 'ACTIVO'
        AND NOT EXISTS (
            SELECT 1 FROM insumos_utilizado iu
            WHERE iu.id_orden_servicio = os.id_orden_servicio
            AND iu.estado = 'ACTIVO'
        )
        ORDER BY os.id_orden_servicio DESC
    ");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_detalles_orden_servicio'])){
    $id_orden = $_POST['leer_detalles_orden_servicio'];
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT os.id_orden_servicio, os.fecha_orden, os.estado, os.total_orden,
               ps.fecha as fecha_presupuesto, ps.condicion, ps.total_estimado,
               CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
               CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo,
               r.fecha_recepcion, r.observacion as observacion_recepcion,
               d.fecha_diagnostico, d.descripcion as descripcion_diagnostico
        FROM orden_servicio os
        JOIN presupuesto_servicio ps ON os.id_presupuesto_servicio = ps.id_presupuesto_servicio
        JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
        JOIN recepcion_equipo r ON d.id_recepcion = r.id_recepcion
        JOIN cliente c ON r.id_cliente = c.id_cliente
        JOIN persona p ON c.id_persona = p.id_persona
        JOIN equipo e ON r.id_equipo = e.id_equipo
        LEFT JOIN marca m ON e.id_marca = m.id_marca
        LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
        WHERE os.id_orden_servicio = :id
    ");
    $query->execute(['id' => $id_orden]);
    if($query->rowCount()){
        print_r(json_encode($query->fetch(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_articulos'])){
    $id_deposito = isset($_POST['id_deposito']) ? $_POST['id_deposito'] : null;
    $conexion = new DB();
    
    if($id_deposito) {
        $query = $conexion->conectar()->prepare("
            SELECT a.id_articulo, CONCAT(a.descripcion, ' - ', COALESCE(m.descripcion, ''), ' ', COALESCE(mo.descripcion, '')) as descripcion_completa, COALESCE(s.cantidad, 0) as stock
            FROM articulo a
            LEFT JOIN marca m ON a.id_marca = m.id_marca
            LEFT JOIN modelo mo ON a.id_modelo = mo.id_modelo
            LEFT JOIN stock s ON a.id_articulo = s.id_articulo AND s.id_deposito = :id_deposito
            WHERE a.estado = 'ACTIVO'
            ORDER BY a.descripcion
        ");
        $query->execute(['id_deposito' => $id_deposito]);
    } else {
        $query = $conexion->conectar()->prepare("
            SELECT a.id_articulo, CONCAT(a.descripcion, ' - ', COALESCE(m.descripcion, ''), ' ', COALESCE(mo.descripcion, '')) as descripcion_completa
            FROM articulo a
            LEFT JOIN marca m ON a.id_marca = m.id_marca
            LEFT JOIN modelo mo ON a.id_modelo = mo.id_modelo
            WHERE a.estado='ACTIVO'
            ORDER BY a.descripcion
        ");
        $query->execute();
    }
    
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_depositos'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT id_deposito, descripcion as nombre_deposito FROM deposito WHERE estado = 'ACTIVO' ORDER BY descripcion");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_sucursales'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT id_sucursal, nombre FROM sucursales WHERE estado='ACTIVO' ORDER BY nombre");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['obtener_sucursal_usuario'])){
    if(!isset($_SESSION['usuario']['id_usuario'])){
        echo "0";
        exit;
    }
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT s.id_sucursal, s.nombre FROM usuario u JOIN sucursales s ON s.id_sucursal=u.id_sucursal WHERE u.id_usuario=:id_usuario");
    $query->execute(['id_usuario'=>$_SESSION['usuario']['id_usuario']]);
    if($query->rowCount()){
        print_r(json_encode($query->fetch(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT iu.id_insumos_utilizado, iu.fecha, iu.estado, 
               CONCAT('Orden #', iu.id_orden_servicio, ' - ', p.nombre, ' ', p.apellido, ' - ', e.descripcion, ' ', m.descripcion, ' ', mo.descripcion) as descripcion_orden
        FROM insumos_utilizado iu
        JOIN orden_servicio os ON iu.id_orden_servicio = os.id_orden_servicio
        JOIN presupuesto_servicio ps ON os.id_presupuesto_servicio = ps.id_presupuesto_servicio
        JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
        JOIN cliente c ON d.id_cliente = c.id_cliente
        JOIN persona p ON c.id_persona = p.id_persona
        JOIN equipo e ON d.id_equipo = e.id_equipo
        LEFT JOIN marca m ON e.id_marca = m.id_marca
        LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
        ORDER BY iu.id_insumos_utilizado DESC
    ");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['guardar'])){
    $json = json_decode($_POST['guardar'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();
    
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
    
    try {
        $pdo->beginTransaction();
        
        $cabecera_data = array_intersect_key($json, array_flip(['fecha', 'id_orden_servicio', 'observacion', 'estado', 'id_usuario']));
        $query = $pdo->prepare("INSERT INTO insumos_utilizado(fecha, id_orden_servicio, observacion, estado, id_usuario) VALUES(:fecha,:id_orden_servicio,:observacion,:estado,:id_usuario)");
        $query->execute($cabecera_data);
        $id_insumos_utilizado = $pdo->lastInsertId();
        
        if($query->rowCount() > 0){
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
    $query = $conexion->conectar()->prepare("SELECT MAX(id_insumos_utilizado) AS id FROM insumos_utilizado");
    $query->execute();
    $r = $query->fetch(PDO::FETCH_OBJ);
    echo $r ? $r->id : "0";
}

if(isset($_POST['guardar_detalle'])){
    $json = json_decode($_POST['guardar_detalle'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();
    $query = $pdo->prepare("INSERT INTO detalle_insumos_utilizados(id_insumos_utilizados, id_articulo, id_deposito, cantidad) VALUES(:id_insumos_utilizados,:id_articulo,:id_deposito,:cantidad)");
    $query->execute($json);
}

if(isset($_POST['leer_detalle'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT d.id_articulo, a.descripcion as articulo, dep.descripcion as deposito, d.cantidad FROM detalle_insumos_utilizados d JOIN articulo a ON a.id_articulo=d.id_articulo JOIN deposito dep ON dep.id_deposito=d.id_deposito WHERE d.id_insumos_utilizados=:id");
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
    
    // Anular el insumo utilizado (cambiar estado a ANULADO)
    $query = $pdo->prepare("UPDATE insumos_utilizado SET estado='ANULADO' WHERE id_insumos_utilizado=:id");
    $query->execute(['id'=>$_POST['anular']]);
}
?>