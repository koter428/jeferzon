<?php
require_once '../conexion/db.php';

class NotaVenta {
    private $conexion;

    public function __construct() {
        $this->conexion = new DB();
    }

    public function leer() {
        $query = $this->conexion->conectar()->prepare("
            SELECT nv.id_nota_venta, nv.fecha, nv.numero_nota, nv.tipo_nota, nv.condicion, nv.motivo, nv.total_nota, nv.estado,
                   fc.nro_factura, CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente
            FROM nota_venta_cabecera nv
            JOIN factura_cabecera fc ON nv.id_factura_cabecera = fc.id_factura_cabecera
            JOIN cliente cl ON fc.id_cliente = cl.id_cliente
            JOIN persona p ON cl.id_persona = p.id_persona
            ORDER BY nv.id_nota_venta DESC
        ");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cargar_desde_factura($id_factura_cabecera) {
        // Cargar cabecera de factura
        $query_cab = $this->conexion->conectar()->prepare("
            SELECT fc.id_factura_cabecera, fc.fecha, fc.nro_factura, CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente, fc.id_deposito
            FROM factura_cabecera fc
            JOIN cliente cl ON fc.id_cliente = cl.id_cliente
            JOIN persona p ON cl.id_persona = p.id_persona
            WHERE fc.id_factura_cabecera = :id
        ");
        $query_cab->execute(['id' => $id_factura_cabecera]);
        $cabecera = $query_cab->fetch(PDO::FETCH_ASSOC);

        // Cargar detalle de factura
        $query_det = $this->conexion->conectar()->prepare("
            SELECT fd.id_producto, ar.descripcion as nombre, fd.cantidad, fd.precio as precio_unitario, ar.id_impuesto
            FROM factura_detalle fd
            JOIN articulo ar ON fd.id_producto = ar.id_articulo
            WHERE fd.id_factura_cabecera = :id
        ");
        $query_det->execute(['id' => $id_factura_cabecera]);
        $detalle = $query_det->fetchAll(PDO::FETCH_ASSOC);

        return ['cabecera' => $cabecera, 'detalle' => $detalle];
    }

    public function guardar($cabecera) {
        $pdo = $this->conexion->conectar();
        try {
            $pdo->beginTransaction();

            // Generar el número de nota automáticamente
            $numero_nota = $this->generarNumeroNota();

            // Insertar cabecera
            $query_cab = $pdo->prepare("
                INSERT INTO nota_venta_cabecera
                (id_factura_cabecera, id_deposito, tipo_nota, numero_nota, fecha, motivo, total_nota, estado, condicion)
                VALUES (:id_factura_cabecera, :id_deposito, :tipo_nota, :numero_nota, NOW(), :motivo, :total_nota, 'ACTIVO', :condicion)
            ");
            $query_cab->execute([
                'id_factura_cabecera' => $cabecera['id_factura_cabecera'],
                'id_deposito' => $cabecera['id_deposito'],
                'tipo_nota' => $cabecera['tipo_nota'],
                'numero_nota' => $numero_nota,
                'motivo' => $cabecera['motivo'],
                'total_nota' => $cabecera['total_nota'],
                'condicion' => $cabecera['condicion'] ?? $cabecera['tipo_nota']
            ]);

            $id_nota_venta = $pdo->lastInsertId();

            // Registrar en libro_venta según el tipo de nota
            $this->registrarEnLibroVenta($pdo, $cabecera['id_factura_cabecera'], $cabecera['tipo_nota'], $cabecera['total_nota']);

            $pdo->commit();
            return '1';
        } catch (Exception $e) {
            $pdo->rollBack();
            error_log("Error al guardar nota de venta: " . $e->getMessage());
            return '0';
        }
    }

    private function ajustar_stock($id_deposito, $id_articulo, $cantidad) {
        $pdo = $this->conexion->conectar();
        $query_check = $pdo->prepare("SELECT cantidad FROM stock WHERE id_deposito = :id_deposito AND id_articulo = :id_articulo");
        $query_check->execute(['id_deposito' => $id_deposito, 'id_articulo' => $id_articulo]);

        if ($query_check->rowCount() > 0) {
            $query = $pdo->prepare("UPDATE stock SET cantidad = cantidad + :cantidad WHERE id_deposito = :id_deposito AND id_articulo = :id_articulo");
        } else {
            $query = $pdo->prepare("INSERT INTO stock (id_deposito, id_articulo, cantidad) VALUES (:id_deposito, :id_articulo, :cantidad)");
        }
        $query->execute(['cantidad' => $cantidad, 'id_deposito' => $id_deposito, 'id_articulo' => $id_articulo]);
    }

    public function guardar_detalle($detalle) {
        $pdo = $this->conexion->conectar();
        try {
            // Insertar detalle
            $query_det = $pdo->prepare("
                INSERT INTO nota_venta_detalle
                (id_nota_venta, id_producto, descripcion, cantidad, precio_unitario, porc_iva, subtotal, monto_iva)
                VALUES (:id_nota_venta, :id_producto, :descripcion, :cantidad, :precio_unitario, :porc_iva, :subtotal, :monto_iva)
            ");
            $query_det->execute([
                'id_nota_venta' => $detalle['id_nota_venta'],
                'id_producto' => $detalle['id_producto'],
                'descripcion' => $detalle['descripcion'],
                'cantidad' => $detalle['cantidad'],
                'precio_unitario' => $detalle['precio_unitario'],
                'porc_iva' => $detalle['porc_iva'],
                'subtotal' => $detalle['subtotal'],
                'monto_iva' => $detalle['monto_iva']
            ]);

            // Ajustar stock según tipo de nota
            // CREDITO en venta: devuelve mercadería (suma al stock)
            // DEBITO en venta: descuenta más mercadería (resta del stock)
            $diferencia = $detalle['cantidad'] - $detalle['cantidad_original'];
            if ($detalle['tipo_nota'] == 'NOTA CREDITO') {
                // Nota de crédito de venta: devuelve productos al stock
                $ajuste = $detalle['cantidad'];
            } elseif ($detalle['tipo_nota'] == 'NOTA DEBITO') {
                // Nota de débito de venta: se cobra más, no afecta stock normalmente
                $ajuste = 0;
            } else {
                // Valor por defecto si no coincide ninguno
                $ajuste = 0;
            }
            if ($ajuste != 0) {
                $this->ajustar_stock($detalle['id_deposito'], $detalle['id_producto'], $ajuste);
            }

            return '1';
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function anular($id) {
        $pdo = $this->conexion->conectar();
        try {
            $pdo->beginTransaction();

            // Obtener datos de la nota para revertir stock y libro_venta
            $stmt_nota = $pdo->prepare("SELECT id_factura_cabecera, id_deposito, tipo_nota, total_nota FROM nota_venta_cabecera WHERE id_nota_venta = :id");
            $stmt_nota->execute(['id' => $id]);
            $nota = $stmt_nota->fetch(PDO::FETCH_ASSOC);

            if (!$nota) {
                throw new Exception("Nota de venta no encontrada");
            }

            $stmt_det = $pdo->prepare("SELECT id_producto, cantidad FROM nota_venta_detalle WHERE id_nota_venta = :id");
            $stmt_det->execute(['id' => $id]);
            $detalles = $stmt_det->fetchAll(PDO::FETCH_ASSOC);

            // Revertir stock
            foreach ($detalles as $det) {
                if ($nota['tipo_nota'] == 'NOTA CREDITO') {
                    // Reversa: quitar lo que se había devuelto al stock
                    $this->ajustar_stock($nota['id_deposito'], $det['id_producto'], -$det['cantidad']);
                }
            }

            // Revertir registro en libro_venta (con valor negativo para anular el efecto)
            $this->registrarEnLibroVenta($pdo, $nota['id_factura_cabecera'], $nota['tipo_nota'], -$nota['total_nota']);

            // Anular nota
            $query = $pdo->prepare("UPDATE nota_venta_cabecera SET estado = 'ANULADO' WHERE id_nota_venta = :id");
            $query->execute(['id' => $id]);

            $pdo->commit();
            return true;
        } catch (Exception $e) {
            $pdo->rollBack();
            return 'Error al anular: ' . $e->getMessage() . ' (Línea: ' . $e->getLine() . ')';
        }
    }

    public function dameUltimoId() {
        $query = $this->conexion->conectar()->prepare("SELECT MAX(id_nota_venta) as id FROM nota_venta_cabecera");
        $query->execute();
        $result = $query->fetch(PDO::FETCH_ASSOC);
        return $result['id'] ?? 0;
    }

    private function generarNumeroNota() {
        $pdo = $this->conexion->conectar();
        $query = $pdo->prepare("SELECT numero_nota FROM nota_venta_cabecera ORDER BY id_nota_venta DESC LIMIT 1");
        $query->execute();
        $result = $query->fetch(PDO::FETCH_ASSOC);
        
        if ($result && $result['numero_nota']) {
            // Asumiendo formato: 001-002-0000001
            $partes = explode('-', $result['numero_nota']);
            if (count($partes) >= 3) {
                $numero_secuencial = intval($partes[2]);
                $numero_secuencial++;
                return sprintf("001-002-%07d", $numero_secuencial);
            }
        }
        
        // Si no hay registros previos, empezar desde 1
        return "001-002-0000001";
    }

    public function leer_facturas_activas() {
        try {
            $pdo = $this->conexion->conectar();
            $sql = "
            SELECT fc.id_factura_cabecera, fc.fecha, fc.nro_factura, CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente
            FROM factura_cabecera fc
            JOIN cliente cl ON fc.id_cliente = cl.id_cliente
            JOIN persona p ON cl.id_persona = p.id_persona
            WHERE fc.estado = 'COBRADO'
            AND fc.id_factura_cabecera NOT IN (
                SELECT DISTINCT nvc.id_factura_cabecera
                FROM nota_venta_cabecera nvc
                WHERE nvc.estado = 'ACTIVO'
            )
            ORDER BY fc.id_factura_cabecera DESC
            ";
            $query = $pdo->prepare($sql);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error leer_facturas_activas: " . $e->getMessage());
            return [];
        }
    }

    public function leer_depositos() {
        $query = $this->conexion->conectar()->prepare("SELECT id_deposito, descripcion FROM deposito WHERE estado = 'ACTIVO'");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    private function registrarEnLibroVenta($pdo, $id_factura_cabecera, $tipo_nota, $total_nota) {
        try {
            // Obtener información de la factura original
            $query_factura = $pdo->prepare("
                SELECT fecha, nro_factura, total_factura
                FROM factura_cabecera
                WHERE id_factura_cabecera = :id_factura
            ");
            $query_factura->execute(['id_factura' => $id_factura_cabecera]);
            $factura = $query_factura->fetch(PDO::FETCH_ASSOC);

            if (!$factura) {
                error_log("Factura no encontrada: $id_factura_cabecera");
                return; // No lanzar excepción, solo continuar sin registrar en libro_venta
            }

            // Calcular valores proporcionales para la nota
            // Obtener la distribución de IVA de la factura original
            $query_detalles = $pdo->prepare("
                SELECT fd.cantidad, fd.precio, a.id_impuesto
                FROM factura_detalle fd
                JOIN articulo a ON a.id_articulo = fd.id_producto
                WHERE fd.id_factura_cabecera = :id_factura
            ");
            $query_detalles->execute(['id_factura' => $id_factura_cabecera]);
            $detalles = $query_detalles->fetchAll(PDO::FETCH_ASSOC);

            if (empty($detalles)) {
                error_log("No se encontraron detalles para la factura: $id_factura_cabecera");
                return; // Continuar sin registrar
            }

            $total_factura_original = 0;
            $gravada_5 = 0;
            $iva_5 = 0;
            $gravada_10 = 0;
            $iva_10 = 0;
            $exento = 0;

            foreach($detalles as $detalle) {
                $subtotal = $detalle['cantidad'] * $detalle['precio'];
                $total_factura_original += $subtotal;

                switch($detalle['id_impuesto']) {
                    case 1: // IVA 5%
                        $gravada_5 += $subtotal;
                        break;
                    case 2: // IVA 10%
                        $gravada_10 += $subtotal;
                        break;
                    default: // Exento
                        $exento += $subtotal;
                        break;
                }
            }

            // Calcular IVA
            $iva_5 = $gravada_5 > 0 ? ($gravada_5 * 0.05) : 0;
            $iva_10 = $gravada_10 > 0 ? ($gravada_10 * 0.10) : 0;
            $total_iva = $iva_5 + $iva_10;

            // Calcular proporción de la nota respecto a la factura
            $proporcion = $total_factura_original > 0 ? ($total_nota / $total_factura_original) : 1;

            // Aplicar proporción y signo según tipo de nota
            $signo = ($tipo_nota == 'NOTA CREDITO') ? -1 : 1; // Nota crédito resta, nota débito suma

            // Obtener el número de la nota de venta (último ID insertado)
            $query_numero_nota = $pdo->prepare("SELECT numero_nota FROM nota_venta_cabecera WHERE id_factura_cabecera = :id_factura ORDER BY id_nota_venta DESC LIMIT 1");
            $query_numero_nota->execute(['id_factura' => $id_factura_cabecera]);
            $numero_nota = $query_numero_nota->fetch(PDO::FETCH_ASSOC);

            $valores_libro = [
                'id_factura_cabecera' => $id_factura_cabecera,
                'fecha' => date('Y-m-d'), // Fecha actual para la nota
                'nro_factura' => $numero_nota ? $numero_nota['numero_nota'] : $factura['nro_factura'] . '-N',
                'total_factura' => round($total_nota * $signo),
                'gravada_5' => round($gravada_5 * $proporcion * $signo),
                'iva_5' => round($iva_5 * $proporcion * $signo),
                'gravada_10' => round($gravada_10 * $proporcion * $signo),
                'iva_10' => round($iva_10 * $proporcion * $signo),
                'exento' => round($exento * $proporcion * $signo),
                'total_iva' => round($total_iva * $proporcion * $signo),
                'tipo' => $tipo_nota
            ];

            // Siempre insertar un nuevo registro para la nota de venta
            $insLibro = $pdo->prepare("
                INSERT INTO libro_venta(id_factura_cabecera, fecha, nro_factura, total_factura,
                    gravada_5, iva_5, gravada_10, iva_10, exento, total_iva, tipo)
                VALUES(:id_factura_cabecera, :fecha, :nro_factura, :total_factura,
                    :gravada_5, :iva_5, :gravada_10, :iva_10, :exento, :total_iva, :tipo)
            ");
            $insLibro->execute($valores_libro);

        } catch (Exception $e) {
            error_log("Error al registrar en libro de venta: " . $e->getMessage());
            // No relanzar la excepción para no interrumpir el guardado de la nota
        }
    }

    public function leer_uno($id) {
        $query = $this->conexion->conectar()->prepare("
            SELECT nv.*, fc.nro_factura, CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente, d.descripcion as nombre_deposito
            FROM nota_venta_cabecera nv
            JOIN factura_cabecera fc ON nv.id_factura_cabecera = fc.id_factura_cabecera
            JOIN cliente cl ON fc.id_cliente = cl.id_cliente
            JOIN persona p ON cl.id_persona = p.id_persona
            JOIN deposito d ON nv.id_deposito = d.id_deposito
            WHERE nv.id_nota_venta = :id
        ");
        $query->execute(['id' => $id]);
        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function leer_detalle($id) {
        $query = $this->conexion->conectar()->prepare("
            SELECT nvd.*, a.descripcion as nombre_articulo
            FROM nota_venta_detalle nvd
            JOIN articulo a ON nvd.id_producto = a.id_articulo
            WHERE nvd.id_nota_venta = :id
        ");
        $query->execute(['id' => $id]);
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Manejo de acciones
$nota = new NotaVenta();

if (isset($_POST['leer'])) {
    echo json_encode($nota->leer());
} elseif (isset($_POST['cargar_desde_factura'])) {
    echo json_encode($nota->cargar_desde_factura($_POST['cargar_desde_factura']));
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
} elseif (isset($_POST['leer_facturas_activas'])) {
    echo json_encode($nota->leer_facturas_activas());
} elseif (isset($_POST['leer_depositos'])) {
    echo json_encode($nota->leer_depositos());
} elseif (isset($_POST['guardar_detalle'])) {
    $detalle = json_decode($_POST['guardar_detalle'], true);
    echo $nota->guardar_detalle($detalle);
} elseif (isset($_POST['ultimo_id_nota_venta'])) {
    echo $nota->dameUltimoId();
} elseif (isset($_POST['leer_uno'])) {
    echo json_encode($nota->leer_uno($_POST['leer_uno']));
} elseif (isset($_POST['leer_detalle'])) {
    echo json_encode($nota->leer_detalle($_POST['leer_detalle']));
}
?>
