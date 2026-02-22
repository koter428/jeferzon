<?php
require_once '../../../../conexion/db.php';
$conexion = new DB();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0){
    die('ID no valido');
}
$query = $conexion->conectar()->prepare("SELECT fc.id_factura_cabecera, fc.fecha, fc.nro_factura, fc.timbrado, fc.estado, fc.condicion, CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente FROM factura_cabecera fc JOIN cliente cl ON cl.id_cliente=fc.id_cliente JOIN persona p ON p.id_persona=cl.id_persona WHERE fc.id_factura_cabecera = :id");
$query->execute(['id'=>$id]);
$cab = $query->fetch(PDO::FETCH_OBJ);
if(!$cab){
    die('Factura no encontrada');
}
$qdet = $conexion->conectar()->prepare("SELECT d.id_producto, pr.descripcion, d.cantidad, d.precio, pr.id_impuesto FROM factura_detalle d JOIN articulo pr ON pr.id_articulo=d.id_producto WHERE d.id_factura_cabecera=:id");
$qdet->execute(['id'=>$id]);
$det = $qdet->fetchAll(PDO::FETCH_OBJ);
$total_general = 0;
foreach($det as $d){
    $total_general += ($d->cantidad * $d->precio);
}

// Calcular discriminaciones de IVA
$gravada_5 = 0;
$gravada_10 = 0;
$exento = 0;
foreach($det as $d){
  $subtotal = $d->cantidad * $d->precio;
  $impuesto = isset($d->id_impuesto) ? intval($d->id_impuesto) : 0;
  if($impuesto === 5){
    $gravada_5 += $subtotal;
  } elseif($impuesto === 10){
    $gravada_10 += $subtotal;
  } else {
    $exento += $subtotal;
  }
}
// Calcular IVA a partir de totales gravados (precios sin IVA)
$iva_5 = $gravada_5 > 0 ? ($gravada_5 * 0.05) : 0;
$iva_10 = $gravada_10 > 0 ? ($gravada_10 * 0.10) : 0;
$total_iva = $iva_5 + $iva_10;

