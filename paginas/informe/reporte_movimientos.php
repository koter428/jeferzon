<?php
require_once __DIR__ . '/../../conexion/db.php';

// Parámetros recibidos por GET
$mov = isset($_GET['inf_movimiento']) ? $_GET['inf_movimiento'] : 'compra';
$sub = isset($_GET['inf_subtipo']) ? $_GET['inf_subtipo'] : '';
$fi = isset($_GET['inf_fecha_inicio']) && $_GET['inf_fecha_inicio'] !== '' ? $_GET['inf_fecha_inicio'] : null;
$ff = isset($_GET['inf_fecha_fin']) && $_GET['inf_fecha_fin'] !== '' ? $_GET['inf_fecha_fin'] : null;
$prov = isset($_GET['inf_proveedor']) && $_GET['inf_proveedor'] != 0 ? $_GET['inf_proveedor'] : null;
$estado = isset($_GET['inf_estado']) && $_GET['inf_estado'] !== 'ALL' ? $_GET['inf_estado'] : null;

$db = new DB();
$pdo = $db->conectar();

try{
    // Soportamos movimientos de compra y venta.
    if(!in_array($mov, ['compra', 'venta'])){
        echo "<p>El tipo de movimiento '<strong>" . htmlspecialchars($mov) . "</strong>' no está implementado en este informe.</p>";
        exit;
    }

    $sql = '';
    $params = [];
    $title = '';
    $headers = [];
    if($mov === 'compra'){
        $title = 'Compras';
        switch($sub){
            case 'pedido':
                $sql = "SELECT c.id_pedido_compra as id, c.fecha, c.observacion, c.estado, p.nombre_proveedor FROM pedido_compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor WHERE 1=1";
                $dateCol = 'c.fecha';
                $provCol = 'c.id_proveedor';
                $headers = ['ID', 'Fecha', 'Observación', 'Estado', 'Proveedor'];
                break;
            case 'presupuesto':
                $sql = "SELECT c.id_presupuesto_cabecera as id, c.fecha, c.descripcion as observacion, c.estado, p.nombre_proveedor FROM presupuesto_compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor WHERE 1=1";
                $dateCol = 'c.fecha';
                $provCol = 'c.id_proveedor';
                $headers = ['ID', 'Fecha', 'Observación', 'Estado', 'Proveedor'];
                break;
            case 'orden':
                $sql = "SELECT c.id_orden as id, c.fecha, c.observacion, c.estado, p.nombre_proveedor FROM orden_compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor WHERE 1=1";
                $dateCol = 'c.fecha';
                $provCol = 'c.id_proveedor';
                $headers = ['ID', 'Fecha', 'Observación', 'Estado', 'Proveedor'];
                break;
            case 'compra':
            default:
                $sql = "SELECT c.id_compra as id, c.fecha, c.nro_factura as observacion, c.estado, p.nombre_proveedor FROM compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor WHERE 1=1";
                $dateCol = 'c.fecha';
                $provCol = 'c.id_proveedor';
                $headers = ['ID', 'Fecha', 'Observación', 'Estado', 'Proveedor'];
                break;
        }
    }elseif($mov === 'venta'){
        $title = 'Ventas';
        switch($sub){
            case 'libro_venta':
                $sql = "SELECT lv.id_libro_venta as ID, lv.fecha as Fecha, lv.nro_factura as 'Nro Factura', lv.total_factura as 'Total Factura', lv.gravada_5 as 'Gravada 5%', lv.iva_5 as 'IVA 5%', lv.gravada_10 as 'Gravada 10%', lv.iva_10 as 'IVA 10%', lv.exento as Exento, lv.total_iva as 'Total IVA', lv.tipo as Tipo FROM libro_venta lv WHERE 1=1";
                $dateCol = 'lv.fecha';
                $headers = ['ID', 'Fecha', 'Nro Factura', 'Total Factura', 'Gravada 5%', 'IVA 5%', 'Gravada 10%', 'IVA 10%', 'Exento', 'Total IVA', 'Tipo'];
                break;
            default:
                echo "<p>El subtipo '<strong>" . htmlspecialchars($sub) . "</strong>' no está implementado para ventas.</p>";
                exit;
        }
    }

    // Fechas
    if(isset($dateCol)){
        if($fi && $ff){
            $sql .= " AND {$dateCol} BETWEEN :fi AND :ff";
            $params['fi'] = $fi;
            $params['ff'] = $ff;
        }elseif($fi){
            $sql .= " AND {$dateCol} >= :fi";
            $params['fi'] = $fi;
        }elseif($ff){
            $sql .= " AND {$dateCol} <= :ff";
            $params['ff'] = $ff;
        }
    }

    // Proveedor (solo para compras)
    if($mov === 'compra' && $prov && isset($provCol)){
        $sql .= " AND {$provCol} = :prov";
        $params['prov'] = $prov;
    }

    // Estado (solo para compras)
    if($mov === 'compra' && $estado){
        $sql .= " AND (c.estado = :estado OR nc.estado = :estado OR rc.estado = :estado OR a.estado = :estado)";
        $params['estado'] = $estado;
    }

    $sql .= " ORDER BY " . (isset($dateCol) ? $dateCol : '1') . " DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);

}catch(Exception $e){
    $res = [];
}

