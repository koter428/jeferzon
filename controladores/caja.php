<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT c.*, s.nombre as sucursal FROM caja c LEFT JOIN sucursales s ON c.id_sucursal = s.id_sucursal ORDER BY c.id_caja DESC");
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

    // Validar que la descripción no exista
    $queryCheck = $conexion->conectar()->prepare("SELECT COUNT(*) as total FROM caja WHERE descripcion = :descripcion");
    $queryCheck->execute(['descripcion' => $json['descripcion']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);

    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $conexion->conectar()->prepare("INSERT INTO caja(id_sucursal, descripcion, estado) VALUES(:id_sucursal, :descripcion, :estado)");
        if($query->execute($json)){
            echo '1';
        } else {
            echo '0';
        }
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

if(isset($_POST['leer_uno'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT * FROM caja WHERE id_caja=:id");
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

    // Obtener la descripción actual de la caja
    $queryCurrent = $conexion->conectar()->prepare("SELECT descripcion FROM caja WHERE id_caja = :id");
    $queryCurrent->execute(['id' => $json['id']]);
    $current = $queryCurrent->fetch(PDO::FETCH_ASSOC);

    if($current){
        // Si la descripción no cambió, permitir la actualización sin validar duplicados
        if($json['descripcion'] !== $current['descripcion']){
            // Validar que la descripción no exista en otros registros
            $queryCheck = $conexion->conectar()->prepare("SELECT COUNT(*) as total FROM caja WHERE descripcion = :descripcion AND id_caja != :id");
            $queryCheck->execute(['descripcion' => $json['descripcion'], 'id' => $json['id']]);
            $result = $queryCheck->fetch(PDO::FETCH_ASSOC);

            if($result['total'] > 0){
                echo 'DUPLICADO';
                exit;
            }
        }
    } else {
        echo 'ERROR: Caja no encontrada';
        exit;
    }

    try {
        $query = $conexion->conectar()->prepare("UPDATE caja SET id_sucursal=:id_sucursal, descripcion=:descripcion, estado=:estado WHERE id_caja=:id");
        if($query->execute($json)){
            echo '1';
        } else {
            echo '0';
        }
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

if(isset($_POST['eliminar'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("DELETE FROM caja WHERE id_caja=:id");
    $query->execute(['id'=>$_POST['eliminar']]);
}
?>
