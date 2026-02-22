<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Servicios</span>
      <h1>
        <i class="bi bi-tools"></i>
        Nuevo Registro de Insumos Utilizados
      </h1>
      <p>Completa los datos para registrar insumos utilizados en una orden de servicio.</p>
    </div>
    <div class="pc-header-right">
      <button
        type="button"
        class="pc-btn pc-btn-ghost"
        onclick="mostrarListaInsumosUtilizado(); return false;">
        <i class="bi bi-arrow-left"></i>
        Volver a la lista
      </button>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="pc-main-single">
    <section class="pc-card pc-form-card">
      <!-- Título interno -->
      <div class="pc-card-header">
        <div>
          <h2><i class="bi bi-file-earmark-text"></i> Datos generales del registro</h2>
          <span class="pc-card-subtitle">
            Campos marcados con <span class="pc-required">*</span> son obligatorios.
          </span>
        </div>
      </div>

      <!-- Fecha, Orden Servicio, Estado -->
      <div class="pc-section">
        <div class="pc-field-grid pc-grid-3">
          <div class="pc-field-group">
            <label for="fecha">
              <i class="bi bi-calendar-event"></i>
              Fecha <span class="pc-required">*</span>
            </label>
            <input type="date" id="fecha" required />
          </div>

          <div class="pc-field-group">
            <label for="orden_servicio">
              <i class="bi bi-wrench"></i>
              Orden de Servicio <span class="pc-required">*</span>
            </label>
            <select id="orden_servicio" required>
              <option value="0">-- Seleccione una orden --</option>
              <!-- Opciones dinámicas -->
            </select>
          </div>

          <div class="pc-field-group">
            <label for="estado">
              <i class="bi bi-flag"></i>
              Estado <span class="pc-required">*</span>
            </label>
            <select id="estado" required>
              <!-- <option value="">-- Seleccione estado --</option> -->
              <option value="ACTIVO">ACTIVO</option>
              <option value="UTILIZADO">UTILIZADO</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Información de la Orden de Servicio -->
      <div class="pc-section">
        <!-- Panel informativo de la orden de servicio -->
        <div id="panel-orden-servicio" class="pc-info-panel" style="display: none;">
          <h3><i class="bi bi-info-circle"></i> Detalles de la Orden de Servicio</h3>
          <div class="pc-info-content">
            <div class="pc-info-item">
              <strong>Cliente:</strong> <span id="info-cliente-orden"></span>
            </div>
            <div class="pc-info-item">
              <strong>Equipo:</strong> <span id="info-equipo-orden"></span>
            </div>
            <div class="pc-info-item">
              <strong>Fecha de la Orden:</strong> <span id="info-fecha-orden"></span>
            </div>
            <div class="pc-info-item">
              <strong>Estado:</strong> <span id="info-estado-orden"></span>
            </div>
            <div class="pc-info-item">
              <strong>Total de la Orden:</strong> <span id="info-total-orden"></span>
            </div>
          </div>
        </div>

        <!-- Panel de historial -->
        <div id="panel-historial-orden" class="pc-info-panel" style="display: none;">
          <h3><i class="bi bi-clock-history"></i> Historial del Servicio</h3>
          <div class="pc-historial-content">
            <div class="pc-historial-item">
              <h4><i class="bi bi-receipt"></i> Recepción</h4>
              <div id="info-recepcion-orden">
                <p><strong>Fecha de Recepción:</strong> <span id="info-fecha-recepcion"></span></p>
                <p><strong>Observación:</strong> <span id="info-observacion-recepcion"></span></p>
              </div>
            </div>
            <div class="pc-historial-item">
              <h4><i class="bi bi-search"></i> Diagnóstico</h4>
              <div id="info-diagnostico-orden">
                <p><strong>Fecha de Diagnóstico:</strong> <span id="info-fecha-diagnostico"></span></p>
                <p><strong>Descripción:</strong> <span id="info-descripcion-diagnostico"></span></p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Observacion -->
      <div class="pc-section">
        <div class="pc-field-grid pc-grid-1">
          <div class="pc-field-group">
            <label for="observacion">
              <i class="bi bi-chat-dots"></i>
              Observación
            </label>
            <textarea id="observacion" rows="3" placeholder="Observaciones adicionales..."></textarea>
          </div>
        </div>
      </div>

      <!-- Sección para Agregar Detalles -->
      <div class="pc-section pc-section-split">
        <div class="pc-section-header">
          <h3><i class="bi bi-plus-circle"></i> Agregar detalles de insumos</h3>
          <span>Selecciona depósito, artículo y cantidad para agregar al detalle.</span>
        </div>
        <div class="pc-field-grid pc-grid-4 products-grid">
          <div class="pc-field-group">
            <label for="deposito">
              <i class="bi bi-building"></i>
              Depósito <span class="pc-required">*</span>
            </label>
            <select id="deposito" required>
              <option value="0">-- Seleccione depósito --</option>
              <!-- Opciones dinámicas -->
            </select>
          </div>

          <div class="pc-field-group">
            <label for="articulo">
              <i class="bi bi-box"></i>
              Artículo <span class="pc-required">*</span>
            </label>
            <select id="articulo" required disabled>
              <option value="0">Seleccione un depósito</option>
              <!-- Opciones dinámicas -->
            </select>
          </div>

          <div class="pc-field-group">
            <label for="cantidad">
              <i class="bi bi-hash"></i>
              Cantidad <span class="pc-required">*</span>
            </label>
            <input type="number" id="cantidad" min="1" placeholder="Cantidad" required disabled />
          </div>

          <div class="pc-field-group pc-field-button">
            <label class="pc-label-empty">&nbsp;</label>
            <button
              type="button"
              class="pc-btn pc-btn-primary pc-btn-full"
              onclick="agregarDetalleInsumo(); return false;"
              data-bs-toggle="tooltip"
              data-bs-placement="top"
              title="Agregar detalle al registro"
              disabled
              id="btn-agregar-detalle">
              <i class="bi bi-plus-circle"></i>
              Agregar detalle
            </button>
          </div>
        </div>
      </div>

      <!-- Detalle de los Insumos -->
      <div class="pc-section">
        <div class="pc-section-header pc-section-header-inline">
          <div>
            <h3><i class="bi bi-list-check"></i> Detalle de insumos utilizados</h3>
            <span>Verifica los detalles agregados antes de guardar.</span>
          </div>
        </div>

        <div class="pc-table-wrapper">
          <table class="pc-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Depósito</th>
                <th>Artículo</th>
                <th>Cantidad</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody id="detalle_tb">
              <!-- Se agregan los detalles aquí -->
            </tbody>
          </table>
        </div>
      </div>

      <!-- Botones -->
      <div class="pc-section">
        <div class="pc-actions">
          <button
            type="button"
            class="pc-btn pc-btn-outline"
            onclick="mostrarListaInsumosUtilizado(); return false;">
            <i class="bi bi-arrow-left"></i>
            Cancelar
          </button>

          <button
            type="button"
            class="pc-btn pc-btn-success"
            onclick="guardarInsumosUtilizado(); return false;"
            data-bs-toggle="tooltip"
            data-bs-placement="top"
            title="Guardar registro">
            <i class="bi bi-check-circle-fill"></i>
            Guardar registro
          </button>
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
    --pc-warning: #ca8a04;
    --pc-danger: #dc2626;
    --pc-info: #0891b2;
    --pc-light: #f8fafc;
    --pc-dark: #1e293b;
    --pc-muted: #64748b;
    --pc-border: #e2e8f0;
    --pc-border-light: #f1f5f9;
    --pc-shadow: rgba(0, 0, 0, 0.05);
    --pc-shadow-lg: rgba(0, 0, 0, 0.1);
  }

  /* ===== Layout ===== */
  .pc-wrapper {
    min-height: 100vh;
    background-color: var(--pc-bg);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    color: var(--pc-dark);
  }

  .pc-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.5rem 2rem;
    background-color: var(--pc-card-bg);
    border-bottom: 1px solid var(--pc-border);
    box-shadow: 0 1px 3px var(--pc-shadow);
  }

  .pc-header-left {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
  }

  .pc-header-right {
    display: flex;
    gap: 0.75rem;
  }

  .pc-pill {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    background-color: var(--pc-primary-soft);
    color: var(--pc-primary);
    font-size: 0.75rem;
    font-weight: 600;
    border-radius: 9999px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .pc-header h1 {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1.875rem;
    font-weight: 700;
    margin: 0;
    color: var(--pc-dark);
  }

  .pc-header p {
    margin: 0;
    color: var(--pc-muted);
    font-size: 0.875rem;
  }

  .pc-main-single {
    padding: 2rem;
    max-width: 1200px;
    margin: 0 auto;
  }

  /* ===== Cards ===== */
  .pc-card {
    background-color: var(--pc-card-bg);
    border-radius: 0.75rem;
    box-shadow: 0 1px 3px var(--pc-shadow);
    border: 1px solid var(--pc-border);
    overflow: hidden;
  }

  .pc-card-header {
    padding: 1.5rem 2rem;
    border-bottom: 1px solid var(--pc-border-light);
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .pc-card-header h2 {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1.25rem;
    font-weight: 600;
    margin: 0;
    color: var(--pc-dark);
  }

  .pc-card-subtitle {
    color: var(--pc-muted);
    font-size: 0.875rem;
  }

  /* ===== Form elements ===== */
  .pc-section {
    padding: 1.5rem 2rem;
  }

  .pc-section-split {
    border-top: 1px solid var(--pc-border-light);
  }

  .pc-section-header {
    margin-bottom: 1rem;
  }

  .pc-section-header h3 {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1.125rem;
    font-weight: 600;
    margin: 0;
    color: var(--pc-dark);
  }

  .pc-section-header span {
    color: var(--pc-muted);
    font-size: 0.875rem;
  }

  .pc-field-grid {
    display: grid;
    gap: 1rem;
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

  .pc-field-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
  }

  .pc-field-group label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 500;
    color: var(--pc-dark);
    font-size: 0.875rem;
  }

  .pc-field-group input,
  .pc-field-group select,
  .pc-field-group textarea {
    padding: 0.75rem;
    border: 1px solid var(--pc-border);
    border-radius: 0.375rem;
    font-size: 0.875rem;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
  }

  .pc-field-group input:focus,
  .pc-field-group select:focus,
  .pc-field-group textarea:focus {
    outline: none;
    border-color: var(--pc-primary);
    box-shadow: 0 0 0 3px var(--pc-primary-soft);
  }

  .pc-field-button {
    justify-content: flex-end;
    align-items: flex-end;
  }

  .pc-label-empty {
    visibility: hidden;
  }

  /* ===== Buttons ===== */
  .pc-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.15s ease-in-out;
  }

  .pc-btn-primary {
    background-color: var(--pc-primary);
    color: white;
  }

  .pc-btn-primary:hover {
    background-color: var(--pc-primary-strong);
  }

  .pc-btn-success {
    background-color: var(--pc-success);
    color: white;
  }

  .pc-btn-success:hover {
    background-color: #15803d;
  }

  .pc-btn-outline {
    background-color: transparent;
    color: var(--pc-dark);
    border: 1px solid var(--pc-border);
  }

  .pc-btn-outline:hover {
    background-color: var(--pc-light);
  }

  .pc-btn-ghost {
    background-color: transparent;
    color: var(--pc-muted);
    border: none;
  }

  .pc-btn-ghost:hover {
    background-color: var(--pc-light);
    color: var(--pc-dark);
  }

  .pc-btn-full {
    width: 100%;
  }

  .pc-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
  }

  /* ===== Tables ===== */
  .pc-table-wrapper {
    border: 1px solid var(--pc-border);
    border-radius: 0.375rem;
    overflow: hidden;
  }

  .pc-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.875rem;
  }

  .pc-table th {
    background-color: var(--pc-light);
    padding: 0.75rem 1rem;
    text-align: left;
    font-weight: 600;
    color: var(--pc-dark);
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-table td {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid var(--pc-border-light);
  }

  .pc-table tbody tr:hover {
    background-color: var(--pc-primary-soft);
  }

  /* ===== Required fields ===== */
  .pc-required {
    color: var(--pc-danger);
  }

  /* ===== Responsive ===== */
  @media (max-width: 768px) {
    .pc-header {
      flex-direction: column;
      gap: 1rem;
      text-align: center;
    }

    .pc-field-grid {
      grid-template-columns: 1fr;
    }

    .pc-actions {
      flex-direction: column;
    }

    .pc-btn {
      width: 100%;
    }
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
    background: var(--pc-light);
  }

  .pc-historial-item h4 {
    margin: 0 0 8px;
    color: var(--pc-dark);
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-historial-item p {
    margin: 4px 0;
    font-size: 14px;
    color: var(--pc-muted);
  }
</style>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="/jeferzon/vistas/jquery-3.7.1.min.js"></script>
<script src="/jeferzon/vistas/util.js"></script>
<script src="/jeferzon/vistas/insumos_utilizado.js"></script>

</body>
</html>