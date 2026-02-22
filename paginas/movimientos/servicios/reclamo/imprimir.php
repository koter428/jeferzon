<?php
session_start();
require_once '../../../../conexion/db.php';
if (!isset($_GET['id'])) {
    echo "ID de reclamo no proporcionado.";
    exit;
}

$id_reclamo = $_GET['id'];

$conexion = new DB();
$query = $conexion->conectar()->prepare("
    SELECT r.*, st.fecha_terminado, st.observaciones,
           CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
           CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo,
           d.descripcion as descripcion_diagnostico
    FROM reclamo r
    JOIN servicio_terminado st ON r.id_servicio_terminado = st.id_servicio_terminado
    JOIN orden_servicio os ON st.id_orden_servicio = os.id_orden_servicio
    JOIN presupuesto_servicio ps ON os.id_presupuesto_servicio = ps.id_presupuesto_servicio
    JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
    JOIN cliente c ON d.id_cliente = c.id_cliente
    JOIN persona p ON c.id_persona = p.id_persona
    JOIN equipo e ON d.id_equipo = e.id_equipo
    LEFT JOIN marca m ON e.id_marca = m.id_marca
    LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
    WHERE r.id_reclamo = :id_reclamo
");
$query->execute(['id_reclamo' => $id_reclamo]);
$reclamo = $query->fetch(PDO::FETCH_OBJ);

if (!$reclamo) {
    echo "Reclamo no encontrado.";
    exit;
}

// Obtener detalles del reclamo
$query_detalles = $conexion->conectar()->prepare("
    SELECT * FROM detalle_reclamos WHERE id_reclamo = :id_reclamo ORDER BY id_detalle_reclamo
");
$query_detalles->execute(['id_reclamo' => $id_reclamo]);
$detalles = $query_detalles->fetchAll(PDO::FETCH_OBJ);

// Obtener servicios realizados
$query_servicios = $conexion->conectar()->prepare("
    SELECT r.descripcion, dst.cantidad, dst.precio
    FROM detalle_servicio_terminado dst
    JOIN reparacion r ON dst.id_reparacion = r.id_reparacion
    WHERE dst.id_servicio_terminado = :id_servicio_terminado
");
$query_servicios->execute(['id_servicio_terminado' => $reclamo->id_servicio_terminado]);
$servicios = $query_servicios->fetchAll(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reclamo - <?php echo $reclamo->id_reclamo; ?></title>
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
            font-size: 11px;
            margin-bottom: 4px;
        }

        .header-right small {
            display: block;
            color: #6b7280;
        }

        .info-section {
            margin-bottom: 18px;
        }

        .info-section h2 {
            font-size: 14px;
            color: #1f2937;
            margin: 0 0 8px;
            padding-bottom: 4px;
            border-bottom: 1px solid #e5e7eb;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1.2fr 1.2fr;
            gap: 6px 20px;
            font-size: 13px;
        }

        .info-item {
            line-height: 1.4;
        }

        .info-label {
            display: inline-block;
            min-width: 130px;
            font-weight: bold;
            color: #374151;
        }

        .info-value {
            color: #111827;
        }

        .text-block {
            font-size: 13px;
            line-height: 1.45;
            padding: 8px 10px;
            border-radius: 6px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            min-height: 40px;
            white-space: pre-line;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 13px;
        }

        thead th {
            background: #f3f4f6;
            color: #374151;
            padding: 8px;
            border-bottom: 1px solid #d1d5db;
            text-align: left;
        }

        tbody td {
            padding: 7px 8px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
        }

        tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        .col-num {
            width: 40px;
            text-align: center;
        }

        .col-monto {
            width: 120px;
            text-align: right;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .footer {
            margin-top: 26px;
            padding-top: 10px;
            border-top: 1px dashed #d1d5db;
            font-size: 11px;
            color: #6b7280;
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .footer div {
            max-width: 48%;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
                background: #ffffff;
            }
            .page {
                margin: 0;
                padding: 20px 24px;
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <div class="header-left">
                <h1>Reclamo</h1>
                <p>Comprobante de reclamo</p>
            </div>
            <div class="header-right">
                <div class="badge-id">
                    ID Reclamo: <?php echo $reclamo->id_reclamo; ?>
                </div>
                <small>Fecha de impresión: <?php echo date('d/m/Y H:i'); ?></small>
            </div>
        </div>

        <div class="info-section">
            <h2>Información general</h2>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Fecha reclamo:</span>
                    <span class="info-value">
                        <?php echo date('d/m/Y', strtotime($reclamo->fecha_reclamo)); ?>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Fecha terminado:</span>
                    <span class="info-value">
                        <?php echo date('d/m/Y', strtotime($reclamo->fecha_terminado)); ?>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Cliente:</span>
                    <span class="info-value">
                        <?php echo $reclamo->nombre_cliente; ?>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Equipo:</span>
                    <span class="info-value">
                        <?php echo $reclamo->descripcion_equipo; ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="info-section">
            <h2>Descripción del reclamo</h2>
            <div class="text-block">
                <?php echo nl2br($reclamo->descripcion); ?>
            </div>
        </div>

        <div class="info-section">
            <h2>Observaciones del servicio terminado</h2>
            <div class="text-block">
                <?php echo nl2br($reclamo->observaciones); ?>
            </div>
        </div>

        <div class="info-section">
            <h2>Diagnóstico realizado</h2>
            <div class="text-block">
                <?php echo nl2br($reclamo->descripcion_diagnostico); ?>
            </div>
        </div>

        <div class="info-section">
            <h2>Servicios realizados</h2>
            <table>
                <thead>
                    <tr>
                        <th class="col-num">#</th>
                        <th>Servicio</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total_servicios = 0;
                    foreach ($servicios as $index => $servicio) {
                        $total_servicios += $servicio->cantidad * $servicio->precio;
                        echo "<tr>
                            <td class='col-num'>" . ($index + 1) . "</td>
                            <td>" . htmlspecialchars($servicio->descripcion) . "</td>
                            <td class='col-num'>" . htmlspecialchars($servicio->cantidad) . "</td>
                            <td class='col-monto'> " . number_format($servicio->precio, 0, ',', '.') . "</td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
            <div class="total">
                <span class="label">Total servicios:</span>
                 <?php echo number_format($total_servicios, 0, ',', '.'); ?>
            </div>
        </div>

        <div class="info-section">
            <h2>Detalles del reclamo</h2>
            <table>
                <thead>
                    <tr>
                        <th class="col-num">#</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($detalles as $index => $detalle) {
                        echo "<tr>
                            <td class='col-num'>" . ($index + 1) . "</td>
                            <td>" . htmlspecialchars($detalle->descripcion) . "</td>
                            <td>" . htmlspecialchars($detalle->estado) . "</td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="footer">
            <div>
                Documento generado por el sistema de reclamos.
                Los reclamos deben ser atendidos oportunamente.
            </div>
            <div style="text-align:right;">
                <br><br>
                Firma técnico: ___________________________<br><br><br> <br>
                Firma cliente: ___________________________
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>