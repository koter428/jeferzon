<?php
require_once '../conexion/db.php';

if(isset($_POST['filtrar'])){
    $f = json_decode($_POST['filtrar'], true);
    $sub = isset($f['subtipo']) ? $f['subtipo'] : 'pedido';
    $fi = !empty($f['fecha_inicio']) ? $f['fecha_inicio'] : null;
    $ff = !empty($f['fecha_fin']) ? $f['fecha_fin'] : null;
    $prov = isset($f['proveedor']) && $f['proveedor'] != 0 ? $f['proveedor'] : null;
    $estado = isset($f['estado']) && $f['estado'] !== 'ALL' ? $f['estado'] : null;

    $db = new DB();
    $pdo = $db->conectar();

    try{
        $sql = '';
        $params = [];
        switch($sub){
            case 'pedido':
                $sql = "SELECT c.id_pedido_compra as id, c.fecha, c.observacion, c.estado, p.nombre_proveedor FROM pedido_compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor WHERE 1=1";
                $dateCol = 'c.fecha';
                $provCol = 'c.id_proveedor';
                break;
            case 'presupuesto':
                $sql = "SELECT c.id_presupuesto_cabecera as id, c.fecha, c.descripcion as observacion, c.estado, p.nombre_proveedor FROM presupuesto_compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor WHERE 1=1";
                $dateCol = 'c.fecha';
                $provCol = 'c.id_proveedor';
                break;
            case 'orden':
                $sql = "SELECT c.id_orden as id, c.fecha, c.observacion, c.estado, p.nombre_proveedor FROM orden_compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor WHERE 1=1";
                $dateCol = 'c.fecha';
                $provCol = 'c.id_proveedor';
                break;
            case 'compra':
                $sql = "SELECT c.id_compra as id, c.fecha, c.nro_factura as observacion, c.estado, p.nombre_proveedor FROM compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor WHERE 1=1";
                $dateCol = 'c.fecha';
                $provCol = 'c.id_proveedor';
                break;
            case 'nota_compra':
                $sql = "SELECT nc.id_nota_compra as id, nc.fecha, nc.motivo as observacion, nc.estado, p.nombre_proveedor FROM nota_compra_cabecera nc JOIN compra_cabecera c ON nc.id_compra = c.id_compra JOIN proveedor p ON c.id_proveedor = p.id_proveedor WHERE 1=1";
                $dateCol = 'nc.fecha';
                $provCol = 'c.id_proveedor';
                break;
            case 'remision':
                $sql = "SELECT rc.id_remision as id, rc.fecha_remision as fecha, rc.nro_remision as observacion, rc.estado, p.nombre_proveedor FROM remision_compra_cabecera rc JOIN compra_cabecera c ON rc.id_compra = c.id_compra JOIN proveedor p ON c.id_proveedor = p.id_proveedor WHERE 1=1";
                $dateCol = 'rc.fecha_remision';
                $provCol = 'c.id_proveedor';
                break;
            case 'ajuste_stock':
                $sql = "SELECT a.id_ajuste_cabecera as id, a.fecha_ajuste as fecha, a.motivo as observacion, a.estado, d.descripcion as nombre_deposito FROM ajuste_stock_cabecera a JOIN deposito d ON a.id_deposito = d.id_deposito WHERE 1=1";
                $dateCol = 'a.fecha_ajuste';
                $provCol = null;
                break;
            default:
                echo json_encode([]);
                exit;
        }

        // Fechas
        if(isset($dateCol)){
            if($fi && $ff){
                $sql .= " AND {$dateCol} BETWEEN :fi AND :ff";
                $params['fi'] = $fi;
                $params['ff'] = $ff;
            }elseif($fi){
                $sql .= " AND {$dateCol} >= :fi";
                $params['fi'] = $fi;
            }elseif($ff){
                $sql .= " AND {$dateCol} <= :ff";
                $params['ff'] = $ff;
            }
        }

        // Proveedor
        if($prov && $provCol){
            $sql .= " AND {$provCol} = :prov";
            $params['prov'] = $prov;
        }

        // Estado
        if($estado){
            // some tables use 'estado'
            $sql .= " AND (c.estado = :estado OR nc.estado = :estado OR rc.estado = :estado OR a.estado = :estado)";
            $params['estado'] = $estado;
        }

        $sql .= " ORDER BY " . (isset($dateCol) ? $dateCol : '1') . " DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $res = $stmt->fetchAll(PDO::FETCH_OBJ);
        echo json_encode($res);
        exit;

    }catch(Exception $e){
        echo json_encode(['error' => $e->getMessage()]);
        exit;
    }
}

if(isset($_POST['detalle'])){
    $d = json_decode($_POST['detalle'], true);
    $sub = isset($d['subtipo']) ? $d['subtipo'] : 'pedido';
    $id = isset($d['id']) ? $d['id'] : 0;

    $db = new DB();
    $pdo = $db->conectar();
    try{
        switch($sub){
            case 'pedido':
                $stmt = $pdo->prepare("SELECT d.id_producto, ar.descripcion, d.cantidad FROM pedido_compra_detalle d JOIN articulo ar ON ar.id_articulo=d.id_producto WHERE d.id_pedido_compra=:id");
                $stmt->execute(['id'=>$id]);
                break;
            case 'presupuesto':
                $stmt = $pdo->prepare("SELECT d.id_producto, ar.descripcion, d.cantidad, d.precio, (d.cantidad * d.precio) as total FROM presupuesto_compra_detalle d JOIN articulo ar ON ar.id_articulo=d.id_producto WHERE d.id_presupuesto=:id");
                $stmt->execute(['id'=>$id]);
                break;
            case 'orden':
                $stmt = $pdo->prepare("SELECT d.id_producto, ar.descripcion, d.cantidad, d.precio FROM orden_compra_detalle d JOIN articulo ar ON ar.id_articulo=d.id_producto WHERE d.id_orden=:id");
                $stmt->execute(['id'=>$id]);
                break;
            case 'compra':
                $stmt = $pdo->prepare("SELECT cd.id_producto, ar.descripcion, cd.cantidad, cd.precio_unitario as precio, (cd.cantidad * cd.precio_unitario) as total FROM compra_detalle cd JOIN articulo ar ON ar.id_articulo=cd.id_producto WHERE cd.id_compra=:id");
                $stmt->execute(['id'=>$id]);
                break;
            case 'nota_compra':
                $stmt = $pdo->prepare("SELECT d.id_producto, ar.descripcion, d.cantidad, d.precio_unitario as precio, (d.cantidad * d.precio_unitario) as total FROM nota_compra_detalle d JOIN articulo ar ON ar.id_articulo=d.id_producto WHERE d.id_nota_compra=:id");
                $stmt->execute(['id'=>$id]);
                break;
            case 'remision':
                $stmt = $pdo->prepare("SELECT d.id_producto, ar.descripcion, d.cantidad FROM remision_compra_detalle d JOIN articulo ar ON ar.id_articulo=d.id_producto WHERE d.id_remision=:id");
                $stmt->execute(['id'=>$id]);
                break;
            case 'ajuste_stock':
                $stmt = $pdo->prepare("SELECT asd.id_detalle as id, a.descripcion as producto, asd.cantidad FROM ajuste_stock_detalle asd JOIN articulo a ON asd.id_articulo = a.id_articulo WHERE asd.id_ajuste_cabecera = :id");
                $stmt->execute(['id'=>$id]);
                break;
            default:
                echo json_encode([]);
                exit;
        }

        $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($res);
        exit;

    }catch(Exception $e){
        echo json_encode(['error'=>$e->getMessage()]);
        exit;
    }
}

?>
