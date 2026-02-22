<div class="pc-wrapper pc-white-theme">
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Referenciales</span>
      <h1>
        <i class="bi bi-shop"></i>
        Sucursales
      </h1>
      <p>Gestiona las sucursales de tu empresa.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-primary" onclick="mostrarAgregarSucursal()">
        <i class="bi bi-plus-lg"></i>
        Nueva Sucursal
      </button>
    </div>
  </header>

  <main class="pc-main">
    <!-- Panel de filtros -->
    <section class="pc-filters-card">
      <div class="pc-filters-header">
        <h2><i class="bi bi-funnel"></i> Filtros</h2>
        <span class="pc-filters-subtitle">Refina la búsqueda de sucursales</span>
      </div>

      <div class="pc-filters-body">
        <div class="pc-field-group">
          <label for="filtro-nombre">
            <i class="bi bi-building"></i>
            Nombre
          </label>
          <input type="text" id="filtro-nombre" placeholder="Buscar por nombre">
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
          </div>
        </div>
      </div>

      <div class="pc-filters-footer">
        <button class="pc-btn pc-btn-ghost" onclick="limpiarFiltrosSucursal()">
          <i class="bi bi-x-circle"></i> Limpiar
        </button>
      </div>
    </section>

    <!-- Tabla de sucursales -->
    <section class="pc-table-card">
      <div class="pc-table-header">
        <div>
          <h2><i class="bi bi-list-ul"></i> Sucursales registradas</h2>
          <span class="pc-table-subtitle">Lista de todas las sucursales</span>
        </div>
        <div class="pc-status-indicator">
          <span class="pc-dot"></span>
          <span>Actualización automática</span>
        </div>
      </div>

      <div class="pc-table-wrapper">
        <table class="pc-table" id="tabla_referencial">
          <thead>
            <tr>
              <th>#</th>
              <th>Nombre</th>
              <th>Dirección</th>
              <th>Teléfono</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
      </div>

      <footer class="pc-table-footer">
        <small>
          <i class="bi bi-info-circle"></i>
          Solo se muestran las sucursales según los filtros seleccionados.
        </small>
      </footer>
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

  /* ===== Layout principal ===== */
  .pc-main {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 24px;
    align-items: start;
  }

  .pc-main-single {
    max-width: 1120px;
    margin: 0 auto;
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

  /* ===== Tabla ===== */
  .pc-table-card {
    background: var(--pc-card-bg);
    border-radius: var(--pc-radius-lg);
    padding: 18px 22px;
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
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
    }
  }

  /* ===== Filtros visuales ===== */
  .pc-filters-card {
    background: var(--pc-card-bg);
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-lg);
    box-shadow: var(--pc-shadow-soft);
    margin-bottom: 24px;
    overflow: hidden;
  }

  .pc-filters-header {
    padding: 20px 24px 16px;
    border-bottom: 1px solid var(--pc-border);
    background: linear-gradient(135deg, var(--pc-primary-soft), rgba(37, 99, 235, 0.02));
  }

  .pc-filters-header h2 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--pc-primary);
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-filters-header h2 i {
    font-size: 1.1rem;
  }

  .pc-filters-subtitle {
    color: var(--pc-secondary);
    font-size: 0.875rem;
    margin-top: 4px;
    display: block;
  }

  .pc-filters-body {
    padding: 20px 24px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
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

  .pc-field-group input {
    padding: 10px 14px;
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-md);
    font-size: 0.875rem;
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
  }

  .pc-field-group input:focus {
    outline: none;
    border-color: var(--pc-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
  }

  .pc-status-filter {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }

  .pc-status-btn {
    padding: 8px 16px;
    border: 1px solid var(--pc-border);
    background: var(--pc-card-bg);
    color: var(--pc-secondary);
    border-radius: var(--pc-radius-pill);
    font-size: 0.8rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.18s ease;
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
  }

  .pc-status-btn:hover {
    background: #f9fafb;
    border-color: #d1d5db;
  }

  .pc-status-btn.active {
    background: var(--pc-primary);
    color: white;
    border-color: var(--pc-primary);
  }

  .pc-status-btn[data-status="ACTIVO"] {
    color: #059669;
    border-color: #d1fae5;
    background: #ecfdf5;
  }

  .pc-status-btn[data-status="ACTIVO"].active {
    background: #059669;
    color: white;
  }

  .pc-status-btn[data-status="INACTIVO"] {
    color: #dc2626;
    border-color: #fee2e2;
    background: #fef2f2;
  }

  .pc-status-btn[data-status="INACTIVO"].active {
    background: #dc2626;
    color: white;
  }

  .pc-filters-footer {
    padding: 16px 24px 20px;
    border-top: 1px solid var(--pc-border);
    background: #fafafa;
  }

  .pc-btn-ghost {
    background: transparent;
    color: var(--pc-secondary);
    border: 1px solid var(--pc-border);
    padding: 8px 16px;
    font-size: 0.875rem;
  }

  .pc-btn-ghost:hover {
    background: #f3f4f6;
    border-color: #d1d5db;
  }

  /* ===== Tabla mejorada ===== */
  .pc-table-card {
    background: var(--pc-card-bg);
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-lg);
    box-shadow: var(--pc-shadow-soft);
    overflow: hidden;
  }

  .pc-table-header {
    padding: 20px 24px 16px;
    border-bottom: 1px solid var(--pc-border);
    background: linear-gradient(135deg, var(--pc-primary-soft), rgba(37, 99, 235, 0.02));
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .pc-table-header h2 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--pc-primary);
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-table-header h2 i {
    font-size: 1.1rem;
  }

  .pc-table-subtitle {
    color: var(--pc-secondary);
    font-size: 0.875rem;
    margin-top: 4px;
    display: block;
  }

  .pc-status-indicator {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.8rem;
    color: var(--pc-secondary);
  }

  .pc-dot {
    width: 6px;
    height: 6px;
    background: #10b981;
    border-radius: 50%;
    animation: pulse 2s infinite;
  }

  @keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
  }

  .pc-table-footer {
    padding: 16px 24px;
    border-top: 1px solid var(--pc-border);
    background: #fafafa;
    text-align: center;
  }

  .pc-table-footer small {
    color: var(--pc-secondary);
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
  }

  /* ===== Responsive ===== */
  @media (max-width: 768px) {
    .pc-filters-body {
      grid-template-columns: 1fr;
      gap: 16px;
    }

    .pc-table-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 8px;
    }

    .pc-status-indicator {
      font-size: 0.75rem;
    }
  }

  @media (max-width: 576px) {
    .pc-filters-card,
    .pc-table-card {
      margin-bottom: 16px;
    }

    .pc-filters-header,
    .pc-filters-body,
    .pc-filters-footer,
    .pc-table-header,
    .pc-table-footer {
      padding-left: 16px;
      padding-right: 16px;
    }

    .pc-status-filter {
      justify-content: center;
    }

    .pc-status-btn {
      flex: 1;
      justify-content: center;
      min-width: 80px;
    }
  }
</style>
