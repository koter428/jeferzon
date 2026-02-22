<div class="pc-wrapper pc-white-theme">
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Referenciales</span>
      <h1 id="titulo-formulario">Nueva Sucursal</h1>
      <p>Completa el formulario para registrar una nueva sucursal.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-ghost" onclick="mostrarListaSucursal()">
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
          <h2><i class="bi bi-file-earmark-text"></i> Datos de la sucursal</h2>
          <span class="pc-card-subtitle">Campos marcados con <span class="pc-required">*</span> son obligatorios.</span>
        </div>
      </div>

      <!-- Datos base -->
      <div class="pc-section">
        <form id="formulario_referencial" onsubmit="guardarSucursal(); return false;">
          <input type="hidden" id="id_referencial" value="0">

          <div class="pc-field-grid pc-grid-1">
            <div class="pc-field-group">
              <label for="nombre">
                <i class="bi bi-shop"></i>
                Nombre de Sucursal
                <span class="pc-required">*</span>
              </label>
              <input type="text" id="nombre" placeholder="Ej: Sucursal Central" required>
            </div>
          </div>

          <div class="pc-field-grid pc-grid-2">
            <div class="pc-field-group">
              <label for="direccion">
                <i class="bi bi-geo-alt"></i>
                Dirección
              </label>
              <input type="text" id="direccion" placeholder="Ej: Calle Principal 123">
            </div>

            <div class="pc-field-group">
              <label for="telefono">
                <i class="bi bi-telephone"></i>
                Teléfono
              </label>
              <input type="text" id="telefono" placeholder="Ej: +595 123 456 789">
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
              <span id="texto-boton">Guardar Sucursal</span>
            </button>
            <button type="button" class="pc-btn pc-btn-ghost" onclick="mostrarListaSucursal()">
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
  }

  .pc-pill {
    background: var(--pc-primary-soft);
    color: var(--pc-primary);
    padding: 4px 12px;
    border-radius: var(--pc-radius-pill);
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    width: fit-content;
  }

  .pc-header-right {
    display: flex;
    gap: 12px;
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
  }

  .pc-btn-primary:hover {
    background: #1d4ed8;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
  }

  .pc-btn-ghost {
    background: transparent;
    color: var(--pc-secondary);
    border: 1px solid var(--pc-border);
  }

  .pc-btn-ghost:hover {
    background: #f9fafb;
    border-color: #d1d5db;
  }

  /* ===== Formulario ===== */
  .pc-main-single {
    flex: 1;
    display: flex;
    justify-content: center;
  }

  .pc-form-card {
    max-width: 800px;
    width: 100%;
    background: var(--pc-card-bg);
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-lg);
    box-shadow: var(--pc-shadow-soft);
    overflow: hidden;
  }

  .pc-card-header {
    padding: 20px 24px 16px;
    border-bottom: 1px solid var(--pc-border);
    background: linear-gradient(135deg, var(--pc-primary-soft), rgba(37, 99, 235, 0.02));
  }

  .pc-card-header h2 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--pc-primary);
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-card-header h2 i {
    font-size: 1.1rem;
  }

  .pc-card-subtitle {
    color: var(--pc-secondary);
    font-size: 0.875rem;
    margin-top: 4px;
    display: block;
  }

  .pc-section {
    padding: 24px;
  }

  .pc-field-grid {
    display: grid;
    gap: 20px;
    margin-bottom: 24px;
  }

  .pc-grid-1 {
    grid-template-columns: 1fr;
  }

  .pc-grid-2 {
    grid-template-columns: repeat(2, 1fr);
  }

  .pc-field-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .pc-field-group label {
    font-weight: 500;
    color: #374151;
    font-size: 0.875rem;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .pc-field-group label i {
    color: var(--pc-primary);
    font-size: 0.9rem;
  }

  .pc-field-group input,
  .pc-field-group select {
    padding: 10px 14px;
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-md);
    font-size: 0.875rem;
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
  }

  .pc-field-group input:focus,
  .pc-field-group select:focus {
    outline: none;
    border-color: var(--pc-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
  }

  .pc-required {
    color: #dc2626;
    font-weight: 600;
  }

  /* ===== Botones de estado visuales ===== */
  .pc-status-toggle {
    display: flex;
    gap: 12px;
    margin-top: 8px;
  }

  .pc-status-btn {
    padding: 12px 24px;
    border: 2px solid var(--pc-border);
    background: var(--pc-card-bg);
    color: var(--pc-secondary);
    border-radius: var(--pc-radius-md);
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.18s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    flex: 1;
    justify-content: center;
  }

  .pc-status-btn:hover {
    border-color: #d1d5db;
    background: #f9fafb;
  }

  .pc-status-btn.active {
    border-color: var(--pc-primary);
    background: var(--pc-primary);
    color: white;
    box-shadow: 0 2px 8px rgba(37, 99, 235, 0.2);
  }

  .pc-status-btn[data-status="ACTIVO"] {
    border-color: #d1fae5;
    background: #ecfdf5;
    color: #059669;
  }

  .pc-status-btn[data-status="ACTIVO"].active {
    background: #059669;
    border-color: #059669;
    color: white;
  }

  .pc-status-btn[data-status="INACTIVO"] {
    border-color: #fee2e2;
    background: #fef2f2;
    color: #dc2626;
  }

  .pc-status-btn[data-status="INACTIVO"].active {
    background: #dc2626;
    border-color: #dc2626;
    color: white;
  }

  .pc-form-footer {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    padding-top: 24px;
    border-top: 1px solid var(--pc-border);
  }

  /* ===== Responsive ===== */
  @media (max-width: 768px) {
    .pc-wrapper.pc-white-theme {
      padding: 16px;
    }

    .pc-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 16px;
    }

    .pc-header-right {
      width: 100%;
      justify-content: flex-start;
    }

    .pc-grid-2 {
      grid-template-columns: 1fr;
    }

    .pc-section {
      padding: 20px;
    }

    .pc-form-footer {
      flex-direction: column;
    }

    .pc-form-footer .pc-btn {
      width: 100%;
      justify-content: center;
    }

    .pc-status-toggle {
      flex-direction: column;
      gap: 8px;
    }

    .pc-status-btn {
      padding: 14px 20px;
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

    .pc-card-header,
    .pc-section {
      padding: 16px;
    }
  }
</style>
