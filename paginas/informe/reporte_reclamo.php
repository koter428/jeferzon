<?php
require_once __DIR__ . '/../../conexion/db.php';
$conexion = new DB();
$pdo = $conexion->conectar();

$fi = $_GET['inf_fecha_inicio'] ?? null;
$ff = $_GET['inf_fecha_fin'] ?? null;
$cliente = $_GET['inf_cliente'] ?? '0';
$estado = $_GET['inf_estado'] ?? 'ALL';

$sql = "SELECT r.id_reclamo as id, r.fecha_reclamo as fecha, CONCAT(p.nombre,' ',p.apellido) as cliente, r.descripcion as observacion, r.estado FROM reclamo r JOIN servicio_terminado st ON r.id_servicio_terminado = st.id_servicio_terminado JOIN orden_servicio os ON st.id_orden_servicio = os.id_orden_servicio JOIN presupuesto_servicio ps ON os.id_presupuesto_servicio = ps.id_presupuesto_servicio JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico JOIN cliente c ON d.id_cliente = c.id_cliente JOIN persona p ON c.id_persona = p.id_persona WHERE 1=1";
$params = [];
if($fi){ $sql .= " AND r.fecha_reclamo >= :fi"; $params['fi'] = $fi; }
if($ff){ $sql .= " AND r.fecha_reclamo <= :ff"; $params['ff'] = $ff; }
if($cliente && $cliente !== '0'){ $sql .= " AND c.id_cliente = :cliente"; $params['cliente'] = $cliente; }
if($estado && $estado !== 'ALL'){ $sql .= " AND r.estado = :estado"; $params['estado'] = $estado; }
$sql .= " ORDER BY r.fecha_reclamo, r.id_reclamo";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Informe - Reclamos</title>
<style>body{font-family:Arial,Helvetica,sans-serif;margin:18px;color:#111}.toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}.btn{padding:8px 12px;border-radius:6px;border:1px solid #ccc;background:#fff;cursor:pointer}.page{background:#fff;padding:14px;border-radius:6px}.table{width:100%;border-collapse:collapse}.table th{background:#f3f4f6;text-align:left;padding:8px;border-bottom:1px solid #ddd}.table td{padding:8px;border-bottom:1px solid #eee}@media print{.toolbar{display:none}}</style>
</head><body>
<div class="toolbar"><div><strong>Reclamos</strong></div><div><button class="btn" onclick="window.print()">Imprimir</button> <button class="btn" onclick="window.close()">Cerrar</button></div></div>
<div class="page">
<table class="table"><thead><tr><th>ID</th><th>Fecha</th><th>Cliente</th><th>Descripción</th><th>Estado</th></tr></thead><tbody>
<?php foreach($rows as $r): ?>
<tr>
<td><?php echo $r['id']; ?></td>
<td><?php echo date('d/m/Y', strtotime($r['fecha'])); ?></td>
<td><?php echo htmlspecialchars($r['cliente']); ?></td>
<td><?php echo htmlspecialchars($r['observacion']); ?></td>
<td><?php echo htmlspecialchars($r['estado']); ?></td>
</tr>
<?php endforeach; ?>
</tbody></table>
</div>
<script>window.onload=function(){window.print()};</script>
</body></html>