<div class="pc-wrapper pc-white-theme">
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Referenciales</span>
      <h1 id="titulo-formulario">Nuevo Artículo</h1>
      <p>Completa el formulario para registrar un nuevo artículo.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-ghost" onclick="mostrarListaArticulo()">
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
          <h2><i class="bi bi-file-earmark-text"></i> Datos del artículo</h2>
          <span class="pc-card-subtitle">Campos marcados con <span class="pc-required">*</span> son obligatorios.</span>
        </div>
      </div>

      <!-- Datos base -->
      <div class="pc-section">
        <form id="formulario_referencial" onsubmit="guardarArticulo(); return false;">
          <input type="hidden" id="id_referencial" value="0">

          <div class="pc-field-grid pc-grid-2">
            <div class="pc-field-group">
              <label for="descripcion">
                <i class="bi bi-tag"></i>
                Descripción
                <span class="pc-required">*</span>
              </label>
              <input type="text" id="descripcion" name="descripcion" required>
            </div>

            <div class="pc-field-group">
              <label for="id_marca">
                <i class="bi bi-shield"></i>
                Marca
                <span class="pc-required">*</span>
              </label>
              <select id="id_marca" name="id_marca" required>
                <option value="">Seleccionar marca</option>
              </select>
            </div>

            <div class="pc-field-group">
              <label for="id_modelo">
                <i class="bi bi-cpu"></i>
                Modelo
                <span class="pc-required">*</span>
              </label>
              <select id="id_modelo" name="id_modelo" required>
                <option value="">Seleccionar modelo</option>
              </select>
            </div>

            <div class="pc-field-group">
              <label for="id_categoria">
                <i class="bi bi-folder"></i>
                Categoría
                <span class="pc-required">*</span>
              </label>
              <select id="id_categoria" name="id_categoria" required>
                <option value="">Seleccionar categoría</option>
              </select>
            </div>

            <div class="pc-field-group">
              <label for="id_unidad">
                <i class="bi bi-rulers"></i>
                Unidad
                <span class="pc-required">*</span>
              </label>
              <select id="id_unidad" name="id_unidad" required>
                <option value="">Seleccionar unidad</option>
              </select>
            </div>

            <div class="pc-field-group">
              <label for="id_impuesto">
                <i class="bi bi-percent"></i>
                Impuesto
                <span class="pc-required">*</span>
              </label>
              <select id="id_impuesto" name="id_impuesto" required>
                <option value="">Seleccionar impuesto</option>
              </select>
            </div>

            <div class="pc-field-group">
              <label for="precio_compra">
                <i class="bi bi-cash"></i>
                Precio Compra
                <span class="pc-required">*</span>
              </label>
              <input type="text" id="precio_compra" name="precio_compra" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
            </div>

            <div class="pc-field-group">
              <label for="precio_venta">
                <i class="bi bi-cash-stack"></i>
                Precio Venta
                <span class="pc-required">*</span>
              </label>
              <input type="text" id="precio_venta" name="precio_venta" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
            </div>

            <div class="pc-field-group pc-span-2">
              <label for="descripcion_larga">
                <i class="bi bi-textarea"></i>
                Descripción Larga
              </label>
              <textarea id="descripcion_larga" name="descripcion_larga" rows="4"></textarea>
            </div>

            <div class="pc-field-group">
              <label for="estado">
                <i class="bi bi-toggle2-on"></i>
                Estado
                <span class="pc-required">*</span>
              </label>
              <div class="pc-status-filter">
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
          </div>

          <div class="pc-form-footer">
            <button type="submit" class="pc-btn pc-btn-primary">
              <i class="bi bi-check-lg"></i>
              <span id="texto-boton">Guardar Artículo</span>
            </button>
            <button type="button" class="pc-btn pc-btn-ghost" onclick="mostrarListaArticulo()">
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

  .pc-btn-outline {
    border: 1px solid var(--pc-border);
    background: transparent;
    color: var(--pc-secondary);
  }

  .pc-btn-outline:hover {
    background: var(--pc-primary);
    color: white;
    border-color: var(--pc-primary);
  }

  .pc-btn-sm {
    padding: 6px 12px;
    font-size: 0.85rem;
  }

  /* ===== Main ===== */
  .pc-main-single {
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  /* ===== Cards ===== */
  .pc-card {
    background: var(--pc-card-bg);
    border-radius: var(--pc-radius-lg);
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
    overflow: hidden;
  }

  .pc-form-card {
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  .pc-card-header {
    padding: 20px 24px;
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-card-header h2 {
    font-size: 1.25rem;
    margin: 8px 0;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .pc-card-header h2 i {
    color: var(--pc-primary);
  }

  .pc-card-subtitle {
    font-size: 0.9rem;
    color: var(--pc-secondary);
  }

  .pc-required {
    color: #dc2626;
  }

  /* ===== Secciones ===== */
  .pc-section {
    padding: 24px;
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  /* ===== Formulario ===== */
  .pc-field-grid {
    display: grid;
    gap: 20px;
  }

  .pc-grid-2 {
    grid-template-columns: 1fr 1fr;
  }

  .pc-span-2 {
    grid-column: span 2;
  }

  .pc-field-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .pc-field-group label {
    font-weight: 500;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .pc-field-group input,
  .pc-field-group select,
  .pc-field-group textarea {
    padding: 10px 12px;
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-md);
    font-size: 0.92rem;
    transition: all 0.18s ease;
    background: white;
  }

  .pc-field-group input:focus,
  .pc-field-group select:focus,
  .pc-field-group textarea:focus {
    outline: none;
    border-color: var(--pc-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
  }

  .pc-field-with-button {
    display: flex;
    gap: 8px;
  }

  .pc-field-with-button select {
    flex: 1;
  }

  .pc-status-filter {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }

  .pc-status-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border: 1px solid var(--pc-border);
    background: white;
    border-radius: var(--pc-radius-md);
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.18s ease;
  }

  .pc-status-btn.active {
    background: var(--pc-primary);
    color: white;
    border-color: var(--pc-primary);
  }

  .pc-status-btn:hover {
    border-color: var(--pc-primary);
    color: var(--pc-primary);
  }

  .pc-form-footer {
    margin-top: auto;
    padding-top: 24px;
    display: flex;
    gap: 12px;
    justify-content: flex-end;
  }

  /* ===== Responsive ===== */
  @media (max-width: 768px) {
    .pc-wrapper {
      padding: 16px;
    }

    .pc-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 16px;
    }

    .pc-grid-2 {
      grid-template-columns: 1fr;
    }

    .pc-span-2 {
      grid-column: span 1;
    }

    .pc-form-footer {
      flex-direction: column;
    }
  }
</style>
</div>