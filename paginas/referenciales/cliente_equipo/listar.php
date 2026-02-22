<div class="pc-wrapper pc-white-theme">
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Referenciales</span>
      <h1>
        <i class="bi bi-person-badge"></i>
        Cliente / Equipo
      </h1>
      <p>Gestiona la lista de relaciones cliente-equipo de tu empresa.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-primary" onclick="mostrarAgregarClienteEquipo()">
        <i class="bi bi-plus-lg"></i>
        Nuevo Cliente / Equipo
      </button>
    </div>
  </header>

  <main class="pc-main">
    <!-- Panel de filtros -->
    <section class="pc-filters-card">
      <div class="pc-filters-header">
        <h2><i class="bi bi-funnel"></i> Filtros</h2>
        <span class="pc-filters-subtitle">Refina la búsqueda de relaciones cliente-equipo</span>
      </div>

      <div class="pc-filters-body">
        <div class="pc-field-group">
          <label for="filtro-imei">
            <i class="bi bi-phone"></i>
            IMEI/Serie
          </label>
          <input type="text" id="filtro-imei" placeholder="Buscar por IMEI o serie">
        </div>

        <div class="pc-field-group">
          <label for="filtro-cliente">
            <i class="bi bi-person"></i>
            Cliente
          </label>
          <input type="text" id="filtro-cliente" placeholder="Buscar por cliente">
        </div>

        <div class="pc-field-group">
          <label for="filtro-equipo">
            <i class="bi bi-device"></i>
            Equipo
          </label>
          <input type="text" id="filtro-equipo" placeholder="Buscar por equipo">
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
        <button class="pc-btn pc-btn-ghost" onclick="limpiarFiltrosClienteEquipo()">
          <i class="bi bi-x-circle"></i> Limpiar
        </button>
      </div>
    </section>

    <section class="pc-card pc-table-card">
      <div class="pc-card-header">
        <div>
          <h2><i class="bi bi-list-ul"></i> Cliente / Equipo registrados</h2>
          <span class="pc-card-subtitle">Lista de todas las relaciones cliente-equipo</span>
        </div>
      </div>

      <div class="pc-table-wrapper">
        <table class="pc-table" id="tabla_referencial">
          <thead>
            <tr>
              <th>#</th>
              <th>Cliente</th>
              <th>Equipo</th>
              <th>IMEI/Serie</th>
              <th>Tipo Password</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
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

  /* ===== Main ===== */
  .pc-main {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 24px;
    align-items: start;
  }

  /* ===== Cards ===== */
  .pc-card {
    border-radius: var(--pc-radius-lg);
    background: var(--pc-card-bg);
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
    overflow: hidden;
  }

  .pc-filters-card {
    padding: 24px;
  }

  .pc-filters-header {
    display: flex;
    flex-direction: column;
    gap: 4px;
    margin-bottom: 20px;
  }

  .pc-filters-header h2 {
    font-size: 1.25rem;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-filters-header h2 i {
    color: var(--pc-primary);
  }

  .pc-filters-subtitle {
    font-size: 0.875rem;
    color: var(--pc-secondary);
  }

  .pc-filters-body {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 16px;
    margin-bottom: 20px;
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

  .pc-status-filter {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }

  .pc-status-btn {
    padding: 6px 12px;
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-md);
    background: #ffffff;
    color: #6b7280;
    font-size: 0.75rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .pc-status-btn:hover {
    border-color: var(--pc-primary);
    color: var(--pc-primary);
  }

  .pc-status-btn.active {
    background: var(--pc-primary);
    border-color: var(--pc-primary);
    color: #ffffff;
  }

  .pc-filters-footer {
    display: flex;
    justify-content: flex-end;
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

  /* ===== Table Card ===== */
  .pc-table-card {
    padding: 24px;
  }

  .pc-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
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

  .pc-table-wrapper {
    overflow-x: auto;
    border-radius: var(--pc-radius-md);
    border: 1px solid var(--pc-border);
  }

  .pc-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.875rem;
  }

  .pc-table thead {
    background: #f9fafb;
  }

  .pc-table th,
  .pc-table td {
    padding: 12px 16px;
    text-align: left;
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-table th {
    font-weight: 600;
    color: #374151;
  }

  .pc-table tbody tr:hover {
    background: #f9fafb;
  }

  .pc-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 8px;
    border-radius: var(--pc-radius-pill);
    font-size: 0.75rem;
    font-weight: 500;
  }

  .pc-status-active {
    background: rgba(34, 197, 94, 0.1);
    color: #16a34a;
  }

  .pc-status-inactive {
    background: rgba(239, 68, 68, 0.1);
    color: #dc2626;
  }

  .pc-actions {
    display: flex;
    gap: 6px;
  }

  .pc-btn-sm {
    padding: 6px 8px;
    font-size: 0.75rem;
  }

  .pc-btn-outline {
    background: transparent;
    color: #6b7280;
    border: 1px solid var(--pc-border);
  }

  .pc-btn-outline:hover {
    background: #f9fafb;
    border-color: #d1d5db;
  }

  .pc-btn-danger {
    background: #dc2626;
    color: #ffffff;
  }

  .pc-btn-danger:hover {
    background: #b91c1c;
  }

  .pc-no-data {
    text-align: center;
    padding: 40px 16px;
    color: #6b7280;
    font-style: italic;
  }

  .pc-no-data i {
    font-size: 2rem;
    margin-bottom: 8px;
    display: block;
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

    .pc-main {
      grid-template-columns: 1fr;
      gap: 20px;
    }

    .pc-filters-card {
      order: 2;
    }

    .pc-table-card {
      order: 1;
    }

    .pc-filters-body {
      grid-template-columns: 1fr;
    }

    .pc-table th,
    .pc-table td {
      padding: 8px 12px;
    }

    .pc-actions {
      flex-direction: column;
    }
  }
</style>
</div>