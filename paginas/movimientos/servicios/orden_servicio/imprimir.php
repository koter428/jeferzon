<?php
session_start();
require_once '../../../../conexion/db.php';
if (!isset($_GET['id'])) {
    echo "ID de orden de servicio no proporcionado.";
    exit;
}

$id_orden = $_GET['id'];

$conexion = new DB();
$query = $conexion->conectar()->prepare("
    SELECT os.id_orden_servicio, os.fecha_orden, os.estado, os.total_orden,
           ps.id_presupuesto_servicio,
           CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
           CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo
    FROM orden_servicio os
    JOIN presupuesto_servicio ps ON os.id_presupuesto_servicio = ps.id_presupuesto_servicio
    JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
    JOIN cliente c ON d.id_cliente = c.id_cliente
    JOIN persona p ON c.id_persona = p.id_persona
    JOIN equipo e ON d.id_equipo = e.id_equipo
    LEFT JOIN marca m ON e.id_marca = m.id_marca
    LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
    WHERE os.id_orden_servicio = :id_orden
");
$query->execute(['id_orden' => $id_orden]);
$orden = $query->fetch(PDO::FETCH_OBJ);

if (!$orden) {
    echo "Orden de servicio no encontrada.";
    exit;
}

// Obtener detalles de la orden
$query_detalles = $conexion->conectar()->prepare("
    SELECT dos.cantidad, dos.precio, r.descripcion
    FROM detalle_orden_servicio dos
    JOIN reparacion r ON dos.id_reparacion = r.id_reparacion
    WHERE dos.id_orden_servicio = :id_orden
    ORDER BY r.descripcion
");
$query_detalles->execute(['id_orden' => $id_orden]);
$detalles = $query_detalles->fetchAll(PDO::FETCH_OBJ);

// Calcular subtotales
foreach($detalles as $detalle){
    $detalle->subtotal = $detalle->cantidad * $detalle->precio;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orden de Servicio - <?php echo $orden->id_orden_servicio; ?></title>
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f3f4f6;
            color: #111827;
        }

        .page {
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            padding: 24px 32px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header-left h1 {
            font-size: 22px;
            color: #1d4ed8;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin: 0 0 4px;
        }

        .header-left p {
            margin: 0;
            font-size: 12px;
            color: #6b7280;
        }

        .header-right {
            text-align: right;
            font-size: 12px;
            color: #111827;
        }

        .badge-id {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: bold;
        }

        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 18px;
        }

        .info-group {
            background: #f8fafc;
            padding: 16px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }

        .info-group h3 {
            font-size: 14px;
            color: #374151;
            margin: 0 0 8px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 6px;
            font-size: 13px;
        }

        .info-item:last-child { margin-bottom: 0; }

        .info-label {
            font-weight: 500;
            color: #6b7280;
            white-space: nowrap;
        }

        .info-value {
            color: #111827;
            text-align: right;
            word-break: break-word;
        }

        .details-section { margin-top: 18px; }

        .details-section h2 {
            font-size: 18px;
            color: #1d4ed8;
            margin: 0 0 16px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 8px;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .details-table th,
        .details-table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        .details-table th {
            background: #f8fafc;
            font-weight: 600;
            color: #374151;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 12px;
        }

        .details-table tbody tr:hover { background: #f8fafc; }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        .total-section {
            display: flex;
            justify-content: flex-end;
            padding: 16px;
            background: #f8fafc;
            border-radius: 6px;
            margin-top: 10px;
            border: 1px solid #e2e8f0;
        }

        .total-item {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        /* Estados (ajustá si tus textos son distintos) */
        .status-pendiente { background: #fef3c7; color: #92400e; }
        .status-en_proceso { background: #dbeafe; color: #1e40af; }
        .status-realizado { background: #dcfce7; color: #166534; }
        .status-anulado { background: #fee2e2; color: #991b1b; }

        @media print {
            body { background: white; padding: 0; }
            .page { box-shadow: none; border-radius: 0; }
        }
    </style>
</head>
<body>
<div class="page">

    <!-- Header -->
    <div class="header">
        <div class="header-left">
            <h1>Orden de Servicio</h1>
            <p>Sistema de Gestión de Servicios Técnicos</p>
        </div>
        <div class="header-right">
            <div class="badge-id">N°: <?php echo $orden->id_orden_servicio; ?></div>
            <br>
            <strong>Fecha:</strong> <?php echo date('d/m/Y', strtotime($orden->fecha_orden)); ?>
        </div>
    </div>

    <!-- Información General -->
    <div class="info-section">
        <div class="info-group">
            <h3>Información del Cliente</h3>
            <div class="info-item">
                <span class="info-label">Cliente:</span>
                <span class="info-value"><?php echo $orden->nombre_cliente; ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Equipo:</span>
                <span class="info-value"><?php echo $orden->descripcion_equipo; ?></span>
            </div>
        </div>

        <div class="info-group">
            <h3>Detalles de la Orden</h3>
            <div class="info-item">
                <span class="info-label">Estado:</span>
                <span class="info-value">
                    <?php $estado_class = strtolower(str_replace(' ', '_', $orden->estado)); ?>
                    <span class="status-badge status-<?php echo $estado_class; ?>">
                        <?php echo $orden->estado; ?>
                    </span>
                </span>
            </div>
            <div class="info-item">
                <span class="info-label">Presupuesto Origen:</span>
                <span class="info-value"><?php echo $orden->id_presupuesto_servicio; ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">ID Orden:</span>
                <span class="info-value"><?php echo $orden->id_orden_servicio; ?></span>
            </div>
        </div>
    </div>

    <!-- Detalles -->
    <div class="details-section">
        <h2>Reparaciones a Realizar</h2>

        <table class="details-table">
            <thead>
                <tr>
                    <th class="text-center" style="width:60px;">#</th>
                    <th>Reparación</th>
                    <th class="text-center" style="width:110px;">Cantidad</th>
                    <th class="text-right" style="width:140px;">Precio Unit.</th>
                    <th class="text-right" style="width:140px;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($detalles as $index => $detalle):
                ?>
                <tr>
                    <td class="text-center"><?php echo $index + 1; ?></td>
                    <td><?php echo $detalle->descripcion; ?></td>
                    <td class="text-center"><?php echo $detalle->cantidad; ?></td>
                    <td class="text-right"><?php echo number_format($detalle->precio, 0, ',', '.'); ?></td>
                    <td class="text-right"><?php echo number_format($detalle->subtotal, 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>

                <?php if (count($detalles) === 0): ?>
                <tr>
                    <td colspan="5" class="text-center" style="color:#6b7280; padding:16px;">
                        Sin reparaciones cargadas para esta orden.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="total-section">
    <div class="total-item">
        Total de la Orden: <?php echo number_format($orden->total_orden, 0, '', '.'); ?>
    </div>
</div>
    </div>

</div>

<script>
    window.onload = function () {
        window.print();
    }
</script>
</body>
</html>