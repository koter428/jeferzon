<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado principal -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Servicios</span>
      <h1>
        <i class="bi bi-tools"></i>
        Lista de Insumos Utilizados
      </h1>
      <p>Gestión completa de registros de insumos utilizados en órdenes de servicio.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-primary" onclick="mostrarAgregarInsumosUtilizado(); return false;">
        <i class="bi bi-plus-lg"></i>
        Nuevo Registro
      </button>
    </div>
  </header>

  <!-- Contenido principal en dos columnas -->
  <main class="pc-main">
    <!-- Panel de filtros -->
    <section class="pc-filters-card">
      <div class="pc-filters-header">
        <h2><i class="bi bi-funnel"></i> Filtros</h2>
        <span class="pc-filters-subtitle">Refina la búsqueda de tus registros</span>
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
          <label for="filtro-orden">
            <i class="bi bi-wrench"></i>
            Orden de Servicio
          </label>
          <input type="text" id="filtro-orden" placeholder="Número de orden">
        </div>

        <div class="pc-field-group">
          <label for="filtro-estado">
            <i class="bi bi-flag"></i>
            Estado
          </label>
          <select id="filtro-estado">
            <option value="">Todos</option>
            <option value="ACTIVO">ACTIVO</option>
            <option value="UTILIZADO">UTILIZADO</option>
            <option value="ANULADO">ANULADO</option>
          </select>
        </div>
      </div>

      <div class="pc-filters-footer">
        <button class="pc-btn pc-btn-ghost" onclick="limpiarFiltrosInsumosUtilizado()">
          <i class="bi bi-x-circle"></i> Limpiar
        </button>
      </div>
    </section>

    <!-- Tabla de insumos utilizados -->
    <section class="pc-table-card">
      <div class="pc-table-header">
        <div>
          <h2><i class="bi bi-list-ul"></i> Registros de insumos utilizados</h2>
          <span class="pc-table-subtitle">Listado general de registros de insumos</span>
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
              <th>Orden de Servicio</th>
              <th>Estado</th>
              <th>Operaciones</th>
            </tr>
          </thead>
          <tbody id="insumos_utilizado_tb">
            <!-- Filas generadas dinámicamente -->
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
    --pc-warning: #ca8a04;
    --pc-danger: #dc2626;
    --pc-info: #0891b2;
    --pc-light: #f8fafc;
    --pc-dark: #1e293b;
    --pc-muted: #64748b;
    --pc-border: #e2e8f0;
    --pc-border-light: #f1f5f9;
    --pc-shadow: rgba(0, 0, 0, 0.05);
    --pc-shadow-lg: rgba(0, 0, 0, 0.1);
  }

  /* ===== Layout ===== */
  .pc-wrapper {
    min-height: 100vh;
    background-color: var(--pc-bg);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    color: var(--pc-dark);
  }

  .pc-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.5rem 2rem;
    background-color: var(--pc-card-bg);
    border-bottom: 1px solid var(--pc-border);
    box-shadow: 0 1px 3px var(--pc-shadow);
  }

  .pc-header-left {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
  }

  .pc-header-right {
    display: flex;
    gap: 0.75rem;
  }

  .pc-pill {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    background-color: var(--pc-primary-soft);
    color: var(--pc-primary);
    font-size: 0.75rem;
    font-weight: 600;
    border-radius: 9999px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .pc-header h1 {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1.875rem;
    font-weight: 700;
    margin: 0;
    color: var(--pc-dark);
  }

  .pc-header p {
    margin: 0;
    color: var(--pc-muted);
    font-size: 0.875rem;
  }

  .pc-main {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 2rem;
    padding: 2rem;
    max-width: 1400px;
    margin: 0 auto;
  }

  /* ===== Cards ===== */
  .pc-filters-card,
  .pc-table-card {
    background-color: var(--pc-card-bg);
    border-radius: 0.75rem;
    box-shadow: 0 1px 3px var(--pc-shadow);
    border: 1px solid var(--pc-border);
    overflow: hidden;
  }

  .pc-filters-header,
  .pc-table-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--pc-border-light);
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .pc-filters-header h2,
  .pc-table-header h2 {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1.25rem;
    font-weight: 600;
    margin: 0;
    color: var(--pc-dark);
  }

  .pc-filters-subtitle,
  .pc-table-subtitle {
    color: var(--pc-muted);
    font-size: 0.875rem;
  }

  .pc-status-indicator {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--pc-success);
    font-size: 0.875rem;
  }

  .pc-dot {
    width: 8px;
    height: 8px;
    background-color: var(--pc-success);
    border-radius: 50%;
    animation: pulse 2s infinite;
  }

  @keyframes pulse {
    0%, 100% {
      opacity: 1;
    }
    50% {
      opacity: 0.5;
    }
  }

  /* ===== Filters ===== */
  .pc-filters-body {
    padding: 1.5rem;
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
  }

  .pc-filters-footer {
    padding: 1rem 1.5rem;
    border-top: 1px solid var(--pc-border-light);
    display: flex;
    justify-content: flex-end;
  }

  /* ===== Form elements ===== */
  .pc-field-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
  }

  .pc-field-group label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 500;
    color: var(--pc-dark);
    font-size: 0.875rem;
  }

  .pc-field-group input,
  .pc-field-group select {
    padding: 0.75rem;
    border: 1px solid var(--pc-border);
    border-radius: 0.375rem;
    font-size: 0.875rem;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
  }

  .pc-field-group input:focus,
  .pc-field-group select:focus {
    outline: none;
    border-color: var(--pc-primary);
    box-shadow: 0 0 0 3px var(--pc-primary-soft);
  }

  /* ===== Buttons ===== */
  .pc-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.15s ease-in-out;
  }

  .pc-btn-primary {
    background-color: var(--pc-primary);
    color: white;
  }

  .pc-btn-primary:hover {
    background-color: var(--pc-primary-strong);
  }

  .pc-btn-ghost {
    background-color: transparent;
    color: var(--pc-muted);
    border: none;
  }

  .pc-btn-ghost:hover {
    background-color: var(--pc-light);
    color: var(--pc-dark);
  }

  /* ===== Tables ===== */
  .pc-table-wrapper {
    border: 1px solid var(--pc-border);
    border-radius: 0.375rem;
    overflow: hidden;
  }

  .pc-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.875rem;
  }

  .pc-table th {
    background-color: var(--pc-light);
    padding: 0.75rem 1rem;
    text-align: left;
    font-weight: 600;
    color: var(--pc-dark);
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-table td {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid var(--pc-border-light);
  }

  .pc-table tbody tr:hover {
    background-color: var(--pc-primary-soft);
  }

  /* ===== Responsive ===== */
  @media (max-width: 1024px) {
    .pc-main {
      grid-template-columns: 1fr;
      gap: 1rem;
    }
  }

  @media (max-width: 768px) {
    .pc-header {
      flex-direction: column;
      gap: 1rem;
      text-align: center;
    }

    .pc-filters-header,
    .pc-table-header {
      flex-direction: column;
      gap: 0.5rem;
      text-align: center;
    }

    .pc-status-indicator {
      justify-content: center;
    }
  }
</style>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="/jeferzon/vistas/jquery-3.7.1.min.js"></script>
<script src="/jeferzon/vistas/util.js"></script>
<script src="/jeferzon/vistas/insumos_utilizado.js"></script>

</body>
</html>