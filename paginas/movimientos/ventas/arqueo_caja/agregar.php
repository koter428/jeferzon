<div class="pc-wrapper pc-white-theme">
  <!-- Encabezado -->
  <header class="pc-header">
    <div class="pc-header-left">
      <span class="pc-pill">Módulo de Ventas</span>
      <h1 id="titulo-formulario-arqueo">
        <i class="bi bi-calculator"></i>
        Nuevo Arqueo de Caja
      </h1>
      <p>Cuente el efectivo físico y compare con el sistema.</p>
    </div>
    <div class="pc-header-right">
      <button type="button" class="pc-btn pc-btn-ghost" onclick="mostrarListaArqueo(); return false;">
        <i class="bi bi-arrow-left"></i>
        Volver a la lista
      </button>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="pc-main-single">
    <input type="hidden" id="id_arqueo" value="">

    <section class="pc-card pc-form-card">
      <div class="pc-card-header">
        <div>
          <h2><i class="bi bi-file-earmark-text"></i> Datos del Arqueo</h2>
          <span class="pc-card-subtitle">
            Campos marcados con <span class="pc-required">*</span> son obligatorios.
          </span>
        </div>
      </div>

      <!-- Layout principal -->
      <div class="pc-section">
        <div class="arq-grid">
          <!-- Columna izquierda: Formulario -->
          <div class="arq-left">
            <!-- Apertura y Fecha -->
            <div class="arq-card">
              <h3 class="arq-card-title"><i class="bi bi-safe"></i> Apertura y Fecha</h3>
              <div class="pc-field-grid pc-grid-2">
                <div class="pc-field-group">
                  <label for="id_apertura_arq">Apertura de Caja <span class="pc-required">*</span></label>
                  <select id="id_apertura_arq" class="pc-input-select">
                    <option value="0">Seleccionar apertura de caja</option>
                  </select>
                  <span class="pc-help-text">Seleccione la caja a arquear.</span>
                </div>

                <div class="pc-field-group">
                  <label for="fecha_arq">Fecha <span class="pc-required">*</span></label>
                  <input type="date" id="fecha_arq" class="pc-input" required />
                </div>
              </div>
            </div>

            <!-- Info de caja (desglose del sistema) -->
            <div class="arq-card" id="info-caja-section" style="display: none;">
              <h3 class="arq-card-title"><i class="bi bi-info-circle"></i> Desglose del Sistema</h3>
              <div id="info-caja-texto" class="info-desglose-container"></div>
            </div>

            <!-- Conteo de Billetes -->
            <div class="arq-card">
              <h3 class="arq-card-title"><i class="bi bi-cash"></i> Billetes</h3>
              <div id="billetes-container" class="denom-grid">
                <p class="text-muted">Cargando billetes...</p>
              </div>
            </div>

            <!-- Conteo de Monedas -->
            <div class="arq-card">
              <h3 class="arq-card-title"><i class="bi bi-coin"></i> Monedas</h3>
              <div id="monedas-container" class="denom-grid">
                <p class="text-muted">Cargando monedas...</p>
              </div>
            </div>

            <!-- Observación -->
            <div class="arq-card">
              <h3 class="arq-card-title"><i class="bi bi-chat-text"></i> Observación</h3>
              <div class="pc-field-group">
                <textarea id="observacion_arq" class="pc-input" rows="2" placeholder="Observaciones adicionales (opcional)"></textarea>
              </div>
            </div>
          </div>

          <!-- Columna derecha: Resumen -->
          <aside class="arq-right">
            <div class="arq-summary">
              <div class="arq-summary-header">
                <h4><i class="bi bi-clipboard-data"></i> Resumen del Arqueo</h4>
                <p class="muted">Comparación en tiempo real</p>
              </div>

              <div class="arq-summary-body">
                <div class="arq-summary-row">
                  <div class="arq-summary-label">
                    <i class="bi bi-pc-display"></i>
                    Total Sistema
                  </div>
                  <div class="arq-summary-value" id="total-sistema">0</div>
                  <small class="text-muted">Gs.</small>
                </div>

                <div class="arq-summary-row">
                  <div class="arq-summary-label">
                    <i class="bi bi-hand-index"></i>
                    Efectivo Contado
                  </div>
                  <div class="arq-summary-value arq-highlight" id="total-contado">0</div>
                  <small class="text-muted">Gs.</small>
                </div>

                <hr class="arq-divider">

                <div class="arq-summary-row arq-diferencia-row">
                  <div class="arq-summary-label">
                    <i class="bi bi-plus-slash-minus"></i>
                    Diferencia
                  </div>
                  <div class="arq-summary-value" id="diferencia-arqueo">0</div>
                  <small class="text-muted">Gs.</small>
                </div>

                <div class="arq-estado-box" id="estado-diferencia">
                  <span class="badge bg-secondary"><i class="bi bi-dash-circle"></i> Pendiente</span>
                </div>

                <div class="arq-summary-actions">
                  <button type="button" class="pc-btn pc-btn-outline" onclick="mostrarListaArqueo(); return false;">
                    <i class="bi bi-x-circle"></i> Cancelar
                  </button>
                  <button type="button" id="btn-guardar-arqueo" class="pc-btn pc-btn-success" onclick="guardarArqueo(); return false;">
                    <i class="bi bi-check-circle-fill"></i> Guardar Arqueo
                  </button>
                </div>
              </div>
            </div>

            <!-- Mini resumen de conteo -->
            <div class="arq-mini-summary">
              <div class="arq-mini-title">
                <i class="bi bi-calculator"></i> Conteo Rápido
              </div>
              <div class="arq-mini-row">
                <span>Total Contado:</span>
                <strong id="total-contado-display">0 Gs.</strong>
              </div>
            </div>
          </aside>
        </div>
      </div>
    </section>
  </main>
