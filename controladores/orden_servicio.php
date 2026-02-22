<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer_presupuestos_aprobados'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT ps.id_presupuesto_servicio, ps.fecha, ps.condicion, ps.total_estimado,
               CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
               CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo
        FROM presupuesto_servicio ps
        JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
        JOIN cliente c ON d.id_cliente = c.id_cliente
        JOIN persona p ON c.id_persona = p.id_persona
        JOIN equipo e ON d.id_equipo = e.id_equipo
        LEFT JOIN marca m ON e.id_marca = m.id_marca
        LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
        WHERE ps.estado = 'ACTIVO'
        ORDER BY ps.id_presupuesto_servicio DESC
    ");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_presupuestos_realizados'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT ps.id_presupuesto_servicio, ps.fecha, ps.condicion, ps.total_estimado,
               CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
               CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo
        FROM presupuesto_servicio ps
        JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
        JOIN cliente c ON d.id_cliente = c.id_cliente
        JOIN persona p ON c.id_persona = p.id_persona
        JOIN equipo e ON d.id_equipo = e.id_equipo
        LEFT JOIN marca m ON e.id_marca = m.id_marca
        LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
        WHERE ps.estado = 'REALIZADO'
        ORDER BY ps.id_presupuesto_servicio DESC
    ");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_detalles_presupuesto'])){
    $id_presupuesto = $_POST['leer_detalles_presupuesto'];
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT ps.*, d.descripcion as descripcion_diagnostico, CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
               CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo
        FROM presupuesto_servicio ps
        JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
        JOIN cliente c ON d.id_cliente = c.id_cliente
        JOIN persona p ON c.id_persona = p.id_persona
        JOIN equipo e ON d.id_equipo = e.id_equipo
        LEFT JOIN marca m ON e.id_marca = m.id_marca
        LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
        WHERE ps.id_presupuesto_servicio = :id_presupuesto
    ");
    $query->execute(['id_presupuesto' => $id_presupuesto]);
    if($query->rowCount()){
        print_r(json_encode($query->fetch(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_reparaciones_presupuesto'])){
    $id_presupuesto = $_POST['leer_reparaciones_presupuesto'];
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT dps.id_detalle_presupuesto_servicio as id_detalle_presupuesto, r.descripcion, dps.precio_unitario, dps.sub_total, dps.id_reparacion
        FROM detalle_presupuesto_servicio dps
        JOIN reparacion r ON dps.id_reparacion = r.id_reparacion
        WHERE dps.id_presupuesto_servicio = :id_presupuesto
        ORDER BY r.descripcion
    ");
    $query->execute(['id_presupuesto' => $id_presupuesto]);
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT os.id_orden_servicio, os.fecha_orden, os.estado, os.total_orden,
               ps.id_presupuesto_servicio,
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
        ORDER BY os.id_orden_servicio DESC
    ");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_ordenes'])){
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
        ORDER BY os.id_orden_servicio DESC
    ");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_orden_simple'])){
    $id_orden = $_POST['leer_orden_simple'];
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT os.id_orden_servicio, os.fecha_orden, os.estado, os.total_orden,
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
        WHERE os.id_orden_servicio = :id_orden
    ");
    $query->execute(['id_orden' => $id_orden]);
    if($query->rowCount()){
        print_r(json_encode($query->fetch(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_orden_completa'])){
    $id_orden = $_POST['leer_orden_completa'];
    $conexion = new DB();
    $pdo = $conexion->conectar();

    // Obtener datos de la orden
    $query = $pdo->prepare("
        SELECT os.id_orden_servicio, os.fecha_orden, os.estado, os.total_orden,
               ps.id_presupuesto_servicio,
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
        WHERE os.id_orden_servicio = :id_orden
    ");
    $query->execute(['id_orden' => $id_orden]);
    $orden = $query->fetch(PDO::FETCH_OBJ);

    if($orden){
        // Obtener detalles de la orden
        $query_detalles = $pdo->prepare("
            SELECT dos.cantidad, dos.precio, r.descripcion
            FROM detalle_orden_servicio dos
            JOIN reparacion r ON dos.id_reparacion = r.id_reparacion
            WHERE dos.id_orden_servicio = :id_orden
        ");
        $query_detalles->execute(['id_orden' => $id_orden]);
        $detalles = $query_detalles->fetchAll(PDO::FETCH_OBJ);

        // Calcular subtotales
        foreach($detalles as $detalle){
            $detalle->subtotal = $detalle->cantidad * $detalle->precio;
        }

        $orden->detalles = $detalles;
        print_r(json_encode($orden));
    }else{
        echo "0";
    }
}

if(isset($_POST['guardar'])){
    $json = json_decode($_POST['guardar'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();

    try {
        $pdo->beginTransaction();

        // Insertar orden de servicio
        $stmt = $pdo->prepare("
            INSERT INTO orden_servicio (id_presupuesto_servicio, fecha_orden, estado, total_orden)
            VALUES (:id_presupuesto, :fecha_orden, 'ACTIVO', :total_orden)
        ");

        $total_orden = array_reduce($json['detalles'], function($sum, $item) {
            return $sum + ($item['cantidad'] * $item['precio_unitario']);
        }, 0);

        $stmt->execute([
            'id_presupuesto' => $json['id_presupuesto_servicio'],
            'fecha_orden' => $json['fecha_orden'],
            'total_orden' => $total_orden
        ]);

        $id_orden_servicio = $pdo->lastInsertId();

        // Insertar detalles
        $stmt_detalle = $pdo->prepare("
            INSERT INTO detalle_orden_servicio (id_orden_servicio, id_reparacion, cantidad, precio)
            VALUES (:id_orden, :id_reparacion, :cantidad, :precio)
        ");

        foreach($json['detalles'] as $detalle){
            // Obtener id_reparacion desde detalle_presupuesto_servicio
            $stmt_reparacion = $pdo->prepare("
                SELECT dps.id_reparacion
                FROM detalle_presupuesto_servicio dps
                WHERE dps.id_detalle_presupuesto_servicio = :id_detalle_presupuesto
            ");
            $stmt_reparacion->execute(['id_detalle_presupuesto' => $detalle['id_detalle_presupuesto']]);
            $id_reparacion = $stmt_reparacion->fetch(PDO::FETCH_OBJ)->id_reparacion;

            $stmt_detalle->execute([
                'id_orden' => $id_orden_servicio,
                'id_reparacion' => $id_reparacion,
                'cantidad' => $detalle['cantidad'],
                'precio' => $detalle['precio_unitario']
            ]);
        }

        $pdo->commit();

        // Update presupuesto status to UTILIZADO
        $stmt_update = $pdo->prepare("UPDATE presupuesto_servicio SET estado = 'UTILIZADO' WHERE id_presupuesto_servicio = :id_presupuesto");
        $stmt_update->execute(['id_presupuesto' => $json['id_presupuesto_servicio']]);

        echo "1";
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "0";
    }
}

if(isset($_POST['anular'])){
    $id_orden = $_POST['anular'];
    $motivo = isset($_POST['motivo']) ? $_POST['motivo'] : '';
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        UPDATE orden_servicio
        SET estado = 'ANULADO'
        WHERE id_orden_servicio = :id_orden AND estado = 'ACTIVO'
    ");
    $query->execute(['id_orden' => $id_orden]);
    if($query->rowCount()){
        echo "1";
    }else{
        echo "0";
    }
}

if(isset($_POST['completar'])){
    $id_orden = $_POST['completar'];
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        UPDATE orden_servicio
        SET estado = 'COMPLETADO'
        WHERE id_orden_servicio = :id_orden AND estado = 'ACTIVO'
    ");
    $query->execute(['id_orden' => $id_orden]);
    if($query->rowCount()){
        echo "1";
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_recepcion_presupuesto'])){
    $id_presupuesto = $_POST['leer_recepcion_presupuesto'];
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT rc.fecha_recepcion as fecha_recepcion, rd.descripcion as descripcion_recepcion
        FROM presupuesto_servicio ps
        JOIN diagnostico dc ON ps.id_diagnostico = dc.id_diagnostico
        JOIN recepcion_equipo rc ON dc.id_recepcion = rc.id_recepcion
        LEFT JOIN detalle_recepcion rd ON rc.id_recepcion = rd.id_recepcion
        WHERE ps.id_presupuesto_servicio = :id_presupuesto
        LIMIT 1
    ");
    $query->execute(['id_presupuesto' => $id_presupuesto]);
    if($query->rowCount()){
        print_r(json_encode($query->fetch(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_diagnostico_presupuesto'])){
    $id_presupuesto = $_POST['leer_diagnostico_presupuesto'];
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT dc.fecha_diagnostico, dc.descripcion as descripcion_diagnostico
        FROM presupuesto_servicio ps
        JOIN diagnostico dc ON ps.id_diagnostico = dc.id_diagnostico
        WHERE ps.id_presupuesto_servicio = :id_presupuesto
    ");
    $query->execute(['id_presupuesto' => $id_presupuesto]);
    if($query->rowCount()){
        print_r(json_encode($query->fetch(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['anular_orden_servicio'])){
    $id_orden = $_POST['anular_orden_servicio'];
    $conexion = new DB();
    
    // Obtener id_presupuesto_servicio
    $query = $conexion->conectar()->prepare("SELECT id_presupuesto_servicio FROM orden_servicio WHERE id_orden_servicio = :id_orden");
    $query->execute(['id_orden' => $id_orden]);
    if($query->rowCount()){
        $orden = $query->fetch(PDO::FETCH_OBJ);
        $id_presupuesto = $orden->id_presupuesto_servicio;
        
        // Anular orden
        $query1 = $conexion->conectar()->prepare("UPDATE orden_servicio SET estado = 'ANULADO' WHERE id_orden_servicio = :id_orden");
        $query1->execute(['id_orden' => $id_orden]);
        
        // Cambiar presupuesto a REALIZADO
        $query2 = $conexion->conectar()->prepare("UPDATE presupuesto_servicio SET estado = 'REALIZADO' WHERE id_presupuesto_servicio = :id_presupuesto");
        $query2->execute(['id_presupuesto' => $id_presupuesto]);
        
        echo "1";
    }else{
        echo "0";
    }
}
?>