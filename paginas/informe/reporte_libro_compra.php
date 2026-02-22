<?php
require_once __DIR__ . '/../../conexion/db.php';

$fi = isset($_GET['inf_fecha_inicio']) && $_GET['inf_fecha_inicio'] !== '' ? $_GET['inf_fecha_inicio'] : null;
$ff = isset($_GET['inf_fecha_fin']) && $_GET['inf_fecha_fin'] !== '' ? $_GET['inf_fecha_fin'] : null;
$provId = isset($_GET['inf_proveedor']) && $_GET['inf_proveedor'] != 0 ? intval($_GET['inf_proveedor']) : null;
$estado = isset($_GET['inf_estado']) && $_GET['inf_estado'] !== 'ALL' ? $_GET['inf_estado'] : null;

$db = new DB();
$pdo = $db->conectar();

// Si se dio id de proveedor, obtener nombre para filtrar
$provName = null;
if($provId){
    try{
        $s = $pdo->prepare("SELECT nombre_proveedor FROM proveedor WHERE id_proveedor = :id");
        $s->execute(['id'=>$provId]);
        $p = $s->fetch(PDO::FETCH_ASSOC);
        if($p) $provName = $p['nombre_proveedor'];
    }catch(Exception $e){ $provName = null; }
}

try{
    $sql = "SELECT id_libro_compra as id, fecha, id_compra, nro_factura, timbrado, fecha_timbrado, ruc, nombre_proveedor, importe_total, gravada_10, iva_10, gravada_5, iva_5, exenta, estado FROM libro_compra WHERE 1=1";
    $params = [];
    if($fi && $ff){ $sql .= " AND fecha BETWEEN :fi AND :ff"; $params['fi']=$fi; $params['ff']=$ff; }
    elseif($fi){ $sql .= " AND fecha >= :fi"; $params['fi']=$fi; }
    elseif($ff){ $sql .= " AND fecha <= :ff"; $params['ff']=$ff; }
    if($provName){ $sql .= " AND nombre_proveedor = :provName"; $params['provName'] = $provName; }
    if($estado){ $sql .= " AND estado = :estado"; $params['estado'] = $estado; }
    $sql .= " ORDER BY fecha DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}catch(Exception $e){ $rows = []; }

?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Libro de compra - Informe</title>
<style>
  body{margin:0;padding:20px;background:#f6f8fb;font-family:Inter,Arial,sans-serif}
  .report-wrap{max-width:1200px;margin:18px auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 6px 20px rgba(20,30,50,.06)}
  .toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
  .title{font-size:18px;font-weight:600}
  .filters{color:#556;font-size:13px}
  .btn{background:#0d6efd;color:#fff;border:none;padding:8px 12px;border-radius:8px;cursor:pointer}
  table{width:100%;border-collapse:collapse;margin-top:12px;font-size:13px}
  th,td{padding:8px;border:1px solid #e9eef6;text-align:left}
  th{background:#f4f6f8;font-weight:600}
  tbody tr:nth-child(even){background:#fbfcfe}
  @media print{ .toolbar{display:none} body{background:#fff} .report-wrap{box-shadow:none;border-radius:0} }
</style>
</head>
<body>
  <div class="report-wrap">
    <div class="toolbar">
      <div>
        <div class="title">Libro de compra — Informe</div>
        <div class="filters">Filtros: Fecha inicio: <strong><?php echo htmlspecialchars($fi?:'-'); ?></strong> — Fecha fin: <strong><?php echo htmlspecialchars($ff?:'-'); ?></strong> — Proveedor: <strong><?php echo htmlspecialchars($provName?:'Todos'); ?></strong> — Estado: <strong><?php echo htmlspecialchars($estado?:'Todos'); ?></strong></div>
      </div>
      <div>
        <button class="btn" onclick="window.print()">Imprimir</button>
        <button class="btn" style="background:#6c757d;margin-left:8px" onclick="window.close()">Cerrar</button>
      </div>
    </div>

    <?php if(!empty($rows)): ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>ID Compra</th>
            <th>Factura</th>
            <th>Timbrado</th>
            <th>Fecha Timbrado</th>
            <th>RUC</th>
            <th>Proveedor</th>
            <th>Importe</th>
            <th>Grav.10</th>
            <th>IVA10</th>
            <th>Grav.5</th>
            <th>IVA5</th>
            <th>Exenta</th>
            <th>Estado</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($rows as $r): ?>
            <tr>
              <td><?php echo htmlspecialchars($r['id']); ?></td>
              <td><?php echo htmlspecialchars($r['fecha']); ?></td>
              <td><?php echo htmlspecialchars($r['id_compra']); ?></td>
              <td><?php echo htmlspecialchars($r['nro_factura']); ?></td>
              <td><?php echo htmlspecialchars($r['timbrado']); ?></td>
              <td><?php echo htmlspecialchars($r['fecha_timbrado']); ?></td>
              <td><?php echo htmlspecialchars($r['ruc']); ?></td>
              <td><?php echo htmlspecialchars($r['nombre_proveedor']); ?></td>
              <td><?php echo htmlspecialchars($r['importe_total']); ?></td>
              <td><?php echo htmlspecialchars($r['gravada_10']); ?></td>
              <td><?php echo htmlspecialchars($r['iva_10']); ?></td>
              <td><?php echo htmlspecialchars($r['gravada_5']); ?></td>
              <td><?php echo htmlspecialchars($r['iva_5']); ?></td>
              <td><?php echo htmlspecialchars($r['exenta']); ?></td>
              <td><?php echo htmlspecialchars($r['estado']); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No se encontraron registros para los filtros seleccionados.</p>
    <?php endif; ?>

  </div>

<script>
  window.onload = function(){ window.print(); };
</script>
</body>
</html>
