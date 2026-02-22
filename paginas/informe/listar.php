<?php
require_once __DIR__ . '/../../conexion/db.php';
session_start();
$id_permiso = isset($_SESSION['usuario']['id_permiso']) ? $_SESSION['usuario']['id_permiso'] : 0;
$db = new DB();
$pdo = $db->conectar();
$provOptions = [];
try{
  $stmt = $pdo->prepare("SELECT id_proveedor, nombre_proveedor FROM proveedor WHERE estado = 'ACTIVO' ORDER BY nombre_proveedor");
  $stmt->execute();
  $provOptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
}catch(Exception $e){
  $provOptions = [];
}
// Cargar clientes activos (para informes de servicio)
$clientOptions = [];
try{
  $stmt = $pdo->prepare("SELECT c.id_cliente, CONCAT(p.nombre, ' ', p.apellido) AS nombre_cliente FROM cliente c JOIN persona p ON c.id_persona = p.id_persona WHERE c.estado = 'ACTIVO' ORDER BY p.nombre, p.apellido");
  $stmt->execute();
  $clientOptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
}catch(Exception $e){
  $clientOptions = [];
}
?>

<style>
  body{
    background: linear-gradient(180deg,#f8fafc 0%, #f4f6f9 60%);
    min-height:100vh;
  }

  .container-fluid{ padding:2.5rem 1.25rem; }

  .card-clean{
    background:linear-gradient(180deg,#ffffff 0%, #fbfdff 100%);
    border-radius:16px;
    border:1px solid rgba(2,6,23,0.04);
    box-shadow:0 10px 30px rgba(2,6,23,0.06);
  }

  /* CARD MÁS GRANDE */
  .card-big{
    max-width:1600px;
    margin:auto;
  }

  .card-body{ padding:1.5rem 2rem; }

  /* Inputs y selects */
  .filter-control{
    height:46px;
    border-radius:12px;
    border:1px solid rgba(2,6,23,0.06);
    background:#fff;
    padding:.5rem .75rem;
    transition: box-shadow .12s ease, border-color .12s ease;
    font-size:0.95rem;
  }
  .filter-control:focus{
    border-color:rgba(13,110,253,.65);
    box-shadow:0 10px 30px rgba(13,110,253,.06);
    outline:0;
  }

  /* Keep default select appearance for subtipo (no debug overrides) */

  .subtitle{ color:#6c757d; font-size:.95rem; }

  .card-header-clean{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:1rem;
    padding:1rem 1.25rem;
    border-bottom:1px solid rgba(2,6,23,0.03);
    border-radius:16px 16px 0 0;
  }

  /* Grid de filtros: automático y responsive */
  .filters-grid{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap:1rem 1.25rem;
    align-items:end;
    margin-top:0.5rem;
  }

  .filters-actions{ display:flex; gap:.75rem; align-items:center; justify-content:flex-end; }

  .btn-reset{
    background:transparent;
    border:1px solid rgba(2,6,23,0.06);
    color:#495057;
    padding:.45rem .9rem;
    border-radius:10px;
    font-size:.95rem;
  }

  .btn-primary{ padding:.5rem 1.25rem; border-radius:10px; }

  /* Footer fijo dentro del card para acciones */
  .card-footer-actions{
    display:flex;
    justify-content:flex-end;
    gap:.75rem;
    padding-top:1rem;
    border-top:1px solid rgba(2,6,23,0.03);
    margin-top:1.25rem;
  }

  @media (max-width:767.98px){
    .card-header-clean{ flex-direction:column; align-items:flex-start; gap:.5rem; }
    .filters-actions{ width:100%; }
    .filters-grid{ grid-template-columns: 1fr 1fr; }
  }


</style>

<div class="container-fluid py-4">
  <div class="card card-clean card-big shadow-sm">
    <div class="card-body p-4 p-md-5">

      <!-- HEADER -->
      <div class="card-header-clean mb-3">
        <div>
          <h5 class="mb-1 fw-bold">Informes - Movimientos</h5>
          <div class="subtitle">Configure los filtros y genere el informe</div>
        </div>
        <div class="actions-group d-flex align-items-center">
          <button id="btn-reset" type="button" class="btn-reset me-2">Restablecer</button>
          <button id="btn-filtrar-top" type="button" class="btn btn-outline-primary">Vista previa</button>
        </div>
      </div>

      <!-- FILTROS -->
      <form id="form-informe" action="/jeferzon/paginas/informe/reporte_movimientos.php" method="get" target="_blank">
      <div class="filters-grid">

        <div>
          <label class="form-label fw-semibold">Movimiento</label>
          <select id="inf_movimiento" name="inf_movimiento" class="form-control filter-control">
            <?php if (in_array($id_permiso, [1,7])): ?>
            <option value="compra" <?php echo (in_array($id_permiso, [1,7]) && !in_array($id_permiso, [1,6,5])) ? 'selected' : ''; ?>>Compras</option>
            <?php endif; ?>
            <?php if (in_array($id_permiso, [1,6])): ?>
            <option value="servicio" <?php echo (in_array($id_permiso, [1,6]) && !in_array($id_permiso, [1,7,5])) ? 'selected' : ''; ?>>Servicios</option>
            <?php endif; ?>
            <?php if (in_array($id_permiso, [1,5])): ?>
            <option value="venta" <?php echo (in_array($id_permiso, [1,5]) && !in_array($id_permiso, [1,7,6])) ? 'selected' : ''; ?>>Ventas</option>
            <?php endif; ?>
          </select>
        </div>

        <div>
          <label class="form-label fw-semibold">Tipo de informe</label>
          <select id="inf_subtipo" name="inf_subtipo" class="form-control filter-control">
            <!-- Opciones se cargan dinámicamente por JavaScript -->
          </select>
        </div>

        <div>
          <label class="form-label fw-semibold">Fecha inicio</label>
          <input type="date" id="inf_fecha_inicio" name="inf_fecha_inicio" class="form-control filter-control" value="<?php echo date('Y-m-d'); ?>">
        </div>

        <div>
          <label class="form-label fw-semibold">Fecha fin</label>
          <input type="date" id="inf_fecha_fin" name="inf_fecha_fin" class="form-control filter-control" value="<?php echo date('Y-m-d'); ?>">
        </div>

        <div>
          <label class="form-label fw-semibold">Proveedor</label>
          <select id="inf_proveedor" name="inf_proveedor" class="form-control filter-control">
            <option value="0">-- Todos --</option>
            <?php foreach($provOptions as $p): ?>
              <option value="<?php echo $p['id_proveedor']; ?>"><?php echo htmlspecialchars($p['nombre_proveedor']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div id="cliente-wrapper" style="display:none;">
          <label class="form-label fw-semibold">Cliente</label>
          <select id="inf_cliente" name="inf_cliente" class="form-control filter-control">
            <option value="0">-- Todos --</option>
            <?php foreach($clientOptions as $c): ?>
              <option value="<?php echo $c['id_cliente']; ?>"><?php echo htmlspecialchars($c['nombre_cliente']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label class="form-label fw-semibold">Estado</label>
          <select id="inf_estado" name="inf_estado" class="form-control filter-control">
            <option value="ALL">-- Todos --</option>
            <option value="PENDIENTE">PENDIENTE</option>
            <option value="UTILIZADO">UTILIZADO</option>
            <option value="ANULADO">ANULADO</option>
            <option value="ACTIVO">ACTIVO</option>
            <option value="APROBADO">APROBADO</option>
          </select>
        </div>

        <div class="filters-actions">
          <button id="btn-reset-2" type="button" class="btn-reset">Restablecer</button>
          <button id="btn-filtrar" type="submit" class="btn btn-primary">Generar informe</button>
        </div>

      </div>
      </form>

<script>
  // Función para inicializar el sistema de informes
  function initInformeSystem() {
    console.log('Initializing informe system...');

    // Mapeo de subtipos por movimiento
    const subtypesMap = {
      compra: [
        { value: 'pedido', label: 'Pedido de compra' },
        { value: 'presupuesto', label: 'Presupuesto de compra' },
        { value: 'orden', label: 'Orden de compra' },
        { value: 'compra', label: 'Compra (facturas)' },
        { value: 'libro_compra', label: 'Libro de compra' },
        { value: 'nota_compra', label: 'Nota de compra' },
        { value: 'remision', label: 'Remisión' },
        { value: 'ajuste_stock', label: 'Ajuste de stock' }
      ],
      servicio: [
        { value: 'recepcion', label: 'Recepción de equipos por período' },
        { value: 'diagnostico', label: 'Diagnóstico' },
        { value: 'presupuesto_servicio', label: 'Presupuesto (servicio)' },
        { value: 'orden_servicio', label: 'Orden de servicio' },
        { value: 'insumos_utilizado', label: 'Insumos utilizados' },
        { value: 'servicio_terminado', label: 'Servicio terminado' },
        { value: 'reclamo', label: 'Reclamo' }
      ],
      venta: [
        { value: 'apertura_cierre', label: 'Apertura / Cierre de Caja' },
        { value: 'arqueo_caja', label: 'Arqueo de Caja' },
        { value: 'recaudaciones', label: 'Recaudaciones a Depositar' },
        { value: 'pedido_cliente', label: 'Pedidos de Cliente' },
        { value: 'factura_venta', label: 'Facturas de Venta' },
        { value: 'cobranzas', label: 'Cobranzas' },
        { value: 'nota_venta', label: 'Nota de Crédito / Débito' },
        { value: 'libro_venta', label: 'Libro de Venta' }
      ]
    };

    const form = document.getElementById('form-informe');
    const movimiento = document.getElementById('inf_movimiento');
    const subtipo = document.getElementById('inf_subtipo');

    console.log('Elements found - form:', !!form, 'movimiento:', !!movimiento, 'subtipo:', !!subtipo);

    if (!movimiento || !subtipo) {
      console.error('Required elements not found!');
      return;
    }

    function populateSubtypes(){
      console.log('populateSubtypes called');
      const mv = movimiento.value || 'compra';
      const list = subtypesMap[mv] || [];
      console.log('populateSubtypes for', mv, 'list length:', list.length);

      // Ensure the select uses the standard filter-control appearance
      try{ subtipo.classList.add('filter-control'); }catch(e){console.warn(e)}
      // Replace options with the exact list for the selected movement
      subtipo.innerHTML = '';
      console.log('Cleared subtipo innerHTML');

      if (list.length === 0) {
        console.warn('No subtypes found for movement:', mv);
        const opt = document.createElement('option');
        opt.value = '';
        opt.textContent = 'No hay tipos disponibles';
        subtipo.appendChild(opt);
        return;
      }

      list.forEach((s, idx) => {
        console.log('Adding option:', s.value, s.label);
        const opt = document.createElement('option');
        opt.value = s.value;
        opt.textContent = s.label;
        subtipo.appendChild(opt);
        // select a preferred default
        if(mv === 'compra' && s.value === 'pedido') opt.selected = true;
        if(mv === 'servicio' && s.value === 'recepcion') opt.selected = true;
        if(mv === 'venta' && idx === 0) opt.selected = true;
      });
      console.log('Added all options, subtipo.options.length:', subtipo.options.length);

      // Ensure at least one option is selected
      if (!subtipo.querySelector('option[selected]') && subtipo.options.length > 0) {
        subtipo.options[0].selected = true;
        console.log('Selected first option by default');
      }

      adjustFormAction();
      // Toggle proveedor/cliente según el movimiento
      toggleProveedorCliente(mv);
    }

    function toggleProveedorCliente(mv){
      const provWrap = document.getElementById('inf_proveedor')?.closest('div');
      const clienteWrap = document.getElementById('cliente-wrapper');
      if(mv === 'servicio' || mv === 'venta'){
        if(provWrap) provWrap.style.display = 'none';
        if(clienteWrap) clienteWrap.style.display = '';
      }else{
        if(provWrap) provWrap.style.display = '';
        if(clienteWrap) clienteWrap.style.display = 'none';
      }
    }

    function adjustFormAction(){
      // Cuando se selecciona un subtipo, dirigir a su archivo de reporte en la ruta absoluta del proyecto
      const s = subtipo.value || 'compra';
      const file = 'reporte_' + s + '.php';
      if (form) {
        form.action = '/jeferzon/paginas/informe/' + file;
        console.log('Form action set to:', form.action);
      }
    }

    // Agregar event listeners
    movimiento.addEventListener('change', function(e) {
      console.log('Movimiento changed to:', e.target.value);
      populateSubtypes();
    });

    subtipo.addEventListener('change', function(e) {
      console.log('Subtipo changed to:', e.target.value);
      adjustFormAction();
    });

    // Inicializar
    console.log('Calling initial populateSubtypes');
    populateSubtypes();
  }

  // Esperar a que el DOM esté completamente cargado O ejecutar inmediatamente si ya está cargado
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
      setTimeout(function() {
        initInformeSystem();
      }, 100);
    });
  } else {
    // DOM ya está cargado, ejecutar inmediatamente
    setTimeout(function() {
      initInformeSystem();
    }, 100);
  }
</script>
      <div class="card-footer-actions">
        <small class="text-muted me-auto">Ver los resultados exportables a PDF/CSV tras generar.</small>
        <button id="btn-export" type="button" class="btn btn-outline-secondary">Exportar</button>
      </div>

    </div>
  </div>
</div>
