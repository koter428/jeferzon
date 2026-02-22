function mostrarInformes() {
    let contenido = dameContenido("paginas/informe/listar.php");
    $("#contenido-principal").html(contenido);

    // Inicializar el sistema de informes después de cargar el contenido
    setTimeout(function() {
        inicializarFormularioInforme();
    }, 100);
}

function mostrarInformesReferenciales() {
    let contenido = dameContenido("paginas/informe/listar_referenciales.php");
    $("#contenido-principal").html(contenido);

    // Inicializar el sistema de informes referenciales después de cargar el contenido
    setTimeout(function() {
        inicializarFormularioInformeReferenciales();
    }, 100);
}

function inicializarFormularioInforme(){
    // Si el JavaScript nativo de listar.php ya está manejando la inicialización, no hacer nada
    if (typeof initInformeSystem === 'function') {
        console.log('Usando inicialización nativa de listar.php');
        return;
    }

    console.log('Usando inicialización jQuery de informe_compra.js');

    cargarProveedoresInforme();
    cargarClientesInforme();
    poblarSubtipos($('#inf_movimiento').val());

    $(document).off('change', '#inf_movimiento').on('change', '#inf_movimiento', function(){
        poblarSubtipos($(this).val());
    });

    $(document).off('click', '#btn-filtrar').on('click', '#btn-filtrar', function(){
        generarInforme();
    });

    // Shortcuts: hoy y mes actual
    let hoy = dameFechaActualFormateada();
    $('#inf_fecha_fin').val(dameFechaActualSQL());
}

function poblarSubtipos(movimiento){
    let opc = '';
    if(movimiento === 'compra'){
        opc += `<option value="pedido">Pedido por periodo</option>`;
        opc += `<option value="presupuesto">Presupuesto por periodo</option>`;
        opc += `<option value="orden">Orden de compra por periodo</option>`;
        opc += `<option value="compra">Factura de compra por periodo</option>`;
        opc += `<option value="nota_compra">Nota de crédito/débito por periodo</option>`;
        opc += `<option value="remision">Nota de remisión por periodo</option>`;
        opc += `<option value="ajuste_stock">Ajuste de stock por periodo</option>`;
        opc += `<option value="libro_compra">Libro de compra</option>`;
    } else if(movimiento === 'servicio'){
        opc += `<option value="recepcion">Recepción de equipos por período</option>`;
        opc += `<option value="diagnostico">Diagnóstico por periodo</option>`;
        opc += `<option value="presupuesto_servicio">Presupuesto servicio por periodo</option>`;
        opc += `<option value="orden_servicio">Orden de servicio por periodo</option>`;
        opc += `<option value="insumos_utilizado">Insumos utilizados por periodo</option>`;
        opc += `<option value="servicio_terminado">Servicio terminado por periodo</option>`;
        opc += `<option value="reclamo">Reclamo por periodo</option>`;
    } else if(movimiento === 'venta'){
        opc += `<option value="apertura_cierre">Apertura / Cierre de Caja</option>`;
        opc += `<option value="arqueo_caja">Arqueo de Caja</option>`;
        opc += `<option value="recaudaciones">Recaudaciones a Depositar</option>`;
        opc += `<option value="pedido_cliente">Pedidos de Cliente</option>`;
        opc += `<option value="factura_venta">Facturas de Venta</option>`;
        opc += `<option value="cobranzas">Cobranzas</option>`;
        opc += `<option value="nota_venta">Nota de Crédito / Débito</option>`;
        opc += `<option value="libro_venta">Libro de Venta</option>`;
    }
    $('#inf_subtipo').html(opc);
}

function cargarProveedoresInforme(){
    let data = ejecutarAjax('controladores/proveedor.php', 'leer=1');
    try{
        let lista = JSON.parse(data);
        $('#inf_proveedor').html('<option value="0">-- Todos --</option>');
        lista.forEach(function(p){
            $('#inf_proveedor').append(`<option value="${p.id_proveedor}">${p.nombre_proveedor}</option>`);
        });
    }catch(e){
        console.error('No se pudo cargar proveedores', e);
    }
}

function cargarClientesInforme(){
    let data = ejecutarAjax('controladores/cliente.php', 'leer=1');
    try{
        let lista = JSON.parse(data);
        $('#inf_cliente').html('<option value="0">-- Todos --</option>');
        lista.forEach(function(c){
            let nombre = c.nombre + ' ' + c.apellido;
            $('#inf_cliente').append(`<option value="${c.id_cliente}">${nombre}</option>`);
        });
    }catch(e){
        console.error('No se pudo cargar clientes', e);
    }
}

