<div class="pc-wrapper pc-white-theme ajuste-stock-wrapper">
  <!-- Encabezado -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Ajustes</span>
      <h1>
        <i class="bi bi-box-seam"></i>
        Nuevo Ajuste de Stock
      </h1>
      <p>Complete los datos para registrar un ajuste de stock.</p>
    </div>
    <div class="pc-header-right">
      <button
        type="button"
        class="pc-btn pc-btn-ghost"
        onclick="mostrarListaAjusteStock(); return false;">
        <i class="bi bi-arrow-left"></i>
        Volver a la lista
      </button>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="pc-main-single">
    <section class="pc-card pc-form-card">
      <div class="pc-card-header">
        <div>
          <h2><i class="bi bi-file-earmark-text"></i> Datos del ajuste de stock</h2>
          <span class="pc-card-subtitle">
            Campos marcados con <span class="pc-required">*</span> son obligatorios.
          </span>
        </div>
      </div>

      <!-- Fecha + Depósito + Tipo Ajuste -->
      <div class="pc-section">
        <div class="pc-field-grid pc-grid-3">
          <div class="pc-field-group">
            <label for="fecha_ajuste">
              <i class="bi bi-calendar-event"></i>
              Fecha del Ajuste <span class="pc-required">*</span>
            </label>
            <input
              type="date"
              id="fecha_ajuste"
              min="<?php echo date('Y-m-d'); ?>"
              class="pc-input"
              required />
          </div>

          <div class="pc-field-group">
            <label for="id_deposito">
              <i class="bi bi-house-door"></i>
              Depósito <span class="pc-required">*</span>
            </label>
            <select id="id_deposito" class="pc-input-select">
              <option value="0">Seleccionar depósito</option>
              <!-- Opciones dinámicas -->
            </select>
          </div>

          <div class="pc-field-group">
            <label for="id_tipo_ajuste">
              <i class="bi bi-tag"></i>
              Tipo de Ajuste <span class="pc-required">*</span>
            </label>
            <select id="id_tipo_ajuste" class="pc-input-select">
              <option value="0">Seleccionar tipo</option>
              <!-- Opciones dinámicas -->
            </select>
          </div>
        </div>
      </div>

      <!-- Motivo -->
      <div class="pc-section">
        <div class="pc-field-grid pc-grid-1">
          <div class="pc-field-group">
            <label for="motivo">
              <i class="bi bi-chat-text"></i>
              Motivo
            </label>
            <textarea
              id="motivo"
              class="pc-input pc-textarea"
              rows="3"
              placeholder="Ej.: inventario físico, corrección de errores, etc."></textarea>
          </div>
        </div>
      </div>

      <!-- Detalle del Ajuste -->
      <div class="pc-section">
        <div class="pc-section-header pc-section-header-inline">
          <div>
            <h3><i class="bi bi-list-check"></i> Detalle del ajuste</h3>
            <span>Seleccione artículos y cantidades a ajustar.</span>
          </div>
        </div>

        <!-- Campos para agregar producto -->
        <div class="pc-field-grid pc-grid-3">
          <div class="pc-field-group">
            <label for="producto_select">
              <i class="bi bi-box-seam"></i>
              Artículo <span class="pc-required">*</span>
            </label>
            <select id="producto_select" class="pc-input-select">
              <option value="0">Seleccionar artículo</option>
              <!-- Opciones dinámicas -->
            </select>
          </div>
          <div class="pc-field-group">
            <label for="cantidad_input">
              <i class="bi bi-hash"></i>
              Cantidad <span class="pc-required">*</span>
            </label>
            <input type="number" id="cantidad_input" class="pc-input" value="0" step="1" min="1">
          </div>
          <div class="pc-field-group">
            <button type="button" class="pc-btn pc-btn-outline" onclick="agregarProducto()" style="margin-top: 24px;">
              <i class="bi bi-plus"></i> Agregar Artículo
            </button>
          </div>
        </div>

        <div class="pc-table-wrapper">
          <table class="pc-table table-detalle-ajuste">
            <thead>
              <tr>
                <th>#</th>
                <th>Artículo</th>
                <th>Cantidad</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody id="detalle_ajuste_tb">
              <!-- Filas dinámicas -->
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
            onclick="mostrarListaAjusteStock(); return false;">
            <i class="bi bi-x-circle"></i>
            Cancelar
          </button>
          <button
            type="button"
            class="pc-btn pc-btn-success"
            onclick="guardarAjusteStock(); return false;"
            data-bs-toggle="tooltip"
            data-bs-placement="top"
            title="Guardar ajuste">
            <i class="bi bi-check-circle-fill"></i>
            Guardar Ajuste
          </button>
        </div>
      </div>
    </section>
  </main>
