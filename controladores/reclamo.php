<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer_servicios_terminados'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT st.id_servicio_terminado, st.fecha_terminado, st.observaciones, st.estado,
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
        WHERE st.estado = 'ENTREGADO'
        AND NOT EXISTS (
            SELECT 1 FROM reclamo r 
            WHERE r.id_servicio_terminado = st.id_servicio_terminado 
            AND r.estado = 'ACTIVO'
        )
        ORDER BY st.id_servicio_terminado DESC
    ");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_detalles_servicio_terminado'])){
    $id_servicio_terminado = $_POST['id_servicio_terminado'];
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT st.*, os.fecha_orden as fecha_orden, ps.fecha as fecha_presupuesto,
               d.fecha_diagnostico, d.descripcion as descripcion_diagnostico,
               r.fecha_recepcion, r.observacion as observacion_recepcion,
               p.nombre, p.apellido, e.descripcion as equipo_descripcion, m.descripcion as marca, mo.descripcion as modelo
        FROM servicio_terminado st
        JOIN orden_servicio os ON st.id_orden_servicio = os.id_orden_servicio
        JOIN presupuesto_servicio ps ON os.id_presupuesto_servicio = ps.id_presupuesto_servicio
        JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
        JOIN recepcion_equipo r ON d.id_recepcion = r.id_recepcion
        JOIN cliente c ON d.id_cliente = c.id_cliente
        JOIN persona p ON c.id_persona = p.id_persona
        JOIN equipo e ON d.id_equipo = e.id_equipo
        LEFT JOIN marca m ON e.id_marca = m.id_marca
        LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
        WHERE st.id_servicio_terminado = :id_servicio_terminado
    ");
    $query->execute(['id_servicio_terminado' => $id_servicio_terminado]);
    if($query->rowCount()){
        print_r(json_encode($query->fetch(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_reparaciones_servicio'])){
    $id_servicio_terminado = $_POST['id_servicio_terminado'];
    $conexion = new DB();
    try {
        $query = $conexion->conectar()->prepare("
            SELECT dst.id_detalle_servicio_terminado, dst.cantidad, dst.precio,
                   r.descripcion
            FROM detalle_servicio_terminado dst
            JOIN reparacion r ON dst.id_reparacion = r.id_reparacion
            WHERE dst.id_servicio_terminado = :id_servicio_terminado
            ORDER BY dst.id_detalle_servicio_terminado
        ");
        $query->execute(['id_servicio_terminado' => $id_servicio_terminado]);
        if($query->rowCount()){
            echo json_encode($query->fetchAll(PDO::FETCH_OBJ));
        }else{
            echo "0";
        }
    } catch (Exception $e) {
        echo "0"; // En caso de error, devolver "0" para evitar errores de JSON
    }
}

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT r.id_reclamo, r.fecha_reclamo, r.descripcion, r.estado,
               CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
               CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo
        FROM reclamo r
        JOIN servicio_terminado st ON r.id_servicio_terminado = st.id_servicio_terminado
        JOIN orden_servicio os ON st.id_orden_servicio = os.id_orden_servicio
        JOIN presupuesto_servicio ps ON os.id_presupuesto_servicio = ps.id_presupuesto_servicio
        JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
        JOIN cliente c ON d.id_cliente = c.id_cliente
        JOIN persona p ON c.id_persona = p.id_persona
        JOIN equipo e ON d.id_equipo = e.id_equipo
        LEFT JOIN marca m ON e.id_marca = m.id_marca
        LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
        ORDER BY r.id_reclamo DESC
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

    // Insertar reclamo
    $stmt = $pdo->prepare("
        INSERT INTO reclamo (id_servicio_terminado, fecha_reclamo, descripcion, id_usuario, estado)
        VALUES (:id_servicio_terminado, :fecha_reclamo, :descripcion, :id_usuario, 'ACTIVO')
    ");
    $stmt->execute([
        'id_servicio_terminado' => $json['id_servicio_terminado'],
        'fecha_reclamo' => $json['fecha_reclamo'],
        'descripcion' => $json['descripcion'],
        'id_usuario' => $_SESSION['usuario']['id_usuario']
    ]);

    $id_reclamo = $pdo->lastInsertId();

    // Insertar detalles si existen
    if(isset($_POST['detalles'])){
        $detalles = json_decode($_POST['detalles'], true);
        foreach($detalles as $detalle){
            $stmt_detalle = $pdo->prepare("
                INSERT INTO detalle_reclamos (id_reclamo, descripcion, estado)
                VALUES (:id_reclamo, :descripcion, :estado)
            ");
            $stmt_detalle->execute([
                'id_reclamo' => $id_reclamo,
                'descripcion' => $detalle['descripcion'],
                'estado' => $detalle['estado']
            ]);
        }
    }

    echo '1';
}

if(isset($_POST['anular'])){
    $id_reclamo = $_POST['anular'];
    $conexion = new DB();
    $pdo = $conexion->conectar();

    $stmt = $pdo->prepare("UPDATE reclamo SET estado = 'ANULADO' WHERE id_reclamo = :id");
    $stmt->execute(['id' => $id_reclamo]);

    echo '1';
}

if(isset($_POST['actualizar'])){
    $json = json_decode($_POST['actualizar'], true);
    $id_reclamo = $_POST['id_reclamo'];
    $conexion = new DB();
    $pdo = $conexion->conectar();

    // Actualizar reclamo principal
    $stmt = $pdo->prepare("
        UPDATE reclamo 
        SET fecha_reclamo = :fecha_reclamo, descripcion = :descripcion
        WHERE id_reclamo = :id_reclamo
    ");
    $stmt->execute([
        'fecha_reclamo' => $json['fecha_reclamo'],
        'descripcion' => $json['descripcion'],
        'id_reclamo' => $id_reclamo
    ]);

    // Eliminar detalles existentes
    $stmt_delete = $pdo->prepare("DELETE FROM detalle_reclamos WHERE id_reclamo = :id_reclamo");
    $stmt_delete->execute(['id_reclamo' => $id_reclamo]);

    // Insertar detalles actualizados si existen
    if(isset($_POST['detalles'])){
        $detalles = json_decode($_POST['detalles'], true);
        foreach($detalles as $detalle){
            $stmt_detalle = $pdo->prepare("
                INSERT INTO detalle_reclamos (id_reclamo, descripcion, estado)
                VALUES (:id_reclamo, :descripcion, :estado)
            ");
            $stmt_detalle->execute([
                'id_reclamo' => $id_reclamo,
                'descripcion' => $detalle['descripcion'],
                'estado' => $detalle['estado']
            ]);
        }
    }

    echo '1';
}

if(isset($_POST['leer_reclamo'])){
    $id_reclamo = $_POST['leer_reclamo'];
    $conexion = new DB();
    $pdo = $conexion->conectar();

    // Leer reclamo principal
    $stmt = $pdo->prepare("
        SELECT r.*, st.id_servicio_terminado, st.fecha_terminado, st.observaciones,
               CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
               CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo
        FROM reclamo r
        JOIN servicio_terminado st ON r.id_servicio_terminado = st.id_servicio_terminado
        JOIN orden_servicio os ON st.id_orden_servicio = os.id_orden_servicio
        JOIN presupuesto_servicio ps ON os.id_presupuesto_servicio = ps.id_presupuesto_servicio
        JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
        JOIN cliente c ON d.id_cliente = c.id_cliente
        JOIN persona p ON c.id_persona = p.id_persona
        JOIN equipo e ON d.id_equipo = e.id_equipo
        LEFT JOIN marca m ON e.id_marca = m.id_marca
        LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
        WHERE r.id_reclamo = :id_reclamo
    ");
    $stmt->execute(['id_reclamo' => $id_reclamo]);
    
    if($stmt->rowCount()){
        $reclamo = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Leer detalles del reclamo
        $stmt_detalles = $pdo->prepare("
            SELECT id_detalle_reclamo, descripcion, estado
            FROM detalle_reclamos
            WHERE id_reclamo = :id_reclamo
            ORDER BY id_detalle_reclamo
        ");
        $stmt_detalles->execute(['id_reclamo' => $id_reclamo]);
        $detalles = $stmt_detalles->fetchAll(PDO::FETCH_ASSOC);
        
        $reclamo['detalles'] = $detalles;
        print_r(json_encode($reclamo));
    }else{
        echo "0";
    }
}
?>