</div>

<style>
  /* ==================== LAYOUT ARQUEO ==================== */
  .arq-grid {
    display: flex;
    gap: 20px;
    align-items: flex-start;
  }

  .arq-left {
    flex: 1 1 0;
    min-width: 0;
  }

  .arq-right {
    width: 320px;
    flex: 0 0 320px;
    position: sticky;
    top: 20px;
  }

  .arq-card {
    background: #ffffff;
    border: 1px solid #e6e9ef;
    padding: 16px;
    border-radius: 10px;
    margin-bottom: 16px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
  }

  .arq-card-title {
    margin: 0 0 12px;
    font-size: 1rem;
    color: #0f172a;
    display: flex;
    gap: 8px;
    align-items: center;
    padding-bottom: 8px;
    border-bottom: 1px solid #f1f5f9;
  }

  /* ==================== DENOMINACIONES ==================== */
  .denom-grid {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .denom-item {
    display: grid;
    grid-template-columns: 140px 1fr 120px;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    background: #f8fafc;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    transition: all 0.2s ease;
  }

  .denom-item:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
  }

  .denom-valor {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: #334155;
  }

  .denom-valor i {
    font-size: 1.1rem;
    color: #16a34a;
  }

  .denom-input {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
  }

  .denom-btn {
    width: 32px;
    height: 32px;
    border: 1px solid #cbd5e1;
    background: #fff;
    border-radius: 6px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .denom-btn:hover {
    background: #e2e8f0;
  }

  .denom-minus {
    color: #dc2626;
  }

  .denom-plus {
    color: #16a34a;
  }

  .denom-cantidad {
    width: 60px;
    height: 32px;
    text-align: center;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 1rem;
    font-weight: 600;
  }

  .denom-cantidad:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
  }

  .denom-subtotal {
    text-align: right;
    font-weight: 600;
    color: #0f172a;
  }

  /* ==================== RESUMEN ==================== */
  .arq-summary {
    background: #ffffff;
    border: 1px solid #e6e9ef;
    padding: 16px;
    border-radius: 10px;
    margin-bottom: 16px;
  }

  .arq-summary-header h4 {
    margin: 0;
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .arq-summary-header .muted {
    margin: 4px 0 0;
    font-size: 0.85rem;
    color: #6b7280;
  }

  .arq-summary-body {
    margin-top: 16px;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .arq-summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
  }

  .arq-summary-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.9rem;
    color: #64748b;
  }

  .arq-summary-value {
    font-size: 1.3rem;
    font-weight: 700;
    color: #0f172a;
  }

  .arq-highlight {
    color: #0b5ed7;
  }

  .arq-divider {
    margin: 8px 0;
    border: none;
    border-top: 2px dashed #e2e8f0;
  }

  .arq-diferencia-row .arq-summary-value {
    font-size: 1.5rem;
  }

  .arq-estado-box {
    text-align: center;
    margin: 8px 0;
  }

  .arq-estado-box .badge {
    font-size: 0.95rem;
    padding: 8px 16px;
  }

  .arq-summary-actions {
    display: flex;
    gap: 8px;
    margin-top: 12px;
    justify-content: flex-end;
  }

  .arq-mini-summary {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    color: #fff;
    padding: 14px 16px;
    border-radius: 10px;
  }

  .arq-mini-title {
    font-size: 0.85rem;
    opacity: 0.9;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .arq-mini-row {
    display: flex;
    justify-content: space-between;
    font-size: 1rem;
  }

  .arq-mini-row strong {
    font-size: 1.2rem;
  }

  /* ==================== INFO DESGLOSE ==================== */
  .info-desglose-container {
    padding: 4px 0;
  }

  .info-desglose {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .info-row {
    display: flex;
    justify-content: space-between;
    padding: 6px 10px;
    background: #f8fafc;
    border-radius: 6px;
    font-size: 0.9rem;
  }

  .info-row.info-total {
    background: #dbeafe;
    font-weight: 600;
    margin-top: 4px;
  }

  /* ==================== RESPONSIVE ==================== */
  @media (max-width: 1024px) {
    .arq-grid {
      flex-direction: column;
    }

    .arq-right {
      width: 100%;
      flex: 1 1 auto;
      position: static;
    }

    .denom-item {
      grid-template-columns: 1fr 1fr;
      gap: 8px;
    }

    .denom-subtotal {
      grid-column: span 2;
      text-align: center;
      padding-top: 4px;
      border-top: 1px dashed #e2e8f0;
    }
  }

  @media (max-width: 600px) {
    .denom-item {
      grid-template-columns: 1fr;
      text-align: center;
    }

    .denom-valor {
      justify-content: center;
    }

    .denom-subtotal {
      grid-column: 1;
    }
  }
</style>
