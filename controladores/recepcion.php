<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer_clientes'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT c.id_cliente, CONCAT(p.nombre, ' ', p.apellido) as nombre_completo FROM cliente c JOIN persona p ON c.id_persona = p.id_persona WHERE c.estado='ACTIVO' ORDER BY p.nombre");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_equipos'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT e.id_equipo, CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_completa FROM equipo e LEFT JOIN marca m ON e.id_marca = m.id_marca LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo WHERE e.estado='ACTIVO' ORDER BY e.descripcion");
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

if(isset($_POST['leer_equipos_por_cliente'])){
    $id_cliente = $_POST['id_cliente'];
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT ce.id_equipo, CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion, ' (IMEI: ', ce.imei, ')') as descripcion_completa FROM cliente_equipo ce JOIN equipo e ON e.id_equipo=ce.id_equipo LEFT JOIN marca m ON e.id_marca = m.id_marca LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo WHERE ce.id_cliente=:id_cliente AND ce.estado='ACTIVO' ORDER BY e.descripcion");
    $query->execute(['id_cliente'=>$id_cliente]);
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
    $query = $conexion->conectar()->prepare("SELECT r.id_recepcion, r.fecha_recepcion, r.estado, CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente, CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo FROM recepcion_equipo r JOIN cliente c ON c.id_cliente=r.id_cliente JOIN persona p ON c.id_persona = p.id_persona JOIN equipo e ON e.id_equipo=r.id_equipo LEFT JOIN marca m ON e.id_marca = m.id_marca LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo ORDER BY r.id_recepcion DESC");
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
        
        $cabecera_data = array_intersect_key($json, array_flip(['fecha_recepcion', 'id_cliente', 'id_equipo', 'observacion', 'id_usuario', 'id_sucursal']));
        $query = $pdo->prepare("INSERT INTO recepcion_equipo(fecha_recepcion, id_cliente, id_equipo, observacion, id_usuario, id_sucursal) VALUES(:fecha_recepcion,:id_cliente,:id_equipo,:observacion,:id_usuario,:id_sucursal)");
        $query->execute($cabecera_data);
        $id_recepcion = $pdo->lastInsertId();
        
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
    $query = $conexion->conectar()->prepare("SELECT MAX(id_recepcion) AS id FROM recepcion_equipo");
    $query->execute();
    $r = $query->fetch(PDO::FETCH_OBJ);
    echo $r ? $r->id : "0";
}

if(isset($_POST['guardar_detalle'])){
    $json = json_decode($_POST['guardar_detalle'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();
    $query = $pdo->prepare("INSERT INTO detalle_recepcion(id_recepcion, descripcion, estado) VALUES(:id_recepcion,:descripcion,:estado)");
    $query->execute($json);
}

if(isset($_POST['leer_detalle'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT descripcion, estado FROM detalle_recepcion WHERE id_recepcion=:id");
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
    
    // Anular la recepción (eliminar físicamente)
    $query = $pdo->prepare("DELETE FROM recepcion_equipo WHERE id_recepcion=:id");
    $query->execute(['id'=>$_POST['anular']]);
    
    // También eliminar los detalles asociados
    $query_det = $pdo->prepare("DELETE FROM detalle_recepcion WHERE id_recepcion=:id");
    $query_det->execute(['id'=>$_POST['anular']]);
}
?>