<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado principal -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Servicios</span>
      <h1>
        <i class="bi bi-plus-circle"></i>
        Agregar Presupuesto de Servicio
      </h1>
      <p>Registra un nuevo presupuesto para un diagnóstico realizado.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-outline" onclick="mostrarListaPresupuesto(); return false;">
        <i class="bi bi-arrow-left"></i>
        Volver
      </button>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="pc-main-single">
    <!-- Formulario de presupuesto -->
    <section class="pc-form-card">
      <div class="pc-form-header">
        <h2><i class="bi bi-clipboard-check"></i> Información del Presupuesto</h2>
        <span class="pc-form-subtitle">Completa los detalles del presupuesto</span>
      </div>

      <div class="pc-form-body">
        <div class="pc-form-row">
          <div class="pc-field-group">
            <label for="diagnostico">
              <i class="bi bi-search"></i>
              Diagnóstico
            </label>
            <select id="diagnostico" required>
              <option value="0">Seleccionar Diagnóstico</option>
            </select>
          </div>

          <div class="pc-field-group">
            <label for="fecha">
              <i class="bi bi-calendar-event"></i>
              Fecha del Presupuesto
            </label>
            <input type="date" id="fecha" required readonly>
          </div>
        </div>

        <div class="row">
    <div class="col-md-6">
        <div class="pc-field-group">
            <label for="condicion">
                <i class="bi bi-file-text"></i>
                Condición
            </label>
            <select class="form-control" id="condicion">
                <option value="CONTADO">CONTADO</option>
                <option value="CREDITO">CREDITO</option>
            </select>
        </div>
    </div>

    <div class="col-md-6">
        <div class="pc-field-group">
            <label for="fecha_venci">
                <i class="bi bi-calendar-x"></i>
                Fecha de Vencimiento
            </label>
            <input type="date" class="form-control" id="fecha_venci" required min="<?php echo date('Y-m-d'); ?>">
        </div>
    </div>
</div>


        <!-- Panel informativo de diagnóstico -->
        <div id="panel-diagnostico" class="pc-info-panel" style="display: none;">
          <h3><i class="bi bi-info-circle"></i> Detalles del Diagnóstico</h3>
          <div class="pc-info-content">
            <div class="pc-info-item">
              <strong>Cliente:</strong> <span id="info-cliente"></span>
            </div>
            <div class="pc-info-item">
              <strong>Equipo:</strong> <span id="info-equipo"></span>
            </div>
            <div class="pc-info-item">
              <strong>Fecha de Diagnóstico:</strong> <span id="info-fecha"></span>
            </div>
            <div class="pc-info-item">
              <strong>Descripción:</strong> <span id="info-descripcion"></span>
            </div>
          </div>
        </div>

        <!-- Detalles del presupuesto -->
        <div class="pc-details-section">
          <h3><i class="bi bi-list-check"></i> Detalles del Presupuesto</h3>
          <div class="pc-details-form">
            <div class="pc-form-row">
              <div class="pc-field-group">
                <label for="reparacion">
                  <i class="bi bi-wrench"></i>
                  Reparación
                </label>
                <select id="reparacion">
                  <option value="0">Seleccionar Reparación</option>
                </select>
              </div>
              <div class="pc-field-group">
                <label for="precio_unitario">
                  <i class="bi bi-cash"></i>
                  Precio Unitario
                </label>
                <div class="input-with-button">
                  <input type="number" id="precio_unitario" step="1" placeholder="0">
                  <button class="pc-btn pc-btn-primary pc-btn-small" onclick="agregarDetallePresupuesto(); return false;">
                    <i class="bi bi-plus"></i>
                    Agregar
                  </button>
                </div>
              </div>
            </div>
          </div>

          <div class="pc-details-table">
            <table class="pc-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Reparación</th>
                  <th>Precio Unitario</th>
                  <th>Sub Total</th>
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
              <strong>Total Estimado:</strong> <span id="total_estimado">0.00</span>
            </div>
          </div>
        </div>
      </div>

      <div class="pc-form-footer">
        <button class="pc-btn pc-btn-ghost" onclick="mostrarListaPresupuesto(); return false;">
          <i class="bi bi-x"></i>
          Cancelar
        </button>
        <button class="pc-btn pc-btn-primary" onclick="guardarPresupuesto(); return false;">
          <i class="bi bi-check"></i>
          Guardar Presupuesto
        </button>
      </div>
    </section>
  </main>
</div>

