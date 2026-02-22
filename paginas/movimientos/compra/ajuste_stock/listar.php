<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado principal -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Ajustes</span>
      <h1>
        <i class="bi bi-box-seam"></i>
        Lista de Ajustes de Stock
      </h1>
      <p>Gestión completa de ajustes de stock en depósitos.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-primary" onclick="mostrarAgregarAjusteStock(); return false;">
        <i class="bi bi-plus-lg"></i>
        Nuevo Ajuste
      </button>
    </div>
  </header>

  <!-- Contenido principal en dos columnas -->
  <main class="pc-main">
    <!-- Panel de filtros -->
    <section class="pc-filters-card">
      <div class="pc-filters-header">
        <h2><i class="bi bi-funnel"></i> Filtros</h2>
        <span class="pc-filters-subtitle">Refina la búsqueda de ajustes</span>
      </div>

      <div class="pc-filters-body">
        <div class="pc-field-group">
          <label for="filtro-fecha-desde">
            <i class="bi bi-calendar-event"></i>
            Fecha desde
          </label>
          <input type="date" id="filtro-fecha-desde">
        </div>

        <div class="pc-field-group">
          <label for="filtro-fecha-hasta">
            <i class="bi bi-calendar-check"></i>
            Fecha hasta
          </label>
          <input type="date" id="filtro-fecha-hasta">
        </div>

        <div class="pc-field-group">
          <label for="filtro-estado">
            <i class="bi bi-check-circle"></i>
            Estado
          </label>
          <select id="filtro-estado">
            <option value="">Todos</option>
            <option value="ACTIVO">ACTIVO</option>
            <option value="ANULADO">ANULADO</option>
          </select>
        </div>
      </div>

      <div class="pc-filters-footer">
        <button class="pc-btn pc-btn-outline" onclick="filtrarAjusteStock()">
          <i class="bi bi-search"></i> Filtrar
        </button>
        <button class="pc-btn pc-btn-ghost" onclick="limpiarFiltrosAjusteStock()">
          <i class="bi bi-x-circle"></i> Limpiar
        </button>
      </div>
    </section>

    <!-- Tabla de ajustes -->
    <section class="pc-table-card">
      <div class="pc-table-header">
        <div>
          <h2><i class="bi bi-list-ul"></i> Ajustes registrados</h2>
          <span class="pc-table-subtitle">Listado de ajustes de stock realizados</span>
        </div>
        <div class="pc-status-indicator">
          <span class="pc-dot"></span>
          <span>Actualización automática</span>
        </div>
      </div>

      <div class="pc-table-wrapper">
        <table class="pc-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Fecha</th>
              <th>Depósito</th>
              <th>Tipo Ajuste</th>
              <th>Usuario</th>
              <th>Estado</th>
              <th>Operaciones</th>
            </tr>
          </thead>
          <tbody id="ajuste_stock_tb">
            <!-- Filas generadas dinámicamente -->
          </tbody>
        </table>
      </div>

      <footer class="pc-table-footer">
        <small>
          <i class="bi bi-info-circle"></i>
          Solo se muestran los ajustes según los filtros seleccionados.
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
    color: #374151;
  }

  /* ===== Encabezado ===== */
  .pc-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 32px;
    padding: 24px;
    background: var(--pc-bg);
    border-radius: var(--pc-radius-lg);
    box-shadow: var(--pc-shadow-soft);
  }

  .pc-header-left h1 {
    font-size: 28px;
    font-weight: 700;
    margin: 0 0 8px 0;
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .pc-header-left p {
    margin: 0;
    color: var(--pc-secondary);
    font-size: 14px;
  }

  .pc-pill {
    background: var(--pc-primary-soft);
    color: var(--pc-primary);
    padding: 4px 12px;
    border-radius: var(--pc-radius-pill);
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .pc-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border: none;
    border-radius: var(--pc-radius-md);
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
  }

  .pc-btn-primary {
    background: var(--pc-primary);
    color: white;
  }

  .pc-btn-primary:hover {
    background: var(--pc-primary-strong);
    transform: translateY(-1px);
  }

  /* ===== Contenido principal ===== */
  .pc-main {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 24px;
  }

  /* ===== Panel de filtros ===== */
  .pc-filters-card {
    background: var(--pc-card-bg);
    border-radius: var(--pc-radius-lg);
    box-shadow: var(--pc-shadow-soft);
    overflow: hidden;
  }

  .pc-filters-header {
    padding: 20px;
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-filters-header h2 {
    font-size: 18px;
    font-weight: 600;
    margin: 0 0 4px 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-filters-subtitle {
    color: var(--pc-secondary);
    font-size: 13px;
  }

  .pc-filters-body {
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 16px;
  }

  .pc-field-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .pc-field-group label {
    font-size: 13px;
    font-weight: 500;
    color: #374151;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .pc-field-group input,
  .pc-field-group select {
    padding: 10px 12px;
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-md);
    font-size: 14px;
    background: white;
    transition: border-color 0.2s ease;
  }

  .pc-field-group input:focus,
  .pc-field-group select:focus {
    outline: none;
    border-color: var(--pc-primary);
    box-shadow: 0 0 0 3px var(--pc-primary-soft);
  }

  .pc-filters-footer {
    padding: 20px;
    border-top: 1px solid var(--pc-border);
    display: flex;
    gap: 12px;
  }

  .pc-btn-outline {
    background: transparent;
    color: var(--pc-primary);
    border: 1px solid var(--pc-primary);
  }

  .pc-btn-outline:hover {
    background: var(--pc-primary);
    color: white;
  }

  .pc-btn-ghost {
    background: transparent;
    color: var(--pc-secondary);
    border: 1px solid transparent;
  }

  .pc-btn-ghost:hover {
    background: #f9fafb;
    color: #374151;
  }

  /* ===== Tabla ===== */
  .pc-table-card {
    background: var(--pc-card-bg);
    border-radius: var(--pc-radius-lg);
    box-shadow: var(--pc-shadow-soft);
    overflow: hidden;
  }

  .pc-table-header {
    padding: 20px;
    border-bottom: 1px solid var(--pc-border);
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .pc-table-header h2 {
    font-size: 18px;
    font-weight: 600;
    margin: 0 0 4px 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-table-subtitle {
    color: var(--pc-secondary);
    font-size: 13px;
  }

  .pc-status-indicator {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: var(--pc-secondary);
  }

  .pc-dot {
    width: 8px;
    height: 8px;
    background: #10b981;
    border-radius: 50%;
    animation: pulse 2s infinite;
  }

  @keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
  }

  .pc-table-wrapper {
    overflow-x: auto;
  }

  .pc-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
  }

  .pc-table th {
    background: #f9fafb;
    padding: 12px 16px;
    text-align: left;
    font-weight: 600;
    color: #374151;
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-table td {
    padding: 12px 16px;
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-table tbody tr:hover {
    background: #f9fafb;
  }

  .pc-table-footer {
    padding: 16px 20px;
    background: #f9fafb;
    border-top: 1px solid var(--pc-border);
    text-align: center;
  }

  .pc-table-footer small {
    color: var(--pc-secondary);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
  }

  /* ===== Botones de acción ===== */
  .btn-group {
    display: flex;
    gap: 4px;
  }

  .btn {
    padding: 6px 12px;
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-md);
    background: white;
    cursor: pointer;
    font-size: 12px;
    transition: all 0.2s ease;
  }

  .btn-outline-primary {
    color: var(--pc-primary);
    border-color: var(--pc-primary);
  }

  .btn-outline-primary:hover {
    background: var(--pc-primary);
    color: white;
  }

  .btn-outline-danger {
    color: #dc2626;
    border-color: #dc2626;
  }

  .btn-outline-danger:hover {
    background: #dc2626;
    color: white;
  }

  /* ===== Responsive ===== */
  @media (max-width: 768px) {
    .pc-main {
      grid-template-columns: 1fr;
    }

    .pc-header {
      flex-direction: column;
      gap: 16px;
      text-align: center;
    }

    .pc-table-wrapper {
      font-size: 12px;
    }
  }
</style>