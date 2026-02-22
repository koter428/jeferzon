<div class="pc-wrapper pc-white-theme">
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Caja</span>
      <h1>
        <i class="bi bi-pencil-square"></i>
        Apertura / Edición
      </h1>
      <p>Formulario de apertura o edición.</p>
    </div>
    <div class="pc-header-right">
      <button class="pc-btn pc-btn-ghost" onclick="mostrarListaAperturaCierre()">Volver</button>
    </div>
  </header>

  <main class="pc-main-single">
    <section class="pc-card">
      <form id="formulario_referencial" onsubmit="event.preventDefault(); guardarAperturaCierre();">
        <input type="hidden" id="id_referencial" value="0">
        <div class="pc-field-group">
          <label for="id_caja">Caja</label>
          <select id="id_caja" class="pc-input"></select>
        </div>
        <div class="pc-field-group">
          <label for="saldo_inicial">Saldo Inicial</label>
          <input type="number" step="0.01" id="saldo_inicial" class="pc-input">
        </div>
        <div class="pc-field-group">
          <label for="observacion">Observación</label>
          <input type="text" id="observacion" class="pc-input">
        </div>
        <div class="pc-field-group">
          <button class="pc-btn pc-btn-primary" type="submit">Guardar</button>
          <button class="pc-btn pc-btn-ghost" type="button" onclick="mostrarListaAperturaCierre()">Cancelar</button>
        </div>
      </form>
    </section>
  </main>
</div>