?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Informe de movimientos</title>
<style>
  body{margin:0;padding:20px;background:#f6f8fb;font-family:Inter,Arial,sans-serif}
  .report-wrap{max-width:1100px;margin:18px auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 6px 20px rgba(20,30,50,.06)}
  .toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
  .title{font-size:18px;font-weight:600}
  .filters{color:#556;font-size:13px}
  .btn{background:#0d6efd;color:#fff;border:none;padding:8px 12px;border-radius:8px;cursor:pointer}
  table{width:100%;border-collapse:collapse;margin-top:12px}
  th,td{padding:10px;border:1px solid #e9eef6;text-align:left}
  th{background:#f4f6f8;font-weight:600}
  tbody tr:nth-child(even){background:#fbfcfe}
  @media print{ .toolbar{display:none} body{background:#fff} .report-wrap{box-shadow:none;border-radius:0} }
</style>
</head>
<body>
  <div class="report-wrap">
    <div class="toolbar">
      <div>
        <div class="title">Informe: <?php echo htmlspecialchars($title); ?> — <?php echo htmlspecialchars($sub ?: 'general'); ?></div>
        <div class="filters">Filtros: Fecha inicio: <strong><?php echo htmlspecialchars($fi?:'-'); ?></strong> — Fecha fin: <strong><?php echo htmlspecialchars($ff?:'-'); ?></strong><?php if($mov === 'compra'): ?> — Proveedor: <strong><?php echo htmlspecialchars($prov?:'Todos'); ?></strong> — Estado: <strong><?php echo htmlspecialchars($estado?:'Todos'); ?></strong><?php endif; ?></div>
      </div>
      <div>
        <button class="btn" onclick="window.print()">Imprimir</button>
        <button class="btn" style="background:#6c757d;margin-left:8px" onclick="window.close()">Cerrar</button>
      </div>
    </div>

  <?php if(!empty($res)): ?>
    <table>
      <thead>
        <tr>
          <?php foreach($headers as $header): ?>
            <th><?php echo htmlspecialchars($header); ?></th>
          <?php endforeach; ?>
        </tr>
      </thead>
      <tbody>
      <?php foreach($res as $row): ?>
        <tr>
          <?php foreach($headers as $header): ?>
            <td><?php echo htmlspecialchars($row[$header] ?? ''); ?></td>
          <?php endforeach; ?>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>No se encontraron registros para los filtros seleccionados.</p>
  <?php endif; ?>

  </div>

</body>
</html>

<script>
  window.onload = function(){
    window.print();
  };
</script>
