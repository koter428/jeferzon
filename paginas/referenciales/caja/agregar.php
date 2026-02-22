<div class="pc-wrapper pc-white-theme">
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Referenciales</span>
      <h1 id="titulo-formulario">Nueva Caja</h1>
      <p>Completa el formulario para registrar una caja.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-ghost" onclick="mostrarListaCaja()">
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
          <h2><i class="bi bi-cash-register"></i> Caja</h2>
          <span class="pc-card-subtitle">Campos marcados con <span class="pc-required">*</span> son obligatorios.</span>
        </div>
      </div>

      <!-- Datos base -->
      <div class="pc-section">
        <form id="formulario_referencial" onsubmit="guardarCaja(); return false;">
          <input type="hidden" id="id_referencial" value="0">
          
          <div class="pc-field-grid pc-grid-2">
            <div class="pc-field-group">
              <label for="id_sucursal">
                <i class="bi bi-building"></i>
                Sucursal
                <span class="pc-required">*</span>
              </label>
              <select id="id_sucursal" required>
                <option value="">Seleccione una sucursal</option>
              </select>
            </div>

            <div class="pc-field-group">
              <label for="descripcion">
                <i class="bi bi-tag"></i>
                Descripción
                <span class="pc-required">*</span>
              </label>
              <input type="text" id="descripcion" placeholder="Descripción de la caja" required>
            </div>
          </div>

          <div class="pc-field-group">
            <label for="estado">
              <i class="bi bi-toggle2-on"></i>
              Estado
              <span class="pc-required">*</span>
            </label>
            <div class="pc-status-toggle">
              <button type="button" class="pc-status-btn active" data-status="ACTIVO">
                <i class="bi bi-check-circle"></i>
                ACTIVO
              </button>
              <button type="button" class="pc-status-btn" data-status="INACTIVO">
                <i class="bi bi-x-circle"></i>
                INACTIVO
              </button>
            </div>
          </div>

          <div class="pc-form-footer">
            <button type="submit" class="pc-btn pc-btn-primary">
              <i class="bi bi-check-lg"></i>
              <span id="texto-boton">Guardar Caja</span>
            </button>
            <button type="button" class="pc-btn pc-btn-ghost" onclick="mostrarListaCaja()">
              <i class="bi bi-x-lg"></i>
              Cancelar
            </button>
          </div>
        </form>
      </div>
    </section>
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
    padding: 20px 24px;
    border-radius: var(--pc-radius-lg);
    background: var(--pc-bg);
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
  }

  .pc-header-left {
    display: flex;
    flex-direction: column;
    gap: 6px;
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
    max-width: 100%;
    width: 100%;
  }

  .pc-card.pc-form-card {
    width: 100%;
    max-width: none;
  }

  /* ===== Cards ===== */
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

  /* ===== Campos ===== */
  .pc-field-grid {
    display: grid;
    gap: 12px 18px;
  }

  .pc-grid-2 {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .pc-grid-3 {
    grid-template-columns: repeat(3, minmax(0, 1fr));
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

  .pc-required {
    color: #dc2626;
    font-weight: 600;
  }

  /* ===== Botones de estado visuales ===== */
  .pc-status-toggle {
    display: flex;
    gap: 8px;
    margin-top: 8px;
    background: #f3f4f6;
    border-radius: var(--pc-radius-md);
    padding: 4px;
    border: 1px solid var(--pc-border);
  }

  .pc-status-btn {
    padding: 10px 20px;
    border: none;
    background: transparent;
    color: var(--pc-secondary);
    border-radius: calc(var(--pc-radius-md) - 2px);
    font-size: 0.85rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 6px;
    flex: 1;
    justify-content: center;
    position: relative;
  }

  .pc-status-btn:hover {
    background: rgba(255, 255, 255, 0.8);
    color: #374151;
  }

  .pc-status-btn.active {
    background: white;
    color: var(--pc-primary);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    font-weight: 600;
  }

  .pc-status-btn.active[data-status="ACTIVO"] {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
  }

  .pc-status-btn.active[data-status="INACTIVO"] {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
  }

  .pc-form-footer {
    margin-top: 20px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    flex-wrap: wrap;
  }

  /* ===== Responsivo ===== */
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
  }
</style>
