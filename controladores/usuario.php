<?php
// Iniciar sesión solo si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../conexion/db.php';

// Leer todos los usuarios
if(isset($_POST['leer'])){
    try {
        $conexion = new DB();
        $pdo = $conexion->conectar();

        $query = $pdo->prepare("
            SELECT u.id_usuario, u.usuario, u.id_cargo, u.id_permiso, u.id_sucursal,
                   u.intentos, u.limite_intentos, u.estado,
                   c.descripcion AS cargo_nombre,
                   p.descripcion AS permiso_nombre,
                   s.nombre AS sucursal_nombre
            FROM usuario u
            LEFT JOIN cargo c ON u.id_cargo = c.id_cargo
            LEFT JOIN permiso p ON u.id_permiso = p.id_permiso
            LEFT JOIN sucursales s ON u.id_sucursal = s.id_sucursal
            ORDER BY u.id_usuario DESC
        ");

        if (!$query->execute()) {
            echo json_encode(['error' => 'Error al ejecutar la consulta']);
            exit;
        }

        $resultados = $query->fetchAll(PDO::FETCH_OBJ);

        if(count($resultados) > 0){
            echo json_encode($resultados);
        }else{
            echo "0";
        }
    } catch (Exception $e) {
        echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
    }
}

// Leer un usuario específico
if(isset($_POST['leer_uno'])){
    try {
        $conexion = new DB();
        $pdo = $conexion->conectar();

        $query = $pdo->prepare("SELECT * FROM usuario WHERE id_usuario = :id");
        $query->bindParam(':id', $_POST['leer_uno']);

        if (!$query->execute()) {
            echo json_encode(['error' => 'Error al ejecutar la consulta']);
            exit;
        }

        $resultado = $query->fetch(PDO::FETCH_OBJ);

        if($resultado){
            echo json_encode($resultado);
        }else{
            echo "0";
        }
    } catch (Exception $e) {
        echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
    }
}

// Guardar nuevo usuario
if(isset($_POST['guardar'])){
    $json = json_decode($_POST['guardar'], true);
    $conexion = new DB();

    try {
        $pdo = $conexion->conectar();

        // Verificar si el usuario ya existe
        $query_check = $pdo->prepare("SELECT COUNT(*) as total FROM usuario WHERE usuario = :usuario");
        $query_check->bindParam(':usuario', $json['usuario']);
        $query_check->execute();
        $result_check = $query_check->fetch(PDO::FETCH_ASSOC);

        if($result_check['total'] > 0){
            echo "DUPLICADO";
            exit;
        }

        // Hash de la contraseña
        $password_hash = md5($json['password']);

        // Asegurar que el estado tenga un valor por defecto
        $estado = isset($json['estado']) && !empty($json['estado']) ? $json['estado'] : 'ACTIVO';

        $query = $pdo->prepare("INSERT INTO usuario(usuario, password, id_cargo, id_permiso, id_sucursal, limite_intentos, estado) VALUES(:usuario, :password, :id_cargo, :id_permiso, :id_sucursal, :limite_intentos, :estado)");
        $query->bindParam(':usuario', $json['usuario']);
        $query->bindParam(':password', $password_hash);
        $query->bindParam(':id_cargo', $json['id_cargo']);
        $query->bindParam(':id_permiso', $json['id_permiso']);
        $query->bindParam(':id_sucursal', $json['id_sucursal'] ?: null);
        $query->bindParam(':limite_intentos', $json['limite_intentos']);
        $query->bindParam(':estado', $estado);

        if($query->execute()){
            echo "1";
        } else {
            echo "0";
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Actualizar usuario
if(isset($_POST['actualizar'])){
    $json = json_decode($_POST['actualizar'], true);
    $conexion = new DB();

    try {
        $pdo = $conexion->conectar();

        // Verificar si el usuario ya existe (excluyendo el actual)
        $query_check = $pdo->prepare("SELECT COUNT(*) as total FROM usuario WHERE usuario = :usuario AND id_usuario != :id");
        $query_check->bindParam(':usuario', $json['usuario']);
        $query_check->bindParam(':id', $json['id_usuario']);
        $query_check->execute();
        $result_check = $query_check->fetch(PDO::FETCH_ASSOC);

        if($result_check['total'] > 0){
            echo "DUPLICADO";
            exit;
        }

        // Preparar la consulta de actualización
        $sql = "UPDATE usuario SET usuario = :usuario, id_cargo = :id_cargo, id_permiso = :id_permiso, id_sucursal = :id_sucursal, limite_intentos = :limite_intentos, estado = :estado";
        $params = [
            ':usuario' => $json['usuario'],
            ':id_cargo' => $json['id_cargo'],
            ':id_permiso' => $json['id_permiso'],
            ':id_sucursal' => $json['id_sucursal'] ?: null,
            ':limite_intentos' => $json['limite_intentos'],
            ':estado' => $json['estado'],
            ':id' => $json['id_usuario']
        ];

        // Solo actualizar contraseña si se proporcionó
        if(!empty($json['password'])){
            $sql .= ", password = :password";
            $params[':password'] = md5($json['password']);
        }

        $sql .= " WHERE id_usuario = :id";

        $query = $pdo->prepare($sql);

        foreach($params as $key => $value){
            $query->bindValue($key, $value);
        }

        if($query->execute()){
            echo "1";
        } else {
            echo "0";
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Desactivar usuario
if(isset($_POST['desactivar'])){
    $conexion = new DB();

    try {
        $pdo = $conexion->conectar();

        $query = $pdo->prepare("UPDATE usuario SET estado = 'INACTIVO' WHERE id_usuario = :id");
        $query->bindParam(':id', $_POST['desactivar']);

        if($query->execute()){
            echo "1";
        } else {
            echo "0";
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Desbloquear usuario
if(isset($_POST['desbloquear'])){
    $conexion = new DB();

    try {
        $pdo = $conexion->conectar();

        $query = $pdo->prepare("UPDATE usuario SET estado = 'ACTIVO', intentos = 0 WHERE id_usuario = :id");
        $query->bindParam(':id', $_POST['desbloquear']);

        if($query->execute()){
            echo "1";
        } else {
            echo "0";
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Leer cargos para el select
if(isset($_POST['leer_cargos'])){
    try {
        $conexion = new DB();
        $pdo = $conexion->conectar();

        $query = $pdo->prepare("SELECT id_cargo, descripcion FROM cargo WHERE estado = 'ACTIVO' ORDER BY descripcion ASC");
        $query->execute();
        $resultados = $query->fetchAll(PDO::FETCH_OBJ);

        if(count($resultados) > 0){
            echo json_encode($resultados);
        }else{
            echo "0";
        }
    } catch (Exception $e) {
        echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
    }
}

// Leer permisos para el select
if(isset($_POST['leer_permisos'])){
    try {
        $conexion = new DB();
        $pdo = $conexion->conectar();

        $query = $pdo->prepare("SELECT id_permiso, descripcion FROM permiso WHERE estado = 'ACTIVO' ORDER BY descripcion ASC");
        $query->execute();
        $resultados = $query->fetchAll(PDO::FETCH_OBJ);

        if(count($resultados) > 0){
            echo json_encode($resultados);
        }else{
            echo "0";
        }
    } catch (Exception $e) {
        echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
    }
}

// Leer sucursales para el select
if(isset($_POST['leer_sucursales'])){
    try {
        $conexion = new DB();
        $pdo = $conexion->conectar();

        $query = $pdo->prepare("SELECT id_sucursal, nombre AS descripcion FROM sucursales WHERE estado = 'ACTIVO' ORDER BY nombre ASC");
        $query->execute();
        $resultados = $query->fetchAll(PDO::FETCH_OBJ);

        if(count($resultados) > 0){
            echo json_encode($resultados);
        }else{
            echo "0";
        }
    } catch (Exception $e) {
        echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
    }
}

// Guardar nuevo cargo
if(isset($_POST['guardar_cargo'])){
    $json = json_decode($_POST['guardar_cargo'], true);
    $conexion = new DB();

    try {
        $pdo = $conexion->conectar();

        // Verificar duplicado antes de insertar (por descripcion)
        $query_check = $pdo->prepare("SELECT COUNT(*) as total FROM cargo WHERE descripcion = :descripcion AND estado = 'ACTIVO'");
        $query_check->bindParam(':descripcion', $json['descripcion']);
        $query_check->execute();
        $result_check = $query_check->fetch(PDO::FETCH_ASSOC);

        if($result_check['total'] > 0){
            echo "DUPLICADO";
            exit;
        }

        // Insertar el nuevo cargo
        $query = $pdo->prepare("INSERT INTO cargo(descripcion, estado) VALUES(:descripcion, 'ACTIVO')");
        $query->bindParam(':descripcion', $json['descripcion']);

        if($query->execute()){
            echo "1";
        } else {
            echo "0";
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
