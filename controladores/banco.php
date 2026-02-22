<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT * FROM bancos ORDER BY id_banco DESC");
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

    // Verificar duplicado antes de insertar
    $queryCheck = $pdo->prepare("SELECT COUNT(*) as total FROM bancos WHERE nombre = :nombre");
    $queryCheck->execute(['nombre' => $json['nombre']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);
    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $pdo->prepare("INSERT INTO bancos(nombre, codigo, estado) VALUES(:nombre, :codigo, :estado)");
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
    $query = $conexion->conectar()->prepare("SELECT * FROM bancos WHERE id_banco=:id");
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

    // Verificar duplicado antes de actualizar (excluyendo el registro actual)
    $queryCheck = $pdo->prepare("SELECT COUNT(*) as total FROM bancos WHERE nombre = :nombre AND id_banco != :id");
    $queryCheck->execute(['nombre' => $json['nombre'], 'id' => $json['id']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);
    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $pdo->prepare("UPDATE bancos SET nombre=:nombre, codigo=:codigo, estado=:estado WHERE id_banco=:id");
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
    $query = $conexion->conectar()->prepare("DELETE FROM bancos WHERE id_banco=:id");
    $query->execute(['id'=>$_POST['eliminar']]);
}
?>
