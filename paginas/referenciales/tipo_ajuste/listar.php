<div class="pc-wrapper pc-white-theme">
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Referenciales</span>
      <h1>
        <i class="bi bi-list"></i>
        Tipos de Ajuste
      </h1>
      <p>Gestiona los tipos de ajuste de inventario disponibles en el sistema.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-primary" onclick="mostrarAgregarTipoAjuste()">
        <i class="bi bi-plus-lg"></i>
        Nuevo Tipo
      </button>
    </div>
  </header>

  <main class="pc-main">
    <!-- Panel de filtros -->
    <section class="pc-filters-card">
      <div class="pc-filters-header">
        <h2><i class="bi bi-funnel"></i> Filtros</h2>
        <span class="pc-filters-subtitle">Refina la búsqueda de tipos de ajuste</span>
      </div>

      <div class="pc-filters-body">
        <div class="pc-field-group">
          <label for="filtro-descripcion">
            <i class="bi bi-pencil"></i>
            Descripción
          </label>
          <input type="text" id="filtro-descripcion" placeholder="Buscar por descripción">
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
        <button class="pc-btn pc-btn-ghost" onclick="limpiarFiltrosTipoAjuste()">
          <i class="bi bi-x-circle"></i> Limpiar
        </button>
      </div>
    </section>

    <!-- Tabla de tipos de ajuste -->
    <section class="pc-table-card">
      <div class="pc-table-header">
        <div>
          <h2><i class="bi bi-list-ul"></i> Tipos registrados</h2>
          <span class="pc-table-subtitle">Lista de todos los tipos de ajuste</span>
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
              <th>Descripción</th>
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
          Solo se muestran los tipos según los filtros seleccionados.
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

  /* ===== Filtros ===== */
  .pc-filters-card {
    background: var(--pc-card-bg);
    border-radius: var(--pc-radius-lg);
    padding: 18px 20px 22px;
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
    height: fit-content;
  }

  .pc-filters-header {
    margin-bottom: 16px;
  }

  .pc-filters-header h2 {
    margin: 0;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-filters-header h2 i {
    color: var(--pc-primary);
  }

  .pc-filters-subtitle {
    display: block;
    margin-top: 2px;
    font-size: 0.8rem;
    color: var(--pc-secondary);
  }

  .pc-filters-body {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin-bottom: 18px;
  }

  .pc-filters-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
  }

  /* ===== Filtro de Estado Visual ===== */
  .pc-status-filter {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }

  .pc-status-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: var(--pc-radius-pill);
    border: 1px solid var(--pc-border);
    background: #ffffff;
    color: var(--pc-secondary);
    font-size: 0.85rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.18s ease;
    white-space: nowrap;
  }

  .pc-status-btn:hover {
    background: #f3f4f6;
    border-color: #d1d5db;
  }

  .pc-status-btn.active {
    background: var(--pc-primary);
    color: #ffffff;
    border-color: var(--pc-primary);
    box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);
  }

  .pc-status-btn[data-status="ACTIVO"] {
    border-color: #10b981;
    color: #10b981;
  }

  .pc-status-btn[data-status="ACTIVO"]:hover,
  .pc-status-btn[data-status="ACTIVO"].active {
    background: #10b981;
    color: #ffffff;
    border-color: #10b981;
    box-shadow: 0 2px 8px rgba(16, 185, 129, 0.25);
  }

  .pc-status-btn[data-status="INACTIVO"] {
    border-color: #ef4444;
    color: #ef4444;
  }

  .pc-status-btn[data-status="INACTIVO"]:hover,
  .pc-status-btn[data-status="INACTIVO"].active {
    background: #ef4444;
    color: #ffffff;
    border-color: #ef4444;
    box-shadow: 0 2px 8px rgba(239, 68, 68, 0.25);
  }

  .pc-status-btn i {
    font-size: 0.9rem;
  }

  /* ===== Tabla con header ===== */
  .pc-table-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 14px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e5e7eb;
    margin-bottom: 10px;
  }

  .pc-table-header h2 {
    margin: 0;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-table-header h2 i {
    color: var(--pc-primary);
  }

  .pc-table-subtitle {
    display: block;
    margin-top: 2px;
    font-size: 0.8rem;
    color: var(--pc-secondary);
  }

  .pc-status-indicator {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.8rem;
    color: var(--pc-secondary);
  }

  .pc-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10b981;
    display: inline-block;
  }

  .pc-table-footer {
    margin-top: 16px;
    padding-top: 12px;
    border-top: 1px solid #e5e7eb;
    text-align: center;
  }

  .pc-table-footer small {
    font-size: 0.8rem;
    color: var(--pc-secondary);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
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

    .pc-filters-card {
      padding: 14px 16px 18px;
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

  @media (max-width: 480px) {
    .pc-status-filter {
      flex-direction: column;
      width: 100%;
    }

    .pc-status-btn {
      justify-content: center;
      width: 100%;
      padding: 10px 14px;
    }

    .pc-status-btn i {
      font-size: 1rem;
    }
  }
</style>
