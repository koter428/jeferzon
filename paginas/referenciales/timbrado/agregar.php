<div class="pc-wrapper pc-white-theme">
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Referenciales</span>
      <h1 id="titulo-formulario">Nuevo Timbrado</h1>
      <p>Completa el formulario para registrar un nuevo timbrado.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-ghost" onclick="mostrarListaTimbrado()">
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
          <h2><i class="bi bi-file-earmark-text"></i> Datos del timbrado</h2>
          <span class="pc-card-subtitle">Campos marcados con <span class="pc-required">*</span> son obligatorios.</span>
        </div>
      </div>

      <!-- Datos base -->
      <div class="pc-section">
        <form id="formulario_referencial" onsubmit="guardarTimbrado(); return false;">
          <input type="hidden" id="id_referencial" value="0">

          <div class="pc-field-grid pc-grid-2">
            <div class="pc-field-group">
              <label for="nro_timbrado">
                <i class="bi bi-hash"></i>
                Nro. Timbrado
                <span class="pc-required">*</span>
              </label>
              <input type="number" id="nro_timbrado" placeholder="Ej: 12345678" required>
            </div>

            <div class="pc-field-group">
              <label for="nro_sucursal">
                <i class="bi bi-building"></i>
                Nro. Sucursal
                <span class="pc-required">*</span>
              </label>
              <input type="text" id="nro_sucursal" placeholder="Ej: 001" maxlength="3" required>
            </div>

            <div class="pc-field-group">
              <label for="nro_expedicion">
                <i class="bi bi-geo-alt"></i>
                Nro. Expedición
                <span class="pc-required">*</span>
              </label>
              <input type="text" id="nro_expedicion" placeholder="Ej: 001" maxlength="3" required>
            </div>

            <div class="pc-field-group">
              <label for="nro_inicio">
                <i class="bi bi-play-circle"></i>
                Nro. Inicio
                <span class="pc-required">*</span>
              </label>
              <input type="number" id="nro_inicio" placeholder="Ej: 1000001" required>
            </div>

            <div class="pc-field-group">
              <label for="nro_fin">
                <i class="bi bi-stop-circle"></i>
                Nro. Fin
                <span class="pc-required">*</span>
              </label>
              <input type="number" id="nro_fin" placeholder="Ej: 1000100" required>
            </div>

            <div class="pc-field-group">
              <label for="nro_actual">
                <i class="bi bi-record-circle"></i>
                Nro. Actual
                <span class="pc-required">*</span>
              </label>
              <input type="number" id="nro_actual" placeholder="Ej: 1000001" required>
            </div>

            <div class="pc-field-group">
              <label for="fecha_emision">
                <i class="bi bi-calendar-plus"></i>
                Fecha Emisión
                <span class="pc-required">*</span>
              </label>
              <input type="date" id="fecha_emision" required>
            </div>

            <div class="pc-field-group">
              <label for="fecha_vencimiento">
                <i class="bi bi-calendar-x"></i>
                Fecha Vencimiento
                <span class="pc-required">*</span>
              </label>
              <input type="date" id="fecha_vencimiento" required>
            </div>

            <div class="pc-field-group">
              <label for="estado">
                <i class="bi bi-toggle2-on"></i>
                Estado
                <span class="pc-required">*</span>
              </label>
              <select id="estado" required>
                <option value="ACTIVO" selected>ACTIVO</option>
                <option value="PENDIENTE">PENDIENTE</option>
                <option value="BAJA">BAJA</option>
              </select>
            </div>

            <div class="pc-field-group">
              <label for="tipo">
                <i class="bi bi-receipt"></i>
                Tipo
              </label>
              <select id="tipo">
                <option value="">Seleccionar...</option>
                <option value="FACTURA">FACTURA</option>
                <option value="NOTA CREDITO">NOTA CREDITO</option>
                <option value="NOTA DEBITO">NOTA DEBITO</option>
                <option value="REMISION">REMISION</option>
              </select>
            </div>
          </div>

          <div class="pc-form-footer">
            <button type="submit" class="pc-btn pc-btn-primary">
              <i class="bi bi-check-lg"></i>
              <span id="texto-boton">Guardar Timbrado</span>
            </button>
            <button type="button" class="pc-btn pc-btn-ghost" onclick="mostrarListaTimbrado()">
              <i class="bi bi-x-lg"></i>
              Cancelar
            </button>
          </div>
        </form>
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
    --pc-warning: #ca8a04;
    --pc-warning-strong: #a16207;
    --pc-danger: #dc2626;
    --pc-danger-strong: #b91c1c;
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
    background: var(--pc-card-bg);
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

  .pc-btn-warning {
    background: #ca8a04;
    color: #ffffff;
    font-weight: 600;
  }

  .pc-btn-warning:hover {
    background: #a16207;
  }

  .pc-btn-danger {
    background: #dc2626;
    color: #ffffff;
    font-weight: 600;
  }

  .pc-btn-danger:hover {
    background: #b91c1c;
  }

  .pc-btn-ghost {
    background: transparent;
    color: var(--pc-secondary);
  }

  .pc-btn-ghost:hover {
    background: #f3f4f6;
    color: #111827;
  }

  .pc-btn-sm {
    padding: 6px 14px;
    font-size: 0.85rem;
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
    border-bottom: 1px dashed #e5e7eb;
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

  .pc-field-grid {
    display: grid;
    gap: 12px 18px;
  }

  .pc-grid-2 {
    grid-template-columns: repeat(2, minmax(0, 1fr));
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

  .pc-form-footer {
    display: flex;
    justify-content: center;
    gap: 12px;
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid var(--pc-border);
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
      justify-content: flex-start;
      margin-top: 12px;
    }

    .pc-grid-2 {
      grid-template-columns: 1fr;
    }

    .pc-form-footer {
      flex-direction: column-reverse;
      align-items: stretch;
    }

    .pc-form-footer .pc-btn {
      width: 100%;
      justify-content: center;
    }
  }
</style>