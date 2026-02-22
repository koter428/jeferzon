<div class="pc-wrapper pc-white-theme">
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Referenciales</span>
      <h1>
        <i class="bi bi-box-seam"></i>
        Artículos
      </h1>
      <p>Gestiona la lista de artículos de tu empresa.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-primary" onclick="mostrarAgregarArticulo()">
        <i class="bi bi-plus-lg"></i>
        Nuevo Artículo
      </button>
    </div>
  </header>

  <main class="pc-main">
    <!-- Panel de filtros -->
    <section class="pc-filters-card">
      <div class="pc-filters-header">
        <h2><i class="bi bi-funnel"></i> Filtros</h2>
        <span class="pc-filters-subtitle">Refina la búsqueda de artículos</span>
      </div>

      <div class="pc-filters-body">
        <div class="pc-field-group">
          <label for="filtro-descripcion">
            <i class="bi bi-tag"></i>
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
        <button class="pc-btn pc-btn-ghost" onclick="limpiarFiltrosArticulo()">
          <i class="bi bi-x-circle"></i> Limpiar
        </button>
      </div>
    </section>

    <section class="pc-card pc-table-card">
      <div class="pc-card-header">
        <div>
          <h2><i class="bi bi-list-ul"></i> Artículos registrados</h2>
          <span class="pc-card-subtitle">Lista de todos los artículos</span>
        </div>
      </div>

      <div class="pc-table-wrapper">
        <table class="pc-table" id="tabla_referencial">
          <thead>
            <tr>
              <th>#</th>
              <th>Descripción</th>
              <th>Marca</th>
              <th>Modelo</th>
              <th>Categoría</th>
              <th>Unidad</th>
              <th>Precio Venta</th>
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
    --pc-radius-sm: 8px;
    --pc-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06);
    --pc-shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    --pc-text-primary: #111827;
    --pc-text-secondary: #6b7280;
    --pc-text-muted: #9ca3af;
  }

  /* ===== Layout principal ===== */
  .pc-wrapper {
    min-height: 100vh;
    background-color: var(--pc-bg);
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    color: var(--pc-text-primary);
    line-height: 1.5;
  }

  .pc-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 2rem;
    background-color: var(--pc-card-bg);
    border-bottom: 1px solid var(--pc-border);
    margin-bottom: 2rem;
  }

  .pc-header-left h1 {
    font-size: 2rem;
    font-weight: 700;
    margin: 0.5rem 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
  }

  .pc-header-left p {
    color: var(--pc-text-secondary);
    margin: 0;
  }

  .pc-pill {
    background-color: var(--pc-primary-soft);
    color: var(--pc-primary);
    padding: 0.25rem 0.75rem;
    border-radius: var(--pc-radius-sm);
    font-size: 0.875rem;
    font-weight: 500;
    display: inline-block;
    margin-bottom: 0.5rem;
  }

  .pc-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: var(--pc-radius-md);
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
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
    color: var(--pc-text-secondary);
    border: 1px solid var(--pc-border);
  }

  .pc-btn-ghost:hover {
    background-color: var(--pc-primary-soft);
    color: var(--pc-primary);
  }

  .pc-main {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem 2rem;
  }

  /* ===== Cards ===== */
  .pc-card {
    background-color: var(--pc-card-bg);
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-lg);
    box-shadow: var(--pc-shadow);
    margin-bottom: 2rem;
  }

  .pc-filters-card .pc-card-header,
  .pc-table-card .pc-card-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-card-header h2 {
    font-size: 1.25rem;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .pc-card-subtitle {
    color: var(--pc-text-secondary);
    font-size: 0.875rem;
  }

  /* ===== Filtros ===== */
  .pc-filters-body {
    padding: 1.5rem;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
  }

  .pc-field-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
  }

  .pc-field-group label {
    font-weight: 500;
    color: var(--pc-text-primary);
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .pc-field-group input,
  .pc-field-group select {
    padding: 0.75rem;
    border: 1px solid var(--pc-border);
    border-radius: var(--pc-radius-md);
    font-size: 0.875rem;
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
    gap: 0.5rem;
    flex-wrap: wrap;
  }

  .pc-status-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border: 1px solid var(--pc-border);
    background-color: white;
    border-radius: var(--pc-radius-md);
    font-size: 0.875rem;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .pc-status-btn.active {
    background-color: var(--pc-primary);
    color: white;
    border-color: var(--pc-primary);
  }

  .pc-status-btn:hover {
    border-color: var(--pc-primary);
    color: var(--pc-primary);
  }

  .pc-filters-footer {
    padding: 1rem 1.5rem;
    border-top: 1px solid var(--pc-border);
    display: flex;
    justify-content: flex-end;
  }

  /* ===== Tabla ===== */
  .pc-table-wrapper {
    overflow-x: auto;
  }

  .pc-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.875rem;
  }

  .pc-table th,
  .pc-table td {
    padding: 1rem;
    text-align: left;
    border-bottom: 1px solid var(--pc-border);
  }

  .pc-table th {
    font-weight: 600;
    color: var(--pc-text-primary);
    background-color: var(--pc-primary-soft);
  }

  .pc-table tbody tr:hover {
    background-color: var(--pc-primary-soft);
  }

  .badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: var(--pc-radius-sm);
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
  }

  .badge-light-success {
    background-color: #dcfce7;
    color: #166534;
  }

  .badge-light-danger {
    background-color: #fef2f2;
    color: #dc2626;
  }

  .btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem;
    border: 1px solid var(--pc-border);
    background-color: white;
    border-radius: var(--pc-radius-sm);
    font-size: 0.875rem;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
  }

  .btn-outline-primary:hover {
    background-color: var(--pc-primary);
    color: white;
    border-color: var(--pc-primary);
  }

  .btn-outline-danger:hover {
    background-color: #dc2626;
    color: white;
    border-color: #dc2626;
  }

  /* ===== Responsive ===== */
  @media (max-width: 768px) {
    .pc-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 1rem;
    }

    .pc-filters-body {
      grid-template-columns: 1fr;
    }

    .pc-table th,
    .pc-table td {
      padding: 0.5rem;
    }
  }
</style>
<script>
  function limpiarFiltrosArticulo() {
    $("#filtro-descripcion").val("");
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    aplicarFiltrosArticulo();
  }
</script>
</div>