<?php
session_start();
require_once '../conexion/db.php';

class AjusteStock {
    private $conexion;

    public function __construct() {
        $this->conexion = new DB();
    }

    public function leer() {
        $query = $this->conexion->conectar()->prepare("
            SELECT a.id_ajuste_cabecera, a.fecha_ajuste, a.motivo, a.estado,
                   d.descripcion as nombre_deposito, u.usuario as nombre_usuario, ta.descripcion as tipo_ajuste
            FROM ajuste_stock_cabecera a
            JOIN deposito d ON a.id_deposito = d.id_deposito
            JOIN usuario u ON a.id_usuario = u.id_usuario
            JOIN tipo_ajuste ta ON a.id_tipo_ajuste = ta.id_tipo_ajuste
            ORDER BY a.id_ajuste_cabecera DESC
        ");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar($cabecera) {
        if (!isset($_SESSION['usuario']['id_usuario']) || empty($_SESSION['usuario']['id_usuario'])) {
            return 'Usuario no logueado';
        }
        $pdo = $this->conexion->conectar();
        try {
            $pdo->beginTransaction();

            // Insertar cabecera
            $query_cab = $pdo->prepare("
                INSERT INTO ajuste_stock_cabecera
                (fecha_ajuste, id_deposito, id_usuario, id_tipo_ajuste, motivo, estado)
                VALUES (CURRENT_TIMESTAMP, :id_deposito, :id_usuario, :id_tipo_ajuste, :motivo, 'ACTIVO')
            ");
            $query_cab->execute([
                'id_deposito' => $cabecera['id_deposito'],
                'id_usuario' => $_SESSION['usuario']['id_usuario'],
                'id_tipo_ajuste' => $cabecera['id_tipo_ajuste'],
                'motivo' => $cabecera['motivo']
            ]);

            if ($query_cab->rowCount() > 0) {
                $pdo->commit();
                return '1';
            } else {
                $pdo->rollBack();
                return '0';
            }
        } catch (Exception $e) {
            $pdo->rollBack();
            return $e->getMessage();
        }
    }



    public function guardar_detalle($detalle) {
        $pdo = $this->conexion->conectar();
        try {
            // Insertar detalle
            $query_det = $pdo->prepare("
                INSERT INTO ajuste_stock_detalle
                (id_ajuste_cabecera, id_producto, cantidad)
                VALUES (:id_ajuste_cabecera, :id_producto, :cantidad)
            ");
            $query_det->execute([
                'id_ajuste_cabecera' => $detalle['id_ajuste_cabecera'],
                'id_producto' => $detalle['id_producto'],
                'cantidad' => $detalle['cantidad']
            ]);

            // El ajuste de stock se maneja por trigger

            return '1';
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function anular($id) {
        $pdo = $this->conexion->conectar();
        try {
            $pdo->beginTransaction();

            // Anular ajuste
            $query = $pdo->prepare("UPDATE ajuste_stock_cabecera SET estado = 'ANULADO' WHERE id_ajuste_cabecera = :id");
            $query->execute(['id' => $id]);

            $pdo->commit();
            return true;
        } catch (Exception $e) {
            $pdo->rollBack();
            return false;
        }
    }

    public function dameUltimoId() {
        $query = $this->conexion->conectar()->prepare("SELECT MAX(id_ajuste_cabecera) as id FROM ajuste_stock_cabecera");
        $query->execute();
        $result = $query->fetch(PDO::FETCH_ASSOC);
        return $result['id'] ?? 0;
    }

    public function leer_tipos_ajuste() {
        $query = $this->conexion->conectar()->prepare("SELECT id_tipo_ajuste, descripcion FROM tipo_ajuste WHERE estado = 'ACTIVO'");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function leer_depositos() {
        $query = $this->conexion->conectar()->prepare("SELECT id_deposito, descripcion as nombre_deposito FROM deposito WHERE estado = 'ACTIVO'");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function leer_productos() {
        $query = $this->conexion->conectar()->prepare("SELECT id_producto, nombre FROM producto WHERE estado = 'ACTIVO'");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtener_por_id($id) {
        $query = $this->conexion->conectar()->prepare("
            SELECT a.id_ajuste_cabecera, a.fecha_ajuste, a.motivo, a.estado,
                   d.descripcion as nombre_deposito, u.usuario as nombre_usuario, ta.descripcion as tipo_ajuste
            FROM ajuste_stock_cabecera a
            JOIN deposito d ON a.id_deposito = d.id_deposito
            JOIN usuario u ON a.id_usuario = u.id_usuario
            JOIN tipo_ajuste ta ON a.id_tipo_ajuste = ta.id_tipo_ajuste
            WHERE a.id_ajuste_cabecera = :id
        ");
        $query->execute(['id' => $id]);
        $cabecera = $query->fetch(PDO::FETCH_ASSOC);

        $query_det = $this->conexion->conectar()->prepare("
            SELECT asd.id_detalle, a.descripcion as producto, asd.cantidad
            FROM ajuste_stock_detalle asd
            JOIN articulo a ON asd.id_articulo = a.id_articulo
            WHERE asd.id_ajuste_cabecera = :id
        ");
        $query_det->execute(['id' => $id]);
        $detalle = $query_det->fetchAll(PDO::FETCH_ASSOC);

        return ['cabecera' => $cabecera, 'detalle' => $detalle];
    }

    public function obtener_stock($id_producto, $id_deposito) {
        $query = $this->conexion->conectar()->prepare("
            SELECT cantidad FROM stock WHERE id_producto = :id_producto AND id_deposito = :id_deposito
        ");
        $query->execute(['id_producto' => $id_producto, 'id_deposito' => $id_deposito]);
        $result = $query->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['cantidad'] : 0;
    }
}

// Manejo de acciones
$ajuste = new AjusteStock();

if (isset($_POST['leer'])) {
    echo json_encode($ajuste->leer());
} elseif (isset($_POST['guardar'])) {
    $cabecera = json_decode($_POST['guardar'], true);
    $result = $ajuste->guardar($cabecera);
    echo is_numeric($result) ? $result : '0|' . $result;
} elseif (isset($_POST['anular'])) {
    echo $ajuste->anular($_POST['anular']) ? '1' : '0';
} elseif (isset($_POST['dameUltimoId'])) {
    echo $ajuste->dameUltimoId();
} elseif (isset($_POST['leer_tipos_ajuste'])) {
    echo json_encode($ajuste->leer_tipos_ajuste());
} elseif (isset($_POST['leer_depositos'])) {
    echo json_encode($ajuste->leer_depositos());
} elseif (isset($_POST['leer_productos'])) {
    echo json_encode($ajuste->leer_productos());
} elseif (isset($_POST['guardar_detalle'])) {
    $detalle = json_decode($_POST['guardar_detalle'], true);
    echo $ajuste->guardar_detalle($detalle);
} elseif (isset($_POST['obtener_por_id'])) {
    echo json_encode($ajuste->obtener_por_id($_POST['obtener_por_id']));
} elseif (isset($_POST['obtener_stock'])) {
    $id_producto = $_POST['id_producto'];
    $id_deposito = $_POST['id_deposito'];
    echo $ajuste->obtener_stock($id_producto, $id_deposito);
}
?>