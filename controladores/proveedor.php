<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT * FROM proveedor ORDER BY id_proveedor DESC");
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

    // Verificar duplicado antes de insertar
    $queryCheck = $conexion->conectar()->prepare("SELECT COUNT(*) as total FROM proveedor WHERE nombre_proveedor = :nombre_proveedor");
    $queryCheck->execute(['nombre_proveedor' => $json['nombre_proveedor']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);
    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $conexion->conectar()->prepare("INSERT INTO proveedor(nombre_proveedor, ruc, direccion, telefono, estado) VALUES(:nombre_proveedor, :ruc, :direccion, :telefono, :estado)");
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
    $query = $conexion->conectar()->prepare("SELECT * FROM proveedor WHERE id_proveedor=:id");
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

    // Asegurar que el estado tenga un valor por defecto
    if(!isset($json['estado']) || empty($json['estado'])){
        $json['estado'] = 'ACTIVO';
    }

    // Verificar duplicado antes de actualizar (excluyendo el registro actual)
    $queryCheck = $conexion->conectar()->prepare("SELECT COUNT(*) as total FROM proveedor WHERE nombre_proveedor = :nombre_proveedor AND id_proveedor != :id");
    $queryCheck->execute(['nombre_proveedor' => $json['nombre_proveedor'], 'id' => $json['id']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);
    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $conexion->conectar()->prepare("UPDATE proveedor SET nombre_proveedor=:nombre_proveedor, ruc=:ruc, direccion=:direccion, telefono=:telefono, estado=:estado WHERE id_proveedor=:id");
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
    $query = $conexion->conectar()->prepare("DELETE FROM proveedor WHERE id_proveedor=:id");
    $query->execute(['id'=>$_POST['eliminar']]);
}

// Métodos antiguos para compatibilidad
if (isset($_POST['leer_proveedor'])) {
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT `id_proveedor`, `nombre_proveedor`, `ruc`, `telefono`, `estado` FROM `proveedor`");
    $query->execute();
    if ($query->rowCount()) {
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    } else {
        echo "0";
    }
}

if (isset($_POST['leer_proveedor_id'])) {
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT `id_proveedor`, `nombre_proveedor`, `ruc`, `telefono`, `estado` FROM `proveedor` WHERE id_proveedor = :id");
    $query->execute([
        "id" => $_POST['leer_proveedor_id']
    ]);
    if ($query->rowCount()) {
        print_r(json_encode($query->fetch(PDO::FETCH_OBJ)));
    } else {
        echo "0";
    }
}
?>
