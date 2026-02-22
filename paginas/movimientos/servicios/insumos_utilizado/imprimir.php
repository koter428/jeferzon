<?php
require_once '../../../../conexion/db.php';
$conexion = new DB();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0){
    die('ID no valido');
}
$query = $conexion->conectar()->prepare("
    SELECT 
        iu.id_insumos_utilizado, 
        iu.fecha, 
        iu.observacion, 
        iu.estado, 
        CONCAT('Orden #', iu.id_orden_servicio) as descripcion_orden,
        CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente,
        e.descripcion as descripcion_equipo,
        d.descripcion as descripcion_diagnostico,
        d.fecha_diagnostico as fecha_diagnostico,
        os.fecha_orden as fecha_orden_servicio,
        os.estado as estado_orden_servicio,
        r.fecha_recepcion as fecha_recepcion,
        r.observacion as observacion_recepcion
    FROM insumos_utilizado iu
    JOIN orden_servicio os ON iu.id_orden_servicio = os.id_orden_servicio
    JOIN presupuesto_servicio ps ON os.id_presupuesto_servicio = ps.id_presupuesto_servicio
    JOIN diagnostico d ON ps.id_diagnostico = d.id_diagnostico
    JOIN recepcion_equipo r ON d.id_recepcion = r.id_recepcion
    JOIN cliente c ON r.id_cliente = c.id_cliente
    JOIN persona p ON c.id_persona = p.id_persona
    JOIN equipo e ON r.id_equipo = e.id_equipo
    WHERE iu.id_insumos_utilizado = :id
");
$query->execute(['id'=>$id]);
$cab = $query->fetch(PDO::FETCH_OBJ);
if(!$cab){
    die('Registro no encontrado');
}
$qdet = $conexion->conectar()->prepare("SELECT a.descripcion as articulo, dep.descripcion as deposito, d.cantidad FROM detalle_insumos_utilizados d JOIN articulo a ON a.id_articulo=d.id_articulo JOIN deposito dep ON dep.id_deposito=d.id_deposito WHERE d.id_insumos_utilizados=:id");
$qdet->execute(['id'=>$id]);
$det = $qdet->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Insumos Utilizados #<?= htmlspecialchars($cab->id_insumos_utilizado) ?></title>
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
      gap: 20px;
      margin-bottom: 20px;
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
    }
    .invoice-table tbody tr:nth-child(even) {
      background: var(--light);
    }
    .invoice-footer {
      background: var(--light);
      padding: 30px;
      text-align: center;
      border-top: 1px solid var(--border);
    }
    .invoice-footer p {
      margin: 0;
      color: var(--secondary);
      font-size: 0.9rem;
    }
    .status-badge {
      display: inline-block;
      padding: 5px 10px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 600;
      text-transform: uppercase;
    }
    .status-activo {
      background: #d4edda;
      color: #155724;
    }
    .status-utilizado {
      background: #fff3cd;
      color: #856404;
    }
    .status-anulado {
      background: #f8d7da;
      color: #721c24;
    }
    @media print {
      body {
        padding: 0;
      }
      .invoice-card {
        box-shadow: none;
        border: none;
      }
      .invoice-info {
        grid-template-columns: 1fr 1fr;
        gap: 15px;
      }
    }
  </style>
</head>
<body>
  <div class="invoice-card">
    <div class="invoice-header">
      <h1>Insumos Utilizados</h1>
      <p>#<?= htmlspecialchars($cab->id_insumos_utilizado) ?></p>
    </div>

    <div class="invoice-body">
      <div class="invoice-info">
        <div class="info-section">
          <h3>Información General</h3>
          <p><strong>Fecha:</strong> <?= htmlspecialchars(date('d/m/Y', strtotime($cab->fecha))) ?></p>
          <p><strong>Orden de Servicio:</strong> <?= htmlspecialchars($cab->descripcion_orden) ?></p>
          <p><strong>Estado:</strong> <span class="status-badge status-<?= strtolower($cab->estado) ?>"><?= htmlspecialchars($cab->estado) ?></span></p>
        </div>
        <div class="info-section">
          <h3>Cliente y Equipo</h3>
          <p><strong>Cliente:</strong> <?= htmlspecialchars($cab->nombre_cliente) ?></p>
          <p><strong>Equipo:</strong> <?= htmlspecialchars($cab->descripcion_equipo) ?></p>
        </div>
      </div>

      <div class="invoice-info">
        <div class="info-section">
          <h3>Orden de Servicio</h3>
          <p><strong>Fecha Orden:</strong> <?= htmlspecialchars($cab->fecha_orden_servicio ? date('d/m/Y', strtotime($cab->fecha_orden_servicio)) : 'No disponible') ?></p>
          <p><strong>Estado Orden:</strong> <?= htmlspecialchars($cab->estado_orden_servicio ?: 'No disponible') ?></p>
          <!-- <p><strong>Observaciones Orden:</strong> <?= htmlspecialchars($cab->observacion_orden_servicio ?: 'Sin observaciones') ?></p> -->
        </div>
        <div class="info-section">
          <h3>Recepción</h3>
          <p><strong>Fecha Recepción:</strong> <?= htmlspecialchars($cab->fecha_recepcion ? date('d/m/Y', strtotime($cab->fecha_recepcion)) : 'No disponible') ?></p>
          <p><strong>Observaciones Recepción:</strong> <?= htmlspecialchars($cab->observacion_recepcion ?: 'Sin observaciones') ?></p>
        </div>
      </div>

      <div class="invoice-info">
        <div class="info-section">
          <h3>Diagnóstico</h3>
          <p><strong>Fecha Diagnóstico:</strong> <?= htmlspecialchars($cab->fecha_diagnostico ? date('d/m/Y', strtotime($cab->fecha_diagnostico)) : 'No disponible') ?></p>
          <p><strong>Descripción:</strong> <?= htmlspecialchars($cab->descripcion_diagnostico ?: 'Sin diagnóstico registrado') ?></p>
        </div>
        <div class="info-section">
          <h3>Observaciones del Registro</h3>
          <p><?= htmlspecialchars($cab->observacion ?: 'Sin observaciones') ?></p>
        </div>
      </div>

      <h3 style="color: var(--primary); margin-bottom: 20px;">Detalle de Insumos</h3>
      <table class="invoice-table">
        <thead>
          <tr>
            <th>Depósito</th>
            <th>Artículo</th>
            <th>Cantidad</th>
          </tr>
        </thead>
        <tbody>
          <?php if(count($det) > 0): ?>
            <?php foreach($det as $item): ?>
              <tr>
                <td><?= htmlspecialchars($item->deposito) ?></td>
                <td><?= htmlspecialchars($item->articulo) ?></td>
                <td><?= htmlspecialchars($item->cantidad) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="3" style="text-align: center;">No hay detalles registrados</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="invoice-footer">
      <p>Documento generado el <?= date('d/m/Y H:i:s') ?></p>
    </div>
  </div>

  <script>
    window.onload = function() {
      window.print();
    }
  </script>
</body>
</html>