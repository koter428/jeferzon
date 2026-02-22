<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado principal -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Servicios</span>
      <h1>
        <i class="bi bi-check-circle"></i>
        Lista de Servicios Terminados
      </h1>
      <p>Gestión completa de servicios terminados y entregas realizadas.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-primary" onclick="mostrarAgregarServicioTerminado(); return false;">
        <i class="bi bi-plus-lg"></i>
        Nuevo Servicio Terminado
      </button>
    </div>
  </header>

  <!-- Contenido principal en dos columnas -->
  <main class="pc-main">
    <!-- Panel de filtros -->
    <section class="pc-filters-card">
      <div class="pc-filters-header">
        <h2><i class="bi bi-funnel"></i> Filtros</h2>
        <span class="pc-filters-subtitle">Refina la búsqueda de tus servicios terminados</span>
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
          <label for="filtro-cliente">
            <i class="bi bi-person"></i>
            Cliente
          </label>
          <input type="text" id="filtro-cliente" placeholder="Nombre del cliente">
        </div>

        <div class="pc-field-group">
          <label for="filtro-equipo">
            <i class="bi bi-gear"></i>
            Equipo
          </label>
          <input type="text" id="filtro-equipo" placeholder="Descripción del equipo">
        </div>
      </div>

      <div class="pc-filters-footer">
        <button class="pc-btn pc-btn-ghost" onclick="limpiarFiltrosServicioTerminado()">
          <i class="bi bi-x-circle"></i> Limpiar
        </button>
      </div>
    </section>

    <!-- Tabla de servicios terminados -->
    <section class="pc-table-card">
      <div class="pc-table-header">
        <div>
          <h2><i class="bi bi-list-ul"></i> Servicios terminados registrados</h2>
          <span class="pc-table-subtitle">Listado general de servicios terminados</span>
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
              <th>Cliente</th>
              <th>Equipo</th>
              <th>Observaciones</th>
              <th>Total</th>
              <th>Estado</th>
              <th>Operaciones</th>
            </tr>
          </thead>
          <tbody id="servicio_terminado_tb">
            <!-- Filas generadas dinámicamente -->
          </tbody>
        </table>
      </div>

      <footer class="pc-table-footer">
        <small>
          <i class="bi bi-info-circle"></i>
          Solo se muestran los servicios terminados según los filtros seleccionados.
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
    gap: 24px;
    padding: 18px 22px;
    border-radius: var(--pc-radius-lg);
    background: #ffffff;
    color: #0f172a;
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
  }

  .pc-header-left h1 {
    font-size: 1.65rem;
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
    font-size: 0.9rem;
    color: var(--pc-secondary);
  }

  .pc-header-right {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .pc-pill {
    display: inline-block;
    padding: 4px 12px;
    border-radius: var(--pc-radius-pill);
    background: var(--pc-primary-soft);
    color: var(--pc-primary);
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .pc-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: var(--pc-radius-md);
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .pc-btn-primary {
    background: var(--pc-primary);
    color: #ffffff;
  }

  .pc-btn-primary:hover {
    background: var(--pc-primary-strong);
  }

  .pc-btn-outline {
    background: transparent;
    color: var(--pc-primary);
    border: 1px solid var(--pc-primary);
  }

  .pc-btn-outline:hover {
    background: var(--pc-primary);
    color: #ffffff;
  }

  .pc-btn-ghost {
    background: transparent;
    color: var(--pc-secondary);
    border: 1px solid var(--pc-border);
  }

  .pc-btn-ghost:hover {
    background: var(--pc-border);
  }

  /* ===== Main layout ===== */
  .pc-main {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 24px;
    flex: 1;
  }

  /* ===== Filters ===== */
  .pc-filters-card {
    display: flex;
    flex-direction: column;
    gap: 16px;
    padding: 20px;
    border-radius: var(--pc-radius-lg);
    background: var(--pc-card-bg);
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
  }

  .pc-filters-header h2 {
    font-size: 1.125rem;
    margin: 0 0 4px;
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
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .pc-field-group input,
  .pc-field-group select {
    padding: 8px 12px;
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-md);
    font-size: 0.875rem;
    background: #ffffff;
    color: #0f172a;
  }

  .pc-field-group input:focus,
  .pc-field-group select:focus {
    outline: none;
    border-color: var(--pc-primary);
    box-shadow: 0 0 0 3px var(--pc-primary-soft);
  }

  .pc-filters-footer {
    display: flex;
    justify-content: flex-end;
  }

  /* ===== Table ===== */
  .pc-table-card {
    display: flex;
    flex-direction: column;
    gap: 16px;
    padding: 20px;
    border-radius: var(--pc-radius-lg);
    background: var(--pc-card-bg);
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
  }

  .pc-table-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
  }

  .pc-table-header h2 {
    font-size: 1.125rem;
    margin: 0 0 4px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-table-header h2 i {
    color: var(--pc-primary);
  }

  .pc-table-subtitle {
    font-size: 0.875rem;
    color: var(--pc-secondary);
  }

  .pc-status-indicator {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.875rem;
    color: var(--pc-secondary);
  }

  .pc-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10b981;
    animation: pulse 2s infinite;
  }

  @keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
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

  .pc-table thead th {
    padding: 12px 16px;
    text-align: left;
    font-weight: 600;
    color: #374151;
    background: #f9fafb;
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-table tbody td {
    padding: 12px 16px;
    border-bottom: 1px solid var(--pc-border);
    color: #0f172a;
  }

  .pc-table tbody tr:hover {
    background: #f9fafb;
  }

  .pc-table-footer {
    text-align: center;
    color: var(--pc-secondary);
  }

  .pc-table-footer small {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 0.75rem;
  }

  /* ===== Responsive ===== */
  @media (max-width: 768px) {
    .pc-main {
      grid-template-columns: 1fr;
    }

    .pc-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 16px;
    }

    .pc-header-right {
      width: 100%;
      justify-content: flex-end;
    }

    .pc-table-wrapper {
      font-size: 0.75rem;
    }

    .pc-table thead th,
    .pc-table tbody td {
      padding: 8px;
    }
  }
</style>