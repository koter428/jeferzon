<?php
session_start();
require_once '../../../../conexion/db.php';
if (!isset($_GET['id'])) {
    echo "ID de presupuesto no proporcionado.";
    exit;
}

$id_presupuesto = $_GET['id'];

$conexion = new DB();
$query = $conexion->conectar()->prepare("
    SELECT ps.*, d.fecha_diagnostico, d.descripcion as descripcion_diagnostico,
           CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
           CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo
    FROM presupuesto_servicio ps
    JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
    JOIN cliente c ON d.id_cliente = c.id_cliente
    JOIN persona p ON c.id_persona = p.id_persona
    JOIN equipo e ON d.id_equipo = e.id_equipo
    LEFT JOIN marca m ON e.id_marca = m.id_marca
    LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
    WHERE ps.id_presupuesto_servicio = :id_presupuesto
");
$query->execute(['id_presupuesto' => $id_presupuesto]);
$presupuesto = $query->fetch(PDO::FETCH_OBJ);

if (!$presupuesto) {
    echo "Presupuesto no encontrado.";
    exit;
}

// Obtener detalles del presupuesto
$query_detalles = $conexion->conectar()->prepare("
    SELECT dps.*, r.descripcion as descripcion_reparacion, r.costo
    FROM detalle_presupuesto_servicio dps
    JOIN reparacion r ON dps.id_reparacion = r.id_reparacion
    WHERE dps.id_presupuesto_servicio = :id_presupuesto
    ORDER BY dps.id_detalle_presupuesto_servicio
");
$query_detalles->execute(['id_presupuesto' => $id_presupuesto]);
$detalles = $query_detalles->fetchAll(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presupuesto de Servicio - <?php echo $presupuesto->id_presupuesto_servicio; ?></title>
    <style>
        * {
            box-sizing: border-box;
        }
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
            margin-bottom: 24px;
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
            margin-bottom: 4px;
            font-size: 13px;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-label {
            font-weight: 500;
            color: #6b7280;
        }

        .info-value {
            color: #111827;
        }

        .details-section {
            margin-top: 24px;
        }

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
            margin-bottom: 20px;
        }

        .details-table th,
        .details-table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .details-table th {
            background: #f8fafc;
            font-weight: 600;
            color: #374151;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .details-table tbody tr:hover {
            background: #f8fafc;
        }

        .total-section {
            display: flex;
            justify-content: flex-end;
            padding: 16px;
            background: #f8fafc;
            border-radius: 6px;
            margin-top: 20px;
        }

        .total-item {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
        }

        .status-activo {
            background: #dcfce7;
            color: #166534;
        }

        .status-anulado {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-realizado {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-vencido {
            background: #fef3c7;
            color: #92400e;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            .page {
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <h1>Presupuesto de Servicio</h1>
                <p>Sistema de Gestión de Servicios Técnicos</p>
            </div>
            <div class="header-right">
                <div class="badge-id">ID: <?php echo $presupuesto->id_presupuesto_servicio; ?></div>
                <br>
                <strong>Fecha:</strong> <?php echo date('d/m/Y', strtotime($presupuesto->fecha)); ?>
            </div>
        </div>

        <!-- Información General -->
        <div class="info-section">
            <div class="info-group">
                <h3>Información del Cliente</h3>
                <div class="info-item">
                    <span class="info-label">Cliente:</span>
                    <span class="info-value"><?php echo $presupuesto->nombre_cliente; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Equipo:</span>
                    <span class="info-value"><?php echo $presupuesto->descripcion_equipo; ?></span>
                </div>
            </div>

            <div class="info-group">
                <h3>Detalles del Presupuesto</h3>
                <div class="info-item">
                    <span class="info-label">Condición:</span>
                    <span class="info-value"><?php echo $presupuesto->condicion; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Fecha Vencimiento:</span>
                    <span class="info-value"><?php echo date('d/m/Y', strtotime($presupuesto->fecha_venci)); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Estado:</span>
                    <span class="info-value">
                        <span class="status-badge status-<?php echo strtolower($presupuesto->estado); ?>">
                            <?php echo $presupuesto->estado; ?>
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Descripción del Diagnóstico -->
        <div class="info-group" style="grid-column: 1 / -1;">
            <h3>Descripción del Diagnóstico</h3>
            <p style="margin: 0; color: #374151;"><?php echo $presupuesto->descripcion_diagnostico; ?></p>
        </div>

        <!-- Detalles del Presupuesto -->
        <div class="details-section">
            <h2>Detalles del Presupuesto</h2>
            <table class="details-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Reparación</th>
                        <th>Costo Base</th>
                        <th>Precio Unitario</th>
                        <th>Sub Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    foreach ($detalles as $index => $detalle) {
                        $subtotal = $detalle->sub_total;
                        $total += $subtotal;
                        echo "<tr>
                                <td>" . ($index + 1) . "</td>
                                <td>{$detalle->descripcion_reparacion}</td>
                                <td>" . number_format($detalle->costo, 0, ',', '.') . "</td>
                                <td>" . number_format($detalle->precio_unitario, 0, ',', '.') . "</td>
                                <td>" . number_format($subtotal, 0, ',', '.') . "</td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>

            <div class="total-section">
                <div class="total-item">
                    Total Estimado: <?php echo number_format($total, 0, ',', '.'); ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>