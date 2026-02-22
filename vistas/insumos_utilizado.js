function cargarListaOrdenServicio(selector) {
    let data = ejecutarAjax("controladores/insumos_utilizado.php", "leer_ordenes_servicio=1");
    $(selector).html('<option value="0">Seleccionar Orden de Servicio</option>');
    if (data !== "0") {
        let ordenes = JSON.parse(data);
        ordenes.forEach(function(orden) {
            $(selector).append(`<option value="${orden.id_orden_servicio}" data-cliente="${orden.nombre_cliente}" data-equipo="${orden.descripcion_equipo}">Orden #${orden.id_orden_servicio} - ${orden.nombre_cliente}</option>`);
        });
    }
}

function cargarListaDepositos(selector) {
    let data = ejecutarAjax("controladores/insumos_utilizado.php", "leer_depositos=1");
    $(selector).html('<option value="0">Seleccionar depósito</option>');
    if (data !== "0") {
        let depositos = JSON.parse(data);
        depositos.forEach(function(deposito) {
            $(selector).append(`<option value="${deposito.id_deposito}">${deposito.nombre_deposito}</option>`);
        });
    }
}

function cargarListaArticulo(selector, id_deposito = null) {
    if(!id_deposito || id_deposito === "0"){
        $(selector).html('<option value="0">Seleccione un depósito</option>');
        $(selector).prop("disabled", true);
        return;
    }
    let url = "leer_articulos=1&id_deposito=" + id_deposito;
    let data = ejecutarAjax("controladores/insumos_utilizado.php", url);
    $(selector).html('<option value="0">Seleccionar Artículo</option>');
    if (data !== "0") {
        let articulos = JSON.parse(data);
        articulos.forEach(function(articulo) {
            let stockInfo = articulo.stock !== undefined ? ` (Stock: ${articulo.stock})` : '';
            $(selector).append(`<option value="${articulo.id_articulo}">${articulo.descripcion_completa}${stockInfo}</option>`);
        });
        $(selector).prop("disabled", false);
    } else {
        $(selector).html('<option value="0">Sin artículos disponibles</option>');
        $(selector).prop("disabled", true);
    }
}

let listaInsumosUtilizado = [];

