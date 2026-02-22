<?php
require_once '../conexion/db.php';

class NotaCompra {
    private $conexion;

    public function __construct() {
        $this->conexion = new DB();
    }

    public function leer() {
        $query = $this->conexion->conectar()->prepare("
            SELECT nc.id_nota_compra, nc.fecha, nc.numero_nota, nc.tipo_nota, nc.motivo, nc.total_nota, nc.estado,
                   c.nro_factura, p.nombre_proveedor
            FROM nota_compra_cabecera nc
            JOIN compra_cabecera c ON nc.id_compra = c.id_compra
            JOIN proveedor p ON c.id_proveedor = p.id_proveedor
            ORDER BY nc.id_nota_compra DESC
        ");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cargar_desde_compra($id_compra) {
        // Cargar cabecera de compra
        $query_cab = $this->conexion->conectar()->prepare("
            SELECT c.id_compra, c.fecha, c.nro_factura, p.nombre_proveedor, c.id_deposito
            FROM compra_cabecera c
            JOIN proveedor p ON c.id_proveedor = p.id_proveedor
            WHERE c.id_compra = :id
        ");
        $query_cab->execute(['id' => $id_compra]);
        $cabecera = $query_cab->fetch(PDO::FETCH_ASSOC);

        // Cargar detalle de compra
        $query_det = $this->conexion->conectar()->prepare("
            SELECT cd.id_producto, ar.descripcion as nombre, cd.cantidad, cd.precio_unitario
            FROM compra_detalle cd
            JOIN articulo ar ON cd.id_producto = ar.id_articulo
            WHERE cd.id_compra = :id
        ");
        $query_det->execute(['id' => $id_compra]);
        $detalle = $query_det->fetchAll(PDO::FETCH_ASSOC);

        return ['cabecera' => $cabecera, 'detalle' => $detalle];
    }

    public function guardar($cabecera) {
        $pdo = $this->conexion->conectar();
        try {
            $pdo->beginTransaction();

            // Insertar cabecera
            $query_cab = $pdo->prepare("
                INSERT INTO nota_compra_cabecera
                (id_compra, id_deposito, tipo_nota, numero_nota, fecha, motivo, total_nota, estado)
                VALUES (:id_compra, :id_deposito, :tipo_nota, :numero_nota, NOW(), :motivo, :total_nota, 'ACTIVO')
            ");
            $query_cab->execute([
                'id_compra' => $cabecera['id_compra'],
                'id_deposito' => $cabecera['id_deposito'],
                'tipo_nota' => $cabecera['tipo_nota'],
                'numero_nota' => $cabecera['numero_nota'],
                'motivo' => $cabecera['motivo'],
                'total_nota' => $cabecera['total_nota']
            ]);

            $pdo->commit();
            return '1';
        } catch (Exception $e) {
            $pdo->rollBack();
            return false;
        }
    }

    private function ajustar_stock($id_deposito, $id_articulo, $cantidad) {
        $pdo = $this->conexion->conectar();
        $query_check = $pdo->prepare("SELECT cantidad FROM stock WHERE id_deposito = :id_deposito AND id_articulo = :id_articulo");
        $query_check->execute(['id_deposito' => $id_deposito, 'id_articulo' => $id_articulo]);

        if ($query_check->rowCount() > 0) {
            $query = $pdo->prepare("UPDATE stock SET cantidad = cantidad + :cantidad WHERE id_deposito = :id_deposito AND id_articulo = :id_articulo");
        } else {
            $query = $pdo->prepare("INSERT INTO stock (id_deposito, id_producto, cantidad) VALUES (:id_deposito, :id_articulo, :cantidad)");
        }
        $query->execute(['cantidad' => $cantidad, 'id_deposito' => $id_deposito, 'id_articulo' => $id_articulo]);
    }

    public function guardar_detalle($detalle) {
        $pdo = $this->conexion->conectar();
        try {
            // Insertar detalle
            $query_det = $pdo->prepare("
                INSERT INTO nota_compra_detalle
                (id_nota_compra, id_producto, descripcion, cantidad, precio_unitario, porc_iva, subtotal, monto_iva)
                VALUES (:id_nota_compra, :id_producto, :descripcion, :cantidad, :precio_unitario, :porc_iva, :subtotal, :monto_iva)
            ");
            $query_det->execute([
                'id_nota_compra' => $detalle['id_nota_compra'],
                'id_producto' => $detalle['id_producto'],
                'descripcion' => $detalle['descripcion'],
                'cantidad' => $detalle['cantidad'],
                'precio_unitario' => $detalle['precio_unitario'],
                'porc_iva' => $detalle['porc_iva'],
                'subtotal' => $detalle['subtotal'],
                'monto_iva' => $detalle['monto_iva']
            ]);

            // Ajustar stock
            $diferencia = $detalle['cantidad'] - $detalle['cantidad_original'];
            if ($detalle['tipo_nota'] == 'CREDITO') {
                $ajuste = $diferencia;
            } elseif ($detalle['tipo_nota'] == 'DEBITO') {
                $ajuste = $diferencia;
            }
            $this->ajustar_stock($detalle['id_deposito'], $detalle['id_producto'], $ajuste);

            return '1';
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function anular($id) {
        $pdo = $this->conexion->conectar();
        try {
            $pdo->beginTransaction();

            // Obtener datos de la nota para revertir stock
            $stmt_nota = $pdo->prepare("SELECT id_compra, id_deposito, tipo_nota FROM nota_compra_cabecera WHERE id_nota_compra = :id");
            $stmt_nota->execute(['id' => $id]);
            $nota = $stmt_nota->fetch(PDO::FETCH_ASSOC);

            if (!$nota) {
                throw new Exception("Nota de compra no encontrada");
            }

            $stmt_det = $pdo->prepare("SELECT id_producto, cantidad FROM nota_compra_detalle WHERE id_nota_compra = :id");
            $stmt_det->execute(['id' => $id]);
            $detalles = $stmt_det->fetchAll(PDO::FETCH_ASSOC);

            // Revertir stock
            foreach ($detalles as $det) {
                // Obtener cantidad original de la compra
                $stmt_original = $pdo->prepare("SELECT cantidad FROM compra_detalle WHERE id_compra = :id_compra AND id_producto = :id_articulo");
                $stmt_original->execute(['id_compra' => $nota['id_compra'], 'id_articulo' => $det['id_producto']]);
                $original_row = $stmt_original->fetch(PDO::FETCH_ASSOC);
                $original = $original_row ? $original_row['cantidad'] : 0;
                $diferencia = $det['cantidad'] - $original;

                $this->ajustar_stock($nota['id_deposito'], $det['id_producto'], -$diferencia);
            }

            // Anular nota
            $query = $pdo->prepare("UPDATE nota_compra_cabecera SET estado = 'ANULADO' WHERE id_nota_compra = :id");
            $query->execute(['id' => $id]);

            $pdo->commit();
            return true;
        } catch (Exception $e) {
            $pdo->rollBack();
            return 'Error al anular: ' . $e->getMessage() . ' (Línea: ' . $e->getLine() . ')';
        }
    }

    public function dameUltimoId() {
        $query = $this->conexion->conectar()->prepare("SELECT MAX(id_nota_compra) as id FROM nota_compra_cabecera");
        $query->execute();
        $result = $query->fetch(PDO::FETCH_ASSOC);
        return $result['id'] ?? 0;
    }

    public function leer_compras_activas() {
        $query = $this->conexion->conectar()->prepare("
            SELECT c.id_compra, c.fecha, c.nro_factura, p.nombre_proveedor
            FROM compra_cabecera c
            JOIN proveedor p ON c.id_proveedor = p.id_proveedor
            WHERE c.estado = 'ACTIVO'
            AND c.id_compra NOT IN (
                SELECT nc.id_compra FROM nota_compra_cabecera nc WHERE nc.estado = 'ACTIVO'
            )
            ORDER BY c.id_compra DESC
        ");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function leer_depositos() {
        $query = $this->conexion->conectar()->prepare("SELECT id_deposito, nombre_deposito FROM deposito WHERE estado = 'ACTIVO'");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Manejo de acciones
$nota = new NotaCompra();

if (isset($_POST['leer'])) {
    echo json_encode($nota->leer());
} elseif (isset($_POST['cargar_desde_compra'])) {
    echo json_encode($nota->cargar_desde_compra($_POST['cargar_desde_compra']));
} elseif (isset($_POST['guardar'])) {
    $cabecera = json_decode($_POST['guardar'], true);
    $result = $nota->guardar($cabecera);
    echo $result ? $result : '0';
} elseif (isset($_POST['anular'])) {
    $result = $nota->anular($_POST['anular']);
    if ($result === true) {
        echo '1';
    } else {
        echo 'Error: ' . $result;
    }
} elseif (isset($_POST['dameUltimoId'])) {
    echo $nota->dameUltimoId();
} elseif (isset($_POST['leer_compras_activas'])) {
    echo json_encode($nota->leer_compras_activas());
} elseif (isset($_POST['leer_depositos'])) {
    echo json_encode($nota->leer_depositos());
} elseif (isset($_POST['guardar_detalle'])) {
    $detalle = json_decode($_POST['guardar_detalle'], true);
    echo $nota->guardar_detalle($detalle);
} elseif (isset($_POST['ultimo_id_nota_compra'])) {
    echo $nota->dameUltimoId();
}
?>