function generarInforme(){
    let movimiento = $('#inf_movimiento').val();
    let subtipo = $('#inf_subtipo').val();
    let fecha_inicio = $('#inf_fecha_inicio').val();
    let fecha_fin = $('#inf_fecha_fin').val();
    let proveedor = $('#inf_proveedor').val();
    let cliente = $('#inf_cliente').val();
    let estado = $('#inf_estado').val();

    // Construir URL del reporte
    let url = 'paginas/informe/reporte_' + subtipo + '.php?';
    url += 'inf_fecha_inicio=' + encodeURIComponent(fecha_inicio);
    url += '&inf_fecha_fin=' + encodeURIComponent(fecha_fin);
    url += '&inf_estado=' + encodeURIComponent(estado);

    if (proveedor && proveedor !== '0') {
        url += '&inf_proveedor=' + encodeURIComponent(proveedor);
    }

    if (cliente && cliente !== '0') {
        url += '&inf_cliente=' + encodeURIComponent(cliente);
    }

    // Abrir en nueva pestaña
    window.open(url, '_blank');
}

function verDetalle(subtipo, id){
    let payload = { subtipo: subtipo, id: id };
    let data = ejecutarAjax('controladores/informe_compra.php', 'detalle=' + JSON.stringify(payload));
    try{
        let lista = JSON.parse(data);
        let html = `<div class="modal fade" id="modal-detalle" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Detalle - ${subtipo}</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><div class="modal-body"><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Total</th></tr></thead><tbody>`;
        if(!lista || lista.length === 0){
            html += `<tr><td colspan="4">SIN DETALLE</td></tr>`;
        }else{
            lista.forEach(function(d){
                html += `<tr><td>${d.descripcion || d.nombre || d.producto}</td><td>${d.cantidad || ''}</td><td>${d.precio || ''}</td><td>${d.total || ''}</td></tr>`;
            });
        }
        html += `</tbody></table></div></div><div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button></div></div></div></div>`;
        $('#modal-container').html(html);
        var modalEl = document.getElementById('modal-detalle');
        var modal = new bootstrap.Modal(modalEl);
        modal.show();
    }catch(e){
        console.error('Error detalle', e, data);
    }
}

function inicializarFormularioInformeReferenciales(){
    console.log('Inicializando formulario referenciales');

    // Cargar opciones de referenciales
    poblarReferenciales();

    // Evento para cambiar filtros según el referencial seleccionado
    $(document).off('change', '#ref_tipo').on('change', '#ref_tipo', function(){
        poblarFiltrosReferencial($(this).val());
    });

    // Evento para generar informe
    $(document).off('click', '#btn-generar-ref').on('click', '#btn-generar-ref', function(){
        generarInformeReferencial();
    });

    // Reset
    $(document).off('click', '#btn-reset-ref').on('click', '#btn-reset-ref', function(){
        resetFormularioReferenciales();
    });
}

function poblarReferenciales(){
    const tipos = [
        {value: 'tipo_ajuste', label: 'Tipo de Ajuste'},
        {value: 'sucursal', label: 'Sucursal'},
        {value: 'proveedor', label: 'Proveedor'},
        {value: 'equipo', label: 'Equipo'},
        {value: 'cliente', label: 'Cliente'},
        {value: 'cliente_equipo', label: 'Cliente / Equipo'},
        {value: 'empleado', label: 'Empleado'},
        {value: 'banco', label: 'Banco'},
        {value: 'caja', label: 'Caja'},
        {value: 'articulo', label: 'Artículo'},
        {value: 'timbrado', label: 'Timbrado'}
    ];

    let html = '<option value="">Seleccione un referencial</option>';
    tipos.forEach(t => {
        html += `<option value="${t.value}">${t.label}</option>`;
    });
    $('#ref_tipo').html(html);
}

