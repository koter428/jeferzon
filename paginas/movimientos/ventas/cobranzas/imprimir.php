<?php
require_once '../../../../conexion/db.php';
$conexion = new DB();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0){
    die('ID no valido');
}
$query = $conexion->conectar()->prepare("
    SELECT c.id_cobranza, c.monto, c.tipo_pago, c.referencia, c.tarjeta_tipo, c.cheque_tipo, c.cheque_vencimiento, c.fecha, c.estado,
           fc.id_factura_cabecera, fc.nro_factura, fc.fecha as fecha_factura,
           CONCAT(p.nombre, ' ', p.apellido) as nombre_cliente
    FROM cobranzas c
    JOIN factura_cabecera fc ON c.id_factura = fc.id_factura_cabecera
    JOIN cliente cl ON cl.id_cliente = fc.id_cliente
    JOIN persona p ON p.id_persona = cl.id_persona
    WHERE c.id_cobranza = :id
");
$query->execute(['id'=>$id]);
$cab = $query->fetch(PDO::FETCH_OBJ);
if(!$cab){
    die('Cobranza no encontrada');
}

// Función para convertir número a letras (español) - solo enteros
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
  <title>Recibo de Cobranza #<?= htmlspecialchars($cab->id_cobranza) ?></title>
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
      --success: #28a745;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: var(--light);
      color: var(--dark);
      margin: 0;
      padding: 20px;
    }

    .receipt-container {
      max-width: 800px;
      margin: 0 auto;
      background: var(--white);
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      overflow: hidden;
    }

    .receipt-header {
      background: linear-gradient(135deg, var(--primary), #0056b3);
      color: var(--white);
      padding: 30px;
      text-align: center;
    }

    .receipt-header h1 {
      margin: 0;
      font-size: 2.5rem;
      font-weight: 600;
    }

    .receipt-header .subtitle {
      margin: 10px 0 0;
      font-size: 1.1rem;
      opacity: 0.9;
    }

    .receipt-body {
      padding: 40px;
    }

    .receipt-section {
      margin-bottom: 30px;
    }

    .receipt-section h3 {
      color: var(--primary);
      font-size: 1.3rem;
      margin-bottom: 15px;
      border-bottom: 2px solid var(--primary-light);
      padding-bottom: 5px;
    }

    .info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .info-item {
      display: flex;
      flex-direction: column;
    }

    .info-label {
      font-weight: 600;
      color: var(--secondary);
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 5px;
    }

    .info-value {
      font-size: 1.1rem;
      color: var(--dark);
      font-weight: 500;
    }

    .amount-section {
      background: var(--primary-light);
      border-radius: 8px;
      padding: 25px;
      text-align: center;
      margin: 30px 0;
    }

    .amount-label {
      font-size: 1rem;
      color: var(--secondary);
      margin-bottom: 10px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .amount-value {
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 10px;
    }

    .amount-words {
      font-size: 1rem;
      color: var(--dark);
      font-style: italic;
    }

    .receipt-footer {
      background: var(--light);
      padding: 30px 40px;
      border-top: 1px solid var(--border);
      text-align: center;
    }

    .footer-text {
      color: var(--secondary);
      font-size: 0.9rem;
      margin: 0;
    }

    .status-badge {
      display: inline-block;
      padding: 5px 15px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .status-active {
      background: var(--success);
      color: white;
    }

    .status-inactive {
      background: #dc3545;
      color: white;
    }

    @media print {
      body {
        background: white;
        padding: 0;
      }

      .receipt-container {
        box-shadow: none;
        border: 1px solid #ccc;
      }

      .receipt-header {
        background: #f8f9fa !important;
        color: #212529 !important;
        -webkit-print-color-adjust: exact;
      }
    }

    @media (max-width: 768px) {
      .info-grid {
        grid-template-columns: 1fr;
      }

      .receipt-body {
        padding: 20px;
      }

      .receipt-header {
        padding: 20px;
      }

      .receipt-header h1 {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>
  <div class="receipt-container">
    <div class="receipt-header">
      <h1>Recibo de Cobranza</h1>
      <div class="subtitle">N° <?= htmlspecialchars($cab->id_cobranza) ?></div>
    </div>

    <div class="receipt-body">
      <div class="receipt-section">
        <h3><i class="bi bi-info-circle"></i> Información General</h3>
        <div class="info-grid">
          <div class="info-item">
            <div class="info-label">Fecha de Cobranza</div>
            <div class="info-value"><?= date('d/m/Y H:i', strtotime($cab->fecha)) ?></div>
          </div>
          <div class="info-item">
            <div class="info-label">Estado</div>
            <div class="info-value">
              <span class="status-badge status-<?= $cab->estado == 'ACTIVO' ? 'active' : 'inactive' ?>">
                <?= htmlspecialchars($cab->estado) ?>
              </span>
            </div>
          </div>
        </div>
      </div>

      <div class="receipt-section">
        <h3><i class="bi bi-person"></i> Cliente</h3>
        <div class="info-grid">
          <div class="info-item">
            <div class="info-label">Nombre</div>
            <div class="info-value"><?= htmlspecialchars($cab->nombre_cliente) ?></div>
          </div>
          <div class="info-item">
            <div class="info-label">Factura Relacionada</div>
            <div class="info-value">N° <?= htmlspecialchars($cab->nro_factura) ?> (<?= date('d/m/Y', strtotime($cab->fecha_factura)) ?>)</div>
          </div>
        </div>
      </div>

      <div class="receipt-section">
        <h3><i class="bi bi-cash"></i> Detalles del Pago</h3>
        <div class="info-grid">
          <div class="info-item">
            <div class="info-label">Tipo de Pago</div>
            <div class="info-value"><?= htmlspecialchars($cab->tipo_pago) ?></div>
          </div>
          <div class="info-item">
            <div class="info-label">Referencia</div>
            <div class="info-value"><?= htmlspecialchars($cab->referencia ?: 'N/A') ?></div>
          </div>
          <?php if ($cab->tipo_pago === 'TARJETA'): ?>
          <div class="info-item">
            <div class="info-label">Tipo de Tarjeta</div>
            <div class="info-value"><?= htmlspecialchars($cab->tarjeta_tipo ?: 'N/A') ?></div>
          </div>
          <?php endif; ?>
          <?php if ($cab->tipo_pago === 'CHEQUE'): ?>
          <div class="info-item">
            <div class="info-label">Tipo de Cheque</div>
            <div class="info-value"><?= htmlspecialchars($cab->cheque_tipo ?: 'N/A') ?></div>
          </div>
          <?php if ($cab->cheque_tipo === 'DIFERIDO'): ?>
          <div class="info-item">
            <div class="info-label">Vencimiento</div>
            <div class="info-value">
              <?= $cab->cheque_vencimiento ? date('d/m/Y', strtotime($cab->cheque_vencimiento)) : 'N/A' ?>
            </div>
          </div>
          <?php endif; ?>
          <?php endif; ?>
        </div>
      </div>

      <div class="amount-section">
        <div class="amount-label">Monto Cobrado</div>
        <div class="amount-value">Gs. <?= number_format($cab->monto, 0, ',', '.') ?></div>
        <div class="amount-words">SON: <?= numberToWordsES(intval($cab->monto)) ?> GUARANÍES</div>
      </div>
    </div>

    <div class="receipt-footer">
      <p class="footer-text">
        Este recibo certifica el pago recibido. Gracias por su preferencia.
      </p>
      <p class="footer-text">
        Fecha de emisión: <?= date('d/m/Y H:i:s') ?>
      </p>
    </div>
  </div>

  <script>
    window.onload = function() {
      window.print();
    }
  </script>
</body>
</html>
