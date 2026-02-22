<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado principal -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Servicios</span>
      <h1>
        <i class="bi bi-plus-circle"></i>
        Agregar Diagnóstico de Equipo
      </h1>
      <p>Registra un nuevo diagnóstico para un equipo recibido.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-outline" onclick="mostrarListaDiagnostico(); return false;">
        <i class="bi bi-arrow-left"></i>
        Volver
      </button>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="pc-main-single">
    <!-- Formulario de diagnóstico -->
    <section class="pc-form-card">
      <div class="pc-form-header">
        <h2><i class="bi bi-clipboard-check"></i> Información del Diagnóstico</h2>
        <span class="pc-form-subtitle">Completa los detalles del diagnóstico</span>
      </div>

      <div class="pc-form-body">
        <div class="pc-form-row">
          <div class="pc-field-group">
            <label for="recepcion">
              <i class="bi bi-receipt"></i>
              Recepción
            </label>
            <select id="recepcion" required>
              <option value="0">Seleccionar Recepción</option>
            </select>
          </div>

          <div class="pc-field-group">
            <label for="fecha">
              <i class="bi bi-calendar-event"></i>
              Fecha del Diagnóstico
            </label>
            <input type="date" id="fecha" required readonly>
          </div>
        </div>

        <div class="pc-field-group">
          <label for="empleado">
            <i class="bi bi-person"></i>
            Encargado de Servicio
          </label>
          <select id="empleado" required>
            <option value="0">Seleccionar Encargado</option>
          </select>
        </div>

        <!-- Panel informativo de recepción -->
        <div id="panel-recepcion" class="pc-info-panel" style="display: none;">
          <h3><i class="bi bi-info-circle"></i> Detalles de la Recepción</h3>
          <div class="pc-info-content">
            <div class="pc-info-item">
              <strong>Cliente:</strong> <span id="info-cliente"></span>
            </div>
            <div class="pc-info-item">
              <strong>Equipo:</strong> <span id="info-equipo"></span>
            </div>
            <div class="pc-info-item">
              <strong>Fecha de Recepción:</strong> <span id="info-fecha"></span>
            </div>
            <div class="pc-info-item">
              <strong>Observación:</strong> <span id="info-observacion"></span>
            </div>
          </div>
        </div>

        <div class="pc-field-group">
          <label for="descripcion">
            <i class="bi bi-textarea"></i>
            Descripción del Diagnóstico
          </label>
          <textarea id="descripcion" rows="3" placeholder="Describe el diagnóstico realizado..." required></textarea>
        </div>

        <!-- Detalles del diagnóstico -->
        <div class="pc-details-section">
          <h3><i class="bi bi-list-check"></i> Detalles del Diagnóstico</h3>
          <div class="pc-details-form">
            <div class="pc-form-row">
              <div class="pc-field-group">
                <label for="detalle-descripcion">
                  <i class="bi bi-pencil"></i>
                  Descripción
                </label>
                <input type="text" id="detalle-descripcion" placeholder="Descripción del detalle">
              </div>
              <div class="pc-field-group">
                <label for="costo-estimado">
                  <i class="bi bi-cash"></i>
                  Costo Estimado
                </label>
                <input type="number" id="costo-estimado" step="0.01" placeholder="0.00">
              </div>
              <div class="pc-field-group pc-field-actions">
                <button class="pc-btn pc-btn-primary" onclick="agregarDetalleDiagnostico(); return false;">
                  <i class="bi bi-plus"></i>
                  Agregar
                </button>
              </div>
            </div>
          </div>

          <div class="pc-details-table">
            <table class="pc-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Descripción</th>
                  <th>Costo Estimado</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody id="detalle_tb">
                <!-- Filas generadas dinámicamente -->
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="pc-form-footer">
        <button class="pc-btn pc-btn-ghost" onclick="mostrarListaDiagnostico(); return false;">
          <i class="bi bi-x"></i>
          Cancelar
        </button>
        <button class="pc-btn pc-btn-primary" onclick="guardarDiagnostico(); return false;">
          <i class="bi bi-check"></i>
          Guardar Diagnóstico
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

  /* ===== Layout principal ===== */
  .pc-main-single {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
  }

  /* ===== Tarjeta de formulario ===== */
  .pc-form-card {
    background: #ffffff;
    color: #0f172a;
    border-radius: var(--pc-radius-lg);
    padding: 18px 18px 16px;
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
    display: flex;
    flex-direction: column;
  }

  .pc-form-header h2 {
    margin: 0;
    font-size: 1.05rem;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-form-header h2 i {
    font-size: 1.1rem;
    color: var(--pc-primary);
  }

  .pc-form-subtitle {
    display: block;
    margin-top: 4px;
    font-size: 0.8rem;
    color: var(--pc-secondary);
  }

  .pc-form-body {
    margin-top: 14px;
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px;
  }

  .pc-form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
  }

  .pc-field-group {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .pc-field-group.pc-field-actions {
    justify-content: flex-end;
    align-items: flex-end;
  }

  .pc-field-group label {
    font-size: 0.8rem;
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
  .pc-field-group select,
  .pc-field-group textarea {
    border-radius: var(--pc-radius-md);
    border: 1px solid var(--pc-border);
    background: #ffffff;
    color: #111827;
    padding: 8px 10px;
    font-size: 0.85rem;
    outline: none;
    transition: all 0.16s ease;
  }

  .pc-field-group input::placeholder,
  .pc-field-group textarea::placeholder {
    color: #9ca3af;
  }

  .pc-field-group input:focus,
  .pc-field-group select:focus,
  .pc-field-group textarea:focus {
    border-color: var(--pc-primary);
    box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.35);
  }

  /* ===== Panel informativo ===== */
  .pc-info-panel {
    background: #f0f9ff;
    border: 1px solid #0ea5e9;
    border-radius: var(--pc-radius-md);
    padding: 12px;
  }

  .pc-info-panel h3 {
    margin: 0 0 8px 0;
    font-size: 0.9rem;
    color: #0c4a6e;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .pc-info-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
  }

  .pc-info-item {
    font-size: 0.8rem;
    color: #374151;
  }

  .pc-info-item strong {
    color: #111827;
  }

  /* ===== Sección de detalles ===== */
  .pc-details-section {
    border-top: 1px solid #e5e7eb;
    padding-top: 16px;
  }

  .pc-details-section h3 {
    margin: 0 0 12px 0;
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 6px;
    color: #111827;
  }

  .pc-details-form {
    margin-bottom: 16px;
  }

  .pc-details-table {
    border-radius: var(--pc-radius-md);
    overflow: hidden;
    border: 1px solid #e5e7eb;
    background: #ffffff;
  }

  .pc-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.87rem;
  }

  .pc-table thead {
    background: #f9fafb;
  }

  .pc-table thead th {
    text-align: left;
    padding: 10px 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    font-size: 0.75rem;
    color: #6b7280;
    border-bottom: 1px solid #e5e7eb;
  }

  .pc-table tbody td {
    padding: 10px 12px;
    border-bottom: 1px solid #e5e7eb;
    vertical-align: middle;
  }

  .pc-form-footer {
    margin-top: 20px;
    padding-top: 16px;
    border-top: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    gap: 12px;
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
      margin-top: 12px;
    }

    .pc-btn-outline {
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

    .pc-btn-primary {
      width: 100%;
      justify-content: center;
    }

    .pc-btn-ghost {
      width: 100%;
      justify-content: center;
    }
  }

  @media (max-width: 576px) {
    .pc-wrapper.pc-white-theme {
      padding: 12px;
    }

    .pc-header {
      padding: 14px 14px;
    }

    .pc-header-left h1 {
      font-size: 1.35rem;
    }

    .pc-details-table {
      border-radius: 10px;
    }
  }
</style>