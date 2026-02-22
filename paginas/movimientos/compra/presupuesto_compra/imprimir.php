<?php
require_once '../../../../conexion/db.php';
$conexion = new DB();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0){
    die('ID no valido');
}
$query = $conexion->conectar()->prepare("SELECT c.id_presupuesto_cabecera, c.fecha, c.descripcion, c.estado, c.id_pedido_compra_cabecera, p.nombre_proveedor FROM presupuesto_compra_cabecera c JOIN proveedor p ON p.id_proveedor=c.id_proveedor WHERE c.id_presupuesto_cabecera = :id");
$query->execute(['id'=>$id]);
$cab = $query->fetch(PDO::FETCH_OBJ);
if(!$cab){
    die('Presupuesto no encontrado');
}
$qdet = $conexion->conectar()->prepare("SELECT d.id_producto, ar.descripcion, d.cantidad, d.precio, (d.cantidad * d.precio) as total FROM presupuesto_compra_detalle d JOIN articulo ar ON d.id_producto = ar.id_articulo WHERE d.id_presupuesto=:id");
$qdet->execute(['id'=>$id]);
$det = $qdet->fetchAll(PDO::FETCH_OBJ);
$total_general = 0;
foreach($det as $d){
    $total_general += $d->total;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Presupuesto de Compra #<?= htmlspecialchars($cab->id_presupuesto_cabecera) ?></title>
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
      border-radius: 12px;
      box-shadow: 0 4px 20px var(--shadow);
      overflow: hidden;
      background-color: var(--white);
      border: 1px solid var(--border);
    }
    .invoice-header {
      background: linear-gradient(135deg, var(--primary), var(--primary-light));
      color: var(--white);
      padding: 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .invoice-header h3 {
      font-weight: 600;
      font-size: 1.8rem;
      margin: 0;
      text-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }
    .invoice-header .invoice-number {
      font-size: 1.3rem;
      opacity: 0.9;
      font-weight: 500;
    }
    .invoice-body {
      padding: 40px;
    }
    .invoice-meta {
      margin-bottom: 30px;
      background-color: var(--light);
      padding: 20px;
      border-radius: 8px;
      border: 1px solid var(--border);
    }
    .invoice-meta .meta-item {
      margin-bottom: 12px;
      font-size: 1rem;
    }
    .invoice-meta .meta-item span {
      font-weight: 600;
      color: var(--primary);
    }
    .status-badge {
      text-transform: uppercase;
      font-size: 0.75rem;
      padding: 0.5em 1em;
      border-radius: 20px;
      display: inline-block;
      font-weight: 600;
    }
    .status-PENDIENTE { background-color: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
    .status-ACTIVO { background-color: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
    .status-ANULADO { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .status-UTILIZADO { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    table.table {
      border: 1px solid var(--border);
      border-radius: 8px;
      overflow: hidden;
      background-color: var(--white);
    }
    table.table thead th {
      background-color: var(--primary);
      color: var(--white);
      border: none;
      font-weight: 600;
      padding: 15px;
      text-align: center;
    }
    table.table tbody tr:nth-of-type(even) {
      background-color: var(--light);
    }
    table.table tbody td {
      border: none;
      padding: 15px;
      vertical-align: middle;
    }
    .no-products {
      padding: 50px 0;
      font-style: italic;
      color: var(--secondary);
      text-align: center;
    }
    .observacion-box {
      background-color: var(--light);
      padding: 20px;
      border-radius: 8px;
      border-left: 4px solid var(--primary);
      margin-bottom: 30px;
    }
    .observacion-box strong {
      color: var(--primary);
      display: block;
      margin-bottom: 8px;
    }
    .total-general {
      text-align: right;
      font-size: 1.2rem;
      font-weight: 600;
      color: var(--primary);
      margin-top: 20px;
      padding: 15px;
      background-color: var(--light);
      border-radius: 8px;
      border: 1px solid var(--border);
    }
    @media print {
      body {
        background: var(--white) !important;
        padding: 0 !important;
      }
      .invoice-card {
        box-shadow: none !important;
        margin: 0 !important;
        border: none !important;
      }
    }
    @media (max-width: 768px) {
      .invoice-body {
        padding: 20px;
      }
      .invoice-header {
        padding: 20px;
        flex-direction: column;
        text-align: center;
        gap: 10px;
      }
      .invoice-meta {
        padding: 15px;
      }
    }
  </style>
</head>
<body>
  <div class="invoice-card">
    <div class="invoice-header">
      <h3>Presupuesto de Compra</h3>
      <div class="invoice-number">#<?= htmlspecialchars($cab->id_presupuesto_cabecera) ?></div>
    </div>
    <div class="invoice-body">
      <div class="row invoice-meta">
        <div class="col-md-4 meta-item">
          Fecha: <span><?= htmlspecialchars($cab->fecha) ?></span>
        </div>
        <div class="col-md-4 meta-item">
          Proveedor: <span><?= htmlspecialchars($cab->nombre_proveedor) ?></span>
        </div>
        <div class="col-md-4 meta-item">
          Estado:
          <span class="status-badge status-<?= htmlspecialchars($cab->estado) ?>">
            <?= htmlspecialchars($cab->estado) ?>
          </span>
        </div>
      </div>
      <?php if ($cab->id_pedido_compra_cabecera): ?>
      <div class="row invoice-meta">
        <div class="col-12 meta-item">
          Basado en Pedido: <span>#<?= htmlspecialchars($cab->id_pedido_compra_cabecera) ?></span>
        </div>
      </div>
      <?php endif; ?>

      <?php if (!empty($cab->observacion)): ?>
      <div class="observacion-box">
        <strong>Observación:</strong>
        <p class="mb-0"><?= nl2br(htmlspecialchars($cab->observacion)) ?></p>
      </div>
      <?php endif; ?>

      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th class="text-center">#</th>
              <th>Artículo</th>
              <th class="text-center">Cantidad</th>
              <th class="text-center">Costo</th>
              <th class="text-center">Total</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($det) === 0): ?>
            <tr>
              <td colspan="5" class="text-center no-products">Sin artículos</td>
            </tr>
            <?php else: foreach ($det as $i => $d): ?>
            <tr>
              <td class="text-center"><?= $i + 1 ?></td>
              <td><?= htmlspecialchars($d->descripcion) ?></td>
              <td class="text-center"><?= intval($d->cantidad) ?></td>
              <td class="text-center"><?= number_format($d->precio, 0, ',', '.') ?></td>
              <td class="text-center"><?= number_format($d->total, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
      <div class="total-general">
        Total General: <?= number_format($total_general, 0, ',', '.') ?>
      </div>
    </div>
  </div>

  <script>
    window.print();
  </script>
</body>
</html>