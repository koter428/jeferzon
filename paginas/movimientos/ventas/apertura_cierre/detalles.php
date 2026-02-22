<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Ventas</span>
      <h1>
        <i class="bi bi-eye"></i>
        Detalles de Apertura/Cierre de Caja
      </h1>
      <p>Visualización completa de los detalles de la apertura y cierre de caja.</p>
    </div>
    <div class="pc-header-right">
      <button type="button" class="pc-btn pc-btn-ghost" onclick="window.mostrarListaAperturaCierre();">
        <i class="bi bi-arrow-left"></i>
        Volver a la lista
      </button>
      <button type="button" class="pc-btn pc-btn-info" onclick="window.imprimirAperturaCierre()">
        <i class="bi bi-printer"></i>
        Imprimir
      </button>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="pc-main-single">
    <!-- Información básica de la apertura -->
    <section class="pc-card pc-form-card">
      <div class="pc-card-header">
        <div>
          <h2><i class="bi bi-info-circle"></i> Información de la Apertura</h2>
          <span class="pc-card-subtitle">Detalles generales de la apertura de caja</span>
        </div>
      </div>

      <div class="pc-section">
        <div class="pc-field-grid pc-grid-3">
          <div class="pc-field-group">
            <label>
              <i class="bi bi-hash"></i>
              ID de Apertura
            </label>
            <div class="pc-readonly-field" id="detalle-id"></div>
          </div>

          <div class="pc-field-group">
            <label>
              <i class="bi bi-house-door"></i>
              Caja
            </label>
            <div class="pc-readonly-field" id="detalle-caja"></div>
          </div>

          <div class="pc-field-group">
            <label>
              <i class="bi bi-flag"></i>
              Estado
            </label>
            <div class="pc-readonly-field" id="detalle-estado"></div>
          </div>

          <div class="pc-field-group">
            <label>
              <i class="bi bi-calendar-event"></i>
              Fecha de Apertura
            </label>
            <div class="pc-readonly-field" id="detalle-fecha-apertura"></div>
          </div>

          <div class="pc-field-group">
            <label>
              <i class="bi bi-calendar-check"></i>
              Fecha de Cierre
            </label>
            <div class="pc-readonly-field" id="detalle-fecha-cierre"></div>
          </div>

          <div class="pc-field-group">
            <label>
              <i class="bi bi-cash"></i>
              Saldo Inicial
            </label>
            <div class="pc-readonly-field" id="detalle-saldo-inicial"></div>
          </div>

          <div class="pc-field-group">
            <label>
              <i class="bi bi-cash-coin"></i>
              Saldo Final
            </label>
            <div class="pc-readonly-field" id="detalle-saldo-final"></div>
          </div>

          <div class="pc-field-group">
            <label>
              <i class="bi bi-calculator"></i>
              Diferencia
            </label>
            <div class="pc-readonly-field" id="detalle-diferencia"></div>
          </div>
        </div>
      </div>
    </section>

    <!-- Descripción de la caja actual -->
    <section class="pc-card pc-form-card">
      <div class="pc-card-header">
        <div>
          <h2><i class="bi bi-card-text"></i> Descripción de la Caja Actual</h2>
          <span class="pc-card-subtitle">Información detallada y observaciones de la apertura</span>
        </div>
      </div>

      <div class="pc-section">
        <div class="pc-field-group pc-field-full">
          <label>
            <i class="bi bi-sticky"></i>
            Observaciones
          </label>
          <div class="pc-readonly-textarea" id="detalle-observacion">
            <!-- Las observaciones se cargarán aquí dinámicamente -->
          </div>
        </div>
      </div>
    </section>

    <!-- Resumen financiero -->
    <section class="pc-card pc-form-card">
      <div class="pc-card-header">
        <div>
          <h2><i class="bi bi-bar-chart"></i> Resumen Financiero</h2>
          <span class="pc-card-subtitle">Análisis de los montos y tipos de pago</span>
        </div>
      </div>

      <div class="pc-section">
        <div class="pc-field-grid pc-grid-4">
          <div class="pc-summary-card">
            <div class="pc-summary-icon">
              <i class="bi bi-cash-stack"></i>
            </div>
            <div class="pc-summary-content">
              <h4>Efectivo Neto</h4>
              <p class="pc-summary-amount" id="monto-efectivo">-</p>
              <small>Cobranzas - Compras</small>
            </div>
          </div>

          <div class="pc-summary-card">
            <div class="pc-summary-icon">
              <i class="bi bi-credit-card"></i>
            </div>
            <div class="pc-summary-content">
              <h4>Tarjeta</h4>
              <p class="pc-summary-amount" id="monto-tarjeta">-</p>
              <small>Cobranzas con tarjeta</small>
            </div>
          </div>

          <div class="pc-summary-card">
            <div class="pc-summary-icon">
              <i class="bi bi-bank"></i>
            </div>
            <div class="pc-summary-content">
              <h4>Transferencia</h4>
              <p class="pc-summary-amount" id="monto-transferencia">-</p>
              <small>Cobranzas por transferencia</small>
            </div>
          </div>

          <div class="pc-summary-card">
            <div class="pc-summary-icon">
              <i class="bi bi-receipt-cutoff"></i>
            </div>
            <div class="pc-summary-content">
              <h4>Compras Efectivo</h4>
              <p class="pc-summary-amount" id="monto-compra">-</p>
              <small>Gastos en efectivo</small>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Tipos de pago disponibles -->
    <section class="pc-card pc-form-card">
      <div class="pc-card-header">
        <div>
          <h2><i class="bi bi-credit-card-2-front"></i> Tipos de Pago Disponibles</h2>
          <span class="pc-card-subtitle">Métodos de pago configurados en el sistema</span>
        </div>
      </div>

      <div class="pc-section">
        <div class="pc-payment-types-grid" id="tipos-pago-container">
          <!-- Los tipos de pago se cargarán aquí dinámicamente -->
          <div class="pc-loading-message">
            <i class="bi bi-arrow-clockwise"></i>
            Cargando tipos de pago...
          </div>
        </div>
      </div>
    </section>

    <!-- Historial de operaciones -->
    <section class="pc-card pc-form-card">
      <div class="pc-card-header">
        <div>
          <h2><i class="bi bi-clock-history"></i> Historial de Operaciones</h2>
          <span class="pc-card-subtitle">Registro cronológico de eventos de la caja</span>
        </div>
      </div>

      <div class="pc-section">
        <div class="pc-timeline" id="historial-operaciones">
          <!-- El historial se cargará aquí dinámicamente -->
        </div>
      </div>
    </section>

    <!-- Cobranzas realizadas -->
    <section class="pc-card pc-form-card">
      <div class="pc-card-header">
        <div>
          <h2><i class="bi bi-receipt"></i> Cobranzas Realizadas</h2>
          <span class="pc-card-subtitle">Listado completo de todas las cobranzas realizadas durante esta apertura</span>
        </div>
      </div>

      <div class="pc-section">
        <div id="cobranzas-container">
          <!-- Las cobranzas se cargarán aquí dinámicamente -->
          <div class="pc-loading-message">
            <i class="bi bi-arrow-clockwise"></i>
            Cargando cobranzas...
          </div>
        </div>
      </div>
    </section>
  </main>
