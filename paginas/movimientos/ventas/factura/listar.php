<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado principal -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Ventas</span>
      <h1>
        <i class="bi bi-calculator-fill"></i>
        Lista de Facturas de Venta
      </h1>
      <p>Gestión completa de facturas de venta emitidas a clientes.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-primary" onclick="mostrarAgregarFacturaVenta(); return false;">
        <i class="bi bi-plus-lg"></i>
        Nueva Factura
      </button>
    </div>
  </header>

  <!-- Contenido principal en dos columnas -->
  <main class="pc-main">
    <!-- Panel de filtros -->
    <section class="pc-filters-card">
      <div class="pc-filters-header">
        <h2><i class="bi bi-funnel"></i> Filtros</h2>
        <span class="pc-filters-subtitle">Refina la búsqueda de tus facturas</span>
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
          <label for="filtro-proveedor">
            <i class="bi bi-person-circle"></i>
            Cliente
          </label>
          <input type="text" id="filtro-cliente" placeholder="Nombre del cliente">
        </div>

        <div class="pc-field-group">
          <label for="filtro-estado">
            <i class="bi bi-flag"></i>
            Estado
          </label>
          <select id="filtro-estado">
            <option value="">Todos</option>
            <option value="PENDIENTE">PENDIENTE</option>
            <option value="APROBADO">APROBADO</option>
            <option value="ANULADO">ANULADO</option>
          </select>
        </div>
      </div>

      <div class="pc-filters-footer">
        <button class="pc-btn pc-btn-ghost" onclick="limpiarFiltrosFacturaVenta()">
          <i class="bi bi-x-circle"></i> Limpiar
        </button>
      </div>
    </section>

    <!-- Tabla de compras -->
    <section class="pc-table-card">
      <div class="pc-table-header">
        <div>
          <h2><i class="bi bi-list-ul"></i> Facturas registradas</h2>
          <span class="pc-table-subtitle">Listado general de comprobantes de venta</span>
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
              <th>Nro. Factura</th>
              <th>Fecha</th>
              <th>Cliente</th>
              <th>Estado</th>
              <th>Operaciones</th>
            </tr>
          </thead>
          <tbody id="tabla-factura-venta">
            <!-- Filas generadas dinámicamente -->
          </tbody>
        </table>
      </div>

      <footer class="pc-table-footer">
        <small>
          <i class="bi bi-info-circle"></i>
          Solo se muestran las facturas según los filtros seleccionados.
        </small>
      </footer>
    </section>
  </main>
</div>

<!-- CSS unificado en css/style.css -->
<!-- Se centralizaron los estilos en css/style.css para mantener consistencia -->
