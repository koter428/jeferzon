<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer_recepciones'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT r.id_recepcion, r.fecha_recepcion, r.id_cliente, r.id_equipo, 
               CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente, 
               CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo
        FROM recepcion_equipo r 
        JOIN cliente c ON r.id_cliente = c.id_cliente 
        JOIN persona p ON c.id_persona = p.id_persona
        JOIN equipo e ON r.id_equipo = e.id_equipo 
        LEFT JOIN marca m ON e.id_marca = m.id_marca
        LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
        WHERE r.estado = 'ACTIVO' 
        ORDER BY r.id_recepcion DESC
    ");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_empleados'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT u.id_usuario, u.usuario
        FROM usuario u
        JOIN cargo c ON u.id_cargo = c.id_cargo
        WHERE c.id_cargo = 1 AND c.estado = 'ACTIVO'
        ORDER BY u.usuario
    ");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_detalles_recepcion'])){
    $id_recepcion = $_POST['id_recepcion'];
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT r.*, CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente, 
               CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo
        FROM recepcion_equipo r 
        JOIN cliente c ON r.id_cliente = c.id_cliente 
        JOIN persona p ON c.id_persona = p.id_persona
        JOIN equipo e ON r.id_equipo = e.id_equipo 
        LEFT JOIN marca m ON e.id_marca = m.id_marca
        LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
        WHERE r.id_recepcion = :id_recepcion
    ");
    $query->execute(['id_recepcion' => $id_recepcion]);
    if($query->rowCount()){
        print_r(json_encode($query->fetch(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("
        SELECT d.id_diagnostico, d.fecha_diagnostico, d.descripcion, d.estado,
               CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente, 
               CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo
        FROM diagnostico d 
        JOIN cliente c ON d.id_cliente = c.id_cliente 
        JOIN persona p ON c.id_persona = p.id_persona
        JOIN equipo e ON d.id_equipo = e.id_equipo 
        LEFT JOIN marca m ON e.id_marca = m.id_marca
        LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
        ORDER BY d.id_diagnostico DESC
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
    
    // Insertar diagnóstico
    $stmt = $pdo->prepare("
        INSERT INTO diagnostico (id_recepcion, fecha_diagnostico, id_cliente, id_equipo, id_empleado, descripcion, estado) 
        VALUES (:id_recepcion, :fecha_diagnostico, :id_cliente, :id_equipo, :id_empleado, :descripcion, 'ACTIVO')
    ");
    $stmt->execute([
        'id_recepcion' => $json['id_recepcion'],
        'fecha_diagnostico' => $json['fecha_diagnostico'],
        'id_cliente' => $json['id_cliente'],
        'id_equipo' => $json['id_equipo'],
        'id_empleado' => $json['id_empleado'],
        'descripcion' => $json['descripcion']
    ]);
    
    $id_diagnostico = $pdo->lastInsertId();
    
    // Insertar detalles si existen
    if(isset($_POST['detalles'])){
        $detalles = json_decode($_POST['detalles'], true);
        foreach($detalles as $detalle){
            $stmt_detalle = $pdo->prepare("
                INSERT INTO detalle_diagnostico (id_diagostico, descripcion, costo_estimado) 
                VALUES (:id_diagostico, :descripcion, :costo_estimado)
            ");
            $stmt_detalle->execute([
                'id_diagostico' => $id_diagnostico,
                'descripcion' => $detalle['descripcion'],
                'costo_estimado' => $detalle['costo_estimado']
            ]);
        }
    }
    
    // Actualizar estado de la recepción a UTILIZADO
    $stmt_update = $pdo->prepare("
        UPDATE recepcion_equipo SET estado = 'UTILIZADO' WHERE id_recepcion = :id_recepcion
    ");
    $stmt_update->execute(['id_recepcion' => $json['id_recepcion']]);
    
    echo '1';
}

if(isset($_POST['anular'])){
    $id_diagnostico = $_POST['anular'];
    $conexion = new DB();
    $pdo = $conexion->conectar();
    
    // Obtener id_recepcion antes de anular
    $stmt = $pdo->prepare("SELECT id_recepcion FROM diagnostico WHERE id_diagnostico = :id_diagnostico");
    $stmt->execute(['id_diagnostico' => $id_diagnostico]);
    $diag = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($diag){
        // Anular diagnóstico
        $query = $pdo->prepare("
            UPDATE diagnostico SET estado = 'ANULADO' WHERE id_diagnostico = :id_diagnostico
        ");
        $query->execute(['id_diagnostico' => $id_diagnostico]);
        
        // Revertir estado de la recepción a ACTIVO
        $stmt_update = $pdo->prepare("
            UPDATE recepcion_equipo SET estado = 'ACTIVO' WHERE id_recepcion = :id_recepcion
        ");
        $stmt_update->execute(['id_recepcion' => $diag['id_recepcion']]);
    }
    
    echo '1';
}

if(isset($_POST['dameUltimoId'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT MAX(id_diagnostico) as id FROM diagnostico");
    $query->execute();
    $result = $query->fetch(PDO::FETCH_OBJ);
    echo $result->id ?? '0';
}
?>