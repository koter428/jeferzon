<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Presupuestos</span>
      <h1>
        <i class="bi bi-calculator"></i>
        Nuevo Presupuesto de Compra
      </h1>
      <p>Completa los datos para registrar un nuevo presupuesto al proveedor.</p>
    </div>
    <div class="pc-header-right">
      <button
        type="button"
        class="pc-btn pc-btn-ghost"
        onclick="mostrarListaPresupuestoCompra(); return false;">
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
          <h2><i class="bi bi-file-earmark-text"></i> Datos generales del presupuesto</h2>
          <span class="pc-card-subtitle">
            Campos marcados con <span class="pc-required">*</span> son obligatorios.
          </span>
        </div>
      </div>

      <!-- Pedido base (opcional) -->
      <div class="pc-section">
        <div class="pc-field-grid pc-grid-1">
          <div class="pc-field-group">
            <label for="pedido_base">
              <i class="bi bi-arrow-repeat"></i>
              Basado en Pedido de Compra
            </label>
            <select id="pedido_base" class="form-select" >
              <option value="0">Seleccionar pedido (opcional)</option>
              <!-- Opciones dinámicas -->
            </select>
          </div>
        </div>
      </div>

      <!-- Fecha, Depósito, Proveedor, Descripción, Fecha Vencimiento -->
      <div class="pc-section">
        <div class="pc-field-grid pc-grid-5">
          <div class="pc-field-group">
            <label for="fecha">
              <i class="bi bi-calendar-event"></i>
              Fecha <span class="pc-required">*</span>
            </label>
            <input type="date" id="fecha" min="<?php echo date('Y-m-d'); ?>" required />
          </div>

          <div class="pc-field-group">
            <label for="fecha_vencimiento">
              <i class="bi bi-calendar-x"></i>
              Fecha de Vencimiento
            </label>
            <input type="date" id="fecha_vencimiento" min="<?php echo date('Y-m-d'); ?>" required/>
          </div>

          <div class="pc-field-group">
            <label for="deposito">
              <i class="bi bi-house-door"></i>
              Depósito <span class="pc-required">*</span>
            </label>
            <select id="deposito" required>
              <option value="0">-- Seleccione un depósito --</option>
              <!-- Opciones dinámicas -->
            </select>
          </div>

          <div class="pc-field-group">
            <label for="proveedor">
              <i class="bi bi-building"></i>
              Proveedor <span class="pc-required">*</span>
            </label>
            <select id="proveedor" required>
              <option value="">-- Seleccione un proveedor --</option>
              <!-- Opciones dinámicas -->
            </select>
          </div>

          <div class="pc-field-group">
            <label for="descripcion">
              <i class="bi bi-card-text"></i>
              Descripción
            </label>
            <input
              type="text"
              id="descripcion"
              placeholder="Descripción del presupuesto" />
          </div>

          
        </div>
      </div>

      <!-- Sección productos -->
      <div class="pc-section pc-section-split">
        <div class="pc-section-header">
          <h3><i class="bi bi-plus-circle"></i> Agregar productos al presupuesto</h3>
          <span>Selecciona el artículo, cantidad y luego agrégalo al detalle.</span>
        </div>

        <div class="pc-field-grid pc-grid-3 products-grid">
          <div class="pc-field-group">
            <label for="producto_lst">
              <i class="bi bi-box-seam"></i>
              Artículo <span class="pc-required">*</span>
            </label>
            <select id="producto_lst" required>
              <option value="">-- Seleccione un artículo --</option>
              <!-- Opciones dinámicas -->
            </select>
          </div>

          <div class="pc-field-group">
            <label for="cantidad">
              <i class="bi bi-123"></i>
              Cantidad <span class="pc-required">*</span>
            </label>
            <input
              type="number"
              id="cantidad"
              min="1"
              placeholder="0"
              required />
          </div>

          <div class="pc-field-group pc-field-button">
            <label class="pc-label-empty">&nbsp;</label>
            <button
              type="button"
              class="pc-btn pc-btn-primary pc-btn-full"
              onclick="agregarProductoPresupuestoCompra(); return false;"
              data-bs-toggle="tooltip"
              data-bs-placement="top"
              title="Agregar producto al presupuesto">
              <i class="bi bi-plus-circle"></i>
              Agregar producto
            </button>
          </div>
        </div>
      </div>

      <!-- Detalle del presupuesto -->
      <div class="pc-section">
        <div class="pc-section-header pc-section-header-inline">
          <div>
            <h3><i class="bi bi-list-check"></i> Detalle del presupuesto</h3>
            <span>Verifica productos, cantidades y costos unitarios.</span>
          </div>
        </div>

        <div class="pc-table-wrapper">
          <table class="pc-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Artículo</th>
                <th>Cantidad</th>
                <th>Costo Unit.</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody id="detalle_tb">
              <!-- Se agregan los productos aquí -->
            </tbody>
          </table>
        </div>
      </div>

      <!-- Total + botones -->
      <div class="pc-section">
        <div class="pc-total-actions">
          <div class="pc-total-box">
            <label for="total">
              <i class="bi bi-cash-coin"></i>
              Total del presupuesto
            </label>
            <input
              type="text"
              id="total"
              readonly
            />
          </div>

          <div class="pc-actions">
            <button
              type="button"
              class="pc-btn pc-btn-outline"
              onclick="mostrarListaPresupuestoCompra(); return false;">
              <i class="bi bi-arrow-left"></i>
              Cancelar
            </button>

            <button
              type="button"
              class="pc-btn pc-btn-success"
              onclick="guardarPresupuestoCompra(); return false;"
              data-bs-toggle="tooltip"
              data-bs-placement="top"
              title="Guardar presupuesto">
              <i class="bi bi-check-circle-fill"></i>
              Guardar presupuesto
            </button>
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

  .pc-btn-outline {
    background: #ffffff;
    border: 1px solid var(--pc-secondary);
    color: var(--pc-secondary);
  }

  .pc-btn-outline:hover {
    background: #f3f4f6;
  }

  .pc-btn-ghost {
    background: transparent;
    color: var(--pc-secondary);
  }

  .pc-btn-ghost:hover {
    background: #f3f4f6;
    color: #111827;
  }

  .pc-btn-full {
    width: 100%;
  }

  /* ===== Layout principal ===== */
  .pc-main-single {
    max-width: 1120px;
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
    color: var(--pc-primary);
  }

  .pc-section-header span {
    display: block;
    margin-top: 2px;
    font-size: 0.8rem;
    color: var(--pc-secondary);
  }

  .pc-section-header-inline {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
  }

  /* ===== Campos ===== */
  .pc-field-grid {
    display: grid;
    gap: 12px 18px;
  }

  .pc-grid-1 {
    grid-template-columns: minmax(0, 1fr);
  }

  .pc-grid-3 {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }

  .pc-grid-4 {
    grid-template-columns: repeat(4, minmax(0, 1fr));
  }

  .pc-grid-5 {
    grid-template-columns: repeat(5, minmax(0, 1fr));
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
    color: var(--pc-primary);
  }

  .pc-label-empty {
    visibility: hidden;
  }

  .pc-field-group input,
  .pc-field-group select {
    border-radius: var(--pc-radius-md);
    border: 1px solid var(--pc-border);
    background: #ffffff;
    color: #111827;
    padding: 8px 10px;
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

  .pc-field-button {
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
  }

  .products-grid {
    align-items: end;
  }

  /* ===== Tabla detalle ===== */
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

  /* ===== Total + acciones ===== */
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
    color: var(--pc-primary);
  }

  .pc-total-box input {
    border-radius: var(--pc-radius-md);
    border: 1px solid var(--pc-border);
    background: #f9fafb;
    padding: 8px 10px;
    font-size: 0.95rem;
    font-weight: 600;
    text-align: right;
  }

  .pc-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    flex-wrap: wrap;
  }

  /* ===== Responsivo ===== */
  @media (max-width: 992px) {
    .pc-grid-4,
    .pc-grid-5 {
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
    .pc-grid-4 {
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
