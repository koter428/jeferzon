<?php
require_once '../conexion/db.php';

class RemisionCompra {
    private $conexion;

    public function __construct() {
        $this->conexion = new DB();
    }

    public function leer() {
        $query = $this->conexion->conectar()->prepare("
            SELECT rc.id_remision, rc.fecha_remision, rc.nro_remision, rc.estado, 
                   c.nro_factura, p.nombre_proveedor 
            FROM remision_compra_cabecera rc 
            JOIN compra_cabecera c ON rc.id_compra = c.id_compra 
            JOIN proveedor p ON c.id_proveedor = p.id_proveedor 
            ORDER BY rc.id_remision DESC
        ");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cargar_desde_compra($id_compra) {
        // Cargar cabecera de compra
        $query_cab = $this->conexion->conectar()->prepare("
            SELECT c.id_compra, c.fecha, c.nro_factura, p.nombre_proveedor 
            FROM compra_cabecera c 
            JOIN proveedor p ON c.id_proveedor = p.id_proveedor 
            WHERE c.id_compra = :id
        ");
        $query_cab->execute(['id' => $id_compra]);
        $cabecera = $query_cab->fetch(PDO::FETCH_ASSOC);

        // Cargar detalle de compra
        $query_det = $this->conexion->conectar()->prepare("
            SELECT cd.id_producto, ar.descripcion as nombre, cd.cantidad 
            FROM compra_detalle cd 
            JOIN articulo ar ON cd.id_producto = ar.id_articulo 
            WHERE cd.id_compra = :id
        ");
        $query_det->execute(['id' => $id_compra]);
        $detalle = $query_det->fetchAll(PDO::FETCH_ASSOC);

        return ['cabecera' => $cabecera, 'detalle' => $detalle];
    }

    public function guardar($cabecera, $detalles) {
        $pdo = $this->conexion->conectar();
        try {
            $pdo->beginTransaction();

            // Insertar cabecera
            $query_cab = $pdo->prepare("
                INSERT INTO remision_compra_cabecera 
                (id_compra, fecha_remision, nro_remision, estado) 
                VALUES (:id_compra, :fecha_remision, :nro_remision, 'ACTIVO')
            ");
            $query_cab->execute([
                'id_compra' => $cabecera['id_compra'],
                'fecha_remision' => $cabecera['fecha_remision'],
                'nro_remision' => $cabecera['nro_remision']
            ]);
            $id_remision = $pdo->lastInsertId();

            // Insertar detalle
            $query_det = $pdo->prepare("
                INSERT INTO remision_compra_detalle 
                (id_remision, id_producto, cantidad, cantidad_recibida) 
                VALUES (:id_remision, :id_producto, :cantidad, :cantidad_recibida)
            ");
            foreach ($detalles as $det) {
                $query_det->execute([
                    'id_remision' => $id_remision,
                    'id_producto' => $det['id_producto'],
                    'cantidad' => $det['cantidad'],
                    'cantidad_recibida' => $det['cantidad_recibida']
                ]);
            }

            $pdo->commit();
            return $id_remision;
        } catch (Exception $e) {
            $pdo->rollBack();
            return false;
        }
    }

    public function anular($id) {
        $query = $this->conexion->conectar()->prepare("
            UPDATE remision_compra_cabecera SET estado = 'ANULADO' WHERE id_remision = :id
        ");
        return $query->execute(['id' => $id]);
    }

    public function dameUltimoId() {
        $query = $this->conexion->conectar()->prepare("SELECT MAX(id_remision) as id FROM remision_compra_cabecera");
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
            AND NOT EXISTS (
                SELECT 1 FROM remision_compra_cabecera r 
                WHERE r.id_compra = c.id_compra and r.estado = 'ACTIVO'
            )
            ORDER BY c.id_compra DESC
        ");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Manejo de acciones
$remision = new RemisionCompra();

if (isset($_POST['leer'])) {
    echo json_encode($remision->leer());
} elseif (isset($_POST['cargar_desde_compra'])) {
    echo json_encode($remision->cargar_desde_compra($_POST['cargar_desde_compra']));
} elseif (isset($_POST['guardar'])) {
    $cabecera = json_decode($_POST['guardar'], true);
    $detalles = json_decode($_POST['detalles'], true);
    $result = $remision->guardar($cabecera, $detalles);
    echo $result ? $result : '0';
} elseif (isset($_POST['anular'])) {
    echo $remision->anular($_POST['anular']) ? '1' : '0';
} elseif (isset($_POST['dameUltimoId'])) {
    echo $remision->dameUltimoId();
} elseif (isset($_POST['leer_compras_activas'])) {
    echo json_encode($remision->leer_compras_activas());
}
?>