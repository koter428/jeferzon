<?php
require_once __DIR__ . '/../../conexion/db.php';
session_start();

$fechaInicio = isset($_GET['inf_fecha_inicio']) ? $_GET['inf_fecha_inicio'] : date('Y-m-d');
$fechaFin = isset($_GET['inf_fecha_fin']) ? $_GET['inf_fecha_fin'] : date('Y-m-d');
$idCliente = isset($_GET['inf_cliente']) ? intval($_GET['inf_cliente']) : 0;
$estado = isset($_GET['inf_estado']) && $_GET['inf_estado'] !== 'ALL' ? $_GET['inf_estado'] : '';

$db = new DB();
$pdo = $db->conectar();

$sql = "SELECT nv.id_nota_venta, nv.numero_nota as nro_nota, nv.fecha, nv.tipo_nota as tipo, nv.total_nota as monto, nv.estado, nv.motivo,
               f.nro_factura,
               CONCAT(p.nombre, ' ', p.apellido) AS cliente
        FROM nota_venta_cabecera nv
        LEFT JOIN factura_cabecera f ON f.id_factura_cabecera = nv.id_factura_cabecera
        LEFT JOIN cliente c ON c.id_cliente = f.id_cliente
        LEFT JOIN persona p ON p.id_persona = c.id_persona
        WHERE DATE(nv.fecha) BETWEEN :fi AND :ff";

$params = ['fi' => $fechaInicio, 'ff' => $fechaFin];

if ($idCliente > 0) {
    $sql .= " AND f.id_cliente = :id_cliente";
    $params['id_cliente'] = $idCliente;
}

if ($estado) {
    $sql .= " AND nv.estado = :estado";
    $params['estado'] = $estado;
}

$sql .= " ORDER BY nv.fecha DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Totales por tipo
$totalCredito = 0;
$totalDebito = 0;
foreach($registros as $r) {
    if (strpos($r['tipo'], 'CREDITO') !== false) {
        $totalCredito += floatval($r['monto']);
    } else {
        $totalDebito += floatval($r['monto']);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informe de Notas de Crédito/Débito de Venta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    body { background: #f8fafc; font-family: system-ui, sans-serif; }
    .report-container { max-width: 1200px; margin: 2rem auto; padding: 0 1rem; }
    .report-header { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 1.5rem 2rem; border-radius: 16px 16px 0 0; }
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
    .badge-activo { background: #dcfce7; color: #166534; }
    .badge-anulado { background: #fee2e2; color: #991b1b; }
    .badge-tipo { padding: 0.35rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
    .badge-credito { background: #dcfce7; color: #166534; }
    .badge-debito { background: #fee2e2; color: #991b1b; }
    .text-end { text-align: right; }
    .btn-print { background: #8b5cf6; color: white; border: none; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer; }
    .btn-print:hover { background: #7c3aed; }
    .summary-row { background: #f1f5f9 !important; font-weight: 600; }
    .totals-card { background: #f5f3ff; border: 1px solid #ddd6fe; border-radius: 12px; padding: 1rem; margin-top: 1.5rem; }
    .totals-card h5 { margin: 0 0 0.75rem; color: #5b21b6; font-size: 1rem; }
    .totals-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; }
    .total-item { text-align: center; }
    .total-item .label { font-size: 0.8rem; color: #475569; }
    .total-item .value { font-size: 1.25rem; font-weight: 700; }
    .total-item .value.credito { color: #166534; }
    .total-item .value.debito { color: #991b1b; }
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
      <h1><i class="bi bi-receipt"></i> Informe de Notas de Crédito/Débito de Venta</h1>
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
              <th>#</th>
              <th>Fecha</th>
              <th>Nro. Nota</th>
              <th>Tipo</th>
              <th>Cliente</th>
              <th>Factura</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            foreach($registros as $r): 
              $badgeTipo = strpos($r['tipo'], 'CREDITO') !== false ? 'badge-credito' : 'badge-debito';
            ?>
            <tr>
              <td><?php echo $r['id_nota_venta']; ?></td>
              <td><?php echo date('d/m/Y', strtotime($r['fecha'])); ?></td>
              <td><strong><?php echo htmlspecialchars($r['nro_nota'] ?? '-'); ?></strong></td>
              <td><span class="badge-tipo <?php echo $badgeTipo; ?>"><?php echo htmlspecialchars($r['tipo']); ?></span></td>
              <td><?php echo htmlspecialchars($r['cliente']); ?></td>
              <td><?php echo htmlspecialchars($r['nro_factura'] ?? '-'); ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if(count($registros) == 0): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">No se encontraron registros para los filtros seleccionados.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?php if(count($registros) > 0): ?>
      <div class="totals-card">
        <h5><i class="bi bi-pie-chart"></i> Resumen por Tipo de Nota</h5>
        <div class="totals-grid">
          <div class="total-item">
            <div class="label">Notas de Crédito</div>
            <div class="value credito"><?php echo number_format($totalCredito, 0, ',', '.'); ?></div>
          </div>
          <div class="total-item">
            <div class="label">Notas de Débito</div>
            <div class="value debito"><?php echo number_format($totalDebito, 0, ',', '.'); ?></div>
          </div>
          <div class="total-item">
            <div class="label">Total General</div>
            <div class="value" style="color:#5b21b6;"><?php echo number_format($totalCredito + $totalDebito, 0, ',', '.'); ?></div>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
