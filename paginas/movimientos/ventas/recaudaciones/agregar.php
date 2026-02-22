<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Ventas</span>
      <h1>
        <i class="bi bi-cash-stack"></i>
        Nueva Recaudación a Depositar
      </h1>
      <p>Registre una recaudación de efectivo para depositar.</p>
    </div>
    <div class="pc-header-right">
      <button
        type="button"
        class="pc-btn pc-btn-ghost"
        onclick="mostrarListaRecaudacion(); return false;">
        <i class="bi bi-arrow-left"></i>
        Volver a la lista
      </button>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="pc-main-single">
    <section class="pc-card pc-form-card">
      <div class="pc-card-header">
        <div>
          <h2><i class="bi bi-file-earmark-text"></i> Datos de la recaudación</h2>
          <span class="pc-card-subtitle">
            Campos marcados con <span class="pc-required">*</span> son obligatorios.
          </span>
        </div>
      </div>

      <!-- Rejilla principal: formulario + resumen -->
      <div class="pc-section">
        <div class="rec-grid">
          <div class="rec-left">
            <div class="rec-card">
              <h3 class="rec-card-title"><i class="bi bi-safe"></i> Apertura y Fecha</h3>
              <div class="pc-field-grid pc-grid-2">
                <div class="pc-field-group">
                  <label for="id_apertura_rec">Apertura de Caja <span class="pc-required">*</span></label>
                  <select id="id_apertura_rec" class="pc-input-select" onchange="cargarInfoCaja()">
                    <option value="0">Seleccionar apertura de caja</option>
                  </select>
                  <span class="pc-help-text">Seleccione la apertura de caja de donde proviene el efectivo.</span>
                </div>

                <div class="pc-field-group">
                  <label for="fecha_rec">Fecha <span class="pc-required">*</span></label>
                  <input type="date" id="fecha_rec" class="pc-input" required />
                </div>
              </div>
            </div>

            <div class="rec-card">
              <h3 class="rec-card-title"><i class="bi bi-credit-card"></i> Pago y Monto</h3>
              <div class="pc-field-grid pc-grid-2">
                <div class="pc-field-group">
                  <label for="tipo_pago_rec">Tipo de Pago <span class="pc-required">*</span></label>
                  <select id="tipo_pago_rec" class="pc-input-select">
                    <option value="EFECTIVO">EFECTIVO</option>
                    <option value="TRANSFERENCIA">TRANSFERENCIA</option>
                    <option value="CHEQUE">CHEQUE</option>
                    <option value="OTRO">OTRO</option>
                  </select>
                </div>

                <div class="pc-field-group">
                  <label for="monto_rec">Monto a Depositar <span class="pc-required">*</span></label>
                  <input type="number" id="monto_rec" class="pc-input" step="0.01" min="0" placeholder="0.00" required />
                </div>
              </div>
            </div>

            <div class="rec-card">
              <h3 class="rec-card-title"><i class="bi bi-hash"></i> Referencia</h3>
              <div class="pc-field-grid pc-grid-1">
                <div class="pc-field-group">
                  <label for="referencia_rec">Referencia / Nro. Comprobante</label>
                  <input type="text" id="referencia_rec" class="pc-input" placeholder="Ej: Nro. de depósito, transferencia, cheque..." />
                  <span class="pc-help-text">Ingrese el número de referencia del depósito o transferencia (opcional).</span>
                </div>
              </div>
            </div>
          </div>

          <aside class="rec-right">
            <div class="rec-summary">
              <div class="rec-summary-header">
                <h4><i class="bi bi-wallet2"></i> Resumen</h4>
                <p class="muted">Información rápida antes de guardar</p>
              </div>

              <div class="rec-summary-body">
                <div class="rec-summary-row">
                  <div>
                    <small class="muted">Disponible en Caja</small>
                    <input type="hidden" id="disponible_caja" value="0.00" />
                    <div class="rec-amount" id="disponible_caja_display">$0.00</div>
                  </div>
                </div>

                <div class="rec-summary-row">
                  <small class="muted">Tipo seleccionado</small>
                  <div id="res-tipo">-</div>
                </div>

                <div class="rec-summary-row">
                  <small class="muted">Monto a depositar</small>
                  <div id="res-monto">$0.00</div>
                </div>

                <div class="rec-summary-actions">
                  <button type="button" class="pc-btn pc-btn-outline" onclick="mostrarListaRecaudacion(); return false;">
                    <i class="bi bi-x-circle"></i> Cancelar
                  </button>
                  <button type="button" class="pc-btn pc-btn-success" onclick="guardarRecaudacion(); return false;">
                    <i class="bi bi-check-circle-fill"></i> Guardar Recaudación
                  </button>
                </div>
              </div>
            </div>
          </aside>
        </div>
      </div>
    </section>
  </main>
