<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT c.id_orden, c.fecha, c.observacion, c.total, c.estado, c.id_presupuesto_compra_cabecera, p.nombre_proveedor FROM orden_compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor ORDER BY c.id_orden DESC");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo "0";
    }
}

if(isset($_POST['leer_presupuestos_activos'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT c.id_presupuesto_cabecera, c.fecha, c.descripcion, p.nombre_proveedor FROM presupuesto_compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor WHERE c.estado IN ('PENDIENTE', 'ACTIVO') ORDER BY c.id_presupuesto_cabecera DESC");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo '0';
    }
}

if(isset($_POST['cargar_desde_presupuesto'])){
    $id_presupuesto = $_POST['cargar_desde_presupuesto'];
    $conexion = new DB();
    
    // Cargar cabecera del presupuesto
    $query_cab = $conexion->conectar()->prepare("SELECT c.id_presupuesto_cabecera, c.fecha, c.descripcion, c.id_proveedor, c.id_deposito, p.nombre_proveedor FROM presupuesto_compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor WHERE c.id_presupuesto_cabecera=:id AND c.estado IN ('PENDIENTE', 'ACTIVO')");
    $query_cab->execute(['id'=>$id_presupuesto]);
    $cab = $query_cab->fetch(PDO::FETCH_OBJ);
    
    if(!$cab){
        echo '0';
        exit;
    }
    
    // Cargar detalle del presupuesto
    $query_det = $conexion->conectar()->prepare("SELECT d.id_producto, p.descripcion, d.cantidad, d.precio FROM presupuesto_compra_detalle d JOIN articulo p ON p.id_articulo=d.id_producto WHERE d.id_presupuesto=:id");
    $query_det->execute(['id'=>$id_presupuesto]);
    $det = $query_det->fetchAll(PDO::FETCH_OBJ);
    
    $resultado = [
        'cabecera' => $cab,
        'detalle' => $det
    ];
    
    print_r(json_encode($resultado));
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
        $query = $pdo->prepare("INSERT INTO orden_compra_cabecera(fecha, observacion, id_proveedor, id_deposito, total, id_usuario, estado, id_presupuesto_compra_cabecera) VALUES(:fecha,:observacion,:id_proveedor,:id_deposito,:total,:id_usuario,:estado,:id_presupuesto_compra_cabecera)");
        $query->execute($json);
        if($query->rowCount() > 0){
            // Si se basó en un presupuesto, marcar el presupuesto como utilizado
            if(isset($json['id_presupuesto_compra_cabecera']) && $json['id_presupuesto_compra_cabecera'] > 0){
                $update_presupuesto = $pdo->prepare("UPDATE presupuesto_compra_cabecera SET estado='UTILIZADO' WHERE id_presupuesto_cabecera=:id");
                $update_presupuesto->execute(['id'=>$json['id_presupuesto_compra_cabecera']]);
            }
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
    $query = $conexion->conectar()->prepare("SELECT MAX(id_orden) AS id FROM orden_compra_cabecera");
    $query->execute();
    $r = $query->fetch(PDO::FETCH_OBJ);
    echo $r ? $r->id : "0";
}

if(isset($_POST['guardar_detalle'])){
    $json = json_decode($_POST['guardar_detalle'], true);
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("INSERT INTO orden_compra_detalle(id_orden, id_producto, cantidad, precio) VALUES(:id_orden,:id_producto,:cantidad,:precio)");
    $query->execute($json);
}

if(isset($_POST['leer_detalle'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT d.id_producto, p.descripcion, d.cantidad, d.precio FROM orden_compra_detalle d JOIN articulo p ON p.id_articulo=d.id_producto WHERE d.id_orden=:id");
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
    
    // Primero, obtener el id_presupuesto_compra_cabecera si existe
    $query_select = $pdo->prepare("SELECT id_presupuesto_compra_cabecera FROM orden_compra_cabecera WHERE id_orden=:id");
    $query_select->execute(['id'=>$_POST['anular']]);
    $orden = $query_select->fetch(PDO::FETCH_OBJ);
    
    // Anular la orden
    $query = $pdo->prepare("UPDATE orden_compra_cabecera SET estado='ANULADO' WHERE id_orden=:id");
    $query->execute(['id'=>$_POST['anular']]);
    
    // Si tenía un presupuesto asociado, cambiar el presupuesto a PENDIENTE
    if($orden && $orden->id_presupuesto_compra_cabecera > 0){
        $update_presupuesto = $pdo->prepare("UPDATE presupuesto_compra_cabecera SET estado='PENDIENTE' WHERE id_presupuesto_cabecera=:id");
        $update_presupuesto->execute(['id'=>$orden->id_presupuesto_compra_cabecera]);
    }
}
?>