<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT c.id_pedido_compra, c.fecha, c.observacion, c.estado, c.id_deposito, p.nombre_proveedor FROM pedido_compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor ORDER BY c.id_pedido_compra DESC");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_activo'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT c.id_pedido_compra, c.fecha, c.observacion, c.estado, c.id_proveedor, c.id_deposito, p.nombre_proveedor FROM pedido_compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor WHERE c.estado='PENDIENTE' ORDER BY c.id_pedido_compra DESC");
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
        $query = $pdo->prepare("INSERT INTO pedido_compra_cabecera(fecha, observacion, id_proveedor, id_deposito, id_usuario, estado) VALUES(:fecha,:observacion,:proveedor,:deposito,:id_usuario,:estado)");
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
    $query = $conexion->conectar()->prepare("SELECT MAX(id_pedido_compra) AS id FROM pedido_compra_cabecera");
    $query->execute();
    $r = $query->fetch(PDO::FETCH_OBJ);
    echo $r ? $r->id : "0";
}

if(isset($_POST['guardar_detalle'])){
    $json = json_decode($_POST['guardar_detalle'], true);
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("INSERT INTO pedido_compra_detalle(id_pedido_compra, id_producto, cantidad) VALUES(:id_pedido_compra,:id_producto,:cantidad)");
    $query->execute($json);
}

if(isset($_POST['leer_detalle'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT d.id_producto, p.descripcion, d.cantidad FROM pedido_compra_detalle d JOIN articulo p ON p.id_articulo=d.id_producto WHERE d.id_pedido_compra=:id");
    $query->execute(['id'=>$_POST['leer_detalle']]);
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo '0';
    }
}

if(isset($_POST['leer_uno'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT c.id_pedido_compra, c.fecha, c.observacion, c.estado, c.id_deposito, c.id_proveedor, p.nombre_proveedor FROM pedido_compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor WHERE c.id_pedido_compra=:id");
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
        $query = $pdo->prepare("UPDATE pedido_compra_cabecera SET fecha=:fecha, observacion=:observacion, id_proveedor=:proveedor, id_deposito=:deposito WHERE id_pedido_compra=:id");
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
    $delete = $pdo->prepare("DELETE FROM pedido_compra_detalle WHERE id_pedido_compra=:id_pedido_compra");
    $delete->execute(['id_pedido_compra'=>$json['id_pedido_compra']]);
    // Luego insertar el nuevo detalle
    foreach($json['detalles'] as $detalle){
        $insert = $pdo->prepare("INSERT INTO pedido_compra_detalle(id_pedido_compra, id_producto, cantidad) VALUES(:id_pedido_compra,:id_producto,:cantidad)");
        $insert->execute([
            'id_pedido_compra' => $json['id_pedido_compra'],
            'id_producto' => $detalle['id_producto'],
            'cantidad' => $detalle['cantidad']
        ]);
    }
    echo '1';
}

if(isset($_POST['anular'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("UPDATE pedido_compra_cabecera SET estado='ANULADO' WHERE id_pedido_compra=:id");
    $query->execute(['id'=>$_POST['anular']]);
}

if(isset($_POST['cambiar_estado'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("UPDATE pedido_compra_cabecera SET estado='UTILIZADO' WHERE id_pedido_compra=:id");
    $query->execute(['id'=>$_POST['cambiar_estado']]);
}
if(isset($_POST['cambiar_estado_utilizado'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("UPDATE pedido_compra_cabecera SET estado='UTILIZADO' WHERE id_pedido_compra=:id");
    $query->execute([
        'id' => $_POST['cambiar_estado_utilizado']
    ]);
}
?>