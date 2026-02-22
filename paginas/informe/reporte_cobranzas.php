<?php
require_once __DIR__ . '/../../conexion/db.php';
session_start();

$fechaInicio = isset($_GET['inf_fecha_inicio']) ? $_GET['inf_fecha_inicio'] : date('Y-m-d');
$fechaFin = isset($_GET['inf_fecha_fin']) ? $_GET['inf_fecha_fin'] : date('Y-m-d');
$idCliente = isset($_GET['inf_cliente']) ? intval($_GET['inf_cliente']) : 0;
$estado = isset($_GET['inf_estado']) && $_GET['inf_estado'] !== 'ALL' ? $_GET['inf_estado'] : '';

$db = new DB();
$pdo = $db->conectar();

$sql = "SELECT cb.id_cobranza, cb.fecha, cb.monto, cb.tipo_pago, cb.estado, cb.referencia as nro_recibo,
               f.nro_factura,
               CONCAT(p.nombre, ' ', p.apellido) AS cliente
        FROM cobranzas cb
        LEFT JOIN factura_cabecera f ON f.id_factura_cabecera = cb.id_factura
        LEFT JOIN cliente c ON c.id_cliente = f.id_cliente
        LEFT JOIN persona p ON p.id_persona = c.id_persona
        WHERE DATE(cb.fecha) BETWEEN :fi AND :ff";

$params = ['fi' => $fechaInicio, 'ff' => $fechaFin];

if ($idCliente > 0) {
    $sql .= " AND f.id_cliente = :id_cliente";
    $params['id_cliente'] = $idCliente;
}

if ($estado) {
    $sql .= " AND cb.estado = :estado";
    $params['estado'] = $estado;
}

$sql .= " ORDER BY cb.fecha DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Agrupar totales por tipo de pago
$totalesPorTipo = [];
foreach($registros as $r) {
    $tipo = $r['tipo_pago'] ?? 'SIN TIPO';
    if (!isset($totalesPorTipo[$tipo])) $totalesPorTipo[$tipo] = 0;
    $totalesPorTipo[$tipo] += floatval($r['monto']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informe de Cobranzas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    body { background: #f8fafc; font-family: system-ui, sans-serif; }
    .report-container { max-width: 1200px; margin: 2rem auto; padding: 0 1rem; }
    .report-header { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem 2rem; border-radius: 16px 16px 0 0; }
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
    .badge-cobrado { background: #dcfce7; color: #166534; }
    .badge-anulado { background: #fee2e2; color: #991b1b; }
    .badge-tipo { padding: 0.35rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: 500; background: #e0e7ff; color: #3730a3; }
    .text-end { text-align: right; }
    .btn-print { background: #10b981; color: white; border: none; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer; }
    .btn-print:hover { background: #059669; }
    .summary-row { background: #f1f5f9 !important; font-weight: 600; }
    .totals-card { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 1rem; margin-top: 1.5rem; }
    .totals-card h5 { margin: 0 0 0.75rem; color: #166534; font-size: 1rem; }
    .totals-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; }
    .total-item { text-align: center; }
    .total-item .label { font-size: 0.8rem; color: #475569; }
    .total-item .value { font-size: 1.25rem; font-weight: 700; color: #166534; }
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
      <h1><i class="bi bi-cash-coin"></i> Informe de Cobranzas</h1>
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
              <th>Fecha</th>
              <th>Nro. Factura</th>
              <th>Cliente</th>
              <th class="text-end">Monto</th>
              <th>Tipo Pago</th>
              <th class="text-center">Estado</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $totalGeneral = 0;
            foreach($registros as $r): 
              $totalGeneral += floatval($r['monto']);
              $badgeClass = 'badge-cobrado';
              if($r['estado'] == 'ANULADO') $badgeClass = 'badge-anulado';
            ?>
            <tr>
              <td><?php echo $r['id_cobranza']; ?></td>
              <td><?php echo date('d/m/Y H:i', strtotime($r['fecha'])); ?></td>
              <td><?php echo htmlspecialchars($r['nro_factura'] ?? '-'); ?></td>
              <td><?php echo htmlspecialchars($r['cliente']); ?></td>
              <td class="text-end"><?php echo number_format($r['monto'], 0, ',', '.'); ?></td>
              <td><span class="badge-tipo"><?php echo htmlspecialchars($r['tipo_pago']); ?></span></td>
              <td class="text-center"><span class="badge-estado <?php echo $badgeClass; ?>"><?php echo $r['estado']; ?></span></td>
            </tr>
            <?php endforeach; ?>
            <?php if(count($registros) > 0): ?>
            <tr class="summary-row">
              <td colspan="4" class="text-end"><strong>TOTAL GENERAL:</strong></td>
              <td class="text-end"><strong><?php echo number_format($totalGeneral, 0, ',', '.'); ?></strong></td>
              <td colspan="2"></td>
            </tr>
            <?php endif; ?>
            <?php if(count($registros) == 0): ?>
            <tr><td colspan="7" class="text-center text-muted py-4">No se encontraron registros para los filtros seleccionados.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?php if(count($totalesPorTipo) > 0): ?>
      <div class="totals-card">
        <h5><i class="bi bi-pie-chart"></i> Resumen por Tipo de Pago</h5>
        <div class="totals-grid">
          <?php foreach($totalesPorTipo as $tipo => $total): ?>
          <div class="total-item">
            <div class="label"><?php echo htmlspecialchars($tipo); ?></div>
            <div class="value"><?php echo number_format($total, 0, ',', '.'); ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
