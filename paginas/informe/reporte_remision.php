<?php
require_once __DIR__ . '/../../conexion/db.php';
$fi = isset($_GET['inf_fecha_inicio']) && $_GET['inf_fecha_inicio'] !== '' ? $_GET['inf_fecha_inicio'] : null;
$ff = isset($_GET['inf_fecha_fin']) && $_GET['inf_fecha_fin'] !== '' ? $_GET['inf_fecha_fin'] : null;
$prov = isset($_GET['inf_proveedor']) && $_GET['inf_proveedor'] != 0 ? $_GET['inf_proveedor'] : null;
$estado = isset($_GET['inf_estado']) && $_GET['inf_estado'] !== 'ALL' ? $_GET['inf_estado'] : null;
$db = new DB(); $pdo = $db->conectar();
try{
    $sql = "SELECT rc.id_remision as id, rc.fecha_remision as fecha, rc.nro_remision as observacion, rc.estado, p.nombre_proveedor FROM remision_compra_cabecera rc JOIN compra_cabecera c ON rc.id_compra = c.id_compra JOIN proveedor p ON c.id_proveedor = p.id_proveedor WHERE 1=1";
    $params = [];
    if($fi && $ff){ $sql .= " AND rc.fecha_remision BETWEEN :fi AND :ff"; $params['fi']=$fi; $params['ff']=$ff; }
    elseif($fi){ $sql .= " AND rc.fecha_remision >= :fi"; $params['fi']=$fi; }
    elseif($ff){ $sql .= " AND rc.fecha_remision <= :ff"; $params['ff']=$ff; }
    if($prov){ $sql .= " AND c.id_proveedor = :prov"; $params['prov']=$prov; }
    if($estado){ $sql .= " AND rc.estado = :estado"; $params['estado']=$estado; }
    $sql .= " ORDER BY rc.fecha_remision DESC";
    $stmt = $pdo->prepare($sql); $stmt->execute($params); $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}catch(Exception $e){ $rows = []; }
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Remisiones - Informe</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
  body{margin:0;padding:20px;background:#f6f8fb;font-family:Inter,Arial,sans-serif}
  .report-wrap{max-width:1100px;margin:18px auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 6px 20px rgba(20,30,50,.06)}
  .toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
  .title{font-size:18px;font-weight:600}
  .btn{background:#0d6efd;color:#fff;border:none;padding:8px 12px;border-radius:8px;cursor:pointer}
  table{width:100%;border-collapse:collapse;margin-top:12px}
  th,td{padding:10px;border:1px solid #e9eef6;text-align:left}
  th{background:#f4f6f8;font-weight:600}
  @media print{ .toolbar{display:none} body{background:#fff} .report-wrap{box-shadow:none;border-radius:0} }
</style>
</head><body>
  <div class="report-wrap">
    <div class="toolbar"><div class="title">Remisiones de compra — Informe</div><div><button class="btn" onclick="window.print()">Imprimir</button></div></div>
    <?php if(!empty($rows)): ?>
      <table>
        <thead><tr><th>ID</th><th>Fecha</th><th>Remisión</th><th>Estado</th><th>Proveedor</th></tr></thead>
        <tbody><?php foreach($rows as $r): ?><tr><td><?php echo htmlspecialchars($r['id']); ?></td><td><?php echo htmlspecialchars($r['fecha']); ?></td><td><?php echo htmlspecialchars($r['observacion']); ?></td><td><?php echo htmlspecialchars($r['estado']); ?></td><td><?php echo htmlspecialchars($r['nombre_proveedor']); ?></td></tr><?php endforeach; ?></tbody>
      </table>
    <?php else: ?><p>No se encontraron registros.</p><?php endif; ?>
  </div>
</body></html>
<script>
  window.onload = function(){
    window.print();
  };
</script>