</div>

<style>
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
    color: #374151;
  }

  .pc-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 32px;
    padding: 24px;
    background: var(--pc-bg);
    border-radius: var(--pc-radius-lg);
    box-shadow: var(--pc-shadow-soft);
  }

  .pc-header-left h1 {
    font-size: 28px;
    font-weight: 700;
    margin: 0 0 8px 0;
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .pc-header-left p {
    margin: 0;
    color: var(--pc-secondary);
    font-size: 14px;
  }

  .pc-pill {
    background: var(--pc-primary-soft);
    color: var(--pc-primary);
    padding: 4px 12px;
    border-radius: var(--pc-radius-pill);
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .pc-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border: none;
    border-radius: var(--pc-radius-md);
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
  }

  .pc-btn-ghost {
    background: transparent;
    color: var(--pc-secondary);
    border: 1px solid transparent;
  }

  .pc-btn-ghost:hover {
    background: #f9fafb;
    color: #374151;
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

  .pc-btn-success {
    background: #10b981;
    color: white;
  }

  .pc-btn-success:hover {
    background: #059669;
  }

  .pc-main-single {
    max-width: 1200px;
    margin: 0 auto;
  }

  .pc-card {
    background: var(--pc-card-bg);
    border-radius: var(--pc-radius-lg);
    box-shadow: var(--pc-shadow-soft);
    overflow: hidden;
  }

  .pc-form-card {
    padding: 0;
  }

  .pc-card-header {
    padding: 24px;
    border-bottom: 1px solid var(--pc-border);
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .pc-card-header h2 {
    font-size: 20px;
    font-weight: 600;
    margin: 0 0 4px 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-card-subtitle {
    color: var(--pc-secondary);
    font-size: 13px;
  }

  .pc-required {
    color: #dc2626;
  }

  .pc-section {
    padding: 24px;
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-section:last-child {
    border-bottom: none;
  }

  .pc-field-grid {
    display: grid;
    gap: 20px;
  }

  .pc-grid-1 {
    grid-template-columns: 1fr;
  }

  .pc-grid-2 {
    grid-template-columns: 1fr 1fr;
  }

  .pc-grid-3 {
    grid-template-columns: 1fr 1fr 1fr;
  }

  .pc-field-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .pc-field-group label {
    font-size: 13px;
    font-weight: 500;
    color: #374151;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .pc-input,
  .pc-input-select,
  .pc-textarea {
    padding: 10px 12px;
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-md);
    font-size: 14px;
    background: white;
    transition: border-color 0.2s ease;
  }

  .pc-input:focus,
  .pc-input-select:focus,
  .pc-textarea:focus {
    outline: none;
    border-color: var(--pc-primary);
    box-shadow: 0 0 0 3px var(--pc-primary-soft);
  }

  .pc-textarea {
    resize: vertical;
    min-height: 80px;
  }

  .pc-section-header {
    margin-bottom: 20px;
  }

  .pc-section-header-inline {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .pc-section-header h3 {
    font-size: 16px;
    font-weight: 600;
    margin: 0 0 4px 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-section-header span {
    color: var(--pc-secondary);
    font-size: 13px;
  }

  .pc-table-wrapper {
    overflow-x: auto;
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-md);
  }

  .pc-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
  }

  .pc-table th {
    background: #f9fafb;
    padding: 12px 16px;
    text-align: left;
    font-weight: 600;
    color: #374151;
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-table td {
    padding: 12px 16px;
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-table tbody tr:hover {
    background: #f9fafb;
  }

  .pc-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
  }

  .btn-sm {
    padding: 6px 12px;
    font-size: 12px;
  }

  .btn-outline-danger {
    color: #dc2626;
    border-color: #dc2626;
  }

  .btn-outline-danger:hover {
    background: #dc2626;
    color: white;
  }

  @media (max-width: 768px) {
    .pc-main-single {
      padding: 0;
    }

    .pc-header {
      flex-direction: column;
      gap: 16px;
      text-align: center;
    }

    .pc-field-grid {
      grid-template-columns: 1fr;
    }

    .pc-section-header-inline {
      flex-direction: column;
      gap: 12px;
      align-items: flex-start;
    }
  }
</style>