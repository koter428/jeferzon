<div class="pc-wrapper pc-white-theme">
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Referenciales</span>
      <h1>
        <i class="bi bi-receipt"></i>
        Timbrados
      </h1>
      <p>Gestiona los timbrados para facturación.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-primary" onclick="mostrarAgregarTimbrado()">
        <i class="bi bi-plus-lg"></i>
        Nuevo Timbrado
      </button>
    </div>
  </header>

  <main class="pc-main">
    <!-- Panel de filtros -->
    <section class="pc-filters-card">
      <div class="pc-filters-header">
        <h2><i class="bi bi-funnel"></i> Filtros</h2>
        <span class="pc-filters-subtitle">Refina la búsqueda de timbrados</span>
      </div>

      <div class="pc-filters-body">
        <div class="pc-field-group">
          <label for="filtro-nro-timbrado">
            <i class="bi bi-pencil"></i>
            Nro. Timbrado
          </label>
          <input type="text" id="filtro-nro-timbrado" placeholder="Buscar por número de timbrado">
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
            <button type="button" class="pc-status-btn" data-status="PENDIENTE">
              <i class="bi bi-clock"></i>
              PENDIENTE
            </button>
            <button type="button" class="pc-status-btn" data-status="BAJA">
              <i class="bi bi-x-circle"></i>
              BAJA
            </button>
          </div>
        </div>

        <div class="pc-field-group">
          <label for="filtro-tipo">
            <i class="bi bi-receipt"></i>
            Tipo
          </label>
          <select id="filtro-tipo">
            <option value="">Todos</option>
            <option value="FACTURA">FACTURA</option>
            <option value="NOTA CREDITO">NOTA CREDITO</option>
            <option value="NOTA DEBITO">NOTA DEBITO</option>
            <option value="REMISION">REMISION</option>
          </select>
        </div>
      </div>
    </section>

    <!-- Tabla de datos -->
    <section class="pc-table-card">
      <div class="pc-table-header">
        <h2><i class="bi bi-table"></i> Lista de Timbrados</h2>
        <span class="pc-table-subtitle" id="total-registros">0 registros encontrados</span>
      </div>

      <div class="pc-table-wrapper">
        <table class="pc-table">
          <thead>
            <tr>
              <th>Nro. Timbrado</th>
              <th>Sucursal</th>
              <th>Expedición</th>
              <th>Rango</th>
              <th>Actual</th>
              <th>Emisión</th>
              <th>Vencimiento</th>
              <th>Estado</th>
              <th>Tipo</th>
              <th>Usuario</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody id="tabla-timbrado">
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

  .pc-btn-success {
    background: #16a34a;
    color: #ffffff;
    font-weight: 600;
    box-shadow: 0 10px 22px rgba(22, 163, 74, 0.35);
  }

  .pc-btn-success:hover {
    background: #15803d;
    box-shadow: 0 12px 30px rgba(22, 163, 74, 0.5);
    transform: translateY(-1px);
  }

  .pc-btn-warning {
    background: #ca8a04;
    color: #ffffff;
    font-weight: 600;
  }

  .pc-btn-warning:hover {
    background: #a16207;
  }

  .pc-btn-danger {
    background: #dc2626;
    color: #ffffff;
    font-weight: 600;
  }

  .pc-btn-danger:hover {
    background: #b91c1c;
  }

  .pc-btn-ghost {
    background: transparent;
    color: var(--pc-secondary);
  }

  .pc-btn-ghost:hover {
    background: #f3f4f6;
    color: #111827;
  }

  .pc-btn-sm {
    padding: 6px 14px;
    font-size: 0.85rem;
  }

  /* ===== Layout principal ===== */
  .pc-main {
    max-width: 1400px;
    margin: 0 auto;
  }

  .pc-card {
    background: var(--pc-card-bg);
    border-radius: var(--pc-radius-lg);
    padding: 18px 20px 22px;
    box-shadow: var(--pc-shadow-soft);
    border: 1px solid var(--pc-border);
    margin-bottom: 20px;
  }

  .pc-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 14px;
    padding-bottom: 10px;
    border-bottom: 1px dashed #e5e7eb;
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

  /* ===== Filtros ===== */
  .pc-filters-card {
    margin-bottom: 20px;
  }

  .pc-filters-header {
    margin-bottom: 16px;
  }

  .pc-filters-body {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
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
    font-size: 0.9rem;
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

  .pc-status-filter {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }

  .pc-status-btn {
    border: 1px solid var(--pc-border);
    background: #ffffff;
    color: var(--pc-secondary);
    padding: 6px 12px;
    border-radius: var(--pc-radius-md);
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.15s ease;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .pc-status-btn:hover {
    background: #f9fafb;
  }

  .pc-status-btn.active {
    background: var(--pc-primary);
    color: #ffffff;
    border-color: var(--pc-primary);
  }

  .pc-status-btn i {
    font-size: 0.9rem;
  }

  /* ===== Tabla ===== */
  .pc-table-card {
    margin-bottom: 20px;
  }

  .pc-table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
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
    font-size: 0.85rem;
    color: var(--pc-secondary);
  }

  .pc-table-wrapper {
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

  /* ===== Estados ===== */
  .pc-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: var(--pc-radius-pill);
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .pc-status-activo {
    background: rgba(22, 163, 74, 0.1);
    color: #15803d;
    border: 1px solid rgba(22, 163, 74, 0.2);
  }

  .pc-status-pendiente {
    background: rgba(202, 138, 4, 0.1);
    color: #a16207;
    border: 1px solid rgba(202, 138, 4, 0.2);
  }

  .pc-status-baja {
    background: rgba(220, 38, 38, 0.1);
    color: #b91c1c;
    border: 1px solid rgba(220, 38, 38, 0.2);
  }

  /* ===== Acciones ===== */
  .pc-actions {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
  }

  .pc-action-btn {
    border: none;
    background: transparent;
    color: var(--pc-secondary);
    cursor: pointer;
    padding: 6px;
    border-radius: var(--pc-radius-md);
    transition: all 0.15s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  .pc-action-btn:hover {
    background: #f3f4f6;
    color: #111827;
  }

  .pc-action-btn i {
    font-size: 1rem;
  }

  /* ===== Responsivo ===== */
  @media (max-width: 1024px) {
    .pc-table-wrapper {
      font-size: 0.8rem;
    }

    .pc-table thead th,
    .pc-table tbody td {
      padding: 8px;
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
      justify-content: flex-start;
      margin-top: 12px;
    }

    .pc-filters-body {
      grid-template-columns: 1fr;
    }

    .pc-table-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 8px;
    }

    .pc-status-filter {
      justify-content: center;
    }

    .pc-actions {
      justify-content: center;
    }
  }

  @media (max-width: 480px) {
    .pc-table {
      font-size: 0.75rem;
    }

    .pc-table thead th,
    .pc-table tbody td {
      padding: 6px;
    }
  }
</style>