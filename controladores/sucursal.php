<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT * FROM sucursales ORDER BY id_sucursal DESC");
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

    // Validar que el nombre no exista
    $queryCheck = $conexion->conectar()->prepare("SELECT COUNT(*) as total FROM sucursales WHERE nombre = :nombre");
    $queryCheck->execute(['nombre' => $json['nombre']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);

    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $conexion->conectar()->prepare("INSERT INTO sucursales(nombre, direccion, telefono, estado) VALUES(:nombre, :direccion, :telefono, :estado)");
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
    $query = $conexion->conectar()->prepare("SELECT * FROM sucursales WHERE id_sucursal=:id");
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

    // Obtener el nombre actual de la sucursal
    $queryCurrent = $conexion->conectar()->prepare("SELECT nombre FROM sucursales WHERE id_sucursal = :id");
    $queryCurrent->execute(['id' => $json['id']]);
    $current = $queryCurrent->fetch(PDO::FETCH_ASSOC);

    if($current){
        // Si el nombre no cambió, permitir la actualización sin validar duplicados
        if($json['nombre'] !== $current['nombre']){
            // Validar que el nombre no exista en otros registros
            $queryCheck = $conexion->conectar()->prepare("SELECT COUNT(*) as total FROM sucursales WHERE nombre = :nombre AND id_sucursal != :id");
            $queryCheck->execute(['nombre' => $json['nombre'], 'id' => $json['id']]);
            $result = $queryCheck->fetch(PDO::FETCH_ASSOC);

            if($result['total'] > 0){
                echo 'DUPLICADO';
                exit;
            }
        }
    } else {
        echo 'ERROR: Sucursal no encontrada';
        exit;
    }

    try {
        $query = $conexion->conectar()->prepare("UPDATE sucursales SET nombre=:nombre, direccion=:direccion, telefono=:telefono, estado=:estado WHERE id_sucursal=:id");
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
    $query = $conexion->conectar()->prepare("DELETE FROM sucursales WHERE id_sucursal=:id");
    $query->execute(['id'=>$_POST['eliminar']]);
}
?>