// Convertir número a letras (español) - sólo enteros
function numberToWordsES($num) {
  $units = array('', 'UNO', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE', 'DIEZ', 'ONCE', 'DOCE', 'TRECE', 'CATORCE', 'QUINCE', 'DIECISEIS', 'DIECISIETE', 'DIECIOCHO', 'DIECINUEVE', 'VEINTE');
  $tens = array('', '', 'VEINTE', 'TREINTA', 'CUARENTA', 'CINCUENTA', 'SESENTA', 'SETENTA', 'OCHENTA', 'NOVENTA');
  $hundreds = array('', 'CIENTO', 'DOSCIENTOS', 'TRESCIENTOS', 'CUATROCIENTOS', 'QUINIENTOS', 'SEISCIENTOS', 'SETECIENTOS', 'OCHOCIENTOS', 'NOVECIENTOS');

  if ($num == 0) return 'CERO';
  if ($num == 100) return 'CIEN';

  $segments = array();
  $scale = array('', 'MIL', 'MILLONES', 'MIL MILLONES', 'BILLONES');
  $i = 0;
  while($num > 0){
    $n = $num % 1000;
    if($n != 0){
      $words = '';
      $c = intval($n / 100);
      $r = $n % 100;
      if($c > 0){
        if($n == 100) $words = 'CIEN'; else $words = $hundreds[$c];
      }
      if($r <= 20){
        if($r > 0) $words .= ($words? ' ' : '') . $units[$r];
      } else {
        $d = intval($r / 10);
        $u = $r % 10;
        if($d == 2 && $u > 0){
          $words .= ($words? ' ' : '') . 'VEINTI' . strtolower($units[$u]);
        } else {
          $words .= ($words? ' ' : '') . $tens[$d];
          if($u > 0) $words .= ' Y ' . $units[$u];
        }
      }
      $seg = trim($words);
      if($i > 0) $seg .= ' ' . $scale[$i];
      array_unshift($segments, $seg);
    }
    $num = intval($num / 1000);
    $i++;
  }
  return strtoupper(trim(implode(' ', $segments)));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Factura #<?= htmlspecialchars($cab->id_factura_cabecera) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #007bff;
      --primary-light: #e3f2fd;
      --secondary: #6c757d;
      --light: #f8f9fa;
      --white: #ffffff;
      --dark: #212529;
      --border: #dee2e6;
      --shadow: rgba(0, 123, 255, 0.1);
    }
    body {
      background-color: var(--white);
      font-family: 'Poppins', sans-serif;
      color: var(--dark);
      margin: 0;
      padding: 20px;
      line-height: 1.6;
    }
    .invoice-card {
      max-width: 800px;
      margin: 0 auto;
      background: var(--white);
      border-radius: 12px;
      box-shadow: 0 8px 32px var(--shadow);
      overflow: hidden;
      border: 1px solid var(--border);
    }
    .invoice-header {
      background: linear-gradient(135deg, var(--primary), var(--primary-light));
      color: var(--white);
      padding: 30px;
      text-align: center;
    }
    .invoice-header h1 {
      margin: 0;
      font-size: 2.5rem;
      font-weight: 600;
    }
    .invoice-header p {
      margin: 10px 0 0 0;
      opacity: 0.9;
      font-size: 1rem;
    }
    .invoice-body {
      padding: 40px;
    }
    .invoice-info {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 30px;
      margin-bottom: 40px;
    }
    .info-section h3 {
      color: var(--primary);
      font-size: 1.2rem;
      margin-bottom: 15px;
      font-weight: 600;
    }
    .info-section p {
      margin: 5px 0;
      color: var(--dark);
    }
    .invoice-table {
      width: 100%;
      border-collapse: collapse;
      margin: 30px 0;
      font-size: 0.9rem;
    }
    .invoice-table th {
      background: var(--primary);
      color: var(--white);
      padding: 15px;
      text-align: left;
      font-weight: 600;
      border: none;
    }
    .invoice-table td {
      padding: 15px;
      border-bottom: 1px solid var(--border);
      color: var(--dark);
    }
    .invoice-table tbody tr:hover {
      background: var(--light);
    }
    .total-section {
      background: var(--light);
      padding: 20px;
      border-radius: 8px;
      margin-top: 30px;
      text-align: right;
    }
    .total-section h3 {
      color: var(--primary);
      margin: 0;
      font-size: 1.5rem;
    }
    .invoice-footer {
      background: var(--secondary);
      color: var(--white);
      text-align: center;
      padding: 20px;
      font-size: 0.9rem;
    }
    .invoice-footer p {
      margin: 0;
    }
    @media print {
      body {
        background: var(--white) !important;
        padding: 0 !important;
      }
      .invoice-card {
        box-shadow: none !important;
        border: none !important;
      }
      .invoice-footer {
        background: var(--white) !important;
        color: var(--dark) !important;
        border-top: 1px solid var(--border);
      }
    }
  </style>
</head>
<body>
  <div class="invoice-card">
    <div class="invoice-header">
      <h1>Factura de Venta #<?= htmlspecialchars($cab->id_factura_cabecera) ?></h1>
      <p>Fecha: <?= date('d/m/Y', strtotime($cab->fecha)) ?> | Estado: <?= htmlspecialchars($cab->estado) ?></p>
    </div>

    <div class="invoice-body">
      <div class="invoice-info">
        <div class="info-section">
          <h3>Información del Cliente</h3>
          <p><strong>Cliente:</strong> <?= htmlspecialchars($cab->nombre_cliente) ?></p>
        </div>
        <div class="info-section">
          <h3>Información de la Factura</h3>
          <p><strong>Nro. Factura:</strong> <?= htmlspecialchars($cab->nro_factura) ?></p>
          <p><strong>Timbrado:</strong> <?= htmlspecialchars($cab->timbrado) ?></p>
          <p><strong>Condición:</strong> <?= htmlspecialchars($cab->condicion) ?></p>
        </div>
      </div>

      <table class="invoice-table">
        <thead>
          <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Precio Unit.</th>
            <th>Exenta</th>
            <th>Gravada 5%</th>
            <th>I.V.A. 5%</th>
            <th>Gravada 10%</th>
            <th>I.V.A. 10%</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($det as $d): 
            $subtotal = $d->cantidad * $d->precio;
            $impuesto = isset($d->id_impuesto) ? intval($d->id_impuesto) : 0;
            $ex = $impuesto === 0 ? $subtotal : 0;
            $g5 = $impuesto === 5 ? $subtotal : 0;
            $g10 = $impuesto === 10 ? $subtotal : 0;
            $i5 = $g5 > 0 ? ($g5 / 21) : 0;
            $i10 = $g10 > 0 ? ($g10 / 11) : 0;
          ?>
          <tr>
            <td><?= htmlspecialchars($d->descripcion) ?></td>
            <td><?= htmlspecialchars($d->cantidad) ?></td>
            <td><?= number_format($d->precio, 0, ',', '.') ?> Gs</td>
            <td class="text-end"><?= $ex>0? number_format($ex,0,',','.').' Gs':'' ?></td>
            <td class="text-end"><?= $g5>0? number_format($g5,0,',','.').' Gs':'' ?></td>
            <td class="text-end"><?= $i5>0? number_format($i5,0,',','.').' Gs':'' ?></td>
            <td class="text-end"><?= $g10>0? number_format($g10,0,',','.').' Gs':'' ?></td>
            <td class="text-end"><?= $i10>0? number_format($i10,0,',','.').' Gs':'' ?></td>
            <td class="text-end"><?= number_format($subtotal,0,',','.').' Gs' ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div class="total-section">
        <div style="text-align:left; margin-bottom:10px;">
          <strong>Detalle impuestos:</strong>
          <div>Exentas: <?= number_format($exento,0,',','.') ?> Gs</div>
          <div>Gravada 5%: <?= number_format($gravada_5,0,',','.') ?> Gs</div>
          <div>I.V.A. 5%: <?= number_format($iva_5,0,',','.') ?> Gs</div>
          <div>Gravada 10%: <?= number_format($gravada_10,0,',','.') ?> Gs</div>
          <div>I.V.A. 10%: <?= number_format($iva_10,0,',','.') ?> Gs</div>
        </div>
        <h3>Total IVA: <?= number_format($total_iva,0,',','.') ?> Gs</h3>
        <h3>Total Factura: <?= number_format($total_general, 0, ',', '.') ?> Gs</h3>
        <p style="margin-top:8px;"><strong>Son:</strong> <?= numberToWordsES(intval(round($total_general))) ?> GUARANÍES</p>
      </div>
    </div>

    <div class="invoice-footer">
      <p>Documento generado automáticamente - Sistema de Gestión</p>
    </div>
  </div>

  <script>
    window.onload = function() {
      window.print();
    };
  </script>
</body>
</html>