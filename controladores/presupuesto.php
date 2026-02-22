<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer_diagnosticos'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT d.id_diagnostico, d.fecha_diagnostico, d.descripcion,
               CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
               CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo
        FROM diagnostico d
        JOIN cliente c ON d.id_cliente = c.id_cliente
        JOIN persona p ON c.id_persona = p.id_persona
        JOIN equipo e ON d.id_equipo = e.id_equipo
        LEFT JOIN marca m ON e.id_marca = m.id_marca
        LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
        WHERE d.estado = 'ACTIVO'
        ORDER BY d.id_diagnostico DESC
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
    $query = $conexion->conectar()->prepare("
        SELECT r.id_reparacion, r.descripcion, r.costo
        FROM reparacion r
        WHERE r.estado = 'ACTIVO'
        ORDER BY r.descripcion
    ");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_detalles_diagnostico'])){
    $id_diagnostico = $_POST['id_diagnostico'];
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT d.*, CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
               CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo
        FROM diagnostico d
        JOIN cliente c ON d.id_cliente = c.id_cliente
        JOIN persona p ON c.id_persona = p.id_persona
        JOIN equipo e ON d.id_equipo = e.id_equipo
        LEFT JOIN marca m ON e.id_marca = m.id_marca
        LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
        WHERE d.id_diagnostico = :id_diagnostico
    ");
    $query->execute(['id_diagnostico' => $id_diagnostico]);
    if($query->rowCount()){
        print_r(json_encode($query->fetch(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer'])){
    $conexion = new DB();
    $pdo = $conexion->conectar();
    $query = $pdo->prepare("
        SELECT ps.id_presupuesto_servicio, ps.fecha, ps.condicion, ps.total_estimado, ps.estado, ps.fecha_venci,
               CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
               CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo
        FROM presupuesto_servicio ps
        JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
        JOIN cliente c ON d.id_cliente = c.id_cliente
        JOIN persona p ON c.id_persona = p.id_persona
        JOIN equipo e ON d.id_equipo = e.id_equipo
        LEFT JOIN marca m ON e.id_marca = m.id_marca
        LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
        ORDER BY ps.id_presupuesto_servicio DESC
    ");
    $query->execute();
    $resultados = $query->fetchAll(PDO::FETCH_OBJ);

    // Verificar vencimiento y actualizar estado
    $hoy = date('Y-m-d');
    foreach ($resultados as $item) {
        if ($item->estado === 'ACTIVO' && $item->fecha_venci && $item->fecha_venci < $hoy) {
            $updateStmt = $pdo->prepare("UPDATE presupuesto_servicio SET estado = 'VENCIDO' WHERE id_presupuesto_servicio = :id");
            $updateStmt->execute(['id' => $item->id_presupuesto_servicio]);
            $item->estado = 'VENCIDO';
        }
    }

    if(count($resultados) > 0){
        print_r(json_encode($resultados));
    }else{
        echo "0";
    }
}

if(isset($_POST['guardar'])){
    $json = json_decode($_POST['guardar'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();

    // Insertar presupuesto
    $stmt = $pdo->prepare("
        INSERT INTO presupuesto_servicio (id_diagnostico, condicion, fecha, fecha_venci, total_estimado, estado)
        VALUES (:id_diagnostico, :condicion, :fecha, :fecha_venci, :total_estimado, 'ACTIVO')
    ");
    $stmt->execute([
        'id_diagnostico' => $json['id_diagnostico'],
        'condicion' => $json['condicion'],
        'fecha' => $json['fecha'],
        'fecha_venci' => $json['fecha_venci'],
        'total_estimado' => $json['total_estimado']
    ]);

    $id_presupuesto = $pdo->lastInsertId();

    // Insertar detalles si existen
    if(isset($_POST['detalles'])){
        $detalles = json_decode($_POST['detalles'], true);
        foreach($detalles as $detalle){
            $stmt_detalle = $pdo->prepare("
                INSERT INTO detalle_presupuesto_servicio (id_presupuesto_servicio, id_reparacion, precio_unitario, sub_total)
                VALUES (:id_presupuesto_servicio, :id_reparacion, :precio_unitario, :sub_total)
            ");
            $stmt_detalle->execute([
                'id_presupuesto_servicio' => $id_presupuesto,
                'id_reparacion' => $detalle['id_reparacion'],
                'precio_unitario' => $detalle['precio_unitario'],
                'sub_total' => $detalle['sub_total']
            ]);
        }
    }
    
    // Actualizar estado del diagnóstico a UTILIZADO
    $stmt_update = $pdo->prepare("
        UPDATE diagnostico SET estado = 'UTILIZADO' WHERE id_diagnostico = :id_diagnostico
    ");
    $stmt_update->execute(['id_diagnostico' => $json['id_diagnostico']]);
    
    echo '1';
}

if(isset($_POST['anular'])){
    $id_presupuesto = $_POST['anular'];
    $conexion = new DB();
    $pdo = $conexion->conectar();
    
    // Obtener id_diagnostico antes de anular
    $stmt = $pdo->prepare("SELECT id_diagnostico FROM presupuesto_servicio WHERE id_presupuesto_servicio = :id_presupuesto");
    $stmt->execute(['id_presupuesto' => $id_presupuesto]);
    $presupuesto = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($presupuesto){
        // Anular presupuesto
        $query = $pdo->prepare("
            UPDATE presupuesto_servicio SET estado = 'ANULADO' WHERE id_presupuesto_servicio = :id_presupuesto
        ");
        $query->execute(['id_presupuesto' => $id_presupuesto]);
        
        // Revertir estado del diagnóstico a ACTIVO
        $stmt_update = $pdo->prepare("
            UPDATE diagnostico SET estado = 'ACTIVO' WHERE id_diagnostico = :id_diagnostico
        ");
        $stmt_update->execute(['id_diagnostico' => $presupuesto['id_diagnostico']]);
    }
    
    echo '1';
}if(isset($_POST['realizar'])){
    $id_presupuesto = $_POST['realizar'];
    $conexion = new DB();
    $pdo = $conexion->conectar();

    // Cambiar estado a REALIZADO o similar
    $query = $pdo->prepare("
        UPDATE presupuesto_servicio SET estado = 'REALIZADO' WHERE id_presupuesto_servicio = :id_presupuesto
    ");
    $query->execute(['id_presupuesto' => $id_presupuesto]);

    echo '1';
}

if(isset($_POST['dameUltimoId'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT MAX(id_presupuesto_servicio) as id FROM presupuesto_servicio");
    $query->execute();
    $result = $query->fetch(PDO::FETCH_OBJ);
    echo $result->id ?? '0';
}
?>