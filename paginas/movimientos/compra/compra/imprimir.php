<?php
require_once '../../../../conexion/db.php';
$conexion = new DB();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0){
    die('ID no valido');
}
$query = $conexion->conectar()->prepare("SELECT c.id_compra, c.fecha, c.nro_factura, c.timbrado, c.fecha_timbrado, c.total_compra, c.estado, c.condicion, p.nombre_proveedor FROM compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor WHERE c.id_compra = :id");
$query->execute(['id'=>$id]);
$cab = $query->fetch(PDO::FETCH_OBJ);
if(!$cab){
    die('Compra no encontrada');
}
$qdet = $conexion->conectar()->prepare("SELECT d.id_producto as id_articulo, ar.descripcion, ar.id_impuesto as iva, d.cantidad, d.precio_unitario, (d.cantidad * d.precio_unitario) as total FROM compra_detalle d JOIN articulo ar ON ar.id_articulo=d.id_producto WHERE d.id_compra=:id");
$qdet->execute(['id'=>$id]);
$det = $qdet->fetchAll(PDO::FETCH_OBJ);
$total_general = 0;
$gravada_10 = 0;
$iva_10 = 0;
$gravada_5 = 0;
$iva_5 = 0;
$exenta = 0;
foreach($det as $d){
    $total_general += $d->total;
    $subtotal = $d->total;
    if($d->iva == 10){
        $gravada_10 += $subtotal;
        $iva_10 += $subtotal * 0.1;
    } elseif($d->iva == 5){
        $gravada_5 += $subtotal;
        $iva_5 += $subtotal * 0.05;
    } else {
        $exenta += $subtotal;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Compra #<?= htmlspecialchars($cab->id_compra) ?></title>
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
      font-size: 1.1rem;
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
      <h1>Compra #<?= htmlspecialchars($cab->id_compra) ?></h1>
      <p>Fecha: <?= date('d/m/Y', strtotime($cab->fecha)) ?> | Estado: <?= htmlspecialchars($cab->estado) ?></p>
    </div>

    <div class="invoice-body">
      <div class="invoice-info">
        <div class="info-section">
          <h3>Información del Proveedor</h3>
          <p><strong>Proveedor:</strong> <?= htmlspecialchars($cab->nombre_proveedor) ?></p>
        </div>
        <div class="info-section">
          <h3>Información de la Factura</h3>
          <p><strong>Nro. Factura:</strong> <?= htmlspecialchars($cab->nro_factura) ?></p>
          <p><strong>Timbrado:</strong> <?= htmlspecialchars($cab->timbrado) ?></p>
          <p><strong>Fecha Timbrado:</strong> <?= date('d/m/Y', strtotime($cab->fecha_timbrado)) ?></p>
          <p><strong>Condición:</strong> <?= htmlspecialchars($cab->condicion) ?></p>
        </div>
      </div>

      <table class="invoice-table">
        <thead>
          <tr>
            <th>Artículo</th>
            <th>Cantidad</th>
            <th>Precio Unit.</th>
            <th>IVA %</th>
            <th>Gravada</th>
            <th>IVA</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($det as $d): ?>
          <tr>
            <td><?= htmlspecialchars($d->descripcion) ?></td>
            <td><?= htmlspecialchars($d->cantidad) ?></td>
            <td><?= number_format($d->precio_unitario, 0, ',', '.') ?> Gs</td>
            <td><?= htmlspecialchars($d->iva) ?>%</td>
            <td><?php 
                $gravada = $d->iva > 0 ? $d->total : 0;
                echo number_format($gravada, 0, ',', '.') . ' Gs';
            ?></td>
            <td><?php 
                $iva_amount = $d->iva > 0 ? $d->total * ($d->iva / 100) : 0;
                echo number_format($iva_amount, 0, ',', '.') . ' Gs';
            ?></td>
            <td><?= number_format($d->total, 0, ',', '.') ?> Gs</td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div class="total-section">
        <div style="text-align: left; margin-bottom: 10px;">
          <p><strong>Gravada 10%:</strong> <?= number_format($gravada_10, 0, ',', '.') ?> Gs</p>
          <p><strong>IVA 10%:</strong> <?= number_format($iva_10, 0, ',', '.') ?> Gs</p>
          <p><strong>Gravada 5%:</strong> <?= number_format($gravada_5, 0, ',', '.') ?> Gs</p>
          <p><strong>IVA 5%:</strong> <?= number_format($iva_5, 0, ',', '.') ?> Gs</p>
          <p><strong>Exenta:</strong> <?= number_format($exenta, 0, ',', '.') ?> Gs</p>
        </div>
        <h3>Total: <?= number_format($total_general, 0, ',', '.') ?> Gs</h3>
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