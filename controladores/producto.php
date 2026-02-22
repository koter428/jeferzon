<?php

require_once '../conexion/db.php';

if (isset($_POST['guardar'])) {
    $json_datos = json_decode($_POST['guardar'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();
    $query = $pdo->prepare("INSERT INTO `articulo`(`descripcion`, `id_marca`, `id_modelo`, `id_categoria`, `id_unidad`, `descripcion_larga`, `precio_compra`, `precio_venta`, `estado`, `id_impuesto`) VALUES (:descripcion, :id_marca, :id_modelo, :id_categoria, :id_unidad, :descripcion_larga, :precio_compra, :precio_venta, :estado, :id_impuesto)");
    // Map old keys to new
    $json_datos['descripcion'] = $json_datos['nombre'];
    $json_datos['precio_compra'] = $json_datos['precio'];
    $json_datos['precio_venta'] = $json_datos['precio']; // Assuming same for now
    $json_datos['id_impuesto'] = $json_datos['iva'];
    unset($json_datos['nombre'], $json_datos['precio'], $json_datos['iva']);
    $query->execute($json_datos);
    Auditoria::registrar('INSERT', 'articulo', $pdo->lastInsertId(), json_encode($json_datos));
}

// Endpoints para cargar listas referenciales
if (isset($_POST['leer_marcas'])) {
    $conexion = new DB();
    // Solo marcas activas
    $query = $conexion->conectar()->prepare("SELECT id_marca, descripcion as nombre FROM marca WHERE estado = 'ACTIVO' ORDER BY nombre");
    $query->execute();
    if ($query->rowCount()) {
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    } else {
        echo "0";
    }
}

if (isset($_POST['leer_modelos'])) {
    $conexion = new DB();
    
        // solo modelos activos
    $query = $conexion->conectar()->prepare("SELECT id_modelo, descripcion as nombre FROM modelo WHERE estado = 'ACTIVO' ORDER BY nombre");
        $query->execute();
    
    if ($query->rowCount()) {
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    } else {
        echo "0";
    }
}

if (isset($_POST['leer_categorias'])) {
    $conexion = new DB();
    // solo categorias activas
    $query = $conexion->conectar()->prepare("SELECT id_categoria, nombre FROM categoria WHERE estado = 'ACTIVO' ORDER BY nombre");
    $query->execute();
    if ($query->rowCount()) {
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    } else {
        echo "0";
    }
}

if (isset($_POST['leer_unidades'])) {
    $conexion = new DB();
    // solo unidades activas
    $query = $conexion->conectar()->prepare("SELECT id_unidad, nombre FROM unidad WHERE estado = 'ACTIVO' ORDER BY nombre");
    $query->execute();
    if ($query->rowCount()) {
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    } else {
        echo "0";
    }
}

if (isset($_POST['leer_producto'])) {
    $conexion = new DB();
    $sql = "SELECT a.id_articulo, a.descripcion, a.precio_compra, a.estado, a.id_impuesto, a.descripcion_larga,
                   m.descripcion AS marca, mo.descripcion AS modelo, c.nombre AS categoria, u.nombre AS unidad,
                   COALESCE(s.total,0) AS stock
            FROM articulo a
            LEFT JOIN marca m ON a.id_marca = m.id_marca
            LEFT JOIN modelo mo ON a.id_modelo = mo.id_modelo
            LEFT JOIN categoria c ON a.id_categoria = c.id_categoria
            LEFT JOIN unidad u ON a.id_unidad = u.id_unidad
            LEFT JOIN (SELECT id_articulo, SUM(cantidad) AS total FROM stock GROUP BY id_articulo) s ON s.id_articulo = a.id_articulo";
    $query = $conexion->conectar()->prepare($sql);
    $query->execute();
    if ($query->rowCount()) {
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    } else {
        echo "0";
    }
}
if (isset($_POST['leer'])) {
    $conexion = new DB();
    $sql = "SELECT a.id_articulo, a.descripcion, a.precio_compra, a.precio_venta, a.estado, a.id_impuesto, a.descripcion_larga,
                   m.descripcion AS marca, mo.descripcion AS modelo, c.nombre AS categoria, u.nombre AS unidad,
                   COALESCE(s.total,0) AS stock
            FROM articulo a
            LEFT JOIN marca m ON a.id_marca = m.id_marca
            LEFT JOIN modelo mo ON a.id_modelo = mo.id_modelo
            LEFT JOIN categoria c ON a.id_categoria = c.id_categoria
            LEFT JOIN unidad u ON a.id_unidad = u.id_unidad
            LEFT JOIN (SELECT id_articulo, SUM(cantidad) AS total FROM stock GROUP BY id_articulo) s ON s.id_articulo = a.id_articulo
            WHERE a.estado = 'ACTIVO'";
    $query = $conexion->conectar()->prepare($sql);
    $query->execute();
    if ($query->rowCount()) {
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    } else {
        echo "0";
    }
}

if (isset($_POST['leer_por_deposito'])) {
    $conexion = new DB();
    $sql = "SELECT a.id_articulo, a.descripcion, a.precio_compra, a.precio_venta, a.estado, a.id_impuesto, a.descripcion_larga,
                   COALESCE(s.cantidad, 0) AS stock
            FROM articulo a
            LEFT JOIN stock s ON s.id_articulo = a.id_articulo AND s.id_deposito = :deposito
            WHERE a.estado = 'ACTIVO'
            ORDER BY a.descripcion";
    $query = $conexion->conectar()->prepare($sql);
    $query->execute([
        'deposito' => $_POST['leer_por_deposito']
    ]);
    if ($query->rowCount()) {
        print_r(json_encode($query->fetchAll(PDO::FETCH_OBJ)));
    } else {
        echo "0";
    }
}

if (isset($_POST['leer_producto_id'])) {
    $conexion = new DB();
    $sql = "SELECT a.id_articulo, a.descripcion, a.precio_compra, a.estado, a.id_impuesto, a.descripcion_larga,
                   a.id_marca, a.id_modelo, a.id_categoria, a.id_unidad,
                   m.descripcion AS marca, mo.descripcion AS modelo, c.nombre AS categoria, u.nombre AS unidad,
                   COALESCE(s.total,0) AS stock
            FROM articulo a
            LEFT JOIN marca m ON a.id_marca = m.id_marca
            LEFT JOIN modelo mo ON a.id_modelo = mo.id_modelo
            LEFT JOIN categoria c ON a.id_categoria = c.id_categoria
            LEFT JOIN unidad u ON a.id_unidad = u.id_unidad
            LEFT JOIN (SELECT id_articulo, SUM(cantidad) AS total FROM stock GROUP BY id_articulo) s ON s.id_articulo = a.id_articulo
            WHERE a.id_articulo = :id";
    $query = $conexion->conectar()->prepare($sql);
    $query->execute([
        "id" => $_POST['leer_producto_id']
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
    $query = $pdo->prepare("UPDATE `producto` SET `nombre`=:nombre, `id_marca`=:id_marca, `id_modelo`=:id_modelo, `id_categoria`=:id_categoria, `id_unidad`=:id_unidad, `descripcion_larga`=:descripcion_larga, `precio`=:precio, `estado`=:estado, `iva`=:iva WHERE `id_producto`=:id_producto");
    $query->execute($json_datos);
    Auditoria::registrar('UPDATE', 'producto', $json_datos['id_producto'], json_encode($json_datos));
}

if (isset($_POST['eliminar'])) {
    $conexion = new DB();
    $pdo = $conexion->conectar();
    $query = $pdo->prepare("DELETE FROM `producto` WHERE `id_producto`= :id");
    $query->execute([
        "id" => $_POST['eliminar']
    ]);
    Auditoria::registrar('DELETE', 'producto', $_POST['eliminar'], null);
}

if (isset($_POST['restar_stock'])) {
    $json_datos = json_decode($_POST['restar_stock'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();
    
    // Verificar si existe el registro de stock
    $query_check = $pdo->prepare("SELECT cantidad FROM stock WHERE id_deposito = :id_deposito AND id_producto = :id_producto");
    $query_check->execute([
        'id_deposito' => $json_datos['id_deposito'],
        'id_producto' => $json_datos['id_producto']
    ]);
    
    if ($query_check->rowCount() > 0) {
        // Si existe, actualizar restando la cantidad
        $query = $pdo->prepare("UPDATE stock SET cantidad = cantidad - :cantidad WHERE id_deposito = :id_deposito AND id_producto = :id_producto");
        $query->execute([
            'cantidad' => $json_datos['cantidad'],
            'id_deposito' => $json_datos['id_deposito'],
            'id_producto' => $json_datos['id_producto']
        ]);
    } else {
        // Si no existe, insertar con cantidad negativa (aunque no debería pasar)
        $query = $pdo->prepare("INSERT INTO stock (id_deposito, id_producto, cantidad) VALUES (:id_deposito, :id_producto, :cantidad)");
        $query->execute([
            'id_deposito' => $json_datos['id_deposito'],
            'id_producto' => $json_datos['id_producto'],
            'cantidad' => -$json_datos['cantidad']
        ]);
    }
    
    // Registrar auditoría
    Auditoria::registrar('UPDATE', 'stock', $json_datos['id_deposito'] . '-' . $json_datos['id_producto'], json_encode($json_datos));
    echo "1"; // Success
}

if (isset($_POST['sumar_stock'])) {
    $json_datos = json_decode($_POST['sumar_stock'], true);
    $conexion = new DB();
    $pdo = $conexion->conectar();
    
    // Verificar si existe el registro de stock
    $query_check = $pdo->prepare("SELECT cantidad FROM stock WHERE id_deposito = :id_deposito AND id_producto = :id_producto");
    $query_check->execute([
        'id_deposito' => $json_datos['id_deposito'],
        'id_producto' => $json_datos['id_producto']
    ]);
    
    if ($query_check->rowCount() > 0) {
        // Si existe, actualizar sumando la cantidad
        $query = $pdo->prepare("UPDATE stock SET cantidad = cantidad + :cantidad WHERE id_deposito = :id_deposito AND id_producto = :id_producto");
        $query->execute([
            'cantidad' => $json_datos['cantidad'],
            'id_deposito' => $json_datos['id_deposito'],
            'id_producto' => $json_datos['id_producto']
        ]);
    } else {
        // Si no existe, insertar con cantidad positiva
        $query = $pdo->prepare("INSERT INTO stock (id_deposito, id_producto, cantidad) VALUES (:id_deposito, :id_producto, :cantidad)");
        $query->execute([
            'id_deposito' => $json_datos['id_deposito'],
            'id_producto' => $json_datos['id_producto'],
            'cantidad' => $json_datos['cantidad']
        ]);
    }
    
    // Registrar auditoría
    Auditoria::registrar('UPDATE', 'stock', $json_datos['id_deposito'] . '-' . $json_datos['id_producto'], json_encode($json_datos));
    echo "1"; // Success
}
