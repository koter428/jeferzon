<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT c.id_cliente, c.estado, p.nombre, p.apellido, p.cedula_ruc, p.telefono FROM cliente c LEFT JOIN persona p ON c.id_persona = p.id_persona ORDER BY c.id_cliente DESC");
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
    $queryCheck = $pdo->prepare("SELECT COUNT(*) as total FROM cliente WHERE id_persona = :id_persona");
    $queryCheck->execute(['id_persona' => $json['id_persona']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);
    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $pdo->prepare("INSERT INTO cliente(id_persona, estado) VALUES(:id_persona, :estado)");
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
    $query = $conexion->conectar()->prepare("SELECT c.id_cliente, c.id_persona, c.estado, p.nombre, p.apellido, p.cedula_ruc, p.telefono FROM cliente c LEFT JOIN persona p ON c.id_persona = p.id_persona WHERE c.id_cliente=:id");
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
    $queryCheck = $pdo->prepare("SELECT COUNT(*) as total FROM cliente WHERE id_persona = :id_persona AND id_cliente != :id");
    $queryCheck->execute(['id_persona' => $json['id_persona'], 'id' => $json['id']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);
    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $pdo->prepare("UPDATE cliente SET id_persona=:id_persona, estado=:estado WHERE id_cliente=:id");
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
    $query = $conexion->conectar()->prepare("DELETE FROM cliente WHERE id_cliente=:id");
    $query->execute(['id'=>$_POST['eliminar']]);
}

if(isset($_POST['leer_personas'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT id_persona, CONCAT(nombre, ' ', apellido) as nombre FROM persona WHERE estado='ACTIVO' ORDER BY nombre");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo '0';
    }
}

if(isset($_POST['guardar_persona'])){
    $json = json_decode($_POST['guardar_persona'], true);
    $conexion = new DB();

    // Agregar fecha de creación si no está presente
    if(!isset($json['fecha_creacion'])){
        $json['fecha_creacion'] = date('Y-m-d');
    }

    // Verificar duplicado antes de insertar
    $queryCheck = $conexion->conectar()->prepare("SELECT COUNT(*) as total FROM persona WHERE nombre = :nombre AND apellido = :apellido");
    $queryCheck->execute(['nombre' => $json['nombre'], 'apellido' => $json['apellido']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);

    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $conexion->conectar()->prepare("INSERT INTO persona(fecha_creacion, nombre, apellido, cedula_ruc, telefono, estado) VALUES(:fecha_creacion, :nombre, :apellido, :cedula, :telefono, :estado)");
        if($query->execute([
            'fecha_creacion' => $json['fecha_creacion'],
            'nombre' => $json['nombre'],
            'apellido' => $json['apellido'],
            'cedula' => $json['cedula'] ?? '',
            'telefono' => $json['telefono'] ?? '',
            'estado' => $json['estado']
        ])){
            echo '1';
        } else {
            echo '0';
        }
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}
?>
