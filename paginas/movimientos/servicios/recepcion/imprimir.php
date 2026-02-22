<?php
require_once '../../../../conexion/db.php';
$conexion = new DB();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0){
    die('ID no valido');
}
$query = $conexion->conectar()->prepare("SELECT r.id_recepcion, r.fecha_recepcion, r.observacion, p.nombre as nombre_cliente, p.apellido as apellido_cliente, e.descripcion as descripcion_equipo, CONCAT(m.descripcion, ' ', mo.descripcion) as marca_modelo, s.nombre as nombre_sucursal FROM recepcion_equipo r JOIN cliente c ON c.id_cliente=r.id_cliente JOIN persona p ON c.id_persona = p.id_persona JOIN equipo e ON e.id_equipo=r.id_equipo LEFT JOIN marca m ON e.id_marca = m.id_marca LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo JOIN sucursales s ON s.id_sucursal=r.id_sucursal WHERE r.id_recepcion = :id");
$query->execute(['id'=>$id]);
$cab = $query->fetch(PDO::FETCH_OBJ);
if(!$cab){
    die('Recepción no encontrada');
}
$qdet = $conexion->conectar()->prepare("SELECT descripcion, estado FROM detalle_recepcion WHERE id_recepcion=:id");
$qdet->execute(['id'=>$id]);
$det = $qdet->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Recepción #<?= htmlspecialchars($cab->id_recepcion) ?></title>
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
      <h1>Recepción #<?= htmlspecialchars($cab->id_recepcion) ?></h1>
      <p>Fecha: <?= date('d/m/Y', strtotime($cab->fecha_recepcion)) ?></p>
    </div>

    <div class="invoice-body">
      <div class="invoice-info">
        <div class="info-section">
          <h3>Información del Cliente</h3>
          <p><strong>Cliente:</strong> <?= htmlspecialchars($cab->nombre_cliente . ' ' . $cab->apellido_cliente) ?></p>
        </div>
        <div class="info-section">
          <h3>Información del Equipo</h3>
          <p><strong>Equipo:</strong> <?= htmlspecialchars($cab->descripcion_equipo) ?></p>
          <p><strong>Marca/Modelo:</strong> <?= htmlspecialchars($cab->marca_modelo) ?></p>
          <p><strong>Sucursal:</strong> <?= htmlspecialchars($cab->nombre_sucursal) ?></p>
        </div>
      </div>

      <?php if($cab->observacion): ?>
      <div class="info-section">
        <h3>Observación</h3>
        <p><?= htmlspecialchars($cab->observacion) ?></p>
      </div>
      <?php endif; ?>

      <table class="invoice-table">
        <thead>
          <tr>
            <th>Descripción</th>
            <th>Estado</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($det as $d): ?>
          <tr>
            <td><?= htmlspecialchars($d->descripcion) ?></td>
            <td><?= htmlspecialchars($d->estado) ?></td>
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