<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado principal -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Ventas</span>
      <h1>
        <i class="bi bi-cash-stack"></i>
        Recaudaciones a Depositar
      </h1>
      <p>Gestión de transferencia de efectivo de ventas realizadas en caja.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-primary" onclick="mostrarAgregarRecaudacion(); return false;">
        <i class="bi bi-plus-lg"></i>
        Nueva Recaudación
      </button>
    </div>
  </header>

  <!-- Contenido principal en dos columnas -->
  <main class="pc-main">
    <!-- Panel de filtros -->
    <section class="pc-filters-card">
      <div class="pc-filters-header">
        <h2><i class="bi bi-funnel"></i> Filtros</h2>
        <span class="pc-filters-subtitle">Refina la búsqueda de recaudaciones</span>
      </div>

      <div class="pc-filters-body">
        <div class="pc-field-group">
          <label for="filtro-fecha-desde-rec">
            <i class="bi bi-calendar-event"></i>
            Fecha desde
          </label>
          <input type="date" id="filtro-fecha-desde-rec">
        </div>

        <div class="pc-field-group">
          <label for="filtro-fecha-hasta-rec">
            <i class="bi bi-calendar-check"></i>
            Fecha hasta
          </label>
          <input type="date" id="filtro-fecha-hasta-rec">
        </div>

        <div class="pc-field-group">
          <label for="filtro-tipo-pago-rec">
            <i class="bi bi-credit-card"></i>
            Tipo de Pago
          </label>
          <select id="filtro-tipo-pago-rec">
            <option value="">Todos</option>
            <option value="EFECTIVO">EFECTIVO</option>
            <option value="TRANSFERENCIA">TRANSFERENCIA</option>
            <option value="CHEQUE">CHEQUE</option>
            <option value="OTRO">OTRO</option>
          </select>
        </div>

        <div class="pc-field-group">
          <label for="filtro-estado-rec">
            <i class="bi bi-flag"></i>
            Estado
          </label>
          <select id="filtro-estado-rec">
            <option value="">Todos</option>
            <option value="PENDIENTE">PENDIENTE</option>
            <option value="DEPOSITADO">DEPOSITADO</option>
            <option value="ANULADO">ANULADO</option>
          </select>
        </div>
      </div>

      <div class="pc-filters-footer">
        <button class="pc-btn pc-btn-ghost" onclick="limpiarFiltrosRecaudacion()">
          <i class="bi bi-x-circle"></i> Limpiar
        </button>
      </div>
    </section>

    <!-- Tabla de recaudaciones -->
    <section class="pc-table-card">
      <div class="pc-table-header">
        <div>
          <h2><i class="bi bi-list-ul"></i> Recaudaciones registradas</h2>
          <span class="pc-table-subtitle">Listado de recaudaciones para depositar</span>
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
              <th>Caja</th>
              <th>Tipo Pago</th>
              <th>Monto</th>
              <th>Referencia</th>
              <th>Estado</th>
              <th>Operaciones</th>
            </tr>
          </thead>
          <tbody id="tabla-recaudaciones">
            <!-- Filas generadas dinámicamente -->
          </tbody>
        </table>
      </div>

      <footer class="pc-table-footer">
        <small>
          <i class="bi bi-info-circle"></i>
          Solo se muestran las recaudaciones según los filtros seleccionados.
        </small>
      </footer>
    </section>
  </main>
</div>
