<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado principal -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Servicios</span>
      <h1>
        <i class="bi bi-plus-circle"></i>
        Agregar Orden de Servicio
      </h1>
      <p>Registra una nueva orden de servicio basada en un presupuesto aprobado.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-outline" onclick="mostrarListaOrdenServicio(); return false;">
        <i class="bi bi-arrow-left"></i>
        Volver
      </button>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="pc-main-single">
    <section class="pc-card pc-form-card">
      <!-- Título interno -->
      <div class="pc-card-header">
        <div>
          <h2><i class="bi bi-clipboard-check"></i> Información de la Orden de Servicio</h2>
          <span class="pc-card-subtitle">
            Completa los detalles de la orden de servicio. Campos marcados con <span class="pc-required">*</span> son obligatorios.
          </span>
        </div>
      </div>

      <!-- Presupuesto y Fecha -->
      <div class="pc-section">
        <div class="pc-field-grid pc-grid-2">
          <div class="pc-field-group">
            <label for="presupuesto">
              <i class="bi bi-file-earmark-text"></i>
              Presupuesto Aprobado <span class="pc-required">*</span>
            </label>
            <select id="presupuesto" required onchange="cargarDetallesPresupuesto()">
              <option value="0">-- Seleccionar Presupuesto --</option>
            </select>
          </div>

          <div class="pc-field-group">
            <label for="fecha_orden">
              <i class="bi bi-calendar-event"></i>
              Fecha de la Orden <span class="pc-required">*</span>
            </label>
            <input type="date" id="fecha_orden" required readonly>
          </div>
        </div>
      </div>

      <!-- Información del Presupuesto -->
      <div class="pc-section">
        <!-- Panel informativo del presupuesto -->
        <div id="panel-presupuesto" class="pc-info-panel" style="display: none;">
          <h3><i class="bi bi-info-circle"></i> Detalles del Presupuesto</h3>
          <div class="pc-info-content">
            <div class="pc-info-item">
              <strong>Cliente:</strong> <span id="info-cliente"></span>
            </div>
            <div class="pc-info-item">
              <strong>Equipo:</strong> <span id="info-equipo"></span>
            </div>
            <div class="pc-info-item">
              <strong>Fecha del Presupuesto:</strong> <span id="info-fecha"></span>
            </div>
            <div class="pc-info-item">
              <strong>Condición:</strong> <span id="info-condicion"></span>
            </div>
            <div class="pc-info-item">
              <strong>Total Estimado:</strong> <span id="info-total"></span>
            </div>
            
          </div>
        </div>

        <!-- Panel de historial -->
        <div id="panel-historial" class="pc-info-panel" style="display: none;">
          <h3><i class="bi bi-clock-history"></i> Historial del Servicio</h3>
          <div class="pc-historial-content">
            <div class="pc-historial-item">
              <h4><i class="bi bi-receipt"></i> Recepción</h4>
              <div id="info-recepcion">
                <p><strong>Fecha de Recepción:</strong> <span id="info-fecha-recepcion"></span></p>
                <p><strong>Descripción:</strong> <span id="info-descripcion-recepcion"></span></p>
              </div>
            </div>
            <div class="pc-historial-item">
              <h4><i class="bi bi-search"></i> Diagnóstico</h4>
              <div id="info-diagnostico">
                <p><strong>Fecha de Diagnóstico:</strong> <span id="info-fecha-diagnostico"></span></p>
              </div>
              <div class="info-diagnostico">
              <strong>Descripción del Diagnóstico:</strong> <span id="info-descripcion-diagnostico"></span>
            </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Sección para Agregar Reparaciones -->
      <div class="pc-section pc-section-split">
        <div class="pc-section-header">
          <h3><i class="bi bi-plus-circle"></i> Agregar reparaciones a la orden</h3>
          <span>Selecciona reparación, cantidad y precio para agregar a la orden.</span>
        </div>

        <div class="pc-field-grid pc-grid-3">
          <div class="pc-field-group">
            <label for="reparacion">
              <i class="bi bi-wrench"></i>
              Reparación <span class="pc-required">*</span>
            </label>
            <select id="reparacion">
              <option value="0">-- Seleccionar Reparación --</option>
            </select>
          </div>
          <div class="pc-field-group">
            <label for="cantidad">
              <i class="bi bi-hash"></i>
              Cantidad <span class="pc-required">*</span>
            </label>
            <input type="number" id="cantidad" min="1" value="1" step="1">
          </div>
          <div class="pc-field-group pc-field-button">
            <label for="precio">
              <i class="bi bi-cash"></i>
              Precio Unitario <span class="pc-required">*</span>
            </label>
            <div class="input-with-button">
              <input type="number" id="precio" step="1" placeholder="0">
              <button class="pc-btn pc-btn-primary pc-btn-full" onclick="agregarDetalleOrdenServicio(); return false;">
                <i class="bi bi-plus"></i>
                Agregar
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Detalle de la Orden de Servicio -->
      <div class="pc-section">
        <div class="pc-section-header pc-section-header-inline">
          <div>
            <h3><i class="bi bi-list-check"></i> Detalle de la orden de servicio</h3>
            <span>Verifica las reparaciones agregadas antes de guardar.</span>
          </div>
        </div>

        <div class="pc-table-wrapper">
          <table class="pc-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Reparación</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Subtotal</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody id="detalle_tb">
              <!-- Filas generadas dinámicamente -->
            </tbody>
          </table>
        </div>

        <div class="pc-total-section">
          <div class="pc-total-item">
            <strong>Total de la Orden:</strong> <span id="total_orden">0.00</span>
          </div>
        </div>
      </div>
      </div>

      <div class="pc-form-footer">
        <button class="pc-btn pc-btn-ghost" onclick="mostrarListaOrdenServicio(); return false;">
          <i class="bi bi-x"></i>
          Cancelar
        </button>
        <button class="pc-btn pc-btn-primary" onclick="guardarOrdenServicio(); return false;">
          <i class="bi bi-check"></i>
          Guardar Orden de Servicio
        </button>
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
    display: flex;
    flex-direction: column;
    gap: 24px;
  }

  /* ===== Header blanco ===== */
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
  }

  .pc-header-left h1 {
    font-size: 1.65rem;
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
    padding: 9px 19px;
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

  .pc-btn-outline {
    background: #ffffff;
    border: 1px solid var(--pc-primary);
    color: var(--pc-primary);
  }

  .pc-btn-outline:hover {
    background: var(--pc-primary-soft);
  }

  .pc-btn-ghost {
    background: transparent;
    color: var(--pc-secondary);
  }

  .pc-btn-ghost:hover {
    background: #f3f4f6;
    color: #111827;
  }

  .pc-btn-small {
    padding: 6px 12px;
    font-size: 0.8rem;
  }

  /* ===== Layout principal ===== */
  .pc-main-single {
    max-width: 1400px;
    margin: 0 auto;
  }

  /* ===== Tarjeta de formulario ===== */
  .pc-form-card {
    background: var(--pc-card-bg);
    border-radius: var(--pc-radius-lg);
    padding: 24px;
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  .pc-form-header h2 {
    margin: 0;
    font-size: 1.25rem;
    display: flex;
    align-items: center;
    gap: 8px;
    color: #0f172a;
  }

  .pc-form-header h2 i {
    font-size: 1.2rem;
    color: var(--pc-primary);
  }

  .pc-form-subtitle {
    display: block;
    margin-top: 4px;
    font-size: 0.9rem;
    color: var(--pc-secondary);
  }

  .pc-form-body {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  .pc-form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
  }

  .pc-field-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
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

  .pc-field-group input,
  .pc-field-group select {
    border-radius: var(--pc-radius-md);
    border: 1px solid var(--pc-border);
    background: #ffffff;
    color: #111827;
    padding: 10px 12px;
    font-size: 0.9rem;
    outline: none;
    transition: all 0.16s ease;
  }

  .pc-field-group input::placeholder {
    color: #9ca3af;
  }

  .pc-field-group input:focus,
  .pc-field-group select:focus {
    border-color: var(--pc-primary);
    box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.35);
  }

  .input-with-button {
    display: flex;
    gap: 8px;
  }

  .input-with-button input {
    flex: 1;
  }

  /* ===== Panel informativo ===== */
  .pc-info-panel {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: var(--pc-radius-md);
    padding: 16px;
  }

  .pc-info-panel h3 {
    margin: 0 0 12px;
    font-size: 1rem;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .pc-info-panel h3 i {
    color: var(--pc-primary);
  }

  .pc-info-content {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 8px;
  }

  .pc-info-item {
    font-size: 0.85rem;
  }

  .pc-info-item strong {
    color: #374151;
  }

  /* ===== Sección de detalles ===== */
  .pc-details-section h3 {
    margin: 0 0 16px;
    font-size: 1.1rem;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .pc-details-section h3 i {
    color: var(--pc-primary);
  }

  .pc-details-form {
    margin-bottom: 20px;
  }

  .pc-details-table {
    margin-bottom: 16px;
    border-radius: var(--pc-radius-md);
    overflow: hidden;
    border: 1px solid #e5e7eb;
    background: #ffffff;
  }

  .pc-details-table .pc-table {
    margin: 0;
  }

  .pc-details-table .pc-table thead th {
    background: #f9fafb;
    font-size: 0.8rem;
  }

  .pc-details-table .pc-table tbody td {
    font-size: 0.85rem;
  }

  .pc-total-section {
    display: flex;
    justify-content: flex-end;
    padding: 16px;
    background: #f9fafb;
    border-radius: var(--pc-radius-md);
    border: 1px solid #e5e7eb;
  }

  .pc-total-item {
    font-size: 1.1rem;
    font-weight: 600;
    color: #0f172a;
  }

  .pc-form-footer {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
  }

  /* ===== Tabla ===== */
  .pc-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.87rem;
  }

  .pc-table thead th {
    text-align: left;
    padding: 12px 16px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    font-size: 0.75rem;
    color: #6b7280;
    border-bottom: 1px solid #e5e7eb;
    background: #f9fafb;
  }

  .pc-table tbody tr:nth-child(even) {
    background: #f9fafb;
  }

  .pc-table tbody tr:hover {
    background: #eff6ff;
  }

  .pc-table tbody td {
    padding: 12px 16px;
    border-bottom: 1px solid #e5e7eb;
    vertical-align: middle;
  }

  /* ===== Responsivo ===== */
  @media (max-width: 768px) {
    .pc-wrapper.pc-white-theme {
      padding: 16px;
    }

    .pc-header {
      flex-direction: column;
      align-items: flex-start;
    }

    .pc-header-right {
      width: 100%;
    }

    .pc-btn-primary {
      width: 100%;
      justify-content: center;
    }

    .pc-form-row {
      grid-template-columns: 1fr;
    }

    .pc-info-content {
      grid-template-columns: 1fr;
    }

    .pc-form-footer {
      flex-direction: column;
    }

    .pc-form-footer .pc-btn {
      width: 100%;
      justify-content: center;
    }
  }

  /* ===== Historial Panel ===== */
  .pc-historial-content {
    display: flex;
    flex-direction: column;
    gap: 16px;
  }

  .pc-historial-item {
    border: 1px solid var(--pc-border);
    border-radius: 8px;
    padding: 12px;
    background: var(--pc-ghost);
  }

  .pc-historial-item h4 {
    margin: 0 0 8px;
    color: var(--pc-text);
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-historial-item p {
    margin: 4px 0;
    font-size: 14px;
    color: var(--pc-text-secondary);
  }

  /* ===== Nuevas clases para estructura como recepción ===== */
  .pc-card {
    background: var(--pc-card-bg);
    border-radius: var(--pc-radius-lg);
    padding: 18px 20px 22px;
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
  }

  .pc-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 14px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e5e7eb;
    margin-bottom: 10px;
  }

  .pc-card-header h2 {
    margin: 0;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-card-header h2 i {
    color: var(--pc-primary);
  }

  .pc-card-subtitle {
    display: block;
    margin-top: 2px;
    font-size: 0.8rem;
    color: var(--pc-secondary);
  }

  .pc-required {
    color: #dc2626;
    font-weight: 700;
  }

  .pc-section {
    margin-top: 14px;
    padding-top: 8px;
  }

  .pc-section + .pc-section {
    border-top: 1px dashed #e5e7eb;
    margin-top: 18px;
    padding-top: 16px;
  }

  .pc-section-split {
    display: flex;
    flex-direction: column;
    gap: 16px;
  }

  .pc-section-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 14px;
  }

  .pc-section-header h3 {
    margin: 0;
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-section-header h3 i {
    color: var(--pc-primary);
  }

  .pc-section-header span {
    font-size: 0.8rem;
    color: var(--pc-secondary);
  }

  .pc-section-header-inline {
    margin-bottom: 12px;
  }

  .pc-field-grid {
    display: grid;
    gap: 16px;
  }

  .pc-grid-1 {
    grid-template-columns: 1fr;
  }

  .pc-grid-2 {
    grid-template-columns: repeat(2, 1fr);
  }

  .pc-grid-3 {
    grid-template-columns: repeat(3, 1fr);
  }

  .pc-grid-4 {
    grid-template-columns: repeat(4, 1fr);
  }

  .pc-field-button {
    display: flex;
    flex-direction: column;
  }

  .pc-btn-full {
    width: 100%;
  }

  .pc-table-wrapper {
    overflow-x: auto;
    margin-top: 12px;
  }

  .pc-table {
    width: 100%;
    border-collapse: collapse;
    border: 1px solid var(--pc-border);
    border-radius: 8px;
    overflow: hidden;
  }

  .pc-table th,
  .pc-table td {
    padding: 10px 12px;
    text-align: left;
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-table th {
    background: var(--pc-ghost);
    font-weight: 600;
    color: var(--pc-text);
  }

  .pc-table tbody tr:hover {
    background: var(--pc-ghost);
  }

  .pc-total-section {
    display: flex;
    justify-content: flex-end;
    padding: 12px 0;
    margin-top: 12px;
    border-top: 1px solid var(--pc-border);
  }

  .pc-total-item {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--pc-text);
  }

  /* ===== Responsive ===== */
  @media (max-width: 768px) {
    .pc-grid-2,
    .pc-grid-3,
    .pc-grid-4 {
      grid-template-columns: 1fr;
    }

    .pc-section-split {
      gap: 12px;
    }

    .pc-card-header {
      flex-direction: column;
      align-items: flex-start;
    }

    .pc-section-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 8px;
    }
  }
</style>