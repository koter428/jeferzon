<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT e.id_equipo, e.descripcion, e.id_marca, e.id_modelo, e.estado, m.descripcion as marca, mo.descripcion as modelo FROM equipo e LEFT JOIN marca m ON e.id_marca = m.id_marca LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo ORDER BY e.id_equipo DESC");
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
    $queryCheck = $conexion->conectar()->prepare("SELECT COUNT(*) as total FROM equipo WHERE descripcion = :descripcion");
    $queryCheck->execute(['descripcion' => $json['descripcion']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);
    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $conexion->conectar()->prepare("INSERT INTO equipo(descripcion, id_marca, id_modelo, estado) VALUES(:descripcion, :id_marca, :id_modelo, :estado)");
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
    $query = $conexion->conectar()->prepare("SELECT * FROM equipo WHERE id_equipo=:id");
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

    // Obtener la descripción actual del equipo
    $queryCurrent = $conexion->conectar()->prepare("SELECT descripcion FROM equipo WHERE id_equipo = :id");
    $queryCurrent->execute(['id' => $json['id']]);
    $current = $queryCurrent->fetch(PDO::FETCH_ASSOC);

    if($current){
        // Si la descripción no cambió, permitir la actualización sin validar duplicados
        if($json['descripcion'] !== $current['descripcion']){
            // Verificar duplicado antes de actualizar (excluyendo el registro actual)
            $queryCheck = $conexion->conectar()->prepare("SELECT COUNT(*) as total FROM equipo WHERE descripcion = :descripcion AND id_equipo != :id");
            $queryCheck->execute(['descripcion' => $json['descripcion'], 'id' => $json['id']]);
            $result = $queryCheck->fetch(PDO::FETCH_ASSOC);
            if($result['total'] > 0){
                echo 'DUPLICADO';
                exit;
            }
        }
    } else {
        echo 'ERROR: Equipo no encontrado';
        exit;
    }

    try {
        $query = $conexion->conectar()->prepare("UPDATE equipo SET descripcion=:descripcion, id_marca=:id_marca, id_modelo=:id_modelo, estado=:estado WHERE id_equipo=:id");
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
    $query = $conexion->conectar()->prepare("DELETE FROM equipo WHERE id_equipo=:id");
    $query->execute(['id'=>$_POST['eliminar']]);
}

if(isset($_POST['leer_marcas'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT id_marca, descripcion FROM marca WHERE estado='ACTIVO' ORDER BY descripcion");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo '0';
    }
}

if(isset($_POST['leer_modelos'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT id_modelo, descripcion FROM modelo WHERE estado='ACTIVO' ORDER BY descripcion");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo '0';
    }
}
?>
