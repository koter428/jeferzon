<?php
require_once '../../../../conexion/db.php';
$conexion = new DB();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0){
    die('ID no válido');
}

// Obtener datos del ajuste
$query = $conexion->conectar()->prepare("
    SELECT a.id_ajuste_cabecera, a.fecha_ajuste, a.motivo, a.estado,
           d.descripcion as nombre_deposito, u.usuario as nombre_usuario, ta.descripcion as tipo_ajuste
    FROM ajuste_stock_cabecera a
    JOIN deposito d ON a.id_deposito = d.id_deposito
    JOIN usuario u ON a.id_usuario = u.id_usuario
    JOIN tipo_ajuste ta ON a.id_tipo_ajuste = ta.id_tipo_ajuste
    WHERE a.id_ajuste_cabecera = :id
");
$query->execute(['id' => $id]);
$cab = $query->fetch(PDO::FETCH_OBJ);
if(!$cab){
    die('Ajuste de stock no encontrado');
}

// Obtener detalles
$qdet = $conexion->conectar()->prepare("
    SELECT asd.id_detalle, a.descripcion as producto, asd.cantidad
    FROM ajuste_stock_detalle asd
    JOIN articulo a ON asd.id_producto = a.id_articulo
    WHERE asd.id_ajuste_cabecera = :id
");
$qdet->execute(['id' => $id]);
$det = $qdet->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Ajuste de Stock #<?= htmlspecialchars($cab->id_ajuste_cabecera) ?></title>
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
      border-bottom: 2px solid var(--primary);
      padding-bottom: 5px;
    }
    .info-section p {
      margin: 5px 0;
      font-size: 0.95rem;
    }
    .table {
      margin-bottom: 30px;
    }
    .table th {
      background-color: var(--primary);
      color: var(--white);
      font-weight: 600;
      border: none;
    }
    .table td {
      border-color: var(--border);
      padding: 12px;
    }
    .table tbody tr:nth-child(even) {
      background-color: var(--light);
    }
    .total-section {
      background-color: var(--light);
      padding: 20px;
      border-radius: 8px;
      text-align: right;
    }
    .total-section h4 {
      color: var(--primary);
      margin-bottom: 10px;
    }
    .btn-print {
      background-color: var(--primary);
      color: var(--white);
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 1rem;
    }
    .btn-print:hover {
      background-color: #0056b3;
    }
    @media print {
      body {
        padding: 0;
      }
      .invoice-card {
        box-shadow: none;
        border: none;
      }
      .btn-print {
        display: none;
      }
    }
  </style>
</head>
<body>
  <div class="invoice-card">
    <div class="invoice-header">
      <h1>Ajuste de Stock</h1>
      <p>ID: #<?= htmlspecialchars($cab->id_ajuste_cabecera) ?> | Estado: <?= htmlspecialchars($cab->estado) ?></p>
    </div>

    <div class="invoice-body">
      <div class="invoice-info">
        <div class="info-section">
          <h3>Información del Ajuste</h3>
          <p><strong>Fecha y Hora:</strong> <?= htmlspecialchars(date('d/m/Y H:i:s', strtotime($cab->fecha_ajuste))) ?></p>
          <p><strong>Depósito:</strong> <?= htmlspecialchars($cab->nombre_deposito) ?></p>
          <p><strong>Tipo de Ajuste:</strong> <?= htmlspecialchars($cab->tipo_ajuste) ?></p>
        </div>
        <div class="info-section">
          <h3>Detalles Adicionales</h3>
          <p><strong>Usuario:</strong> <?= htmlspecialchars($cab->nombre_usuario) ?></p>
          <p><strong>Motivo:</strong> <?= htmlspecialchars($cab->motivo ?: 'N/A') ?></p>
        </div>
      </div>

      <h3 class="mb-3">Detalles del Ajuste</h3>
      <table class="table table-striped">
        <thead>
          <tr>
            <th>#</th>
            <th>Artículo</th>
            <th>Cantidad</th>
          </tr>
        </thead>
        <tbody>
          <?php $cont = 1; foreach($det as $d): ?>
          <tr>
            <td><?= $cont++ ?></td>
            <td><?= htmlspecialchars($d->producto) ?></td>
            <td><?= htmlspecialchars($d->cantidad) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div class="text-center mt-4">
        <button class="btn-print" onclick="window.print()">Imprimir</button>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>