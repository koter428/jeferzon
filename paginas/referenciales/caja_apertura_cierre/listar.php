<div class="pc-wrapper pc-white-theme">
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Caja</span>
      <h1>
        <i class="bi bi-clock-history"></i>
        Apertura / Cierre
      </h1>
      <p>Gestiona aperturas y cierres de caja.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-primary" onclick="mostrarAgregarAperturaCierre()">
        <i class="bi bi-plus-lg"></i>
        Nueva Apertura
      </button>
    </div>
  </header>

  <main class="pc-main">
    <section class="pc-card pc-table-card">
      <div class="pc-card-header">
        <div>
          <h2><i class="bi bi-list-ul"></i> Aperturas y Cierres</h2>
          <span class="pc-card-subtitle">Listado</span>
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
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </section>
  </main>
</div>
