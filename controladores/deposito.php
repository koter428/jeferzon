<?php

require_once '../conexion/db.php';
session_start();

if (isset($_POST['leer_sucursales'])) {
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT MIN(id_sucursal) as id_sucursal, nombre FROM sucursales WHERE estado = 'ACTIVO' GROUP BY nombre ORDER BY nombre");
    $query->execute();
    if ($query->rowCount()) {
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    } else {
        echo "0";
    }
}

if (isset($_POST['guardar'])) {
    $json_datos = json_decode($_POST['guardar'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();
    $query = $pdo->prepare("INSERT INTO `deposito`(`descripcion`, `id_sucursal`, `estado`) VALUES (:descripcion, :id_sucursal, :estado)");
    $query->execute($json_datos);
    Auditoria::registrar('INSERT', 'deposito', $pdo->lastInsertId(), json_encode($json_datos));
}

if (isset($_POST['leer_deposito'])) {
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT d.id_deposito, d.descripcion, d.estado, s.nombre as sucursal FROM deposito d LEFT JOIN sucursales s ON d.id_sucursal = s.id_sucursal");
    $query->execute();
    if ($query->rowCount()) {
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    } else {
        echo "0";
    }
}

if (isset($_POST['leer_deposito_usuario'])) {
    $conexion = new DB();
    $pdo = $conexion->conectar();
    $id_usuario = $_SESSION['usuario']['id_usuario'] ?? null;
    $id_sucursal = null;
    if ($id_usuario) {
        $stmt = $pdo->prepare("SELECT id_sucursal FROM usuario WHERE id_usuario = :id_usuario");
        $stmt->execute(['id_usuario' => $id_usuario]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $id_sucursal = $user['id_sucursal'] ?? null;
    }
    $query = $conexion->conectar()->prepare("SELECT d.id_deposito, d.descripcion FROM deposito d WHERE d.estado = 'ACTIVO'" . ($id_sucursal ? " AND (d.id_sucursal = :id_sucursal OR d.id_sucursal IS NULL)" : ""));
    if ($id_sucursal) {
        $query->execute(['id_sucursal' => $id_sucursal]);
    } else {
        $query->execute();
    }
    if ($query->rowCount()) {
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    } else {
        echo "0";
    }
}

if (isset($_POST['leer_deposito_por_sucursal'])) {
    $conexion = new DB();
    $id_sucursal = $_POST['id_sucursal'];
    $query = $conexion->conectar()->prepare("SELECT d.id_deposito, d.descripcion FROM deposito d WHERE d.estado = 'ACTIVO' AND d.id_sucursal = :id_sucursal");
    $query->execute(['id_sucursal' => $id_sucursal]);
    if ($query->rowCount()) {
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    } else {
        echo "0";
    }
}

if (isset($_POST['leer_deposito_id'])) {
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT d.id_deposito, d.descripcion, d.estado, d.id_sucursal, s.nombre as sucursal FROM deposito d LEFT JOIN sucursales s ON d.id_sucursal = s.id_sucursal WHERE d.id_deposito = :id");
    $query->execute([
        "id" => $_POST['leer_deposito_id']
    ]);
    if ($query->rowCount()) {
        print_r(json_encode($query->fetch(PDO::FETCH_OBJ)));
    } else {
        echo "0";
    }
}

if (isset($_POST['actualizar'])) {
    actualizar($_POST['actualizar']);
}

function actualizar($lista)
{
    $json_datos = json_decode($lista, true);
    $base_datos = new DB();
    $pdo = $base_datos->conectar();
    $query = $pdo->prepare("UPDATE `deposito` SET `descripcion`=:descripcion, `id_sucursal`=:id_sucursal, `estado`=:estado WHERE `id_deposito`=:id_deposito");
    $query->execute($json_datos);
    Auditoria::registrar('UPDATE', 'deposito', $json_datos['id_deposito'], json_encode($json_datos));
}

if (isset($_POST['eliminar'])) {
    $conexion = new DB();
    $pdo = $conexion->conectar();
    $query = $pdo->prepare("DELETE FROM `deposito` WHERE `id_deposito`= :id");
    $query->execute([
        "id" => $_POST['eliminar']
    ]);
    Auditoria::registrar('DELETE', 'deposito', $_POST['eliminar'], null);
}
