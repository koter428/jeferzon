<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT c.id_pedido, c.fecha, c.observacion, c.estado, CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente FROM pedido_cliente c JOIN cliente cl ON cl.id_cliente=c.id_cliente JOIN persona p ON p.id_persona=cl.id_persona ORDER BY c.id_pedido DESC");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_activo'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT c.id_pedido, c.fecha, c.observacion, c.estado, c.id_cliente, CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente FROM pedido_cliente c JOIN cliente cl ON cl.id_cliente=c.id_cliente JOIN persona p ON p.id_persona=cl.id_persona WHERE c.estado='PENDIENTE' ORDER BY c.id_pedido DESC");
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
        $query = $pdo->prepare("INSERT INTO pedido_cliente(fecha, observacion, id_cliente, total, id_usuario, estado) VALUES(:fecha,:observacion,:cliente,0,:id_usuario,:estado)");
        $query->execute($json);
        if($query->rowCount() > 0){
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
    $query = $conexion->conectar()->prepare("SELECT MAX(id_pedido) AS id FROM pedido_cliente");
    $query->execute();
    $r = $query->fetch(PDO::FETCH_OBJ);
    echo $r ? $r->id : "0";
}

if(isset($_POST['guardar_detalle'])){
    $json = json_decode($_POST['guardar_detalle'], true);
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("INSERT INTO pedido_cliente_detalle(id_pedido, id_articulo, cantidad, precio, subtotal) VALUES(:id_pedido,:id_articulo,:cantidad,0,0)");
    $query->execute($json);
}

if(isset($_POST['leer_detalle'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT d.id_articulo, p.descripcion, d.cantidad, p.precio_venta as precio, p.id_impuesto FROM pedido_cliente_detalle d JOIN articulo p ON p.id_articulo=d.id_articulo WHERE d.id_pedido=:id");
    $query->execute(['id'=>$_POST['leer_detalle']]);
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo '0';
    }
}

if(isset($_POST['leer_uno'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT c.id_pedido, c.fecha, c.observacion, c.estado, c.id_cliente, CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente FROM pedido_cliente c JOIN cliente cl ON cl.id_cliente=c.id_cliente JOIN persona p ON p.id_persona=cl.id_persona WHERE c.id_pedido=:id");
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
        $query = $pdo->prepare("UPDATE pedido_cliente SET fecha=:fecha, observacion=:observacion, id_cliente=:cliente WHERE id_pedido=:id");
        if($query->execute($json)){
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
    $delete = $pdo->prepare("DELETE FROM pedido_cliente_detalle WHERE id_pedido=:id_pedido");
    $delete->execute(['id_pedido'=>$json['id_pedido']]);
    // Luego insertar el nuevo detalle
    foreach($json['detalles'] as $detalle){
        $insert = $pdo->prepare("INSERT INTO pedido_cliente_detalle(id_pedido, id_articulo, cantidad, precio, subtotal) VALUES(:id_pedido,:id_articulo,:cantidad,0,0)");
        $insert->execute([
            'id_pedido' => $json['id_pedido'],
            'id_articulo' => $detalle['id_articulo'],
            'cantidad' => $detalle['cantidad']
        ]);
    }
    echo '1';
}

if(isset($_POST['anular'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("UPDATE pedido_cliente SET estado='CANCELADO' WHERE id_pedido=:id");
    $query->execute(['id'=>$_POST['anular']]);
}

if(isset($_POST['cambiar_estado'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("UPDATE pedido_cliente SET estado='FACTURADO' WHERE id_pedido=:id");
    $query->execute(['id'=>$_POST['cambiar_estado']]);
}
if(isset($_POST['cambiar_estado_utilizado'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("UPDATE pedido_cliente SET estado='FACTURADO' WHERE id_pedido=:id");
    $query->execute([
        'id' => $_POST['cambiar_estado_utilizado']
    ]);
}
?>