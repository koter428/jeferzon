<div class="pc-wrapper pc-white-theme">
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Referenciales</span>
      <h1>
        <i class="bi bi-people"></i>
        Usuarios
      </h1>
      <p>Gestiona los usuarios del sistema.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-primary" onclick="mostrarAgregarUsuario()">
        <i class="bi bi-plus-lg"></i>
        Nuevo Usuario
      </button>
    </div>
  </header>

  <main class="pc-main">
    <!-- Panel de filtros -->
    <section class="pc-filters-card">
      <div class="pc-filters-header">
        <h2><i class="bi bi-funnel"></i> Filtros</h2>
        <span class="pc-filters-subtitle">Refina la búsqueda de usuarios</span>
      </div>

      <div class="pc-filters-body">
        <div class="pc-field-group">
          <label for="filtro-usuario">
            <i class="bi bi-person"></i>
            Usuario
          </label>
          <input type="text" id="filtro-usuario" placeholder="Buscar por nombre de usuario">
        </div>

        <div class="pc-field-group">
          <label for="filtro-estado">
            <i class="bi bi-toggle2-on"></i>
            Estado
          </label>
          <div class="pc-status-filter">
            <button type="button" class="pc-status-btn active" data-status="">
              <i class="bi bi-grid"></i>
              Todos
            </button>
            <button type="button" class="pc-status-btn" data-status="ACTIVO">
              <i class="bi bi-check-circle"></i>
              ACTIVO
            </button>
            <button type="button" class="pc-status-btn" data-status="INACTIVO">
              <i class="bi bi-x-circle"></i>
              INACTIVO
            </button>
            <button type="button" class="pc-status-btn" data-status="BLOQUEADO">
              <i class="bi bi-lock"></i>
              BLOQUEADO
            </button>
          </div>
        </div>

        <div class="pc-field-group">
          <label for="filtro-sucursal">
            <i class="bi bi-building"></i>
            Sucursal
          </label>
          <select id="filtro-sucursal">
            <option value="">Todas</option>
          </select>
        </div>
      </div>
    </section>

    <!-- Tabla de datos -->
    <section class="pc-table-card">
      <div class="pc-table-header">
        <h2><i class="bi bi-table"></i> Lista de Usuarios</h2>
        <span class="pc-table-subtitle" id="total-registros">0 registros encontrados</span>
      </div>

      <div class="pc-table-wrapper">
        <table class="pc-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Usuario</th>
              <th>Cargo</th>
              <th>Permiso</th>
              <th>Sucursal</th>
              <th>Intentos</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody id="tabla-usuario">
            <!-- Se cargan dinámicamente -->
          </tbody>
        </table>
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

  .pc-btn-success {
    background: var(--pc-success);
    color: #fff;
  }

  .pc-btn-success:hover {
    background: var(--pc-success-strong);
    transform: translateY(-1px);
  }

  /* ===== Main layout ===== */
  .pc-main {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  /* ===== Card de filtros ===== */
  .pc-filters-card {
    background: var(--pc-card-bg);
    border-radius: var(--pc-radius-lg);
    padding: 20px 24px;
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
  }

  .pc-filters-header {
    display: flex;
    align-items: baseline;
    gap: 10px;
    margin-bottom: 18px;
  }

  .pc-filters-header h2 {
    font-size: 1rem;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-filters-subtitle {
    font-size: 0.85rem;
    color: var(--pc-secondary);
  }

  .pc-filters-body {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
  }

  /* ===== Grupo de campos ===== */
  .pc-field-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    flex: 1;
    min-width: 200px;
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
  .pc-field-group select {
    padding: 10px 14px;
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-md);
    font-size: 0.95rem;
    background: #fff;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }

  .pc-field-group input:focus,
  .pc-field-group select:focus {
    outline: none;
    border-color: var(--pc-primary);
    box-shadow: 0 0 0 3px var(--pc-primary-soft);
  }

  /* ===== Filtro de estado (botones) ===== */
  .pc-status-filter {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }

  .pc-status-btn {
    border: 1px solid var(--pc-border);
    background: #fff;
    padding: 8px 14px;
    border-radius: var(--pc-radius-md);
    font-size: 0.85rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.15s ease;
  }

  .pc-status-btn:hover {
    background: var(--pc-primary-soft);
    border-color: var(--pc-primary);
    color: var(--pc-primary);
  }

  .pc-status-btn.active {
    background: var(--pc-primary);
    color: #fff;
    border-color: var(--pc-primary);
  }

  /* ===== Card de tabla ===== */
  .pc-table-card {
    background: var(--pc-card-bg);
    border-radius: var(--pc-radius-lg);
    padding: 20px 24px;
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
  }

  .pc-table-header {
    display: flex;
    align-items: baseline;
    gap: 10px;
    margin-bottom: 16px;
  }

  .pc-table-header h2 {
    font-size: 1rem;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-table-subtitle {
    font-size: 0.85rem;
    color: var(--pc-secondary);
  }

  .pc-table-wrapper {
    overflow-x: auto;
  }

  .pc-table {
    width: 100%;
    border-collapse: collapse;
  }

  .pc-table th,
  .pc-table td {
    text-align: left;
    padding: 12px 16px;
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-table th {
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--pc-secondary);
    font-weight: 600;
    background: #f9fafb;
  }

  .pc-table tbody tr:hover {
    background: var(--pc-primary-soft);
  }

  /* ===== Estados (badges) ===== */
  .pc-status {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: var(--pc-radius-pill);
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
  }

  .pc-status-activo {
    background: #dcfce7;
    color: #15803d;
  }

  .pc-status-inactivo {
    background: #fee2e2;
    color: #b91c1c;
  }

  .pc-status-bloqueado {
    background: #fef3c7;
    color: #a16207;
  }

  /* ===== Acciones ===== */
  .pc-actions {
    display: flex;
    gap: 6px;
  }

  .pc-action-btn {
    border: none;
    background: var(--pc-primary-soft);
    color: var(--pc-primary);
    width: 34px;
    height: 34px;
    border-radius: 8px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s ease;
  }

  .pc-action-btn:hover {
    background: var(--pc-primary);
    color: #fff;
  }

  .pc-action-btn-danger {
    background: #fee2e2;
    color: var(--pc-danger);
  }

  .pc-action-btn-danger:hover {
    background: var(--pc-danger);
    color: #fff;
  }

  .pc-action-btn-success {
    background: #dcfce7;
    color: var(--pc-success);
  }

  .pc-action-btn-success:hover {
    background: var(--pc-success);
    color: #fff;
  }

  .pc-action-btn-warning {
    background: #fef3c7;
    color: var(--pc-warning);
  }

  .pc-action-btn-warning:hover {
    background: var(--pc-warning);
    color: #fff;
  }

  /* ===== Responsivo ===== */
  @media (max-width: 768px) {
    .pc-header {
      flex-direction: column;
      align-items: flex-start;
    }

    .pc-filters-body {
      flex-direction: column;
    }

    .pc-field-group {
      min-width: 100%;
    }
  }
</style>
