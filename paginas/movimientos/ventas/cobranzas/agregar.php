<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Ventas</span>
      <h1>
        <i class="bi bi-cash-coin"></i>
        <span id="titulo-formulario">Nueva Cobranza</span>
      </h1>
      <p>Registra el cobro de una factura pendiente al cliente.</p>
    </div>
    <div class="pc-header-right">
      <button
        type="button"
        class="pc-btn pc-btn-ghost"
        onclick="mostrarListaCobranzas(); return false;">
        <i class="bi bi-arrow-left"></i>
        Volver a la lista
      </button>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="pc-main-single">
    <section class="pc-card pc-form-card">
      <!-- Título interno -->
      <div class="pc-card-header">
        <div>
          <h2><i class="bi bi-receipt"></i> Datos de la cobranza</h2>
          <span class="pc-card-subtitle">
            Campos marcados con <span class="pc-required">*</span> son obligatorios.
          </span>
        </div>
      </div>

      <input type="hidden" id="id_cobranza" value="0">

      <!-- Tipo de Factura -->
      <div class="pc-section">
        <div class="pc-field-grid pc-grid-1">
          <div class="pc-field-group">
            <label for="tipo_factura">
              <i class="bi bi-tags"></i>
              Tipo de Factura <span class="pc-required">*</span>
            </label>
            <select id="tipo_factura" class="form-select" required>
              <option value="">-- Seleccionar Tipo --</option>
              <option value="CONTADO">CONTADO</option>
              <option value="CREDITO">CREDITO</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Seleccionar Factura/Cuota Pendiente -->
      <div class="pc-section">
        <div class="pc-field-grid pc-grid-1">
          <div class="pc-field-group">
            <label for="factura_pendiente">
              <i class="bi bi-receipt-cutoff"></i>
              <span id="label-pendiente">Factura Pendiente</span> <span class="pc-required">*</span>
            </label>
            <select id="factura_pendiente" class="form-select" required>
              <option value="">-- Seleccionar --</option>
              <!-- Opciones dinámicas cargadas por JS -->
            </select>
          </div>
        </div>
      </div>

      <!-- Formas de Pago -->
      <div class="pc-section">
        <div class="pc-field-group">
          <label>
            <i class="bi bi-credit-card"></i>
            Formas de Pago <span class="pc-required">*</span>
          </label>
          <button type="button" class="pc-btn pc-btn-outline pc-btn-sm" onclick="agregarFormaPago(); return false;">
            <i class="bi bi-plus-circle"></i>
            Agregar Forma de Pago
          </button>
          <div class="table-responsive mt-3">
            <table class="table table-bordered" id="tabla-formas-pago">
              <thead class="table-light">
                <tr>
                  <th>Tipo de Pago</th>
                  <th>Monto</th>
                  <th>Referencia</th>
                  <th>Tarjeta</th>
                  <th>Cheque</th>
                  <th>Acción</th>
                </tr>
              </thead>
              <tbody id="tbody-formas-pago">
                <!-- Filas dinámicas -->
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Resumen de Totales -->
      <div class="pc-section">
        <div class="pc-card pc-summary-card">
          <div class="pc-card-header">
            <h3><i class="bi bi-calculator"></i> Resumen de Cobranza</h3>
          </div>
          <div class="pc-card-body">
            <div class="row text-center">
              <div class="col-md-4">
                <div class="summary-item">
                  <h4 class="text-primary">Pendiente Total</h4>
                  <p class="h5" id="pendiente_monto">0.00</p>
                </div>
              </div>
              <div class="col-md-4">
                <div class="summary-item">
                  <h4 class="text-success">Total Cobrado</h4>
                  <p class="h5" id="total-cobrado">0.00</p>
                </div>
              </div>
              <div class="col-md-4">
                <div class="summary-item">
                  <h4 class="text-warning">Pendiente Restante</h4>
                  <p class="h5" id="pendiente-restante">0.00</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Botones -->
      <div class="pc-section">
        <div class="pc-actions">
          <button
            type="button"
            class="pc-btn pc-btn-outline"
            onclick="mostrarListaCobranzas(); return false;">
            <i class="bi bi-arrow-left"></i>
            Cancelar
          </button>

          <button
            type="button"
            class="pc-btn pc-btn-success"
            onclick="guardarCobranzaDesdeAgregar(); return false;">
            <i class="bi bi-check-circle"></i>
            <span id="texto-boton">Guardar Cobranza</span>
          </button>
        </div>
      </div>
    </section>
  </main>
</div>

<!-- CSS centralizado en css/style.css -->
