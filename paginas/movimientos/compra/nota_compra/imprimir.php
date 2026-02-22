<?php
require_once '../../../../conexion/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID de nota no válido');
}

$id_nota = $_GET['id'];
$db = new DB();
$pdo = $db->conectar();

// Obtener cabecera de la nota
$query_cab = $pdo->prepare("
    SELECT nc.*, c.nro_factura, p.nombre_proveedor, d.descripcion as nombre_deposito
    FROM nota_compra_cabecera nc
    JOIN compra_cabecera c ON nc.id_compra = c.id_compra
    JOIN proveedor p ON c.id_proveedor = p.id_proveedor
    JOIN deposito d ON nc.id_deposito = d.id_deposito
    WHERE nc.id_nota_compra = :id
");
$query_cab->execute(['id' => $id_nota]);
$cabecera = $query_cab->fetch(PDO::FETCH_ASSOC);

if (!$cabecera) {
    die('Nota no encontrada');
}

// Obtener detalle de la nota
$query_det = $pdo->prepare("
    SELECT nd.*, ar.descripcion as nombre_producto
    FROM nota_compra_detalle nd
    JOIN articulo ar ON nd.id_producto = ar.id_articulo
    WHERE nd.id_nota_compra = :id
");
$query_det->execute(['id' => $id_nota]);
$detalles = $query_det->fetchAll(PDO::FETCH_ASSOC);

// Función para formatear fecha
function formatearFecha($fecha) {
    if (!$fecha) return '';
    $partes = explode('-', $fecha);
    if (count($partes) !== 3) return $fecha;
    return $partes[2] . '/' . $partes[1] . '/' . $partes[0];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota de <?php echo $cabecera['tipo_nota']; ?> - <?php echo $cabecera['numero_nota']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #007bff;
            --primary-light: #e3f2fd;
            --secondary: #6c757d;
            --light: #f8f9fa;
            --white: #ffffff;
            --dark: #212529;
            --border: #dee2e6;
            --shadow: rgba(0, 123, 255, 0.1);
        }
        body {
            background-color: var(--white);
            font-family: 'Poppins', sans-serif;
            color: var(--dark);
            margin: 0;
            padding: 20px;
            line-height: 1.6;
        }
        .invoice-card {
            max-width: 900px;
            margin: 0 auto;
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 8px 32px var(--shadow);
            overflow: hidden;
            border: 1px solid var(--border);
        }
        .invoice-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: var(--white);
            padding: 30px;
            text-align: center;
        }
        .invoice-header h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 600;
        }
        .invoice-header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 1.1rem;
        }
        .invoice-body {
            padding: 40px;
        }
        .invoice-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }
        .info-section h3 {
            color: var(--primary);
            font-size: 1.2rem;
            margin-bottom: 15px;
            font-weight: 600;
        }
        .info-section p {
            margin: 5px 0;
            color: var(--dark);
        }
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            font-size: 0.9rem;
        }
        .invoice-table th {
            background: var(--primary);
            color: var(--white);
            padding: 15px;
            text-align: left;
            font-weight: 600;
            border: none;
        }
        .invoice-table td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
            color: var(--dark);
        }
        .invoice-table tbody tr:hover {
            background: var(--light);
        }
        .invoice-total {
            text-align: right;
            font-size: 1.2rem;
            font-weight: 600;
            margin-top: 20px;
            padding: 20px;
            background: var(--light);
            border-radius: 8px;
        }
        .invoice-footer {
            background: var(--secondary);
            color: var(--white);
            text-align: center;
            padding: 20px;
            font-size: 0.9rem;
        }
        .invoice-footer p {
            margin: 0;
        }
        @media print {
            body {
                background: var(--white) !important;
                padding: 0 !important;
            }
            .invoice-card {
                box-shadow: none !important;
                border: none !important;
            }
            .invoice-footer {
                background: var(--white) !important;
                color: var(--dark) !important;
                border-top: 1px solid var(--border);
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-card">
        <div class="invoice-header">
            <h1>Nota de <?php echo htmlspecialchars($cabecera['tipo_nota']); ?> #<?php echo htmlspecialchars($cabecera['numero_nota']); ?></h1>
            <p>Fecha: <?php echo formatearFecha($cabecera['fecha']); ?> | Estado: <?php echo htmlspecialchars($cabecera['estado']); ?></p>
        </div>

        <div class="invoice-body">
            <div class="invoice-info">
                <div class="info-section">
                    <h3>Información del Proveedor</h3>
                    <p><strong>Proveedor:</strong> <?php echo htmlspecialchars($cabecera['nombre_proveedor']); ?></p>
                    <p><strong>Factura Base:</strong> <?php echo htmlspecialchars($cabecera['nro_factura']); ?></p>
                </div>
                <div class="info-section">
                    <h3>Información de la Nota</h3>
                    <p><strong>Nro. Nota:</strong> <?php echo htmlspecialchars($cabecera['numero_nota']); ?></p>
                    <p><strong>Depósito:</strong> <?php echo htmlspecialchars($cabecera['nombre_deposito']); ?></p>
                    <p><strong>Motivo:</strong> <?php echo htmlspecialchars($cabecera['motivo']); ?></p>
                </div>
            </div>

            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Artículo</th>
                        <th>Cantidad</th>
                        <th>Precio Unit.</th>
                        <th>% IVA</th>
                        <th>Subtotal</th>
                        <th>Monto IVA</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detalles as $index => $det): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo htmlspecialchars($det['nombre_producto']); ?></td>
                        <td><?php echo htmlspecialchars($det['cantidad']); ?></td>
                        <td><?php echo number_format($det['precio_unitario'], 2); ?></td>
                        <td><?php echo htmlspecialchars($det['porc_iva']); ?>%</td>
                        <td><?php echo number_format($det['subtotal'], 2); ?></td>
                        <td><?php echo number_format($det['monto_iva'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="invoice-total">
                <p><strong>Total de la Nota: <?php echo number_format($cabecera['total_nota'], 2); ?></strong></p>
            </div>
        </div>

        <div class="invoice-footer">
            <p>Documento generado automáticamente - Sistema de Gestión Jeferzon</p>
        </div>
    </div>

    <div class="text-center mt-4 no-print">
        <button class="btn btn-primary me-2" onclick="window.print();">
            <i class="bi bi-printer me-2"></i> Imprimir
        </button>
        <button class="btn btn-secondary" onclick="window.close();">
            <i class="bi bi-x-circle me-2"></i> Cerrar
        </button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>