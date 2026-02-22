<div class="pc-wrapper pc-white-theme nota-venta-wrapper">
  <!-- Encabezado -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Ventas</span>
      <h1>
        <i class="bi bi-receipt"></i>
        Nueva Nota de Crédito/Débito de Venta
      </h1>
      <p>Complete los datos para registrar una nota de crédito/débito de venta.</p>
    </div>
    <div class="pc-header-right">
      <button
        type="button"
        class="pc-btn pc-btn-ghost"
        onclick="mostrarListaNotaVenta(); return false;">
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
          <h2><i class="bi bi-file-earmark-text"></i> Datos de la nota de venta</h2>
          <span class="pc-card-subtitle">
            Campos marcados con <span class="pc-required">*</span> son obligatorios.
          </span>
        </div>
      </div>

      <!-- Tipo de nota + Factura base -->
      <div class="pc-section">
        <div class="pc-field-grid pc-grid-2">
          <div class="pc-field-group">
            <label for="tipo_nota_venta">
              <i class="bi bi-tag"></i>
              Tipo de Nota <span class="pc-required">*</span>
            </label>
            <select id="tipo_nota_venta" class="pc-input-select">
              <option value="CREDITO">CRÉDITO</option>
              <option value="DEBITO">DÉBITO</option>
            </select>
          </div>

          <div class="pc-field-group">
            <label for="factura_base">
              <i class="bi bi-receipt"></i>
              Basado en Factura de Venta <span class="pc-required">*</span>
            </label>
            <select
              id="factura_base"
              class="pc-input-select"
              onchange="cargarDetalleDesdeFactura()">
              <option value="0">Seleccionar factura</option>
              <!-- Opciones dinámicas -->
            </select>
            <span class="pc-help-text">
              Seleccione la factura de venta sobre la cual se emite la nota.
            </span>
          </div>
        </div>
      </div>

      <!-- Depósito + Fecha + Nro Nota + Nro Timbrado -->
      <div class="pc-section">
        <div class="pc-field-grid pc-grid-4">
          <div class="pc-field-group">
            <label for="id_deposito_nv">
              <i class="bi bi-house-door"></i>
              Depósito <span class="pc-required">*</span>
            </label>
            <select id="id_deposito_nv" class="pc-input-select">
              <option value="0">Seleccionar depósito</option>
              <!-- Opciones dinámicas -->
            </select>
          </div>

          <div class="pc-field-group">
            <label for="fecha_nota_venta">
              <i class="bi bi-calendar-event"></i>
              Fecha de la Nota <span class="pc-required">*</span>
            </label>
            <input
              type="date"
              id="fecha_nota_venta"
              min="<?php echo date('Y-m-d'); ?>"
              class="pc-input"
              required />
          </div>

          <div class="pc-field-group">
            <label for="numero_nota_venta">
              <i class="bi bi-hash"></i>
              Nro. de Nota <span class="pc-required">*</span>
            </label>
            <input
              type="text"
              id="numero_nota_venta"
              class="pc-input"
              placeholder="Ej: 001-001-0000123"
              readonly
              required />
          </div>

          <div class="pc-field-group">
            <label for="numero_timbrado">
              <i class="bi bi-upc-scan"></i>
              Nro. de Timbrado
            </label>
            <input
              type="text"
              id="numero_timbrado"
              class="pc-input"
              readonly
              placeholder="Timbrado activo" />
          </div>
        </div>
      </div>

      <!-- Motivo -->
      <div class="pc-section">
        <div class="pc-field-grid pc-grid-1">
          <div class="pc-field-group">
            <label for="motivo_nv">
              <i class="bi bi-chat-text"></i>
              Motivo
            </label>
            <textarea
              id="motivo_nv"
              class="pc-input pc-textarea"
              rows="3"
              placeholder="Ej.: devolución de mercadería, diferencia de precio, descuento, etc."></textarea>
          </div>
        </div>
      </div>

      <!-- Detalle de la Nota -->
      <div class="pc-section">
        <div class="pc-section-header pc-section-header-inline">
          <div>
            <h3><i class="bi bi-list-check"></i> Detalle de la nota</h3>
            <span>Modifique cantidades y precios según el ajuste que corresponda.</span>
          </div>
        </div>

        <div class="pc-table-wrapper">
          <table class="pc-table table-detalle-nota">
            <thead>
              <tr>
                <th></th>
                <th>#</th>
                <th>Artículo</th>
                <th>Cantidad</th>
                <th>Precio Unit.</th>
                <th>% IVA</th>
                <th>Subtotal</th>
                <th>Monto IVA</th>
              </tr>
            </thead>
            <tbody id="detalle_nota_venta_tb">
              <!-- Filas dinámicas -->
            </tbody>
          </table>
        </div>
      </div>

      <!-- Total y Botones -->
      <div class="pc-section">
        <div class="pc-total-actions">
          <div class="pc-total-box">
            <label for="total_nota_venta">
              <i class="bi bi-cash-coin"></i>
              Total de la Nota
            </label>
            <input
              type="text"
              id="total_nota_venta"
              class="pc-input pc-input-total"
              readonly
              value="0.00" />
          </div>

          <div class="pc-actions">
            <button
              type="button"
              class="pc-btn pc-btn-outline"
              onclick="mostrarListaNotaVenta(); return false;">
              <i class="bi bi-x-circle"></i>
              Cancelar
            </button>
            <button
              type="button"
              class="pc-btn pc-btn-success"
              onclick="guardarNotaVenta(); return false;"
              data-bs-toggle="tooltip"
              data-bs-placement="top"
              title="Guardar nota">
              <i class="bi bi-check-circle-fill"></i>
              Guardar Nota
            </button>
          </div>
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
    --pc-success: #16a34a;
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

  .pc-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    padding: 18px 22px;
    border-radius: var(--pc-radius-lg);
    background: #ffffff;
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
    color: #2563eb;
  }

  .pc-header-left p {
    margin: 0;
    font-size: 0.95rem;
    color: #6b7280;
  }

  .pc-pill {
    display: inline-flex;
    align-items: center;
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

  .pc-btn-outline {
    background: #ffffff;
    border: 1px solid #6b7280;
    color: #6b7280;
  }

  .pc-btn-outline:hover {
    background: #f3f4f6;
    color: #111827;
  }

  .pc-btn-ghost {
    background: transparent;
    color: #6b7280;
  }

  .pc-btn-ghost:hover {
    background: #f3f4f6;
    color: #111827;
  }

  .pc-main-single {
    max-width: 900px;
    margin: 0 auto;
  }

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
    color: #2563eb;
  }

  .pc-card-subtitle {
    display: block;
    margin-top: 2px;
    font-size: 0.8rem;
    color: #6b7280;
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

  .pc-section-header {
    margin-bottom: 10px;
  }

  .pc-section-header h3 {
    margin: 0;
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-section-header h3 i {
    color: #2563eb;
  }

  .pc-section-header span {
    display: block;
    margin-top: 2px;
    font-size: 0.8rem;
    color: #6b7280;
  }

  .pc-section-header-inline {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
  }

  .pc-field-grid {
    display: grid;
    gap: 12px 18px;
  }

  .pc-grid-1 {
    grid-template-columns: minmax(0, 1fr);
  }

  .pc-grid-2 {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .pc-grid-3 {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }

  .pc-grid-4 {
    grid-template-columns: repeat(4, minmax(0, 1fr));
  }

  .pc-field-group {
    display: flex;
    flex-direction: column;
    gap: 4px;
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
    color: #2563eb;
  }

  .pc-input,
  .pc-input-select,
  .pc-textarea {
    border-radius: var(--pc-radius-md);
    border: 1px solid var(--pc-border);
    background: #ffffff;
    color: #111827;
    padding: 8px 10px;
    font-size: 0.9rem;
    outline: none;
    transition: all 0.16s ease;
  }

  .pc-input::placeholder,
  .pc-textarea::placeholder {
    color: #9ca3af;
  }

  .pc-input:focus,
  .pc-input-select:focus,
  .pc-textarea:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.35);
  }

  .pc-textarea {
    resize: vertical;
    min-height: 80px;
  }

  .pc-help-text {
    font-size: 0.78rem;
    color: #6b7280;
    margin-top: 2px;
  }

  .pc-table-wrapper {
    margin-top: 10px;
    border-radius: var(--pc-radius-md);
    overflow: auto;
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
    white-space: nowrap;
  }

  .pc-table tbody tr {
    transition: background 0.15s ease, transform 0.08s ease;
  }

  .pc-table tbody tr:nth-child(even) {
    background: #f9fafb;
  }

  .pc-table tbody tr:hover {
    background: #eff6ff;
    transform: translateY(-1px);
  }

  .pc-table tbody td {
    padding: 10px 12px;
    border-bottom: 1px solid #e5e7eb;
    vertical-align: middle;
  }

  .pc-total-actions {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 18px;
    flex-wrap: wrap;
  }

  .pc-total-box {
    min-width: 260px;
    max-width: 320px;
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .pc-total-box label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #111827;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .pc-total-box label i {
    color: #2563eb;
  }

  .pc-input-total {
    background: #f9fafb;
    font-weight: 600;
    text-align: right;
  }

  .pc-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    flex-wrap: wrap;
  }

  @media (max-width: 992px) {
    .pc-grid-3 {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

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
      justify-content: flex-start;
    }

    .pc-grid-3,
    .pc-grid-4,
    .pc-grid-2 {
      grid-template-columns: 1fr;
    }

    .pc-total-actions {
      flex-direction: column;
      align-items: stretch;
    }

    .pc-actions {
      flex-direction: column-reverse;
      align-items: stretch;
    }

    .pc-actions .pc-btn {
      width: 100%;
      justify-content: center;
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
      padding: 14px 14px 18px;
    }

    .pc-table-wrapper {
      border-radius: 10px;
    }
  }
</style>
