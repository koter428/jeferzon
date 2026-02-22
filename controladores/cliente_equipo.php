<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT ce.id_cliente_equipo, ce.id_cliente, ce.id_equipo, ce.imei, ce.tipo_pass, ce.pass, ce.estado, CONCAT(p.nombre, ' ', p.apellido) as cliente_nombre, CONCAT(m.descripcion, ' ', mo.descripcion, ' - ', e.descripcion) as equipo_nombre FROM cliente_equipo ce LEFT JOIN cliente c ON ce.id_cliente = c.id_cliente LEFT JOIN persona p ON c.id_persona = p.id_persona LEFT JOIN equipo e ON ce.id_equipo = e.id_equipo LEFT JOIN marca m ON e.id_marca = m.id_marca LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo ORDER BY ce.id_cliente_equipo DESC");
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

    // Verificar duplicado por IMEI
    $queryCheck = $pdo->prepare("SELECT COUNT(*) as total FROM cliente_equipo WHERE imei = :imei");
    $queryCheck->execute(['imei' => $json['imei']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);
    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $pdo->prepare("INSERT INTO cliente_equipo(id_cliente, id_equipo, imei, tipo_pass, pass, estado) VALUES(:id_cliente, :id_equipo, :imei, :tipo_pass, :pass, :estado)");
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
    $query = $conexion->conectar()->prepare("SELECT ce.id_cliente_equipo, ce.id_cliente, ce.id_equipo, ce.imei, ce.tipo_pass, ce.pass, ce.estado FROM cliente_equipo ce WHERE ce.id_cliente_equipo=:id");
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

    // Verificar duplicado por IMEI (excluyendo el registro actual)
    $queryCheck = $pdo->prepare("SELECT COUNT(*) as total FROM cliente_equipo WHERE imei = :imei AND id_cliente_equipo != :id");
    $queryCheck->execute(['imei' => $json['imei'], 'id' => $json['id']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);
    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $pdo->prepare("UPDATE cliente_equipo SET id_cliente=:id_cliente, id_equipo=:id_equipo, imei=:imei, tipo_pass=:tipo_pass, pass=:pass, estado=:estado WHERE id_cliente_equipo=:id");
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
    $query = $conexion->conectar()->prepare("DELETE FROM cliente_equipo WHERE id_cliente_equipo=:id");
    if($query->execute(['id'=>$_POST['eliminar']])){
        echo '1';
    } else {
        echo '0';
    }
}

if(isset($_POST['leer_clientes'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT c.id_cliente, CONCAT(p.nombre, ' ', p.apellido) as nombre FROM cliente c LEFT JOIN persona p ON c.id_persona = p.id_persona WHERE c.estado='ACTIVO' ORDER BY p.nombre");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo '0';
    }
}

if(isset($_POST['leer_equipos'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT e.id_equipo, CONCAT(m.descripcion, ' ', mo.descripcion, ' - ', e.descripcion) as nombre, e.descripcion FROM equipo e LEFT JOIN marca m ON e.id_marca = m.id_marca LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo WHERE e.estado = 'ACTIVO' ORDER BY m.descripcion, mo.descripcion, e.descripcion");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo '0';
    }
}

if(isset($_GET['validar_imei'])){
    $imei = $_GET['validar_imei'];
    $id_actual = isset($_GET['id_actual']) ? $_GET['id_actual'] : '0';
    
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT COUNT(*) as total FROM cliente_equipo WHERE imei = :imei AND id_cliente_equipo != :id_actual");
    $query->execute(['imei' => $imei, 'id_actual' => $id_actual]);
    $result = $query->fetch(PDO::FETCH_ASSOC);
    
    if($result['total'] > 0){
        echo 'DUPLICADO';
    } else {
        echo 'UNICO';
    }
}
?>