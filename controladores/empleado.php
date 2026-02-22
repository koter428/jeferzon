<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT e.id_empleado, e.fecha_ingreso, e.fecha_salida, e.id_persona, e.id_rol, e.antiguedad, e.salario, e.estado, p.nombre, p.apellido, r.descripcion as rol_desc FROM empleado e LEFT JOIN persona p ON e.id_persona = p.id_persona LEFT JOIN rol r ON e.id_rol = r.id_rol ORDER BY e.id_empleado DESC");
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
    $queryCheck = $pdo->prepare("SELECT COUNT(*) as total FROM empleado WHERE id_persona = :id_persona");
    $queryCheck->execute(['id_persona' => $json['id_persona']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);
    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $pdo->prepare("INSERT INTO empleado(fecha_ingreso, fecha_salida, id_persona, id_rol, antiguedad, salario, estado) VALUES(:fecha_ingreso, :fecha_salida, :id_persona, :id_rol, :antiguedad, :salario, :estado)");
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
    $query = $conexion->conectar()->prepare("SELECT e.id_empleado, e.fecha_ingreso, e.fecha_salida, e.id_persona, e.id_rol, e.antiguedad, e.salario, e.estado, p.nombre, p.apellido FROM empleado e LEFT JOIN persona p ON e.id_persona = p.id_persona WHERE e.id_empleado=:id");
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
    $queryCheck = $pdo->prepare("SELECT COUNT(*) as total FROM empleado WHERE id_persona = :id_persona AND id_empleado != :id");
    $queryCheck->execute(['id_persona' => $json['id_persona'], 'id' => $json['id']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);
    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $pdo->prepare("UPDATE empleado SET fecha_ingreso=:fecha_ingreso, fecha_salida=:fecha_salida, id_persona=:id_persona, id_rol=:id_rol, antiguedad=:antiguedad, salario=:salario, estado=:estado WHERE id_empleado=:id");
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
    $query = $conexion->conectar()->prepare("DELETE FROM empleado WHERE id_empleado=:id");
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

if(isset($_POST['leer_roles'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT id_rol, descripcion FROM rol WHERE estado='ACTIVO' ORDER BY descripcion");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo '0';
    }
}
?>
