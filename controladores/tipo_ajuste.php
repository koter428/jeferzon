<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT * FROM tipo_ajuste ORDER BY id_tipo_ajuste DESC");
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

    // Asegurar que el estado tenga un valor por defecto
    if(!isset($json['estado']) || empty($json['estado'])){
        $json['estado'] = 'ACTIVO';
    }

    // Validar que la descripción no exista
    $queryCheck = $conexion->conectar()->prepare("SELECT COUNT(*) as total FROM tipo_ajuste WHERE descripcion = :descripcion");
    $queryCheck->execute(['descripcion' => $json['descripcion']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);

    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $conexion->conectar()->prepare("INSERT INTO tipo_ajuste(descripcion, estado) VALUES(:descripcion, :estado)");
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
    $query = $conexion->conectar()->prepare("SELECT * FROM tipo_ajuste WHERE id_tipo_ajuste=:id");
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

    // Validar que la descripción no exista en otros registros
    $queryCheck = $conexion->conectar()->prepare("SELECT COUNT(*) as total FROM tipo_ajuste WHERE descripcion = :descripcion AND id_tipo_ajuste != :id");
    $queryCheck->execute(['descripcion' => $json['descripcion'], 'id' => $json['id']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);

    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $conexion->conectar()->prepare("UPDATE tipo_ajuste SET descripcion=:descripcion, estado=:estado WHERE id_tipo_ajuste=:id");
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
    $query = $conexion->conectar()->prepare("DELETE FROM tipo_ajuste WHERE id_tipo_ajuste=:id");
    $query->execute(['id'=>$_POST['eliminar']]);
}
?>
