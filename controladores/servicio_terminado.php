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
        ORDER BY os.id_orden_servicio DESC
    ");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_reparaciones'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT r.id_reparacion, r.descripcion, r.costo FROM reparacion r WHERE r.estado = 'ACTIVO' ORDER BY r.descripcion");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_detalles_orden_servicio'])){
    $id_orden_servicio = $_POST['id_orden_servicio'];
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT os.*, ps.fecha as fecha_presupuesto, ps.condicion, ps.total_estimado,
               d.fecha_diagnostico, d.descripcion as descripcion_diagnostico,
               r.fecha_recepcion, r.observacion as observacion_recepcion,
               p.nombre, p.apellido, e.descripcion as equipo_descripcion, m.descripcion as marca, mo.descripcion as modelo
        FROM orden_servicio os
        JOIN presupuesto_servicio ps ON os.id_presupuesto_servicio = ps.id_presupuesto_servicio
        JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
        JOIN recepcion_equipo r ON d.id_recepcion = r.id_recepcion
        JOIN cliente c ON d.id_cliente = c.id_cliente
        JOIN persona p ON c.id_persona = p.id_persona
        JOIN equipo e ON d.id_equipo = e.id_equipo
        LEFT JOIN marca m ON e.id_marca = m.id_marca
        LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
        WHERE os.id_orden_servicio = :id_orden_servicio
    ");
    $query->execute(['id_orden_servicio' => $id_orden_servicio]);
    if($query->rowCount()){
        print_r(json_encode($query->fetch(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT st.id_servicio_terminado, st.fecha_terminado, st.observaciones, st.total, st.estado,
               CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
               CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo
        FROM servicio_terminado st
        JOIN orden_servicio os ON st.id_orden_servicio = os.id_orden_servicio
        JOIN presupuesto_servicio ps ON os.id_presupuesto_servicio = ps.id_presupuesto_servicio
        JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
        JOIN cliente c ON d.id_cliente = c.id_cliente
        JOIN persona p ON c.id_persona = p.id_persona
        JOIN equipo e ON d.id_equipo = e.id_equipo
        LEFT JOIN marca m ON e.id_marca = m.id_marca
        LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
        ORDER BY st.id_servicio_terminado DESC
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

    // Insertar servicio terminado
    $stmt = $pdo->prepare("
        INSERT INTO servicio_terminado (id_orden_servicio, fecha_terminado, observaciones, total, estado)
        VALUES (:id_orden_servicio, :fecha_terminado, :observaciones, :total, 'TERMINADO')
    ");
    $stmt->execute([
        'id_orden_servicio' => $json['id_orden_servicio'],
        'fecha_terminado' => $json['fecha_terminado'],
        'observaciones' => $json['observaciones'],
        'total' => $json['total']
    ]);

    $id_servicio_terminado = $pdo->lastInsertId();

    // Insertar detalles desde las reparaciones del presupuesto
    $stmt_detalles = $pdo->prepare("
        INSERT INTO detalle_servicio_terminado (id_servicio_terminado, id_reparacion, cantidad, precio)
        SELECT :id_servicio_terminado, dps.id_reparacion, dos.cantidad, dps.precio_unitario
        FROM detalle_presupuesto_servicio dps
        JOIN presupuesto_servicio ps ON dps.id_presupuesto_servicio = ps.id_presupuesto_servicio
        JOIN orden_servicio os ON ps.id_presupuesto_servicio = os.id_presupuesto_servicio
        JOIN detalle_orden_servicio dos ON os.id_orden_servicio = dos.id_orden_servicio AND dps.id_reparacion = dos.id_reparacion
        WHERE os.id_orden_servicio = :id_orden_servicio
    ");
    $stmt_detalles->execute([
        'id_servicio_terminado' => $id_servicio_terminado,
        'id_orden_servicio' => $json['id_orden_servicio']
    ]);

    // Actualizar estado de la orden de servicio a TERMINADO
    $stmt_update = $pdo->prepare("
        UPDATE orden_servicio SET estado = 'TERMINADO' WHERE id_orden_servicio = :id_orden_servicio
    ");
    $stmt_update->execute(['id_orden_servicio' => $json['id_orden_servicio']]);

    echo '1';
}

if(isset($_POST['anular'])){
    $id_servicio_terminado = $_POST['anular'];
    $conexion = new DB();
    $pdo = $conexion->conectar();

    $stmt = $pdo->prepare("UPDATE servicio_terminado SET estado = 'ANULADO' WHERE id_servicio_terminado = :id");
    $stmt->execute(['id' => $id_servicio_terminado]);

    echo '1';
}

if(isset($_POST['entregar_equipo'])){
    $id_servicio_terminado = $_POST['entregar_equipo'];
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

    try {
        // Insertar en tabla entrega_equipo
        $query = $pdo->prepare("
            INSERT INTO entrega_equipo (fecha_entrega, id_trabajo_terminado, id_usuario, estado)
            VALUES (CURDATE(), :id_trabajo_terminado, :id_usuario, 'ENTREGADO')
        ");
        $query->execute([
            'id_trabajo_terminado' => $id_servicio_terminado,
            'id_usuario' => $_SESSION['usuario']['id_usuario']
        ]);

        echo '1';
    } catch (Exception $e) {
        echo 'Error al entregar equipo: ' . $e->getMessage();
    }
}

if(isset($_POST['entregar_servicio_terminado'])){
    $id_servicio_terminado = $_POST['entregar_servicio_terminado'];
    $conexion = new DB();
    $pdo = $conexion->conectar();

    try {
        // Cambiar el estado del servicio terminado a ENTREGADO
        $query = $pdo->prepare("
            UPDATE servicio_terminado SET estado = 'ENTREGADO' WHERE id_servicio_terminado = :id_servicio_terminado
        ");
        $result = $query->execute(['id_servicio_terminado' => $id_servicio_terminado]);

        if ($result && $query->rowCount() > 0) {
            echo '1';
        } else {
            echo 'Error: No se pudo actualizar el estado';
        }
    } catch (Exception $e) {
        echo 'Error al entregar servicio terminado: ' . $e->getMessage();
    }
}

if(isset($_POST['leer_reparaciones_orden'])){
    $id_orden_servicio = $_POST['id_orden_servicio'];
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT dos.id_reparacion, r.descripcion, dos.cantidad, dos.precio FROM detalle_orden_servicio dos JOIN reparacion r ON dos.id_reparacion = r.id_reparacion WHERE dos.id_orden_servicio = :id_orden_servicio ORDER BY r.descripcion");
    $query->execute(['id_orden_servicio' => $id_orden_servicio]);
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_insumos_orden'])){
    $id_orden_servicio = $_POST['id_orden_servicio'];
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT a.descripcion as articulo, d.descripcion as deposito, diu.cantidad
        FROM detalle_insumos_utilizados diu
        JOIN insumos_utilizado iu ON diu.id_insumos_utilizados = iu.id_insumos_utilizado
        JOIN articulo a ON diu.id_articulo = a.id_articulo
        JOIN deposito d ON diu.id_deposito = d.id_deposito
        WHERE iu.id_orden_servicio = :id_orden_servicio
        AND iu.estado = 'ACTIVO'
    ");
    $query->execute(['id_orden_servicio' => $id_orden_servicio]);
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}
?>