</div>

<style>
  .pc-alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 18px;
    border-radius: 12px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    color: #1e40af;
  }

  .pc-alert i {
    font-size: 1.3rem;
    margin-top: 2px;
  }

  .pc-alert strong {
    display: block;
    margin-bottom: 4px;
  }

  .pc-alert p {
    margin: 0;
    font-size: 0.9rem;
  }

  .pc-alert-info {
    background: #eff6ff;
    border-color: #dbeafe;
    color: #1e40af;
  }

  .pc-alert-success {
    background: #f0fdf4;
    border-color: #bbf7d0;
    color: #166534;
  }

  .pc-alert-warning {
    background: #fffbeb;
    border-color: #fde68a;
    color: #92400e;
  }

  /* Estilos para layout de recaudación */
  .rec-grid {
    display: flex;
    gap: 20px;
    align-items: flex-start;
  }

  .rec-left {
    flex: 1 1 0;
    min-width: 0;
  }

  .rec-right {
    width: 320px;
    flex: 0 0 320px;
  }

  .rec-card {
    background: #ffffff;
    border: 1px solid #e6e9ef;
    padding: 14px;
    border-radius: 10px;
    margin-bottom: 14px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
  }

  .rec-card-title {
    margin: 0 0 8px;
    font-size: 1rem;
    color: #0f172a;
    display: flex;
    gap: 8px;
    align-items: center;
  }

  .rec-summary {
    background: #ffffff;
    border: 1px solid #e6e9ef;
    padding: 14px;
    border-radius: 10px;
  }

  .rec-summary-header h4 { margin: 0; font-size: 1rem; }
  .rec-summary-header .muted { margin: 0; font-size: 0.85rem; color: #6b7280; }

  .rec-summary-body { margin-top: 8px; display: flex; flex-direction: column; gap: 12px; }

  .rec-amount { font-size: 1.45rem; font-weight: 700; margin-top: 6px; color: #0b5ed7; }

  .rec-summary-row { display: flex; justify-content: space-between; align-items: center; }

  .rec-summary-actions { display: flex; gap: 8px; margin-top: 6px; justify-content: flex-end; }

  @media (max-width: 900px) {
    .rec-grid { flex-direction: column; }
    .rec-right { width: 100%; flex: 1 1 auto; }
  }
</style>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const tipo = document.getElementById('tipo_pago_rec');
    const monto = document.getElementById('monto_rec');
    const resTipo = document.getElementById('res-tipo');
    const resMonto = document.getElementById('res-monto');
    const dispoInput = document.getElementById('disponible_caja');
    const dispoDisplay = document.getElementById('disponible_caja_display');

    function formatea(num) {
      const n = parseFloat(num || 0) || 0;
      return n.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function actualizarResumen() {
      if (resTipo) resTipo.textContent = tipo?.value || '-';
      if (resMonto) resMonto.textContent = '$' + formatea(monto?.value);
      if (dispoDisplay && dispoInput) {
        const val = dispoInput.value || dispoInput.getAttribute('value') || 0;
        dispoDisplay.textContent = '$' + formatea(val);
      }
    }

    if (tipo) tipo.addEventListener('change', actualizarResumen);
    if (monto) monto.addEventListener('input', actualizarResumen);

    // Si el script `vistas/recaudaciones.js` actualiza el campo hidden, mantener sincronizado
    // Algunos scripts (jQuery .val()) cambian la propiedad value y no disparan MutationObserver.
    // Usamos un polling ligero para detectar cambios y mantener el resumen actualizado.
    if (dispoInput) {
      let lastDispoVal = dispoInput.value || dispoInput.getAttribute('value') || '';
      setInterval(() => {
        const current = dispoInput.value || dispoInput.getAttribute('value') || '';
        if (current !== lastDispoVal) {
          lastDispoVal = current;
          actualizarResumen();
        }
      }, 300);
    }

    actualizarResumen();
  });
</script>
