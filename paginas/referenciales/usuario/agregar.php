<div class="pc-wrapper pc-white-theme">
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Referenciales</span>
      <h1 id="titulo-formulario">Nuevo Usuario</h1>
      <p>Completa el formulario para registrar un nuevo usuario.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-ghost" onclick="mostrarListaUsuario()">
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
          <h2><i class="bi bi-person-gear"></i> Datos del usuario</h2>
          <span class="pc-card-subtitle">Campos marcados con <span class="pc-required">*</span> son obligatorios.</span>
        </div>
      </div>

      <!-- Datos base -->
      <div class="pc-section">
        <form id="formulario_usuario" onsubmit="guardarUsuario(); return false;">
          <input type="hidden" id="id_usuario" value="0">

          <div class="pc-field-grid pc-grid-2">
            <div class="pc-field-group">
              <label for="usuario">
                <i class="bi bi-person"></i>
                Usuario
                <span class="pc-required">*</span>
              </label>
              <input type="text" id="usuario" placeholder="Nombre de usuario" required maxlength="50">
            </div>

            <div class="pc-field-group">
              <label for="password">
                <i class="bi bi-key"></i>
                Contraseña
                <span class="pc-required">*</span>
              </label>
              <input type="password" id="password" placeholder="Contraseña" required>
              <small class="pc-hint" id="hint-password">Ingrese la contraseña</small>
            </div>

            <div class="pc-field-group">
              <label for="id_cargo">
                <i class="bi bi-briefcase"></i>
                Cargo
                <span class="pc-required">*</span>
              </label>
              <div style="display: flex; gap: 8px; align-items: flex-start;">
                <select id="id_cargo" required style="flex: 1;">
                  <option value="">Seleccionar...</option>
                </select>
                <button type="button" class="pc-btn pc-btn-outline" onclick="mostrarModalCargo()" title="Crear nuevo cargo" style="padding: 10px; min-width: auto;">
                  <i class="bi bi-plus-lg"></i>
                </button>
              </div>
            </div>

            <div class="pc-field-group">
              <label for="id_permiso">
                <i class="bi bi-shield-lock"></i>
                Permiso
                <span class="pc-required">*</span>
              </label>
              <select id="id_permiso" required>
                <option value="">Seleccionar...</option>
              </select>
            </div>

            <div class="pc-field-group">
              <label for="id_sucursal">
                <i class="bi bi-building"></i>
                Sucursal
              </label>
              <select id="id_sucursal">
                <option value="">Sin sucursal asignada</option>
              </select>
            </div>

            <div class="pc-field-group">
              <label for="limite_intentos">
                <i class="bi bi-exclamation-triangle"></i>
                Límite de Intentos
                <span class="pc-required">*</span>
              </label>
              <input type="number" id="limite_intentos" placeholder="Ej: 3" value="3" min="1" max="10" required>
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
              <span id="texto-boton">Guardar Usuario</span>
            </button>
            <button type="button" class="pc-btn pc-btn-ghost" onclick="mostrarListaUsuario()">
              <i class="bi bi-x-lg"></i>
              Cancelar
            </button>
          </div>
        </form>
      </div>
    </section>
  </main>

  <!-- Modal para crear nuevo cargo -->
  <div id="modal-cargo" class="pc-modal" style="display: none;">
    <div class="pc-modal-overlay" onclick="cerrarModalCargo()"></div>
    <div class="pc-modal-content">
      <div class="pc-modal-header">
        <h3><i class="bi bi-plus-circle"></i> Nuevo Cargo</h3>
        <button class="pc-modal-close" onclick="cerrarModalCargo()">
          <i class="bi bi-x-lg"></i>
        </button>
      </div>
      <div class="pc-modal-body">
        <div class="pc-field-group">
          <label for="descripcion_cargo">
            <i class="bi bi-tag"></i>
            Descripción del Cargo
            <span class="pc-required">*</span>
          </label>
          <input type="text" id="descripcion_cargo" placeholder="Ingrese la descripción del cargo" maxlength="100">
          <small class="pc-hint">Máximo 100 caracteres</small>
        </div>
      </div>
      <div class="pc-modal-footer">
        <button class="pc-btn pc-btn-ghost" onclick="cerrarModalCargo()">
          <i class="bi bi-x-lg"></i>
          Cancelar
        </button>
        <button class="pc-btn pc-btn-primary" onclick="guardarCargo()">
          <i class="bi bi-check-lg"></i>
          Guardar Cargo
        </button>
      </div>
    </div>
  </div>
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
    gap: 8px;
    padding: 12px 20px;
    font-size: 0.95rem;
    border-radius: var(--pc-radius-md);
    transition: all 0.2s ease;
  }

  .pc-btn-primary {
    background: var(--pc-primary);
    color: #fff;
  }

  .pc-btn-primary:hover {
    background: var(--pc-primary-strong);
    transform: translateY(-1px);
  }

  .pc-btn-ghost {
    background: transparent;
    color: var(--pc-secondary);
    border: 1px solid var(--pc-border);
  }

  .pc-btn-ghost:hover {
    background: var(--pc-primary-soft);
    color: var(--pc-primary);
    border-color: var(--pc-primary);
  }

  /* ===== Main layout single ===== */
  .pc-main-single {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  /* ===== Card genérica ===== */
  .pc-card {
    background: var(--pc-card-bg);
    border-radius: var(--pc-radius-lg);
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
  }

  .pc-form-card {
    padding: 24px;
  }

  .pc-card-header {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-card-header h2 {
    font-size: 1.1rem;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-card-subtitle {
    font-size: 0.85rem;
    color: var(--pc-secondary);
    display: block;
    margin-top: 4px;
  }

  .pc-required {
    color: var(--pc-danger);
  }

  /* ===== Sección de campos ===== */
  .pc-section {
    margin-bottom: 20px;
  }

  .pc-field-grid {
    display: grid;
    gap: 20px;
  }

  .pc-grid-2 {
    grid-template-columns: repeat(2, 1fr);
  }

  /* ===== Grupo de campos ===== */
  .pc-field-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .pc-field-group label {
    font-size: 0.85rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
    color: #374151;
  }

  .pc-field-group input,
  .pc-field-group select,
  .pc-field-group textarea {
    padding: 10px 14px;
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-md);
    font-size: 0.95rem;
    background: #fff;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
    font-family: inherit;
  }

  .pc-field-group input:focus,
  .pc-field-group select:focus,
  .pc-field-group textarea:focus {
    outline: none;
    border-color: var(--pc-primary);
    box-shadow: 0 0 0 3px var(--pc-primary-soft);
  }

  .pc-hint {
    font-size: 0.75rem;
    color: var(--pc-secondary);
  }

  /* ===== Footer del formulario ===== */
  .pc-form-footer {
    display: flex;
    gap: 12px;
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid var(--pc-border);
  }

  /* ===== Responsivo ===== */
  @media (max-width: 768px) {
    .pc-header {
      flex-direction: column;
      align-items: flex-start;
    }

    .pc-grid-2 {
      grid-template-columns: 1fr;
    }
  }

  /* ===== Modal Styles ===== */
  .pc-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .pc-modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
  }

  .pc-modal-content {
    position: relative;
    background: var(--pc-card-bg);
    border-radius: var(--pc-radius-lg);
    box-shadow: var(--pc-shadow-strong);
    max-width: 500px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    border: 1px solid var(--pc-border);
  }

  .pc-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px;
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-modal-header h3 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--pc-text);
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-modal-header h3 i {
    color: var(--pc-primary);
  }

  .pc-modal-close {
    background: none;
    border: none;
    font-size: 1.25rem;
    color: var(--pc-secondary);
    cursor: pointer;
    padding: 4px;
    border-radius: var(--pc-radius-sm);
    transition: color 0.2s ease;
  }

  .pc-modal-close:hover {
    color: var(--pc-text);
    background: var(--pc-hover);
  }

  .pc-modal-body {
    padding: 24px;
  }

  .pc-modal-footer {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    padding: 20px 24px;
    border-top: 1px solid var(--pc-border);
  }
</style>
