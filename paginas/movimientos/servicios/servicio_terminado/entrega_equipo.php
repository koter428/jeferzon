<?php
session_start();
require_once '../../../../conexion/db.php';

$id_servicio_terminado = $_GET['id'];

$conexion = new DB();
$query = $conexion->conectar()->prepare("
    SELECT st.id_servicio_terminado, st.fecha_terminado, st.observaciones, st.total,
           CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
           CONCAT(eq.descripcion, ' - ', m.descripcion, ' ', mo.descripcion) as descripcion_equipo,
           u.usuario as nombre_usuario
    FROM servicio_terminado st
    JOIN orden_servicio os ON st.id_orden_servicio = os.id_orden_servicio
    JOIN presupuesto_servicio ps ON os.id_presupuesto_servicio = ps.id_presupuesto_servicio
    JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
    JOIN cliente c ON d.id_cliente = c.id_cliente
    JOIN persona p ON c.id_persona = p.id_persona
    JOIN equipo eq ON d.id_equipo = eq.id_equipo
    LEFT JOIN marca m ON eq.id_marca = m.id_marca
    LEFT JOIN modelo mo ON eq.id_modelo = mo.id_modelo
    LEFT JOIN entrega_equipo ee ON ee.id_trabajo_terminado = st.id_servicio_terminado
    LEFT JOIN usuario u ON ee.id_usuario = u.id_usuario
    WHERE st.id_servicio_terminado = :id_servicio_terminado
");
$query->execute(['id_servicio_terminado' => $id_servicio_terminado]);
$servicio = $query->fetch(PDO::FETCH_OBJ);

if (!$servicio) {
    die("Servicio terminado no encontrado");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Entrega - Servicio <?php echo $servicio->id_servicio_terminado; ?></title>
    <style>
        * { box-sizing: border-box; }

        body{
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f3f4f6;
            color: #111827;
            line-height: 1.6;
        }

        .page{
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            padding: 24px 32px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
        }

        .header{
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 12px;
            margin-bottom: 20px;
            gap: 16px;
        }

        .header-left h1{
            font-size: 20px;
            color: #1d4ed8;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin: 0 0 4px;
        }

        .header-left p{
            margin: 0;
            font-size: 12px;
            color: #6b7280;
        }

        .header-right{
            text-align: right;
            font-size: 12px;
            color: #111827;
            min-width: 220px;
        }

        .badge-id{
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .info-section{
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 16px;
        }

        .info-group{
            background: #f8fafc;
            padding: 16px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }

        .info-group h3{
            font-size: 14px;
            color: #374151;
            margin: 0 0 10px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
        }

        .info-item{
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 6px;
            font-size: 13px;
        }

        .info-item:last-child{ margin-bottom: 0; }

        .info-label{
            font-weight: 500;
            color: #6b7280;
            white-space: nowrap;
        }

        .info-value{
            color: #111827;
            text-align: right;
            word-break: break-word;
        }

        .status-badge{
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .03em;
        }

        .status-entregado{ background: #dcfce7; color: #166534; }
        .status-pendiente{ background: #fef3c7; color: #92400e; }
        .status-anulado{ background: #fee2e2; color: #991b1b; }
        .status-finalizado{ background: #dbeafe; color: #1e40af; }

        .block{
            margin-top: 8px;
        }

        .block h2{
            font-size: 18px;
            color: #1d4ed8;
            margin: 18px 0 10px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 8px;
        }

        .note{
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 14px 16px;
            color: #374151;
            font-size: 13px;
        }

        .details-table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .details-table th,
        .details-table td{
            padding: 12px 16px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        .details-table th{
            background: #f8fafc;
            font-weight: 700;
            color: #374151;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 12px;
        }

        .details-table tbody tr:hover{ background: #f8fafc; }

        .text-right{ text-align: right; }
        .text-center{ text-align: center; }

        .total-section{
            display: flex;
            justify-content: flex-end;
            padding: 16px;
            background: #f8fafc;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            margin-top: 16px;
        }

        .total-item{
            font-size: 16px;
            font-weight: 700;
            color: #111827;
        }

        .signature-section{
            margin-top: 26px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .signature-card{
            border: 1px solid #e2e8f0;
            background: #ffffff;
            border-radius: 8px;
            padding: 16px;
        }

        .signature-title{
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: .06em;
            font-weight: 700;
            margin: 0 0 10px;
        }

        .signature-name{
            margin: 0 0 16px;
            font-weight: 700;
            color: #111827;
            font-size: 14px;
        }

        .signature-line{
            border-bottom: 1px solid #111827;
            height: 24px;
        }

        .signature-hint{
            margin: 6px 0 0;
            font-size: 12px;
            color: #6b7280;
        }

        .footer{
            margin-top: 18px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }

        @media print{
            body{ background: white; padding: 0; }
            .page{ box-shadow: none; border-radius: 0; }
        }
    </style>
</head>
<body>
<div class="page">

    <!-- Header -->
    <div class="header">
        <div class="header-left">
            <h1>JEFERZON - Servicio Técnico</h1>
            <p>Reporte de Entrega de Servicio Terminado</p>
        </div>

        <div class="header-right">
            <div class="badge-id">ID: <?php echo $servicio->id_servicio_terminado; ?></div><br>
            <strong>Fecha de entrega:</strong> <?php echo date('d/m/Y'); ?><br>
            <?php
                // Badge de estado (opcional). Si no existe $servicio->estado, queda "ENTREGADO".
                $estado = isset($servicio->estado) && $servicio->estado ? strtoupper($servicio->estado) : 'ENTREGADO';
                $estado_class = 'status-entregado';
                if ($estado === 'PENDIENTE') $estado_class = 'status-pendiente';
                if ($estado === 'ANULADO') $estado_class = 'status-anulado';
                if ($estado === 'FINALIZADO') $estado_class = 'status-finalizado';
            ?>
            <span class="status-badge <?php echo $estado_class; ?>"><?php echo $estado; ?></span>
        </div>
    </div>

    <!-- Información -->
    <div class="info-section">
        <div class="info-group">
            <h3>Información del Cliente</h3>
            <div class="info-item">
                <span class="info-label">Cliente:</span>
                <span class="info-value"><?php echo $servicio->nombre_cliente; ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Equipo:</span>
                <span class="info-value"><?php echo $servicio->descripcion_equipo; ?></span>
            </div>
        </div>

        <div class="info-group">
            <h3>Datos del Servicio</h3>
            <div class="info-item">
                <span class="info-label">Fecha de servicio:</span>
                <span class="info-value"><?php echo date('d/m/Y', strtotime($servicio->fecha_terminado)); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Usuario que entrega:</span>
                <span class="info-value"><?php echo $servicio->nombre_usuario ?: 'Usuario del Sistema'; ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Total del servicio:</span>
                <span class="info-value">
                    <?php echo number_format((float)$servicio->total, 0, ',', '.'); ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Observaciones -->
    <div class="block">
        <h2>Equipo Entregado</h2>
        <div class="note">
            <strong>Descripción:</strong> <?php echo $servicio->descripcion_equipo; ?><br><br>
            <strong>Observaciones:</strong>
            <?php echo $servicio->observaciones ?: 'Sin observaciones'; ?>
        </div>
    </div>

    <!-- Reparaciones -->
    <div class="block">
        <h2>Reparaciones Realizadas</h2>

        <?php
        $query_detalles = $conexion->conectar()->prepare("
            SELECT r.descripcion, dst.cantidad, dst.precio, (dst.cantidad * dst.precio) as subtotal
            FROM detalle_servicio_terminado dst
            JOIN reparacion r ON dst.id_reparacion = r.id_reparacion
            WHERE dst.id_servicio_terminado = :id_servicio_terminado
            ORDER BY dst.id_detalle_servicio_terminado
        ");
        $query_detalles->execute(['id_servicio_terminado' => $id_servicio_terminado]);
        $detalles = $query_detalles->fetchAll(PDO::FETCH_OBJ);

        if (count($detalles) > 0) {
            $total_det = 0;
            echo '<table class="details-table">';
            echo '<thead>
                    <tr>
                        <th style="width:60px;">#</th>
                        <th>Reparación</th>
                        <th class="text-center" style="width:110px;">Cantidad</th>
                        <th class="text-right" style="width:140px;">Precio Unit.</th>
                        <th class="text-right" style="width:140px;">Subtotal</th>
                    </tr>
                  </thead>';
            echo '<tbody>';
            foreach ($detalles as $i => $detalle) {
                $total_det += (float)$detalle->subtotal;
                echo '<tr>
                        <td>'.($i+1).'</td>
                        <td>'.$detalle->descripcion.'</td>
                        <td class="text-center">'.$detalle->cantidad.'</td>
                        <td class="text-right">'.number_format((float)$detalle->precio, 0, ',', '.').'</td>
                        <td class="text-right">'.number_format((float)$detalle->subtotal, 0, ',', '.').'</td>
                      </tr>';
            }
            echo '</tbody></table>';

            echo '<div class="total-section">
                    <div class="total-item">Total: '.number_format($total_det, 0, ',', '.').'</div>
                  </div>';
        } else {
            echo '<div class="note">No hay reparaciones registradas.</div>';
        }
        ?>
    </div>

    <!-- Firmas -->
    <div class="signature-section">
        <div class="signature-card">
            <p class="signature-title">Cliente</p>
            <p class="signature-name"><?php echo $servicio->nombre_cliente; ?></p>
            <div class="signature-line"></div>
            <p class="signature-hint">Firma y aclaración</p>
        </div>

        <div class="signature-card">
            <p class="signature-title">Técnico Responsable</p>
            <p class="signature-name"><?php echo $servicio->nombre_usuario ?: 'Usuario del Sistema'; ?></p>
            <div class="signature-line"></div>
            <p class="signature-hint">Firma y aclaración</p>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Este documento certifica que el servicio ha sido completado y entregado satisfactoriamente al cliente.</p>
        <p>JEFERZON - Servicio Técnico Especializado</p>
    </div>

</div>

<script>
    window.onload = function() {
        window.print();
    }
</script>
</body>
</html>
