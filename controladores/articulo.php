<?php
session_start();
require_once '../conexion/db.php';

if(isset($_POST['leer'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT a.id_articulo, a.descripcion, a.id_marca, a.id_modelo, a.id_categoria, a.id_unidad, a.descripcion_larga, a.precio_compra, a.precio_venta, a.estado, a.id_impuesto, m.descripcion as marca, mo.descripcion as modelo, c.nombre as categoria, u.nombre as unidad FROM articulo a LEFT JOIN marca m ON a.id_marca = m.id_marca LEFT JOIN modelo mo ON a.id_modelo = mo.id_modelo LEFT JOIN categoria c ON a.id_categoria = c.id_categoria LEFT JOIN unidad u ON a.id_unidad = u.id_unidad ORDER BY a.id_articulo DESC");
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

    // Verificar duplicado antes de insertar (por descripcion)
    $queryCheck = $pdo->prepare("SELECT COUNT(*) as total FROM articulo WHERE descripcion = :descripcion");
    $queryCheck->execute(['descripcion' => $json['descripcion']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);
    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $pdo->prepare("INSERT INTO articulo(descripcion, id_marca, id_modelo, id_categoria, id_unidad, descripcion_larga, precio_compra, precio_venta, estado, id_impuesto) VALUES(:descripcion, :id_marca, :id_modelo, :id_categoria, :id_unidad, :descripcion_larga, :precio_compra, :precio_venta, :estado, :id_impuesto)");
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
    $query = $conexion->conectar()->prepare("SELECT * FROM articulo WHERE id_articulo=:id");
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
    $queryCheck = $pdo->prepare("SELECT COUNT(*) as total FROM articulo WHERE descripcion = :descripcion AND id_articulo != :id");
    $queryCheck->execute(['descripcion' => $json['descripcion'], 'id' => $json['id']]);
    $result = $queryCheck->fetch(PDO::FETCH_ASSOC);
    if($result['total'] > 0){
        echo 'DUPLICADO';
        exit;
    }

    try {
        $query = $pdo->prepare("UPDATE articulo SET descripcion=:descripcion, id_marca=:id_marca, id_modelo=:id_modelo, id_categoria=:id_categoria, id_unidad=:id_unidad, descripcion_larga=:descripcion_larga, precio_compra=:precio_compra, precio_venta=:precio_venta, estado=:estado, id_impuesto=:id_impuesto WHERE id_articulo=:id");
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
    $pdo = $conexion->conectar();
    try {
        // Cambiar estado a INACTIVO en lugar de eliminar físicamente
        $query = $pdo->prepare("UPDATE articulo SET estado='INACTIVO' WHERE id_articulo=:id");
        if($query->execute(['id'=>$_POST['eliminar']])) {
            echo '1'; // Desactivado correctamente
        } else {
            echo '0'; // Error
        }
    } catch (Exception $e) {
        echo '0'; // Error
    }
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

if(isset($_POST['leer_categorias'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT id_categoria, nombre FROM categoria WHERE estado='ACTIVO' ORDER BY nombre");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo '0';
    }
}

if(isset($_POST['leer_unidades'])){
    $conexion = new DB();
    $query = $conexion->conectar()->prepare("SELECT id_unidad, nombre FROM unidad WHERE estado='ACTIVO' ORDER BY nombre");
    $query->execute();
    if($query->rowCount()){
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    }else{
        echo '0';
    }
}

if(isset($_POST['leer_impuestos'])){
    // Como no hay tabla impuesto, devolver opciones hardcodeadas
    $impuestos = [
        ['id_impuesto' => 0, 'descripcion' => '0%'],
        ['id_impuesto' => 5, 'descripcion' => '5%'],
        ['id_impuesto' => 10, 'descripcion' => '10%']
    ];
    print_r(json_encode($impuestos));
}
?>