<?php
require_once '../../../../conexion/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$conexion = new DB();
$pdo = $conexion->conectar();

// Obtener cabecera de la nota
$stmt = $pdo->prepare("
    SELECT nv.*, fc.nro_factura, CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
           d.descripcion as nombre_deposito, p.cedula_ruc
    FROM nota_venta_cabecera nv
    JOIN factura_cabecera fc ON nv.id_factura_cabecera = fc.id_factura_cabecera
    JOIN cliente cl ON fc.id_cliente = cl.id_cliente
    JOIN persona p ON cl.id_persona = p.id_persona
    JOIN deposito d ON nv.id_deposito = d.id_deposito
    WHERE nv.id_nota_venta = :id
");
$stmt->execute(['id' => $id]);
$nota = $stmt->fetch(PDO::FETCH_ASSOC);

// Obtener detalle de la nota
$stmt_det = $pdo->prepare("
    SELECT nvd.*, a.descripcion as nombre_articulo
    FROM nota_venta_detalle nvd
    JOIN articulo a ON nvd.id_producto = a.id_articulo
    WHERE nvd.id_nota_venta = :id
");
$stmt_det->execute(['id' => $id]);
$detalles = $stmt_det->fetchAll(PDO::FETCH_ASSOC);

if (!$nota) {
    echo "<h1>Nota de venta no encontrada</h1>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota de Venta #<?php echo $nota['numero_nota']; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            color: #333;
            background: #f5f5f5;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            background: white;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .company-info h1 {
            color: #2563eb;
            font-size: 24px;
            margin-bottom: 5px;
        }
        .company-info p {
            color: #666;
            font-size: 11px;
        }
        .nota-info {
            text-align: right;
        }
        .nota-info h2 {
            color: <?php echo $nota['tipo_nota'] == 'NOTA CREDITO' ? '#16a34a' : '#dc2626'; ?>;
            font-size: 18px;
            margin-bottom: 10px;
        }
        .nota-info .numero {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }
        .nota-info .fecha {
            color: #666;
            margin-top: 5px;
        }
        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .info-box {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        .info-box h3 {
            color: #2563eb;
            font-size: 12px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .info-box p {
            margin: 5px 0;
        }
        .info-box strong {
            color: #111;
        }
        .estado {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .estado.activo {
            background: #dcfce7;
            color: #16a34a;
        }
        .estado.anulado {
            background: #fee2e2;
            color: #dc2626;
        }
        .motivo-section {
            background: #fef3c7;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #f59e0b;
        }
        .motivo-section h3 {
            color: #92400e;
            font-size: 12px;
            margin-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        thead {
            background: #2563eb;
            color: white;
        }
        th {
            padding: 12px 10px;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        tbody tr:nth-child(even) {
            background: #f9fafb;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .totals {
            display: flex;
            justify-content: flex-end;
        }
        .totals-box {
            width: 300px;
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #e5e7eb;
        }
        .totals-row:last-child {
            border-bottom: none;
            font-size: 16px;
            font-weight: bold;
            color: #2563eb;
            padding-top: 12px;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #666;
            font-size: 11px;
        }
        @media print {
            body {
                background: white;
            }
            .container {
                box-shadow: none;
                margin: 0;
                padding: 20px;
            }
            .no-print {
                display: none;
            }
        }
        .btn-print {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
        }
        .btn-print:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="company-info">
                <h1>CYBERFIX</h1>
                <p>Sistema de Gestión Comercial</p>
                <p>Nota de <?php echo $nota['tipo_nota'] == 'NOTA CREDITO' ? 'Crédito' : 'Débito'; ?> de Venta</p>
            </div>
            <div class="nota-info">
                <h2>NOTA DE <?php echo $nota['tipo_nota']; ?></h2>
                <div class="numero"><?php echo $nota['numero_nota']; ?></div>
                <div class="fecha"><?php echo date('d/m/Y H:i', strtotime($nota['fecha'])); ?></div>
                <div style="margin-top: 10px;">
                    <span class="estado <?php echo strtolower($nota['estado']); ?>">
                        <?php echo $nota['estado']; ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="info-section">
            <div class="info-box">
                <h3>Datos del Cliente</h3>
                <p><strong>Cliente:</strong> <?php echo $nota['nombre_cliente']; ?></p>
                <p><strong>RUC/CI:</strong> <?php echo $nota['cedula_ruc'] ?? 'N/D'; ?></p>
            </div>
            <div class="info-box">
                <h3>Datos de la Nota</h3>
                <p><strong>Factura Ref.:</strong> <?php echo $nota['nro_factura']; ?></p>
                <p><strong>Depósito:</strong> <?php echo $nota['nombre_deposito']; ?></p>
            </div>
        </div>

        <?php if (!empty($nota['motivo'])): ?>
        <div class="motivo-section">
            <h3>Motivo de la Nota</h3>
            <p><?php echo nl2br(htmlspecialchars($nota['motivo'])); ?></p>
        </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Artículo</th>
                    <th class="text-center">Cantidad</th>
                    <th class="text-right">Precio Unit.</th>
                    <th class="text-center">% IVA</th>
                    <th class="text-right">Subtotal</th>
                    <th class="text-right">IVA</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total_subtotal = 0;
                $total_iva = 0;
                foreach ($detalles as $i => $det): 
                    $total_subtotal += floatval($det['subtotal']);
                    $total_iva += floatval($det['monto_iva']);
                ?>
                <tr>
                    <td><?php echo $i + 1; ?></td>
                    <td><?php echo htmlspecialchars($det['descripcion'] ?: $det['nombre_articulo']); ?></td>
                    <td class="text-center"><?php echo number_format($det['cantidad'], 3); ?></td>
                    <td class="text-right"><?php echo number_format($det['precio_unitario'], 2); ?></td>
                    <td class="text-center"><?php echo $det['porc_iva']; ?>%</td>
                    <td class="text-right"><?php echo number_format($det['subtotal'], 2); ?></td>
                    <td class="text-right"><?php echo number_format($det['monto_iva'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="totals">
            <div class="totals-box">
                <div class="totals-row">
                    <span>Subtotal:</span>
                    <span><?php echo number_format($total_subtotal - $total_iva, 2); ?> Gs.</span>
                </div>
                <div class="totals-row">
                    <span>Total IVA:</span>
                    <span><?php echo number_format($total_iva, 2); ?> Gs.</span>
                </div>
                <div class="totals-row">
                    <span>TOTAL:</span>
                    <span><?php echo number_format($nota['total_nota'], 2); ?> Gs.</span>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>Documento generado el <?php echo date('d/m/Y H:i:s'); ?></p>
            <p>CYBERFIX - Sistema de Gestión Comercial</p>
        </div>
    </div>

    <button class="btn-print no-print" onclick="window.print()">
        🖨️ Imprimir
    </button>
</body>
</html>