<?php
require_once __DIR__ . '/../../conexion/db.php';
session_start();

$fechaInicio = isset($_GET['inf_fecha_inicio']) ? $_GET['inf_fecha_inicio'] : date('Y-m-d');
$fechaFin = isset($_GET['inf_fecha_fin']) ? $_GET['inf_fecha_fin'] : date('Y-m-d');
$idCliente = isset($_GET['inf_cliente']) ? intval($_GET['inf_cliente']) : 0;
$estado = isset($_GET['inf_estado']) && $_GET['inf_estado'] !== 'ALL' ? $_GET['inf_estado'] : '';

$db = new DB();
$pdo = $db->conectar();

// Construir query
$sql = "SELECT ac.id_apertura_cierre, ac.fecha_apertura, ac.fecha_cierre, 
               ac.saldo_inicial, ac.saldo_final, ac.estado,
               c.descripcion AS caja, u.usuario
        FROM caja_apertura_cierre ac
        LEFT JOIN caja c ON c.id_caja = ac.id_caja
        LEFT JOIN usuario u ON u.id_usuario = ac.id_usuario
        WHERE DATE(ac.fecha_apertura) BETWEEN :fi AND :ff";

$params = ['fi' => $fechaInicio, 'ff' => $fechaFin];

if ($estado) {
    $sql .= " AND ac.estado = :estado";
    $params['estado'] = $estado;
}

$sql .= " ORDER BY ac.fecha_apertura DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informe de Apertura / Cierre de Caja</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    body { background: #f8fafc; font-family: system-ui, sans-serif; }
    .report-container { max-width: 1200px; margin: 2rem auto; padding: 0 1rem; }
    .report-header { background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); color: white; padding: 1.5rem 2rem; border-radius: 16px 16px 0 0; }
    .report-header h1 { font-size: 1.5rem; margin: 0; display: flex; align-items: center; gap: 0.5rem; }
    .report-header p { margin: 0.5rem 0 0; opacity: 0.9; font-size: 0.9rem; }
    .report-body { background: white; padding: 1.5rem 2rem; border-radius: 0 0 16px 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
    .filters-summary { background: #f1f5f9; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; display: flex; gap: 2rem; flex-wrap: wrap; }
    .filters-summary span { font-size: 0.9rem; color: #475569; }
    .filters-summary strong { color: #0f172a; }
    .table { font-size: 0.9rem; }
    .table thead th { background: #f8fafc; border-bottom: 2px solid #e2e8f0; font-weight: 600; color: #334155; }
    .table tbody tr:hover { background: #f1f5f9; }
    .badge-estado { padding: 0.35rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
    .badge-abierta { background: #dcfce7; color: #166534; }
    .badge-cerrada { background: #e0e7ff; color: #3730a3; }
    .badge-anulada { background: #fee2e2; color: #991b1b; }
    .text-end { text-align: right; }
    .btn-print { background: #2563eb; color: white; border: none; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer; }
    .btn-print:hover { background: #1d4ed8; }
    .summary-row { background: #f1f5f9 !important; font-weight: 600; }
    @media print {
      .no-print { display: none !important; }
      .report-header { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
      body { background: white; }
    }
  </style>
</head>
<body>
  <div class="report-container">
    <div class="report-header">
      <h1><i class="bi bi-clock-history"></i> Informe de Apertura / Cierre de Caja</h1>
      <p>Reporte generado el <?php echo date('d/m/Y H:i'); ?></p>
    </div>
    <div class="report-body">
      <div class="filters-summary">
        <span><i class="bi bi-calendar3"></i> Período: <strong><?php echo date('d/m/Y', strtotime($fechaInicio)); ?> - <?php echo date('d/m/Y', strtotime($fechaFin)); ?></strong></span>
        <?php if($estado): ?>
        <span><i class="bi bi-flag"></i> Estado: <strong><?php echo htmlspecialchars($estado); ?></strong></span>
        <?php endif; ?>
        <span><i class="bi bi-list-ol"></i> Total registros: <strong><?php echo count($registros); ?></strong></span>
      </div>

      <div class="d-flex justify-content-end mb-3 no-print">
        <button class="btn-print" onclick="window.print()"><i class="bi bi-printer"></i> Imprimir</button>
      </div>

      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>ID</th>
              <th>Caja</th>
              <th>Fecha Apertura</th>
              <th>Fecha Cierre</th>
              <th class="text-end">Saldo Inicial</th>
              <th class="text-end">Saldo Final</th>
              <th class="text-center">Estado</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $totalInicial = 0;
            $totalFinal = 0;
            foreach($registros as $i => $r): 
              $totalInicial += floatval($r['saldo_inicial']);
              $totalFinal += floatval($r['saldo_final']);
              $badgeClass = 'badge-cerrada';
              if($r['estado'] == 'ABIERTA') $badgeClass = 'badge-abierta';
              if($r['estado'] == 'ANULADA') $badgeClass = 'badge-anulada';
            ?>
            <tr>
              <td><?php echo $r['id_apertura_cierre']; ?></td>
              <td><?php echo htmlspecialchars($r['caja']); ?></td>
              <td><?php echo $r['fecha_apertura'] ? date('d/m/Y H:i', strtotime($r['fecha_apertura'])) : '-'; ?></td>
              <td><?php echo $r['fecha_cierre'] ? date('d/m/Y H:i', strtotime($r['fecha_cierre'])) : '-'; ?></td>
              <td class="text-end"><?php echo number_format($r['saldo_inicial'], 0, ',', '.'); ?></td>
              <td class="text-end"><?php echo number_format($r['saldo_final'], 0, ',', '.'); ?></td>
              <td class="text-center"><span class="badge-estado <?php echo $badgeClass; ?>"><?php echo $r['estado']; ?></span></td>
            </tr>
            <?php endforeach; ?>
            <?php if(count($registros) > 0): ?>
            <tr class="summary-row">
              <td colspan="4" class="text-end"><strong>TOTALES:</strong></td>
              <td class="text-end"><strong><?php echo number_format($totalInicial, 0, ',', '.'); ?></strong></td>
              <td class="text-end"><strong><?php echo number_format($totalFinal, 0, ',', '.'); ?></strong></td>
              <td></td>
            </tr>
            <?php endif; ?>
            <?php if(count($registros) == 0): ?>
            <tr><td colspan="7" class="text-center text-muted py-4">No se encontraron registros para los filtros seleccionados.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
