<?php
require_once '../../../../conexion/db.php';
$conexion = new DB();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0){
    die('ID no valido');
}
$query = $conexion->conectar()->prepare("
    SELECT rc.id_remision, rc.fecha_remision, rc.nro_remision, rc.estado, 
           c.nro_factura, p.nombre_proveedor 
    FROM remision_compra_cabecera rc 
    JOIN compra_cabecera c ON rc.id_compra = c.id_compra 
    JOIN proveedor p ON c.id_proveedor = p.id_proveedor 
    WHERE rc.id_remision = :id
");
$query->execute(['id'=>$id]);
$cab = $query->fetch(PDO::FETCH_OBJ);
if(!$cab){
    die('Remisión no encontrada');
}
$qdet = $conexion->conectar()->prepare("
    SELECT rd.id_producto, ar.descripcion, rd.cantidad, rd.cantidad_recibida 
    FROM remision_compra_detalle rd 
    JOIN articulo ar ON rd.id_producto = ar.id_articulo 
    WHERE rd.id_remision = :id
");
$qdet->execute(['id'=>$id]);
$det = $qdet->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Remisión #<?= htmlspecialchars($cab->id_remision) ?></title>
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
      <h1>Remisión #<?= htmlspecialchars($cab->id_remision) ?></h1>
      <p>Fecha: <?= date('d/m/Y', strtotime($cab->fecha_remision)) ?> | Estado: <?= htmlspecialchars($cab->estado) ?></p>
    </div>

    <div class="invoice-body">
      <div class="invoice-info">
        <div class="info-section">
          <h3>Información del Proveedor</h3>
          <p><strong>Proveedor:</strong> <?= htmlspecialchars($cab->nombre_proveedor) ?></p>
          <p><strong>Factura:</strong> <?= htmlspecialchars($cab->nro_factura) ?></p>
        </div>
        <div class="info-section">
          <h3>Información de la Remisión</h3>
          <p><strong>Nro. Remisión:</strong> <?= htmlspecialchars($cab->nro_remision) ?></p>
        </div>
      </div>

      <table class="invoice-table">
        <thead>
          <tr>
            <th>Artículo</th>
            <th>Cantidad Declarada</th>
            <th>Cantidad Recibida</th>
            <th>Diferencia</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($det as $d): ?>
          <tr>
            <td><?= htmlspecialchars($d->descripcion) ?></td>
            <td><?= htmlspecialchars($d->cantidad) ?></td>
            <td><?= htmlspecialchars($d->cantidad_recibida) ?></td>
            <td><?php 
                $diferencia = $d->cantidad - $d->cantidad_recibida;
                echo $diferencia;
            ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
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