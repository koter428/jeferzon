<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado principal -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Ventas</span>
      <h1>
        <i class="bi bi-clock-history"></i>
        Lista de Aperturas y Cierres
      </h1>
      <p>Consulta, filtra y gestiona todas las aperturas y cierres de caja.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-primary" onclick="mostrarAgregarAperturaCierre()">
        <i class="bi bi-plus-lg"></i>
        Nueva Apertura
      </button>
    </div>
  </header>

  <!-- Contenido principal en dos columnas -->
  <main class="pc-main">
    <!-- Panel de filtros -->
    <section class="pc-filters-card">
      <div class="pc-filters-header">
        <h2><i class="bi bi-funnel"></i> Filtros</h2>
        <span class="pc-filters-subtitle">Refina la búsqueda de aperturas y cierres</span>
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
          <label for="filtro-caja">
            <i class="bi bi-house-door"></i>
            Caja
          </label>
          <input type="text" id="filtro-caja" placeholder="Nombre de la caja">
        </div>

        <div class="pc-field-group">
          <label for="filtro-estado">
            <i class="bi bi-flag"></i>
            Estado
          </label>
          <select id="filtro-estado">
            <option value="">Todos</option>
            <option value="ABIERTA">ABIERTA</option>
            <option value="CERRADA">CERRADA</option>
            <option value="ANULADA">ANULADA</option>
          </select>
        </div>
      </div>

      <div class="pc-filters-footer">
        <button class="pc-btn pc-btn-ghost" onclick="limpiarFiltrosAperturaCierre()">
          <i class="bi bi-x-circle"></i> Limpiar
        </button>
      </div>
    </section>

    <!-- Tabla de aperturas y cierres -->
    <section class="pc-table-card">
      <div class="pc-table-header">
        <div>
          <h2><i class="bi bi-list-ul"></i> Aperturas y cierres registrados</h2>
          <span class="pc-table-subtitle">Listado general de aperturas y cierres de caja</span>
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
              <th>ID</th>
              <th>Caja</th>
              <th>Fecha Apertura</th>
              <th>Fecha Cierre</th>
              <th>Saldo Inicial</th>
              <th>Saldo Final</th>
              <th>Estado</th>
              <th>Operaciones</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>

      <footer class="pc-table-footer">
        <small>
          <i class="bi bi-info-circle"></i>
          Solo se muestran los registros según los filtros seleccionados.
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
    padding: 9px 19px;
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

  .pc-btn-outline {
    background: #ffffff;
    border: 1px solid var(--pc-primary);
    color: var(--pc-primary);
  }

  .pc-btn-outline:hover {
    background: var(--pc-primary-soft);
  }

  .pc-btn-ghost {
    background: transparent;
    color: var(--pc-secondary);
  }

  .pc-btn-ghost:hover {
    background: #f3f4f6;
    color: #111827;
  }

  .pc-btn-success {
    background: #16a34a;
    color: #ffffff;
    font-weight: 600;
    box-shadow: 0 10px 22px rgba(22, 163, 74, 0.35);
  }

  .pc-btn-success:hover {
    transform: translateY(-1px);
    box-shadow: 0 12px 30px rgba(22, 163, 74, 0.45);
    background: #15803d;
  }

  .pc-btn-warning {
    background: #d97706;
    color: #ffffff;
    font-weight: 600;
    box-shadow: 0 10px 22px rgba(217, 119, 6, 0.35);
  }

  .pc-btn-warning:hover {
    transform: translateY(-1px);
    box-shadow: 0 12px 30px rgba(217, 119, 6, 0.45);
    background: #b45309;
  }

  .pc-btn-info {
    background: #0891b2;
    color: #ffffff;
    font-weight: 600;
    box-shadow: 0 10px 22px rgba(8, 145, 178, 0.35);
  }

  .pc-btn-info:hover {
    transform: translateY(-1px);
    box-shadow: 0 12px 30px rgba(8, 145, 178, 0.45);
    background: #0e7490;
  }

  .pc-btn-secondary {
    background: #6b7280;
    color: #ffffff;
    font-weight: 600;
    box-shadow: 0 10px 22px rgba(107, 114, 128, 0.35);
  }

  .pc-btn-secondary:hover {
    transform: translateY(-1px);
    box-shadow: 0 12px 30px rgba(107, 114, 128, 0.45);
    background: #4b5563;
  }

  /* ===== Estilos para botones en tabla ===== */
  .pc-table .pc-btn {
    margin: 0 2px;
    padding: 4px 8px;
    font-size: 0.75rem;
    border-radius: var(--pc-radius-pill);
    white-space: nowrap;
  }

  .pc-table .pc-btn i {
    font-size: 0.8rem;
    margin-right: 4px;
  }

  /* ===== Layout principal ===== */
  .pc-main {
    display: grid;
    grid-template-columns: minmax(260px, 320px) minmax(0, 1fr);
    gap: 20px;
  }

  /* ===== Tarjeta de filtros ===== */
  .pc-filters-card {
    background: #ffffff;
    color: #0f172a;
    border-radius: var(--pc-radius-lg);
    padding: 18px 18px 16px;
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
    display: flex;
    flex-direction: column;
  }

  .pc-filters-header h2 {
    margin: 0;
    font-size: 1.05rem;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pc-filters-header h2 i {
    font-size: 1.1rem;
    color: var(--pc-primary);
  }

  .pc-filters-subtitle {
    display: block;
    margin-top: 4px;
    font-size: 0.8rem;
    color: var(--pc-secondary);
  }

  .pc-filters-body {
    margin-top: 14px;
    display: grid;
    grid-template-columns: 1fr;
    gap: 12px;
  }

  .pc-field-group {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .pc-field-group label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #111827;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .pc-field-group label i {
    font-size: 0.9rem;
    color: var(--pc-primary);
  }

  .pc-field-group input,
  .pc-field-group select {
    border-radius: var(--pc-radius-md);
    border: 1px solid var(--pc-border);
    background: #ffffff;
    color: #111827;
    padding: 8px 10px;
    font-size: 0.85rem;
    outline: none;
    transition: all 0.16s ease;
  }

  .pc-field-group input::placeholder {
    color: #9ca3af;
  }

  .pc-field-group input:focus,
  .pc-field-group select:focus {
    border-color: var(--pc-primary);
    box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.35);
  }

  .pc-filters-footer {
    margin-top: 14px;
    padding-top: 10px;
    border-top: 1px dashed #e5e7eb;
    display: flex;
    justify-content: flex-end;
    gap: 8px;
  }

  /* ===== Tarjeta de tabla ===== */
  .pc-table-card {
    background: var(--pc-card-bg);
    border-radius: var(--pc-radius-lg);
    padding: 18px 18px 10px;
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
    display: flex;
    flex-direction: column;
    min-height: 0;
  }

  .pc-table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e5e7eb;
  }

  .pc-table-header h2 {
    margin: 0;
    font-size: 1.05rem;
    display: flex;
    align-items: center;
    gap: 8px;
    color: #0f172a;
  }

  .pc-table-header h2 i {
    color: var(--pc-primary);
  }

  .pc-table-subtitle {
    display: block;
    margin-top: 2px;
    font-size: 0.78rem;
    color: var(--pc-secondary);
  }

  .pc-status-indicator {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.8rem;
    color: var(--pc-secondary);
    background: #f9fafb;
    padding: 4px 10px;
    border-radius: var(--pc-radius-pill);
    border: 1px solid #e5e7eb;
  }

  .pc-dot {
    width: 8px;
    height: 8px;
    border-radius: 999px;
    background: #22c55e;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.25);
  }

  /* ===== Tabla ===== */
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

  .pc-table-footer {
    padding: 8px 2px 4px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: var(--pc-secondary);
    font-size: 0.75rem;
  }

  .pc-table-footer i {
    margin-right: 4px;
  }

  /* ===== Estilos para SweetAlert2 modal ===== */
  .swal-wide {
    width: 90% !important;
    max-width: 1200px !important;
  }

  .swal2-html-container {
    max-height: 70vh;
    overflow-y: auto;
  }

  /* ===== Responsivo ===== */
  @media (max-width: 992px) {
    .pc-main {
      grid-template-columns: 100%;
    }

    .pc-filters-card {
      order: 2;
    }

    .pc-table-card {
      order: 1;
    }
  }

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
    }

    .pc-btn-primary {
      width: 100%;
      justify-content: center;
    }

    .pc-table-header {
      flex-direction: column;
      align-items: flex-start;
    }

    .pc-status-indicator {
      margin-top: 4px;
    }
  }

  @media (max-width: 576px) {
    .pc-wrapper.pc-white-theme {
      padding: 12px;
    }

    .pc-header {
      padding: 14px 14px;
    }

    .pc-header-left h1 {
      font-size: 1.35rem;
    }

    .pc-table-wrapper {
      border-radius: 10px;
    }
  }
</style>

<!-- Scripts necesarios -->
<script src="../../../vistas/jquery-3.7.1.min.js"></script>
<script src="../../../vistas/util.js"></script>
<script src="../../../vistas/caja_apertura_cierre.js"></script>

<script>
// Inicializar la página cuando se carga directamente
document.addEventListener('DOMContentLoaded', function() {
    // Si no hay contenido principal cargado dinámicamente, cargar la tabla
    if (!$('#contenido-principal').length || $('#contenido-principal').html().trim() === '') {
        cargarTablaAperturaCierre();
    }
});
</script>