<?php
session_start();
require_once '../../../../conexion/db.php';
if (!isset($_GET['id'])) {
    echo "ID de servicio terminado no proporcionado.";
    exit;
}

$id_servicio_terminado = $_GET['id'];

$conexion = new DB();
$query = $conexion->conectar()->prepare("
    SELECT st.*, os.fecha_orden,
           CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
           CONCAT(e.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo
    FROM servicio_terminado st
    JOIN orden_servicio os ON st.id_orden_servicio = os.id_orden_servicio
    JOIN presupuesto_servicio ps ON os.id_presupuesto_servicio = ps.id_presupuesto_servicio
    JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
    JOIN cliente c ON d.id_cliente = c.id_cliente
    JOIN persona p ON c.id_persona = p.id_persona
    JOIN equipo e ON d.id_equipo = e.id_equipo
    LEFT JOIN marca m ON e.id_marca = m.id_marca
    LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo
    WHERE st.id_servicio_terminado = :id_servicio_terminado
");
$query->execute(['id_servicio_terminado' => $id_servicio_terminado]);
$servicio = $query->fetch(PDO::FETCH_OBJ);

if (!$servicio) {
    echo "Servicio terminado no encontrado.";
    exit;
}

// Obtener detalles del servicio terminado
$query_detalles = $conexion->conectar()->prepare("
    SELECT dst.*, r.descripcion as descripcion_reparacion
    FROM detalle_servicio_terminado dst
    JOIN reparacion r ON dst.id_reparacion = r.id_reparacion
    WHERE dst.id_servicio_terminado = :id_servicio_terminado
    ORDER BY dst.id_detalle_servicio_terminado
");
$query_detalles->execute(['id_servicio_terminado' => $id_servicio_terminado]);
$detalles = $query_detalles->fetchAll(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicio Terminado - <?php echo $servicio->id_servicio_terminado; ?></title>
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

        .section {
            margin-bottom: 24px;
        }

        .section h2 {
            font-size: 16px;
            color: #1d4ed8;
            margin: 0 0 12px;
            padding-bottom: 4px;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 16px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .info-label {
            font-size: 12px;
            font-weight: bold;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .info-value {
            font-size: 14px;
            color: #111827;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            font-size: 12px;
        }

        .table th,
        .table td {
            padding: 8px 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        .table th {
            background: #f9fafb;
            font-weight: bold;
            color: #374151;
        }

        .table tbody tr:hover {
            background: #f9fafb;
        }

        .total-row {
            background: #f0f9ff;
            font-weight: bold;
        }

        .total-row td {
            color: #1d4ed8;
        }

        .footer {
            margin-top: 32px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .page {
                box-shadow: none;
                border-radius: 0;
                max-width: none;
                margin: 0;
                padding: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <div class="header-left">
                <h1>Servicio Terminado</h1>
                <p>Sistema de Gestión de Servicios</p>
            </div>
            <div class="header-right">
                <div class="badge-id">ID: <?php echo $servicio->id_servicio_terminado; ?></div>
                <p><strong>Fecha:</strong> <?php echo date('d/m/Y', strtotime($servicio->fecha_terminado)); ?></p>
                <p><strong>Estado:</strong> <?php echo $servicio->estado; ?></p>
            </div>
        </div>

        <div class="section">
            <h2>Información General</h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Cliente</div>
                    <div class="info-value"><?php echo htmlspecialchars($servicio->nombre_cliente); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Equipo</div>
                    <div class="info-value"><?php echo htmlspecialchars($servicio->descripcion_equipo); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Fecha de Orden</div>
                    <div class="info-value"><?php echo htmlspecialchars(date('d/m/Y', strtotime($servicio->fecha_orden))); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Fecha de Servicio Terminado</div>
                    <div class="info-value"><?php echo htmlspecialchars(date('d/m/Y', strtotime($servicio->fecha_terminado))); ?></div>
                </div>
            </div>
        </div>

        <div class="section">
            <h2>Observaciones</h2>
            <p><?php echo htmlspecialchars($servicio->observaciones ?: 'Sin observaciones'); ?></p>
        </div>

        <div class="section">
            <h2>Detalles del Servicio Terminado</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Reparación</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    foreach ($detalles as $index => $detalle) {
                        $subtotal = $detalle->cantidad * $detalle->precio;
                        $total += $subtotal;
                        echo "<tr>";
                        echo "<td>" . ($index + 1) . "</td>";
                        echo "<td>" . htmlspecialchars($detalle->descripcion_reparacion) . "</td>";
                        echo "<td>" . htmlspecialchars($detalle->cantidad) . "</td>";
                        echo "<td>" . number_format($detalle->precio, 0) . "</td>";
                        echo "<td>" . number_format($subtotal, 0) . "</td>";
                        echo "</tr>";
                    }
                    ?>
                    <tr class="total-row">
                        <td colspan="4" style="text-align: right;"><strong>Total:</strong></td>
                        <td><strong><?php echo number_format($total, 0); ?></strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="footer">
            <p>Documento generado el <?php echo date('d/m/Y H:i:s'); ?> | Sistema Jeferzon</p>
        </div>
    </div>
</body>
</html>