<style>
  /* ===== Tema blanco general ===== */
  .pc-wrapper.pc-white-theme {
    --pc-bg: #ffffff;
    --pc-text: #111827;
    --pc-text-secondary: #6b7280;
    --pc-border: #d1d5db;
    --pc-border-hover: #9ca3af;
    --pc-primary: #2563eb;
    --pc-primary-hover: #1d4ed8;
    --pc-ghost: #f3f4f6;
    --pc-ghost-hover: #e5e7eb;
    --pc-success: #10b981;
    --pc-warning: #f59e0b;
    --pc-error: #ef4444;
  }

  .pc-wrapper {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: var(--pc-bg);
    color: var(--pc-text);
    min-height: 100vh;
  }

  /* ===== Header ===== */
  .pc-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 24px 32px;
    border-bottom: 1px solid var(--pc-border);
    background: var(--pc-bg);
  }

  .pc-header-left h1 {
    font-size: 28px;
    font-weight: 700;
    margin: 0 0 4px;
    color: var(--pc-text);
  }

  .pc-header-left p {
    margin: 0;
    color: var(--pc-text-secondary);
    font-size: 14px;
  }

  .pc-pill {
    display: inline-block;
    padding: 4px 12px;
    background: var(--pc-primary);
    color: white;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 8px;
  }

  .pc-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
  }

  .pc-btn-primary {
    background: var(--pc-primary);
    color: white;
  }

  .pc-btn-primary:hover {
    background: var(--pc-primary-hover);
  }

  .pc-btn-outline {
    background: transparent;
    color: var(--pc-primary);
    border: 1px solid var(--pc-primary);
  }

  .pc-btn-outline:hover {
    background: var(--pc-primary);
    color: white;
  }

  .pc-btn-ghost {
    background: var(--pc-ghost);
    color: var(--pc-text);
  }

  .pc-btn-ghost:hover {
    background: var(--pc-ghost-hover);
  }

  /* ===== Main ===== */
  .pc-main-single {
    padding: 32px;
    max-width: 1200px;
    margin: 0 auto;
  }

  /* ===== Form Card ===== */
  .pc-form-card {
    background: var(--pc-bg);
    border: 1px solid var(--pc-border);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
  }

  .pc-form-header {
    padding: 24px 32px;
    border-bottom: 1px solid var(--pc-border);
    background: var(--pc-ghost);
  }

  .pc-form-header h2 {
    font-size: 20px;
    font-weight: 600;
    margin: 0 0 4px;
    color: var(--pc-text);
  }

  .pc-form-subtitle {
    color: var(--pc-text-secondary);
    font-size: 14px;
  }

  .pc-form-body {
    padding: 32px;
  }

  .pc-form-row {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 24px;
    margin-bottom: 24px;
  }

  .pc-field-group {
    display: flex;
    flex-direction: column;
  }

  .pc-field-group label {
    font-size: 14px;
    font-weight: 500;
    color: var(--pc-text);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-field-group input,
  .pc-field-group select,
  .pc-field-group textarea {
    padding: 12px 16px;
    border: 1px solid var(--pc-border);
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.2s ease;
  }

  .pc-field-group input:focus,
  .pc-field-group select:focus,
  .pc-field-group textarea:focus {
    outline: none;
    border-color: var(--pc-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
  }

  .pc-field-group textarea {
    resize: vertical;
    min-height: 80px;
  }

  .pc-field-actions {
    justify-content: flex-end;
    flex-direction: row !important;
  }

  .input-with-button {
    display: flex;
    gap: 8px;
    align-items: flex-end;
  }

  .input-with-button input {
    flex: 1;
  }

  .pc-btn-small {
    padding: 8px 12px;
    font-size: 13px;
  }

  /* ===== Info Panel ===== */
  .pc-info-panel {
    background: var(--pc-ghost);
    border: 1px solid var(--pc-border);
    border-radius: 8px;
    padding: 16px;
    margin-top: 16px;
  }

  .pc-info-panel h3 {
    font-size: 16px;
    font-weight: 600;
    margin: 0 0 12px;
    color: var(--pc-text);
  }

  .pc-info-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
  }

  .pc-info-item {
    font-size: 14px;
    color: var(--pc-text-secondary);
  }

  .pc-info-item strong {
    color: var(--pc-text);
  }

  /* ===== Details Section ===== */
  .pc-details-section {
    margin-top: 32px;
    padding-top: 32px;
    border-top: 1px solid var(--pc-border);
  }

  .pc-details-section h3 {
    font-size: 18px;
    font-weight: 600;
    margin: 0 0 24px;
    color: var(--pc-text);
  }

  .pc-details-form {
    margin-bottom: 24px;
  }

  .pc-details-table {
    margin-bottom: 24px;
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
    padding: 12px 16px;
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
    padding: 16px;
    background: var(--pc-ghost);
    border-radius: 8px;
    margin-top: 16px;
  }

  .pc-total-item {
    font-size: 18px;
    font-weight: 600;
    color: var(--pc-text);
  }

  /* ===== Form Footer ===== */
  .pc-form-footer {
    padding: 24px 32px;
    border-top: 1px solid var(--pc-border);
    background: var(--pc-ghost);
    display: flex;
    justify-content: flex-end;
    gap: 12px;
  }

  /* ===== Responsive ===== */
  @media (max-width: 768px) {
    .pc-form-row {
      grid-template-columns: 1fr;
    }

    .pc-info-content {
      grid-template-columns: 1fr;
    }

    .pc-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 16px;
    }

    .pc-form-footer {
      flex-direction: column;
    }

    .pc-btn {
      width: 100%;
      justify-content: center;
    }
  }
</style>