function poblarFiltrosReferencial(tipo){
    let filtrosHtml = '';

    switch(tipo){
        case 'tipo_ajuste':
            filtrosHtml = `
                <div class="col-md-6">
                    <label>Descripción</label>
                    <input type="text" id="filtro_descripcion" name="filtro_descripcion" class="form-control filter-control" placeholder="Buscar por descripción">
                </div>
                <div class="col-md-6">
                    <label>Estado</label>
                    <select id="filtro_estado" name="filtro_estado" class="form-control filter-control">
                        <option value="">Todos</option>
                        <option value="ACTIVO">ACTIVO</option>
                        <option value="INACTIVO">INACTIVO</option>
                    </select>
                </div>
            `;
            break;
        case 'sucursal':
            filtrosHtml = `
                <div class="col-md-6">
                    <label>Nombre</label>
                    <input type="text" id="filtro_nombre" name="filtro_nombre" class="form-control filter-control" placeholder="Buscar por nombre">
                </div>
                <div class="col-md-6">
                    <label>Estado</label>
                    <select id="filtro_estado" name="filtro_estado" class="form-control filter-control">
                        <option value="">Todos</option>
                        <option value="ACTIVO">ACTIVO</option>
                        <option value="INACTIVO">INACTIVO</option>
                    </select>
                </div>
            `;
            break;
        case 'proveedor':
            filtrosHtml = `
                <div class="col-md-4">
                    <label>Nombre</label>
                    <input type="text" id="filtro_nombre_proveedor" name="filtro_nombre_proveedor" class="form-control filter-control" placeholder="Buscar por nombre">
                </div>
                <div class="col-md-4">
                    <label>RUC</label>
                    <input type="text" id="filtro_ruc" name="filtro_ruc" class="form-control filter-control" placeholder="Buscar por RUC">
                </div>
                <div class="col-md-4">
                    <label>Estado</label>
                    <select id="filtro_estado" name="filtro_estado" class="form-control filter-control">
                        <option value="">Todos</option>
                        <option value="ACTIVO">ACTIVO</option>
                        <option value="INACTIVO">INACTIVO</option>
                    </select>
                </div>
            `;
            break;
        case 'equipo':
            filtrosHtml = `
                <div class="col-md-4">
                    <label>Descripción</label>
                    <input type="text" id="filtro_descripcion" name="filtro_descripcion" class="form-control filter-control" placeholder="Buscar por descripción">
                </div>
                <div class="col-md-4">
                    <label>Marca</label>
                    <input type="text" id="filtro_marca" name="filtro_marca" class="form-control filter-control" placeholder="Buscar por marca">
                </div>
                <div class="col-md-4">
                    <label>Estado</label>
                    <select id="filtro_estado" name="filtro_estado" class="form-control filter-control">
                        <option value="">Todos</option>
                        <option value="ACTIVO">ACTIVO</option>
                        <option value="INACTIVO">INACTIVO</option>
                    </select>
                </div>
            `;
            break;
        case 'cliente':
            filtrosHtml = `
                <div class="col-md-4">
                    <label>Nombre</label>
                    <input type="text" id="filtro_nombre" name="filtro_nombre" class="form-control filter-control" placeholder="Buscar por nombre">
                </div>
                <div class="col-md-4">
                    <label>Apellido</label>
                    <input type="text" id="filtro_apellido" name="filtro_apellido" class="form-control filter-control" placeholder="Buscar por apellido">
                </div>
                <div class="col-md-4">
                    <label>Estado</label>
                    <select id="filtro_estado" name="filtro_estado" class="form-control filter-control">
                        <option value="">Todos</option>
                        <option value="ACTIVO">ACTIVO</option>
                        <option value="INACTIVO">INACTIVO</option>
                    </select>
                </div>
            `;
            break;
        case 'cliente_equipo':
            filtrosHtml = `
                <div class="col-md-6">
                    <label>IMEI</label>
                    <input type="text" id="filtro_imei" name="filtro_imei" class="form-control filter-control" placeholder="Buscar por IMEI">
                </div>
                <div class="col-md-6">
                    <label>Estado</label>
                    <select id="filtro_estado" name="filtro_estado" class="form-control filter-control">
                        <option value="">Todos</option>
                        <option value="ACTIVO">ACTIVO</option>
                        <option value="INACTIVO">INACTIVO</option>
                    </select>
                </div>
            `;
            break;
        case 'empleado':
            filtrosHtml = `
                <div class="col-md-4">
                    <label>Nombre</label>
                    <input type="text" id="filtro_nombre" name="filtro_nombre" class="form-control filter-control" placeholder="Buscar por nombre">
                </div>
                <div class="col-md-4">
                    <label>Apellido</label>
                    <input type="text" id="filtro_apellido" name="filtro_apellido" class="form-control filter-control" placeholder="Buscar por apellido">
                </div>
                <div class="col-md-4">
                    <label>Estado</label>
                    <select id="filtro_estado" name="filtro_estado" class="form-control filter-control">
                        <option value="">Todos</option>
                        <option value="ACTIVO">ACTIVO</option>
                        <option value="INACTIVO">INACTIVO</option>
                    </select>
                </div>
            `;
            break;
        case 'banco':
            filtrosHtml = `
                <div class="col-md-6">
                    <label>Nombre</label>
                    <input type="text" id="filtro_nombre" name="filtro_nombre" class="form-control filter-control" placeholder="Buscar por nombre">
                </div>
                <div class="col-md-6">
                    <label>Estado</label>
                    <select id="filtro_estado" name="filtro_estado" class="form-control filter-control">
                        <option value="">Todos</option>
                        <option value="ACTIVO">ACTIVO</option>
                        <option value="INACTIVO">INACTIVO</option>
                    </select>
                </div>
            `;
            break;
        case 'caja':
            filtrosHtml = `
                <div class="col-md-6">
                    <label>Descripción</label>
                    <input type="text" id="filtro_descripcion" name="filtro_descripcion" class="form-control filter-control" placeholder="Buscar por descripción">
                </div>
                <div class="col-md-6">
                    <label>Estado</label>
                    <select id="filtro_estado" name="filtro_estado" class="form-control filter-control">
                        <option value="">Todos</option>
                        <option value="ACTIVO">ACTIVO</option>
                        <option value="INACTIVO">INACTIVO</option>
                    </select>
                </div>
            `;
            break;
        case 'articulo':
            filtrosHtml = `
                <div class="col-md-3">
                    <label>Descripción</label>
                    <input type="text" id="filtro_descripcion" name="filtro_descripcion" class="form-control filter-control" placeholder="Buscar por descripción">
                </div>
                <div class="col-md-3">
                    <label>Marca</label>
                    <input type="text" id="filtro_marca" name="filtro_marca" class="form-control filter-control" placeholder="Buscar por marca">
                </div>
                <div class="col-md-3">
                    <label>Categoría</label>
                    <input type="text" id="filtro_categoria" name="filtro_categoria" class="form-control filter-control" placeholder="Buscar por categoría">
                </div>
                <div class="col-md-3">
                    <label>Estado</label>
                    <select id="filtro_estado" name="filtro_estado" class="form-control filter-control">
                        <option value="">Todos</option>
                        <option value="ACTIVO">ACTIVO</option>
                        <option value="INACTIVO">INACTIVO</option>
                    </select>
                </div>
            `;
            break;
        case 'timbrado':
            filtrosHtml = `
                <div class="col-md-4">
                    <label>Número de Timbrado</label>
                    <input type="text" id="filtro_nro_timbrado" name="filtro_nro_timbrado" class="form-control filter-control" placeholder="Buscar por número">
                </div>
                <div class="col-md-4">
                    <label>Tipo</label>
                    <select id="filtro_tipo" name="filtro_tipo" class="form-control filter-control">
                        <option value="">Todos</option>
                        <option value="FACTURA">FACTURA</option>
                        <option value="NOTA CREDITO">NOTA CREDITO</option>
                        <option value="NOTA DEBITO">NOTA DEBITO</option>
                        <option value="REMISION">REMISION</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Estado</label>
                    <select id="filtro_estado" name="filtro_estado" class="form-control filter-control">
                        <option value="">Todos</option>
                        <option value="ACTIVO">ACTIVO</option>
                        <option value="PENDIENTE">PENDIENTE</option>
                        <option value="BAJA">BAJA</option>
                    </select>
                </div>
            `;
            break;
        default:
            filtrosHtml = '';
    }

    $('#filtros-container').html(filtrosHtml);
}

function generarInformeReferencial(){
    const tipo = $('#ref_tipo').val();
    if(!tipo){
        alert('Seleccione un tipo de referencial');
        return;
    }

    // Recopilar filtros
    let filtros = { tipo: tipo };
    $('#filtros-container input, #filtros-container select').each(function(){
        const name = $(this).attr('name');
        const value = $(this).val();
        if(name && value){
            filtros[name] = value;
        }
    });

    // Abrir en nueva pestaña
    const params = new URLSearchParams(filtros).toString();
    window.open(`paginas/informe/reporte_referenciales.php?${params}`, '_blank');
}

function resetFormularioReferenciales(){
    $('#ref_tipo').val('');
    $('#filtros-container').html('');
}
