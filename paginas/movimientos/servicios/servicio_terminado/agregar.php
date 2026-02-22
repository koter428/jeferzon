<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado principal -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Servicios</span>
      <h1>
        <i class="bi bi-plus-circle"></i>
        Agregar Servicio Terminado
      </h1>
      <p>Registra un nuevo servicio terminado y entrega de equipo.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-outline" onclick="mostrarListaServicioTerminado(); return false;">
        <i class="bi bi-arrow-left"></i>
        Volver
      </button>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="pc-main-single">
    <!-- Formulario de servicio terminado -->
    <section class="pc-form-card">
      <div class="pc-form-header">
        <h2><i class="bi bi-clipboard-check"></i> Información del Servicio Terminado</h2>
        <span class="pc-form-subtitle">Completa los detalles del servicio terminado</span>
      </div>

      <div class="pc-form-body">
        <div class="pc-form-row">
          <div class="pc-field-group">
            <label for="orden_servicio">
              <i class="bi bi-receipt"></i>
              Orden de Servicio
            </label>
            <select id="orden_servicio" required>
              <option value="0">Seleccionar Orden de Servicio</option>
            </select>
          </div>

          <div class="pc-field-group">
            <label for="fecha">
              <i class="bi bi-calendar-event"></i>
              Fecha del Servicio Terminado
            </label>
            <input type="date" id="fecha" required readonly>
          </div>
        </div>

        <!-- Panel informativo de orden de servicio -->
        <div id="panel-orden" class="pc-info-panel" style="display: none;">
          <h3><i class="bi bi-info-circle"></i> Detalles de la Orden de Servicio</h3>
          <div class="pc-info-content">
            <div class="pc-info-item">
              <strong>Cliente:</strong> <span id="info-cliente"></span>
            </div>
            <div class="pc-info-item">
              <strong>Equipo:</strong> <span id="info-equipo"></span>
            </div>
            <div class="pc-info-item">
              <strong>Fecha de Orden:</strong> <span id="info-fecha-orden"></span>
            </div>
            <div class="pc-info-item">
              <strong>Fecha de Presupuesto:</strong> <span id="info-fecha-presupuesto"></span>
            </div>
            <div class="pc-info-item">
              <strong>Condición:</strong> <span id="info-condicion"></span>
            </div>
            <div class="pc-info-item">
              <strong>Total Estimado:</strong> <span id="info-total-estimado"></span>
            </div>
          </div>
        </div>

        <!-- Panel informativo de recepción -->
        <div id="panel-recepcion" class="pc-info-panel" style="display: none;">
          <h3><i class="bi bi-receipt"></i> Detalles de la Recepción</h3>
          <div class="pc-info-content">
            <div class="pc-info-item">
              <strong>Fecha de Recepción:</strong> <span id="info-fecha-recepcion"></span>
            </div>
            <div class="pc-info-item">
              <strong>Observación:</strong> <span id="info-observacion-recepcion"></span>
            </div>
          </div>
        </div>

        <!-- Panel informativo de diagnóstico -->
        <div id="panel-diagnostico" class="pc-info-panel" style="display: none;">
          <h3><i class="bi bi-search"></i> Detalles del Diagnóstico</h3>
          <div class="pc-info-content">
            <div class="pc-info-item">
              <strong>Fecha del Diagnóstico:</strong> <span id="info-fecha-diagnostico"></span>
            </div>
            <div class="pc-info-item">
              <strong>Descripción:</strong> <span id="info-descripcion-diagnostico"></span>
            </div>
          </div>
        </div>

        <div class="pc-field-group">
          <label for="observaciones">
            <i class="bi bi-textarea"></i>
            Observaciones del Servicio Terminado
          </label>
          <textarea id="observaciones" rows="3" placeholder="Describe las observaciones del servicio terminado..." required></textarea>
        </div>

        <!-- Detalles de reparaciones del presupuesto -->
        <div class="pc-details-section">
          <h3><i class="bi bi-tools"></i> Reparaciones del Presupuesto</h3>
          <div class="pc-details-table">
            <table class="pc-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Reparación</th>
                  <th>Cantidad</th>
                  <th>Precio Unitario</th>
                  <th>Subtotal</th>
                </tr>
              </thead>
              <tbody id="reparaciones_tb">
                <!-- Filas generadas dinámicamente -->
              </tbody>
            </table>
          </div>
          
          <!-- Campo Total -->
          <div class="pc-total-section">
            <div class="pc-total-row">
              <span class="pc-total-label">Total del Servicio:</span>
              <span class="pc-total-value" id="total_servicio">0.00</span>
            </div>
          </div>
        </div>

        <!-- Detalles de insumos utilizados -->
        <div class="pc-details-section">
          <h3><i class="bi bi-box-seam"></i> Insumos Utilizados</h3>
          <div class="pc-details-table">
            <table class="pc-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Artículo</th>
                  <th>Depósito</th>
                  <th>Cantidad</th>
                </tr>
              </thead>
              <tbody id="insumos_tb">
                <!-- Filas generadas dinámicamente -->
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="pc-form-footer">
        <button class="pc-btn pc-btn-ghost" onclick="mostrarListaServicioTerminado(); return false;">
          <i class="bi bi-x"></i>
          Cancelar
        </button>
        <button class="pc-btn pc-btn-primary" onclick="guardarServicioTerminado(); return false;">
          <i class="bi bi-check"></i>
          Guardar Servicio Terminado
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
    font-size: 0.9rem;
    color: var(--pc-secondary);
  }

  .pc-header-right {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .pc-pill {
    display: inline-block;
    padding: 4px 12px;
    border-radius: var(--pc-radius-pill);
    background: var(--pc-primary-soft);
    color: var(--pc-primary);
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .pc-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: var(--pc-radius-md);
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .pc-btn-primary {
    background: var(--pc-primary);
    color: #ffffff;
  }

  .pc-btn-primary:hover {
    background: var(--pc-primary-strong);
  }

  .pc-btn-outline {
    background: transparent;
    color: var(--pc-primary);
    border: 1px solid var(--pc-primary);
  }

  .pc-btn-outline:hover {
    background: var(--pc-primary);
    color: #ffffff;
  }

  .pc-btn-ghost {
    background: transparent;
    color: var(--pc-secondary);
    border: 1px solid var(--pc-border);
  }

  .pc-btn-ghost:hover {
    background: var(--pc-border);
  }

  /* ===== Main layout ===== */
  .pc-main-single {
    flex: 1;
  }

  /* ===== Form ===== */
  .pc-form-card {
    display: flex;
    flex-direction: column;
    gap: 24px;
    padding: 24px;
    border-radius: var(--pc-radius-lg);
    background: var(--pc-card-bg);
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
  }

  .pc-form-header h2 {
    font-size: 1.25rem;
    margin: 0 0 4px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-form-header h2 i {
    color: var(--pc-primary);
  }

  .pc-form-subtitle {
    font-size: 0.875rem;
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
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .pc-field-group input,
  .pc-field-group select,
  .pc-field-group textarea {
    padding: 8px 12px;
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-md);
    font-size: 0.875rem;
    background: #ffffff;
    color: #0f172a;
  }

  .pc-field-group input:focus,
  .pc-field-group select:focus,
  .pc-field-group textarea:focus {
    outline: none;
    border-color: var(--pc-primary);
    box-shadow: 0 0 0 3px var(--pc-primary-soft);
  }

  .pc-field-actions {
    display: flex;
    align-items: end;
  }

  .pc-info-panel {
    padding: 16px;
    border-radius: var(--pc-radius-md);
    background: #f0f9ff;
    border: 1px solid #0ea5e9;
  }

  .pc-info-panel h3 {
    font-size: 1rem;
    margin: 0 0 12px;
    color: #0ea5e9;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .pc-info-content {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 8px;
  }

  .pc-info-item {
    font-size: 0.875rem;
    color: #374151;
  }

  .pc-details-section h3 {
    font-size: 1.125rem;
    margin: 0 0 16px;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-details-section h3 i {
    color: var(--pc-primary);
  }

  .pc-details-form {
    margin-bottom: 20px;
  }

  .pc-details-table {
    overflow-x: auto;
    border-radius: var(--pc-radius-md);
    border: 1px solid var(--pc-border);
  }

  .pc-details-table .pc-table {
    margin: 0;
  }

  .pc-form-footer {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    padding-top: 20px;
    border-top: 1px solid var(--pc-border);
  }

  /* ===== Table ===== */
  .pc-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.875rem;
  }

  .pc-table thead th {
    padding: 12px 16px;
    text-align: left;
    font-weight: 600;
    color: #374151;
    background: #f9fafb;
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-table tbody td {
    padding: 12px 16px;
    border-bottom: 1px solid var(--pc-border);
    color: #0f172a;
  }

  .pc-table tbody tr:hover {
    background: #f9fafb;
  }

  /* ===== Campo Total ===== */
  .pc-total-section {
    margin-top: 16px;
    padding: 16px;
    background: #f9fafb;
    border-radius: var(--pc-radius-md);
    border: 1px solid var(--pc-border);
  }

  .pc-total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 1.1rem;
    font-weight: 600;
  }

  .pc-total-label {
    color: #374151;
  }

  .pc-total-value {
    color: var(--pc-primary);
    font-size: 1.2rem;
  }

  /* ===== Responsive ===== */
  @media (max-width: 768px) {
    .pc-form-row {
      grid-template-columns: 1fr;
    }

    .pc-info-content {
      grid-template-columns: 1fr;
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