<div class="pc-wrapper pc-white-theme">
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Referenciales</span>
      <h1 id="titulo-formulario">Nuevo Cliente / Equipo</h1>
      <p>Completa el formulario para registrar una nueva relación cliente-equipo.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-ghost" onclick="mostrarListaClienteEquipo()">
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
          <h2><i class="bi bi-file-earmark-text"></i> Datos del cliente / equipo</h2>
          <span class="pc-card-subtitle">Campos marcados con <span class="pc-required">*</span> son obligatorios.</span>
        </div>
      </div>

      <!-- Datos base -->
      <div class="pc-section">
        <form id="formulario_referencial" onsubmit="guardarClienteEquipo(); return false;">
          <input type="hidden" id="id_referencial" value="0">
          
          <div class="pc-field-grid pc-grid-2">
            <div class="pc-field-group">
              <label for="id_cliente">
                <i class="bi bi-person-check"></i>
                Cliente
                <span class="pc-required">*</span>
              </label>
              <select id="id_cliente" required>
                <option value="">Seleccionar cliente</option>
              </select>
            </div>

            <div class="pc-field-group">
              <label for="id_equipo">
                <i class="bi bi-device"></i>
                Equipo
                <span class="pc-required">*</span>
              </label>
              <select id="id_equipo" required>
                <option value="">Seleccionar equipo</option>
              </select>
            </div>

            <div class="pc-field-group">
              <label for="imei" id="label-imei">
                <i class="bi bi-phone"></i>
                IMEI
                <span class="pc-required">*</span>
              </label>
              <input type="text" id="imei" placeholder="Ingrese el IMEI" required>
            </div>

            <div class="pc-field-group">
              <label for="tipo_pass">
                <i class="bi bi-key"></i>
                Tipo de Password
                <span class="pc-required">*</span>
              </label>
              <select id="tipo_pass" required>
                <option value="">Seleccionar tipo</option>
                <option value="patron">Patrón</option>
                <option value="contrasenha">Contraseña</option>
                <option value="pin">PIN</option>
              </select>
            </div>

            <div class="pc-field-group">
              <label for="pass">
                <i class="bi bi-lock"></i>
                Password
                <span class="pc-required">*</span>
              </label>
              <input type="text" id="pass" placeholder="Ingrese el password" required>
            </div>

            <div class="pc-field-group">
              <label for="estado">
                <i class="bi bi-toggle2-on"></i>
                Estado
                <span class="pc-required">*</span>
              </label>
              <select id="estado" required>
                <option value="ACTIVO" selected>ACTIVO</option>
                <option value="INACTIVO">INACTIVO</option>
              </select>
            </div>
          </div>

          <div class="pc-form-footer">
            <button type="submit" class="pc-btn pc-btn-primary">
              <i class="bi bi-check-lg"></i>
              <span id="texto-boton">Guardar Cliente / Equipo</span>
            </button>
            <button type="button" class="pc-btn pc-btn-ghost" onclick="mostrarListaClienteEquipo()">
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

  .pc-header-left .pc-pill {
    background: var(--pc-primary-soft);
    color: var(--pc-primary);
    padding: 4px 12px;
    border-radius: var(--pc-radius-pill);
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    width: fit-content;
  }

  .pc-header-right {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .pc-main-single {
    max-width: 100%;
    width: 100%;
  }

  .pc-card.pc-form-card {
    width: 100%;
    max-width: none;
  }

  .pc-card {
    border-radius: var(--pc-radius-lg);
    background: var(--pc-card-bg);
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
    overflow: hidden;
  }

  .pc-form-card {
    padding: 24px;
  }

  .pc-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
  }

  .pc-card-header h2 {
    font-size: 1.25rem;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-card-header h2 i {
    color: var(--pc-primary);
  }

  .pc-card-subtitle {
    font-size: 0.875rem;
    color: var(--pc-secondary);
  }

  .pc-required {
    color: #dc2626;
  }

  .pc-section {
    margin-bottom: 24px;
  }

  .pc-field-grid {
    display: grid;
    gap: 16px;
  }

  .pc-grid-2 {
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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

  .pc-field-group label i {
    color: var(--pc-primary);
    font-size: 0.875rem;
  }

  .pc-field-group input,
  .pc-field-group select {
    padding: 8px 12px;
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-md);
    font-size: 0.875rem;
    background: #ffffff;
    transition: border-color 0.2s ease;
  }

  .pc-field-group input:focus,
  .pc-field-group select:focus {
    outline: none;
    border-color: var(--pc-primary);
    box-shadow: 0 0 0 3px var(--pc-primary-soft);
  }

  .pc-form-footer {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    padding-top: 24px;
    border-top: 1px solid var(--pc-border);
  }

  .pc-btn {
    padding: 8px 16px;
    border: none;
    border-radius: var(--pc-radius-md);
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
  }

  .pc-btn-primary {
    background: var(--pc-primary);
    color: #ffffff;
  }

  .pc-btn-primary:hover {
    background: var(--pc-primary-strong);
  }

  .pc-btn-ghost {
    background: transparent;
    color: #6b7280;
    border: 1px solid var(--pc-border);
  }

  .pc-btn-ghost:hover {
    background: #f9fafb;
    border-color: #d1d5db;
  }

  /* ===== Responsive ===== */
  @media (max-width: 768px) {
    .pc-wrapper {
      padding: 16px;
    }

    .pc-header {
      flex-direction: column;
      gap: 16px;
      text-align: center;
    }

    .pc-field-grid.pc-grid-2 {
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
</div>