function mostrarListaInsumosUtilizado() {
    let contenido = dameContenido("paginas/movimientos/servicios/insumos_utilizado/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaInsumosUtilizado();
}

function mostrarAgregarInsumosUtilizado() {
    let contenido = dameContenido("paginas/movimientos/servicios/insumos_utilizado/agregar.php");
    $("#contenido-principal").html(contenido);
    dameFechaActual("fecha");
    cargarListaOrdenServicio("#orden_servicio");
    cargarListaDepositos("#deposito");
    // Inicializar campo de artículo
    $("#articulo").html('<option value="0">Seleccione un depósito</option>');
    $("#articulo").prop("disabled", true);
    // Ocultar paneles inicialmente
    $("#panel-orden-servicio").hide();
    $("#panel-historial-orden").hide();
    // Deshabilitar campos inicialmente
    $("#cantidad").prop("disabled", true);
    $("#btn-agregar-detalle").prop("disabled", true);
}

function cargarTablaInsumosUtilizado() {
    let data = ejecutarAjax("controladores/insumos_utilizado.php", "leer=1");
    $("#insumos_utilizado_tb").html("");
    if (data === "0") {
        $("#insumos_utilizado_tb").html("<tr><td colspan='5'>NO HAY REGISTRO</td></tr>");
    } else {
        listaInsumosUtilizado = JSON.parse(data);
        filtrarInsumosUtilizado();
    }
}

function filtrarInsumosUtilizado() {
    $("#insumos_utilizado_tb").html("");
    let datos = listaInsumosUtilizado;

    // Obtener valores de filtros
    let fechaDesde = $("#filtro-fecha-desde").val();
    let fechaHasta = $("#filtro-fecha-hasta").val();
    let orden = ($("#filtro-orden").val() || "").toLowerCase().trim();
    let estado = $("#filtro-estado").val();

    // Aplicar filtros
    if (fechaDesde) {
        datos = datos.filter(item => item.fecha && item.fecha >= fechaDesde);
    }
    if (fechaHasta) {
        datos = datos.filter(item => item.fecha && item.fecha <= fechaHasta);
    }
    if (orden) {
        datos = datos.filter(item => (item.descripcion_orden || "").toLowerCase().includes(orden));
    }
    if (estado) {
        datos = datos.filter(item => item.estado === estado);
    }

    if (datos.length === 0) {
        $("#insumos_utilizado_tb").html("<tr><td colspan='5'>SIN RESULTADOS</td></tr>");
        return;
    }
    datos.map(function(item) {
        let estadoClass = item.estado === 'ACTIVO' ? 'success' : item.estado === 'UTILIZADO' ? 'warning' : 'danger';
        
        // Definir botones según el estado
        let botones = '';
        if (item.estado === 'ANULADO') {
            // Solo imprimir está habilitado para anulados
            botones = `
                <button class="btn btn-primary imprimir-insumo" title="Imprimir">
                    <i data-feather="printer"></i>
                </button>`;
        } else {
            // Ambos botones para activos o utilizados
            botones = `
                <button class="btn btn-danger anular-insumo" title="Anular">
                    <i data-feather="x-circle"></i>
                </button>
                <button class="btn btn-primary imprimir-insumo" title="Imprimir">
                    <i data-feather="printer"></i>
                </button>`;
        }
        
        $("#insumos_utilizado_tb").append(`
                <tr>
                    <td>${item.id_insumos_utilizado || ''}</td>
                    <td>${formatearFecha(item.fecha) || ''}</td>
                    <td>${item.descripcion_orden || ''}</td>
                    <td><span class="badge bg-${estadoClass}">${item.estado || ''}</span></td>
                    <td>${botones}</td>
                </tr>
            `);
    });
    feather.replace();
}

function agregarDetalleInsumo(){
    if($("#deposito").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un depósito","ATENCION");
        return;
    }
    if($("#articulo").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un artículo","ATENCION");
        return;
    }
    if($("#cantidad").val().trim().length === 0 || $("#cantidad").val() <= 0){
        mensaje_dialogo_info_ERROR("Debes ingresar una cantidad válida","ATENCION");
        return;
    }
    let deposito = $("#deposito option:selected").text();
    let id_deposito = $("#deposito").val();
    let id_articulo = $("#articulo").val();
    let articulo = $("#articulo option:selected").text();
    let cantidad = $("#cantidad").val().trim();
    $("#detalle_tb").append(`
        <tr data-id-articulo="${id_articulo}" data-id-deposito="${id_deposito}">
            <td>${$("#detalle_tb tr").length + 1}</td>
            <td>${deposito}</td>
            <td>${articulo}</td>
            <td>${cantidad}</td>
            <td class="text-center"><button class='btn btn-danger btn-sm remover-detalle'>Remover</button></td>
        </tr>
    `);
    // Resetear solo artículo y cantidad, mantener depósito seleccionado
    $("#articulo").val("0");
    $("#cantidad").val("");
}

$(document).on("click",".remover-detalle",function(){
    $(this).closest("tr").remove();
});

function guardarInsumosUtilizado(){
    if($("#orden_servicio").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar una orden de servicio","ATENCION");
        return;
    }
    if($("#estado").val() === ""){
        mensaje_dialogo_info_ERROR("Debes seleccionar un estado","ATENCION");
        return;
    }
    if($("#detalle_tb tr").length === 0){
        mensaje_dialogo_info_ERROR("Debes agregar al menos un detalle","ATENCION");
        return;
    }
    
    let cabecera = {
        'fecha': $("#fecha").val(),
        'id_orden_servicio': $("#orden_servicio").val(),
        'observacion': $("#observacion").val(),
        'estado': $("#estado").val()
    };
    console.log(cabecera);
    
    let g = ejecutarAjax("controladores/insumos_utilizado.php","guardar="+JSON.stringify(cabecera));
    console.log(g);
    if(g !== '1'){
        mensaje_dialogo_info_ERROR("Error al guardar registro: " + g, "ERROR");
        return;
    }
    
    let id = ejecutarAjax("controladores/insumos_utilizado.php","dameUltimoId=1");
    
    $("#detalle_tb tr").each(function(){
        let id_articulo = $(this).data('id-articulo');
        let id_deposito = $(this).data('id-deposito');
        let cantidad = $(this).find("td:eq(3)").text();
        
        let detalle = {
            'id_insumos_utilizados': id,
            'id_articulo': id_articulo,
            'id_deposito': id_deposito,
            'cantidad': cantidad
        };
        let dg = ejecutarAjax("controladores/insumos_utilizado.php","guardar_detalle="+JSON.stringify(detalle));
        console.log(dg);
    });
    
    // Mostrar mensaje de éxito y redirigir a la lista
    Swal.fire({
        title: "¡Guardado correctamente!",
        text: "El registro de insumos utilizados ha sido guardado exitosamente.",
        icon: "success",
        confirmButtonColor: "#3085d6",
        confirmButtonText: "Aceptar"
    }).then((result) => {
        if (result.isConfirmed) {
            mostrarListaInsumosUtilizado();
        }
    });
}

$(document).on("click",".anular-insumo",function(){
    let id = $(this).closest("tr").find("td:eq(0)").text();
    Swal.fire({
        title: "Anulación",
        text: "Estas seguro de anular el registro de insumos utilizados?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si"
    }).then((result)=>{
        if(result.isConfirmed){
            ejecutarAjax("controladores/insumos_utilizado.php","anular="+id);
            cargarTablaInsumosUtilizado();
        }
    });
});

function imprimirInsumo(id){
    window.open("paginas/movimientos/servicios/insumos_utilizado/imprimir.php?id="+id);
}

$(document).on("click",".imprimir-insumo",function(){
    imprimirInsumo($(this).closest("tr").find("td:eq(0)").text());
});

function limpiarFiltrosInsumosUtilizado() {
    $("#filtro-fecha-desde").val("");
    $("#filtro-fecha-hasta").val("");
    $("#filtro-orden").val("");
    $("#filtro-estado").val("");
    filtrarInsumosUtilizado();
}

// Event listeners para filtros
$(document).on("change", "#filtro-fecha-desde, #filtro-fecha-hasta, #filtro-estado", function() {
    filtrarInsumosUtilizado();
});

$(document).on("input", "#filtro-orden", function() {
    filtrarInsumosUtilizado();
});

// Event listener para cargar detalles de orden de servicio
$(document).on("change", "#orden_servicio", function() {
    let id_orden = $(this).val();
    if (id_orden !== "0") {
        cargarDetallesOrdenServicio(id_orden);
    } else {
        $("#panel-orden-servicio").hide();
    }
});

function cargarDetallesOrdenServicio(id_orden) {
    let data = ejecutarAjax("controladores/insumos_utilizado.php", "leer_detalles_orden_servicio=" + id_orden);
    if (data !== "0") {
        let detalles = JSON.parse(data);
        $("#info-cliente-orden").text(detalles.nombre_cliente);
        $("#info-equipo-orden").text(detalles.descripcion_equipo);
        $("#info-fecha-orden").text(formatearFecha(detalles.fecha_orden));
        $("#info-estado-orden").text(detalles.estado);
        $("#info-total-orden").text(formatearNumero(detalles.total_orden));
        
        // Historial
        $("#info-fecha-recepcion").text(formatearFecha(detalles.fecha_recepcion));
        $("#info-observacion-recepcion").text(detalles.observacion_recepcion || 'Sin observaciones');
        $("#info-fecha-diagnostico").text(formatearFecha(detalles.fecha_diagnostico));
        $("#info-descripcion-diagnostico").text(detalles.descripcion_diagnostico || 'Sin descripción');
        
        $("#panel-orden-servicio").show();
        $("#panel-historial-orden").show();
    } else {
        $("#panel-orden-servicio").hide();
        $("#panel-historial-orden").hide();
    }
}

// Event listener para cargar artículos cuando se selecciona un depósito
$(document).on("change", "#deposito", function() {
    let id_deposito = $(this).val();
    cargarListaArticulo("#articulo", id_deposito);
    $("#detalle_tb").html("");
    if (id_deposito !== "0") {
        $("#cantidad").prop("disabled", false);
        $("#btn-agregar-detalle").prop("disabled", false);
    } else {
        $("#cantidad").prop("disabled", true);
        $("#btn-agregar-detalle").prop("disabled", true);
    }
});