</div>

<style>
  /* ===== Tema blanco general ===== */
  .pc-wrapper.pc-white-theme {
    --pc-bg: #ffffff;
    --pc-card-bg: #ffffff;
    --pc-primary: #2563eb;
    --pc-primary-soft: rgba(37, 99, 235, 0.06);
    --pc-primary-strong: #1d4ed8;
    --pc-success: #16a34a;
    --pc-success-strong: #15803d;
    --pc-secondary: #6b7280;
    --pc-border: #e5e7eb;
    --pc-radius-lg: 18px;
    --pc-radius-md: 12px;
    --pc-radius-pill: 999px;
    --pc-shadow-soft: 0 10px 30px rgba(15, 23, 42, 0.06);
    --pc-font-main: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;

    background: #f3f4f6;
    min-height: 100vh;
    padding: 24px;
    box-sizing: border-box;
    font-family: var(--pc-font-main);
    color: #0f172a;
  }

  /* ===== Header ===== */
  .pc-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    padding: 18px 22px;
    border-radius: var(--pc-radius-lg);
    background: #ffffff;
    color: #0f172a;
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
    margin-bottom: 20px;
  }

  .pc-header-left h1 {
    font-size: 1.75rem;
    margin: 8px 0;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .pc-header-left h1 i {
    font-size: 1.6rem;
    color: var(--pc-primary);
  }

  .pc-header-left p {
    margin: 0;
    font-size: 0.95rem;
    color: var(--pc-secondary);
  }

  .pc-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: var(--pc-radius-pill);
    background: #eff6ff;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    border: 1px solid #dbeafe;
    color: #1d4ed8;
  }

  .pc-header-right {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
  }

  /* ===== Botones ===== */
  .pc-btn {
    border: none;
    cursor: pointer;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 0.92rem;
    border-radius: var(--pc-radius-pill);
    padding: 9px 20px;
    transition: all 0.18s ease;
    white-space: nowrap;
  }

  .pc-btn i {
    font-size: 1rem;
  }

  .pc-btn-primary {
    background: #2563eb;
    color: #ffffff;
    font-weight: 600;
    box-shadow: 0 10px 22px rgba(37, 99, 235, 0.35);
  }

  .pc-btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 12px 30px rgba(37, 99, 235, 0.45);
    background: #1d4ed8;
  }

  .pc-btn-success {
    background: #16a34a;
    color: #ffffff;
    font-weight: 600;
    box-shadow: 0 10px 22px rgba(22, 163, 74, 0.35);
  }

  .pc-btn-success:hover {
    background: #15803d;
    box-shadow: 0 12px 30px rgba(22, 163, 74, 0.5);
    transform: translateY(-1px);
  }

  .pc-btn-info {
    background: #0891b2;
    color: #ffffff;
    font-weight: 600;
    box-shadow: 0 10px 22px rgba(8, 145, 178, 0.35);
  }

  .pc-btn-info:hover {
    background: #0e7490;
    box-shadow: 0 12px 30px rgba(8, 145, 178, 0.5);
    transform: translateY(-1px);
  }

  .pc-btn-outline {
    background: #ffffff;
    border: 1px solid var(--pc-secondary);
    color: var(--pc-secondary);
  }

  .pc-btn-outline:hover {
    background: var(--pc-secondary);
    color: #ffffff;
  }

  .pc-btn-ghost {
    background: transparent;
    color: var(--pc-secondary);
  }

  .pc-btn-ghost:hover {
    background: #f3f4f6;
    color: #111827;
  }

  /* ===== Layout principal ===== */
  .pc-main-single {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  /* ===== Tarjetas ===== */
  .pc-card {
    background: #ffffff;
    border-radius: var(--pc-radius-lg);
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
  }

  .pc-form-card {
    padding: 24px;
  }

  .pc-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-card-header h2 {
    margin: 0;
    font-size: 1.25rem;
    display: flex;
    align-items: center;
    gap: 8px;
    color: #0f172a;
  }

  .pc-card-header h2 i {
    color: var(--pc-primary);
  }

  .pc-card-subtitle {
    display: block;
    margin-top: 4px;
    font-size: 0.85rem;
    color: var(--pc-secondary);
  }

  /* ===== Secciones ===== */
  .pc-section {
    margin-bottom: 24px;
  }

  .pc-section:last-child {
    margin-bottom: 0;
  }

  /* ===== Campos ===== */
  .pc-field-grid {
    display: grid;
    gap: 16px;
  }

  .pc-grid-3 {
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  }

  .pc-grid-4 {
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  }

  .pc-field-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .pc-field-full {
    grid-column: 1 / -1;
  }

  .pc-field-group label {
    font-size: 0.85rem;
    font-weight: 600;
    color: #111827;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .pc-field-group label i {
    font-size: 0.9rem;
    color: var(--pc-primary);
  }

  /* ===== Campos de solo lectura ===== */
  .pc-readonly-field {
    padding: 10px 12px;
    border-radius: var(--pc-radius-md);
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    font-size: 0.9rem;
    color: #111827;
    min-height: 40px;
    display: flex;
    align-items: center;
  }

  .pc-readonly-textarea {
    padding: 12px 16px;
    border-radius: var(--pc-radius-md);
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    font-size: 0.9rem;
    color: #111827;
    min-height: 120px;
    line-height: 1.5;
    white-space: pre-wrap;
    word-wrap: break-word;
  }

  /* ===== Tarjetas de resumen ===== */
  .pc-summary-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    border-radius: var(--pc-radius-md);
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border: 1px solid #e2e8f0;
    transition: transform 0.2s ease;
  }

  .pc-summary-card:hover {
    transform: translateY(-2px);
  }

  .pc-summary-icon {
    width: 48px;
    height: 48px;
    border-radius: var(--pc-radius-md);
    background: var(--pc-primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
  }

  .pc-summary-content h4 {
    margin: 0 0 4px 0;
    font-size: 0.9rem;
    font-weight: 600;
    color: #374151;
  }

  .pc-summary-amount {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--pc-primary);
  }

  .pc-summary-content small {
    color: #6b7280;
    font-size: 0.75rem;
  }

  /* ===== Timeline ===== */
  .pc-timeline {
    position: relative;
    padding-left: 40px;
  }

  .pc-timeline-item {
    position: relative;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-left: 2px solid #e5e7eb;
  }

  .pc-timeline-item:last-child {
    border-left: none;
  }

  .pc-timeline-marker {
    position: absolute;
    left: -11px;
    top: 0;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 3px solid #ffffff;
    background: var(--pc-primary);
    box-shadow: 0 0 0 3px #e5e7eb;
  }

  .pc-timeline-content {
    background: #f9fafb;
    padding: 16px;
    border-radius: var(--pc-radius-md);
    border: 1px solid #e5e7eb;
  }

  .pc-timeline-title {
    margin: 0 0 6px 0;
    font-size: 0.95rem;
    font-weight: 600;
    color: #111827;
  }

  .pc-timeline-text {
    margin: 0 0 6px 0;
    font-size: 0.85rem;
    color: #6b7280;
    line-height: 1.4;
  }

  .pc-timeline-meta {
    font-size: 0.75rem;
    color: #9ca3af;
  }

  /* ===== Responsivo ===== */
  @media (max-width: 768px) {
    .pc-wrapper.pc-white-theme {
      padding: 16px;
    }

    .pc-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 16px;
    }

    .pc-header-right {
      width: 100%;
      justify-content: space-between;
    }

    .pc-grid-3 {
      grid-template-columns: 1fr;
    }

    .pc-grid-4 {
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    }

    .pc-summary-card {
      flex-direction: column;
      text-align: center;
      gap: 8px;
    }

    .pc-timeline {
      padding-left: 20px;
    }

    .pc-timeline-marker {
      left: -10px;
      width: 16px;
      height: 16px;
    }
  }

  @media (max-width: 576px) {
    .pc-wrapper.pc-white-theme {
      padding: 12px;
    }

    .pc-header {
      padding: 14px;
    }

    .pc-header-left h1 {
      font-size: 1.4rem;
    }

    .pc-card {
      padding: 16px;
    }

    .pc-readonly-textarea {
      min-height: 100px;
      font-size: 0.85rem;
    }
  }

  /* ===== Tipos de Pago ===== */
  .pc-payment-types-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 16px;
  }

  .pc-payment-type-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-md);
    background: var(--pc-card-bg);
    transition: all 0.2s ease;
  }

  .pc-payment-type-card:hover {
    border-color: var(--pc-primary);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1);
  }

  .pc-payment-type-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--pc-primary-soft);
    color: var(--pc-primary);
    font-size: 1.2rem;
  }

  .pc-payment-type-content h5 {
    margin: 0 0 4px 0;
    font-size: 0.95rem;
    font-weight: 600;
    color: #0f172a;
  }

  .pc-payment-type-content small {
    color: var(--pc-secondary);
    font-size: 0.8rem;
  }

  .pc-loading-message {
    text-align: center;
    padding: 40px 20px;
    color: var(--pc-secondary);
    font-style: italic;
  }

  .pc-loading-message i {
    font-size: 2rem;
    margin-bottom: 12px;
    display: block;
    animation: spin 1s linear infinite;
  }

  @keyframes spin {
    from {
      transform: rotate(0deg);
    }

    to {
      transform: rotate(360deg);
    }
  }

  @media (max-width: 768px) {
    .pc-payment-types-grid {
      grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
      gap: 12px;
    }

    .pc-payment-type-card {
      padding: 12px;
      gap: 8px;
    }

    .pc-payment-type-icon {
      width: 32px;
      height: 32px;
      font-size: 1rem;
    }
  }

  /* ===== Sección de Cobranzas ===== */
  .pc-section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
  }

  .pc-section-header h4 {
    margin: 0;
    color: #0f172a;
    font-size: 1.1rem;
    font-weight: 600;
  }

  .pc-section-total {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .pc-empty-state {
    text-align: center;
    padding: 60px 20px;
    color: var(--pc-secondary);
  }

  .pc-empty-state i {
    font-size: 4rem;
    margin-bottom: 16px;
    display: block;
    color: #cbd5e1;
  }

  .pc-empty-state h5 {
    margin: 0 0 8px 0;
    color: #475569;
    font-size: 1.1rem;
  }

  .pc-empty-state p {
    margin: 0;
    color: var(--pc-secondary);
    font-size: 0.9rem;
  }

  /* Estilos para la tabla de cobranzas */
  .table-responsive {
    border-radius: var(--pc-radius-md);
    overflow: hidden;
    border: 1px solid var(--pc-border);
  }

  .table {
    margin-bottom: 0;
    border-collapse: separate;
    border-spacing: 0;
  }

  .table thead th {
    background: #f8fafc;
    border-bottom: 2px solid var(--pc-border);
    font-weight: 600;
    color: #374151;
    padding: 12px 16px;
    text-align: left;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .table tbody td {
    padding: 12px 16px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
  }

  .table tbody tr:hover {
    background: #f8fafc;
  }

  .table .text-end {
    text-align: right;
  }

  .table .badge {
    font-size: 0.75rem;
    padding: 4px 8px;
    border-radius: var(--pc-radius-pill);
  }

  .table .badge.bg-success {
    background: #dcfce7 !important;
    color: #166534 !important;
  }

  .table .badge.bg-warning {
    background: #fef3c7 !important;
    color: #92400e !important;
  }
</style>

<!-- Scripts necesarios -->
<script src="/jeferzon/vistas/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="/jeferzon/vistas/util.js"></script>
<script src="/jeferzon/vistas/caja_apertura_cierre.js"></script>

<script>
  // Función para cargar los tipos de pago
  function cargarTiposPago() {
    fetch('/jeferzon/controladores/caja_apertura_cierre.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: 'obtener_tipos_pago=1'
    })
      .then(response => response.text())
      .then(data => {
        // Verificar si la respuesta es HTML en lugar de JSON
        if (data.trim().startsWith('<')) {
          throw new Error('Received HTML response instead of JSON');
        }

        const container = document.getElementById('tipos-pago-container');

        if (data === '0') {
          container.innerHTML = `
                <div class="pc-loading-message">
                    <i class="bi bi-exclamation-triangle"></i>
                    No hay tipos de pago configurados
                </div>
            `;
          return;
        }

        try {
          const tiposPago = JSON.parse(data);
          let html = '';

          tiposPago.forEach(tipo => {
            const iconClass = getIconForTipoPago(tipo.descripcion);
            html += `
                    <div class="pc-payment-type-card">
                        <div class="pc-payment-type-icon">
                            <i class="${iconClass}"></i>
                        </div>
                        <div class="pc-payment-type-content">
                            <h5>${tipo.descripcion}</h5>
                            <small>ID: ${tipo.id_tipo_pago}</small>
                        </div>
                    </div>
                `;
          });

          container.innerHTML = html;
        } catch (e) {
          console.error('Error al parsear tipos de pago:', e);
          container.innerHTML = `
                <div class="pc-loading-message">
                    <i class="bi bi-exclamation-triangle"></i>
                    Error al cargar tipos de pago
                </div>
            `;
        }
      })
      .catch(error => {
        console.error('Error al cargar tipos de pago:', error);
        const container = document.getElementById('tipos-pago-container');
        container.innerHTML = `
            <div class="pc-loading-message">
                <i class="bi bi-exclamation-triangle"></i>
                Error de conexión
            </div>
        `;
      });
  }

  // Función auxiliar para obtener el ícono apropiado para cada tipo de pago
  function getIconForTipoPago(descripcion) {
    const desc = descripcion.toLowerCase();

    if (desc.includes('efectivo')) {
      return 'bi bi-cash-coin';
    } else if (desc.includes('tarjeta') || desc.includes('credito') || desc.includes('debito')) {
      return 'bi bi-credit-card';
    } else if (desc.includes('transferencia') || desc.includes('banco')) {
      return 'bi bi-bank';
    } else if (desc.includes('cheque')) {
      return 'bi bi-receipt';
    } else if (desc.includes('digital') || desc.includes('qr')) {
      return 'bi bi-qr-code';
    } else {
      return 'bi bi-wallet2';
    }
  }

  // Función para formatear fechas en formato dd-mm-yyyy hh:mm
  function formatearFecha(fechaStr) {
    if (!fechaStr) return '';
    const fecha = new Date(fechaStr);
    const dia = fecha.getDate().toString().padStart(2, '0');
    const mes = (fecha.getMonth() + 1).toString().padStart(2, '0');
    const anio = fecha.getFullYear();
    const hora = fecha.getHours().toString().padStart(2, '0');
    const minutos = fecha.getMinutes().toString().padStart(2, '0');
    return `${dia}-${mes}-${anio} ${hora}:${minutos}`;
  }

  // Función para formatear números con separadores de miles
  function formatearNumero(num) {
    return parseFloat(num || 0).toLocaleString('es-ES', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
  }

  // Función para cargar los datos de la apertura
  function cargarDatosApertura() {
    const id = obtenerIdDesdeURL();
    if (!id) {
      Swal.fire('Error', 'No se especificó el ID de la apertura', 'error');
      return;
    }

    // Mostrar loading
    Swal.fire({
      title: 'Cargando datos...',
      text: 'Por favor espere',
      allowOutsideClick: false,
      showConfirmButton: false,
      willOpen: () => {
        Swal.showLoading();
      }
    });

    // Obtener datos de la apertura
    fetch(`/jeferzon/controladores/caja_apertura_cierre.php?leer_uno=${id}`)
      .then(response => response.text())
      .then(data => {
        Swal.close();

        if (data === '0') {
          Swal.fire('Error', 'No se encontraron datos para esta apertura', 'error');
          return;
        }

        // Evitar parsear HTML o páginas completas
        if (data.trim().startsWith('<')) {
          console.error('Respuesta HTML inesperada al obtener apertura:', data);
          Swal.fire('Error', 'Respuesta inválida del servidor', 'error');
          return;
        }

        try {
          const item = JSON.parse(data);
          mostrarDatosEnInterfaz(item);
        } catch (e) {
          console.error('Error al parsear datos:', e);
          Swal.fire('Error', 'Error al procesar los datos', 'error');
        }
      })
      .catch(error => {
        Swal.close();
        console.error('Error al cargar datos:', error);
        Swal.fire('Error', 'Error al conectar con el servidor', 'error');
      });
  }

  // Función para mostrar los datos en la interfaz
  function mostrarDatosEnInterfaz(item) {



    // Información básica
    document.getElementById('detalle-id').textContent = item.id_apertura_cierre || 'N/A';
    document.getElementById('detalle-caja').textContent = item.caja || 'N/A';
    document.getElementById('detalle-estado').textContent = item.estado || 'N/A';
    document.getElementById('detalle-fecha-apertura').textContent = formatearFecha(item.fecha_apertura) || 'N/A';
    document.getElementById('detalle-fecha-cierre').textContent = formatearFecha(item.fecha_cierre) || 'No cerrada';
    document.getElementById('detalle-saldo-inicial').textContent = formatearMonto(item.saldo_inicial);

    // Saldo final y diferencia
    if (item.saldo_final) {
      document.getElementById('detalle-saldo-final').textContent = formatearMonto(item.saldo_final);
      const diferencia = parseFloat(item.saldo_final) - parseFloat(item.saldo_inicial);
      const diferenciaElement = document.getElementById('detalle-diferencia');
      diferenciaElement.textContent = formatearMonto(diferencia);
      diferenciaElement.className = diferencia >= 0 ? 'pc-readonly-field text-success' : 'pc-readonly-field text-danger';
    } else {
      document.getElementById('detalle-saldo-final').textContent = 'No cerrada';
      document.getElementById('detalle-diferencia').textContent = 'N/A';
    }

    // Observaciones
    const observacionElement = document.getElementById('detalle-observacion');
    if (item.observacion && item.observacion.trim()) {
      observacionElement.textContent = item.observacion;
    } else {
      observacionElement.innerHTML = '<em class="text-muted">Sin observaciones</em>';
    }

    // Resumen financiero - obtener datos reales de cobranzas por tipo de pago y compras en efectivo
    let saldoInicial = parseFloat(item.saldo_inicial) || 0;

    // Cargar totales de cobranzas por tipo de pago y compras en efectivo
    cargarResumenFinanciero(item.id_apertura_cierre);

    // Timeline
    const timelineElement = document.getElementById('historial-operaciones');
    let timelineHTML = `
        <div class="pc-timeline-item">
            <div class="pc-timeline-marker pc-timeline-success"></div>
            <div class="pc-timeline-content">
                <h4>Apertura de Caja</h4>
                <p>Caja abierta con saldo inicial de $${formatearMonto(item.saldo_inicial)}</p>
                <small>${formatearFecha(item.fecha_apertura)}</small>
            </div>
        </div>
    `;

    if (item.estado === 'CERRADA') {
      timelineHTML += `
            <div class="pc-timeline-item">
                <div class="pc-timeline-marker pc-timeline-danger"></div>
                <div class="pc-timeline-content">
                    <h4>Cierre de Caja</h4>
                    <p>Caja cerrada con saldo final de $${formatearMonto(item.saldo_final)}</p>
                    <small>${formatearFecha(item.fecha_cierre)}</small>
                </div>
            </div>
        `;
    } else {
      timelineHTML += `
            <div class="pc-timeline-item">
                <div class="pc-timeline-marker pc-timeline-primary"></div>
                <div class="pc-timeline-content">
                    <h4>Caja Activa</h4>
                    <p>La caja está actualmente abierta y operativa</p>
                    <small>En curso</small>
                </div>
            </div>
        `;
    }

    timelineElement.innerHTML = timelineHTML;

    // Actualizar el título con el ID
    document.querySelector('.pc-header-left h1').innerHTML =
      `<i class="bi bi-eye"></i> Detalles de Apertura/Cierre de Caja #${item.id_apertura_cierre}`;

    // Cargar cobranzas realizadas durante esta apertura
    cargarCobranzasDetalles(item.id_apertura_cierre);
  }

  // Función para formatear números con separadores de miles
  function formatearNumero(num) {
    return parseFloat(num || 0).toLocaleString('es-ES', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
  }

  // Función para cargar las cobranzas realizadas durante la apertura
  function cargarCobranzasDetalles(idApertura) {
    const container = document.getElementById('cobranzas-container');

    // Mostrar loading
    container.innerHTML = `
      <div class="pc-loading-message">
        <i class="bi bi-arrow-clockwise"></i>
        Cargando cobranzas...
      </div>
    `;

    // Hacer la llamada AJAX al backend
    fetch('/jeferzon/controladores/caja_apertura_cierre.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: `cobranzas_detalle=${idApertura}`
    })
      .then(response => response.text())
      .then(data => {
        if (data === '0' || !data.trim()) {
          container.innerHTML = `
            <div class="pc-empty-state">
              <i class="bi bi-receipt"></i>
              <h5>No hay cobranzas registradas</h5>
              <p>No se encontraron cobranzas realizadas durante esta apertura de caja.</p>
            </div>
          `;
          return;
        }

        // Evitar parsear HTML o páginas completas
        if (data.trim().startsWith('<')) {
          console.error('Respuesta HTML inesperada al obtener cobranzas:', data);
          container.innerHTML = `
            <div class="pc-empty-state">
              <i class="bi bi-exclamation-triangle"></i>
              <h5>Error al cargar cobranzas</h5>
              <p>Respuesta inválida del servidor.</p>
            </div>
          `;
          return;
        }

        try {
          const cobranzas = JSON.parse(data);
          let totalCobranzas = 0;
          
          // Calcular totales por tipo de pago desde los datos de cobranzas
          let cobranzasPorTipo = {
            'EFECTIVO': 0,
            'TARJETA': 0,
            'TRANSFERENCIA': 0,
            'CHEQUE': 0
          };
          
          let html = `
            <div class="pc-section-header">
              <h4>Cobranzas Realizadas (${cobranzas.length})</h4>
              <div class="pc-section-total">
                <strong>Total: $<span id="total-cobranzas">0</span></strong>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Factura</th>
                    <th>Cliente</th>
                    <th class="text-end">Monto</th>
                    <th>Tipo Pago</th>
                    <th>Referencia</th>
                    <th>Estado</th>
                  </tr>
                </thead>
                <tbody>
          `;

          cobranzas.forEach(cobranza => {
            const monto = parseFloat(cobranza.monto_cobrado || 0);
            totalCobranzas += monto;
            
            // Sumar a los totales por tipo de pago
            if (cobranzasPorTipo.hasOwnProperty(cobranza.tipo_pago)) {
              cobranzasPorTipo[cobranza.tipo_pago] += monto;
            }

            const estadoClass = cobranza.estado === 'COMPLETADO' ? 'bg-success' : 'bg-warning';
            const estadoText = cobranza.estado === 'COMPLETADO' ? 'Completado' : 'Pendiente';

            html += `
              <tr>
                <td>${cobranza.id_cobranza}</td>
                <td>${formatearFecha(cobranza.fecha_cobranza)}</td>
                <td>${cobranza.numero_factura || 'N/A'}</td>
                <td>${cobranza.cliente || 'N/A'}</td>
                <td class="text-end">$${formatearNumero(monto)}</td>
                <td>${cobranza.tipo_pago || 'N/A'}</td>
                <td>${cobranza.referencia || '-'}</td>
                <td><span class="badge ${estadoClass}">${estadoText}</span></td>
              </tr>
            `;
          });

          html += `
                </tbody>
              </table>
            </div>
          `;

          container.innerHTML = html;
          document.getElementById('total-cobranzas').textContent = formatearNumero(totalCobranzas);
          
          // Actualizar el resumen financiero con los totales calculados desde cobranzas
          actualizarResumenFinanciero(cobranzasPorTipo, idApertura);

        } catch (e) {
          console.error('Error al parsear cobranzas:', e);
          container.innerHTML = `
            <div class="pc-empty-state">
              <i class="bi bi-exclamation-triangle"></i>
              <h5>Error al cargar cobranzas</h5>
              <p>Hubo un problema al procesar los datos de cobranzas.</p>
            </div>
          `;
        }
      })
      .catch(error => {
        console.error('Error al cargar cobranzas:', error);
        container.innerHTML = `
          <div class="pc-empty-state">
            <i class="bi bi-exclamation-triangle"></i>
            <h5>Error de conexión</h5>
            <p>No se pudo conectar con el servidor para cargar las cobranzas.</p>
          </div>
        `;
      });
  }

  // Función para actualizar el resumen financiero con datos obtenidos de cobranzas
  function actualizarResumenFinanciero(cobranzasPorTipo, idApertura) {
    // Obtener compras en efectivo
    fetch('/jeferzon/controladores/caja_apertura_cierre.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: 'compras_totales=' + idApertura
    })
      .then(response => response.text())
      .then(data => {
        let totalComprasEfectivo = 0;

        if (data && data !== '0') {
          if (data.trim().startsWith('<')) {
            console.error('Respuesta HTML inesperada al obtener compras (actualizarResumen):', data);
          } else {
            try {
              const comprasResult = JSON.parse(data);
              totalComprasEfectivo = parseFloat(comprasResult[0]?.total || 0);
            } catch (e) {
              console.error('Error al parsear datos de compras:', e);
            }
          }
        }
        
        // Calcular efectivo neto = cobranzas en efectivo - compras en efectivo
        const efectivoNeto = cobranzasPorTipo['EFECTIVO'] - totalComprasEfectivo;
        
        // Mostrar los totales en la interfaz
        document.getElementById('monto-efectivo').textContent = formatearNumero(efectivoNeto);
        document.getElementById('monto-tarjeta').textContent = formatearNumero(cobranzasPorTipo['TARJETA']);
        document.getElementById('monto-transferencia').textContent = formatearNumero(cobranzasPorTipo['TRANSFERENCIA']);
        document.getElementById('monto-compra').textContent = formatearNumero(totalComprasEfectivo);
      })
      .catch(error => {
        console.error('Error al cargar compras:', error);
        // Mostrar los totales de cobranzas aunque falle el de compras
        document.getElementById('monto-efectivo').textContent = formatearNumero(cobranzasPorTipo['EFECTIVO']);
        document.getElementById('monto-tarjeta').textContent = formatearNumero(cobranzasPorTipo['TARJETA']);
        document.getElementById('monto-transferencia').textContent = formatearNumero(cobranzasPorTipo['TRANSFERENCIA']);
        document.getElementById('monto-compra').textContent = '0';
      });
  }

  // Función para cargar el resumen financiero (cobranzas por tipo de pago y compras en efectivo)
  function cargarResumenFinanciero(idApertura) {
    let totalComprasEfectivo = 0;
    let cobranzasPorTipo = {
      'EFECTIVO': 0,
      'TARJETA': 0,
      'TRANSFERENCIA': 0,
      'CHEQUE': 0
    };

    // Primero obtener compras en efectivo
    fetch('/jeferzon/controladores/caja_apertura_cierre.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: 'compras_totales=' + idApertura
    })
      .then(response => response.text())
      .then(data => {
        if (data && data !== '0') {
          if (data.trim().startsWith('<')) {
            console.error('Respuesta HTML inesperada al obtener compras:', data);
          } else {
            try {
              const comprasResult = JSON.parse(data);
              totalComprasEfectivo = parseFloat(comprasResult[0]?.total || 0);
            } catch (e) {
              console.error('Error al parsear datos de compras:', e);
            }
          }
        }
        // Mostrar total de compras en efectivo
        document.getElementById('monto-compra').textContent = formatearNumero(totalComprasEfectivo);

        // Luego obtener cobranzas por tipo de pago
        return fetch('/jeferzon/controladores/caja_apertura_cierre.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: 'cobranzas_totales_por_tipo=' + idApertura
        });
      })
      .then(response => response.text())
      .then(data => {
        if (data && data !== '0') {
          try {
            const cobranzasResult = JSON.parse(data);
            cobranzasResult.forEach(item => {
              if (cobranzasPorTipo.hasOwnProperty(item.tipo_pago)) {
                cobranzasPorTipo[item.tipo_pago] = parseFloat(item.total || 0);
              }
            });
          } catch (e) {
            console.error('Error al parsear datos de cobranzas por tipo:', e);
          }
        }

        // Calcular efectivo neto = cobranzas en efectivo - compras en efectivo
        const efectivoNeto = cobranzasPorTipo['EFECTIVO'] - totalComprasEfectivo;
        
        // Mostrar los totales en la interfaz
        document.getElementById('monto-efectivo').textContent = formatearNumero(efectivoNeto);
        document.getElementById('monto-tarjeta').textContent = formatearNumero(cobranzasPorTipo['TARJETA']);
        document.getElementById('monto-transferencia').textContent = formatearNumero(cobranzasPorTipo['TRANSFERENCIA']);
      })
      .catch(error => {
        console.error('Error al cargar resumen financiero:', error);
        document.getElementById('monto-efectivo').textContent = '0';
        document.getElementById('monto-tarjeta').textContent = '0';
        document.getElementById('monto-transferencia').textContent = '0';
        document.getElementById('monto-compra').textContent = '0';
      });
  }

  // Función para volver a la lista
  function mostrarListaAperturaCierre() {
    window.location.href = 'listar.php';
  }

  // Función para imprimir
  function imprimirAperturaCierre() {
    const id = obtenerIdDesdeURL();
    if (id) {
      // Abrir en nueva ventana para imprimir
      window.open(`/jeferzon/controladores/caja_apertura_cierre.php?imprimir=${id}`, '_blank');
    } else {
      Swal.fire('Error', 'No se puede imprimir sin ID de apertura', 'error');
    }
  }

  // Inicializar cuando se carga la página
  document.addEventListener('DOMContentLoaded', function () {
    cargarDatosApertura();
    cargarTiposPago();
  });
</script>