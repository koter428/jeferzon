<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado principal -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Ventas</span>
      <h1>
        <i class="bi bi-cash-coin"></i>
        Registro de Cobranzas
      </h1>
      <p>Gestión de cobros de facturas al contado.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-primary" onclick="mostrarAgregarCobranza(); return false;">
        <i class="bi bi-plus-lg"></i>
        Nueva Cobranza
      </button>
    </div>
  </header>

  <!-- Contenido principal en dos columnas -->
  <main class="pc-main">
    <!-- Panel de filtros -->
    <section class="pc-filters-card">
      <div class="pc-filters-header">
        <h2><i class="bi bi-funnel"></i> Filtros</h2>
        <span class="pc-filters-subtitle">Refina la búsqueda de tus cobranzas</span>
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
            <option value="COBRADO">COBRADO</option>
            <option value="ANULADO">ANULADO</option>
          </select>
        </div>
      </div>

      <div class="pc-filters-footer">
        <button class="pc-btn pc-btn-ghost" onclick="limpiarFiltrosCobranzas()">
          <i class="bi bi-x-circle"></i> Limpiar
        </button>
      </div>
    </section>

    <!-- Tabla de cobranzas -->
    <section class="pc-table-card">
      <div class="pc-table-header">
        <div>
          <h2><i class="bi bi-list-ul"></i> Cobranzas registradas</h2>
          <span class="pc-table-subtitle">Listado general de cobros realizados</span>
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
              <th>ID</th>
              <th>Fecha</th>
              <th>Nro. Factura</th>
              <th>Cliente</th>
              <th>Monto</th>
              <th>Tipo Pago</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody id="tabla-cobranzas">
            <!-- Filas generadas dinámicamente -->
          </tbody>
        </table>
      </div>

      <footer class="pc-table-footer">
        <small>
          <i class="bi bi-info-circle"></i>
          Solo se muestran las cobranzas según los filtros seleccionados.
        </small>
      </footer>
    </section>
  </main>
</div>

<!-- CSS unificado en css/style.css -->
<!-- Se centralizaron los estilos en css/style.css para mantener consistencia -->

<!-- CSS unificado en css/style.css -->
<!-- Se centralizaron los estilos en css/style.css para mantener consistencia -->
