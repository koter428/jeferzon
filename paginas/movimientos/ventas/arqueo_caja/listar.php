<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado principal -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Ventas</span>
      <h1>
        <i class="bi bi-calculator"></i>
        Arqueo de Caja
      </h1>
      <p>Control y verificación del efectivo físico en caja.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-primary" onclick="mostrarAgregarArqueo(); return false;">
        <i class="bi bi-plus-lg"></i>
        Nuevo Arqueo
      </button>
    </div>
  </header>

  <!-- Contenido principal en dos columnas -->
  <main class="pc-main">
    <!-- Panel de filtros -->
    <section class="pc-filters-card">
      <div class="pc-filters-header">
        <h2><i class="bi bi-funnel"></i> Filtros</h2>
        <span class="pc-filters-subtitle">Refina la búsqueda de arqueos</span>
      </div>

      <div class="pc-filters-body">
        <div class="pc-field-group">
          <label for="filtro-fecha-desde-arq">
            <i class="bi bi-calendar-event"></i>
            Fecha desde
          </label>
          <input type="date" id="filtro-fecha-desde-arq" class="pc-input">
        </div>

        <div class="pc-field-group">
          <label for="filtro-fecha-hasta-arq">
            <i class="bi bi-calendar-check"></i>
            Fecha hasta
          </label>
          <input type="date" id="filtro-fecha-hasta-arq" class="pc-input">
        </div>
      </div>

      <div class="pc-filters-footer">
        <button class="pc-btn pc-btn-ghost" onclick="limpiarFiltrosArqueo()">
          <i class="bi bi-x-circle"></i> Limpiar
        </button>
      </div>
    </section>

    <!-- Tabla de arqueos -->
    <section class="pc-table-card">
      <div class="pc-table-header">
        <div>
          <h2><i class="bi bi-list-ul"></i> Arqueos registrados</h2>
          <span class="pc-table-subtitle">Historial de arqueos de caja</span>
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
              <th class="text-end">Total Sistema</th>
              <th class="text-end">Efectivo Contado</th>
              <th class="text-center">Estado</th>
              <th>Usuario</th>
              <th>Operaciones</th>
            </tr>
          </thead>
          <tbody id="tabla-arqueos">
            <!-- Filas generadas dinámicamente -->
          </tbody>
        </table>
      </div>

      <footer class="pc-table-footer">
        <small>
          <i class="bi bi-info-circle"></i>
          Los arqueos permiten verificar que el efectivo físico coincida con el sistema.
        </small>
      </footer>
    </section>
  </main>
</div>
