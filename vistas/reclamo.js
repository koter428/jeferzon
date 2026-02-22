function cargarListaServiciosTerminados(selector) {
    let data = ejecutarAjax("controladores/reclamo.php", "leer_servicios_terminados=1");
    $(selector).html('<option value="0">Seleccionar Servicio Terminado</option>');
    if (data !== "0") {
        let servicios = JSON.parse(data);
        servicios.forEach(function(servicio) {
            $(selector).append(`<option value="${servicio.id_servicio_terminado}" data-cliente="${servicio.nombre_cliente}" data-equipo="${servicio.descripcion_equipo}" data-fecha="${servicio.fecha_terminado}" data-observaciones="${servicio.observaciones}">${servicio.id_servicio_terminado} - ${servicio.nombre_cliente} - ${servicio.descripcion_equipo}</option>`);
        });
    }
}

let listaReclamos = [];

function formatearFecha(fecha) {
    if (!fecha) return '';
    let partes = fecha.split('-');
    if (partes.length !== 3) return fecha;
    return partes[2] + '/' + partes[1] + '/' + partes[0];
}

function mostrarListaReclamo() {
    let contenido = dameContenido("paginas/movimientos/servicios/reclamo/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaReclamo();
}

function mostrarAgregarReclamo() {
    let contenido = dameContenido("paginas/movimientos/servicios/reclamo/agregar.php");
    $("#contenido-principal").html(contenido);
    dameFechaActual("fecha");
    cargarListaServiciosTerminados("#servicio_terminado");
}

function mostrarEditarReclamo(id_reclamo) {
    // Obtener datos del reclamo
    let data = ejecutarAjax("controladores/reclamo.php", "leer_reclamo=" + id_reclamo);
    if (data !== "0") {
        let reclamo = JSON.parse(data);
        
        // Cargar el formulario de agregar pero en modo edición
        let contenido = dameContenido("paginas/movimientos/servicios/reclamo/agregar.php");
        $("#contenido-principal").html(contenido);
        
        // Cambiar el título y botones
        $("#contenido-principal h1").html('<i class="bi bi-pencil-square"></i> Editar Reclamo');
        $("#contenido-principal .pc-btn-outline").attr("onclick", "mostrarListaReclamo(); return false;");
        $("#contenido-principal .pc-btn-primary").html('<i class="bi bi-check"></i> Actualizar Reclamo');
        $("#contenido-principal .pc-btn-primary").attr("onclick", "actualizarReclamo(" + id_reclamo + "); return false;");
        
        // Cargar datos del reclamo
        dameFechaActual("fecha");
        $("#fecha").val(reclamo.fecha_reclamo);
        $("#descripcion").val(reclamo.descripcion);
        
        // Cargar servicio terminado
        cargarListaServiciosTerminados("#servicio_terminado");
        $("#servicio_terminado").val(reclamo.id_servicio_terminado);
        $("#servicio_terminado").prop("disabled", true); // No permitir cambiar el servicio en edición
        
        // Simular cambio para cargar detalles del servicio
        $("#servicio_terminado").trigger("change");
        
        // Cargar detalles del reclamo
        $("#detalle_tb").empty(); // Limpiar tabla
        if (reclamo.detalles && reclamo.detalles.length > 0) {
            reclamo.detalles.forEach(function(detalle, index) {
                $("#detalle_tb").append(`
                    <tr>
                        <td>${index + 1}</td>
                        <td>${detalle.descripcion}</td>
                        <td>
                            <select class="form-select form-select-sm estado-detalle">
                                <option value="PENDIENTE" ${detalle.estado === 'PENDIENTE' ? 'selected' : ''}>PENDIENTE</option>
                                <option value="EN PROCESO" ${detalle.estado === 'EN PROCESO' ? 'selected' : ''}>EN PROCESO</option>
                                <option value="RESUELTO" ${detalle.estado === 'RESUELTO' ? 'selected' : ''}>RESUELTO</option>
                                <option value="CANCELADO" ${detalle.estado === 'CANCELADO' ? 'selected' : ''}>CANCELADO</option>
                                <option value="RECHAZADO" ${detalle.estado === 'RECHAZADO' ? 'selected' : ''}>RECHAZADO</option>
                            </select>
                        </td>
                        <td class="text-center"><button class='btn btn-danger btn-sm remover-detalle'>Remover</button></td>
                    </tr>
                `);
            });
        }
    }
}

function cargarTablaReclamo() {
    let data = ejecutarAjax("controladores/reclamo.php", "leer=1");
    $("#reclamo_tb").html("");
    if (data === "0") {
        $("#reclamo_tb").html("<tr><td colspan='7'>NO HAY REGISTRO</td></tr>");
    } else {
        listaReclamos = JSON.parse(data);
        filtrarReclamo();
    }
}

function filtrarReclamo() {
    $("#reclamo_tb").html("");
    let datos = listaReclamos;

    // Obtener valores de filtros
    let fechaDesde = $("#filtro-fecha-desde").val();
    let fechaHasta = $("#filtro-fecha-hasta").val();
    let cliente = ($("#filtro-cliente").val() || "").toLowerCase().trim();
    let equipo = ($("#filtro-equipo").val() || "").toLowerCase().trim();

    // Aplicar filtros
    if (fechaDesde) {
        datos = datos.filter(item => item.fecha_reclamo && item.fecha_reclamo >= fechaDesde);
    }
    if (fechaHasta) {
        datos = datos.filter(item => item.fecha_reclamo && item.fecha_reclamo <= fechaHasta);
    }
    if (cliente) {
        datos = datos.filter(item => (item.nombre_cliente || "").toLowerCase().includes(cliente));
    }
    if (equipo) {
        datos = datos.filter(item => (item.descripcion_equipo || "").toLowerCase().includes(equipo));
    }

    if (datos.length === 0) {
        $("#reclamo_tb").html("<tr><td colspan='7'>SIN RESULTADOS</td></tr>");
        return;
    }
    datos.map(function(item) {
        let estadoClass = item.estado === 'ACTIVO' ? 'success' : 'danger';

        // Definir botones según el estado
        let botones = '';
        if (item.estado === 'ANULADO') {
            // Solo imprimir está habilitado para reclamos anulados
            botones = `
                <button class="btn btn-primary imprimir-reclamo" title="Imprimir">
                    <i data-feather="printer"></i>
                </button>`;
        } else {
            // Botones para reclamos activos
            botones = `
                
                <button class="btn btn-danger anular-reclamo" title="Anular">
                    <i data-feather="x-circle"></i>
                </button>
                <button class="btn btn-primary imprimir-reclamo" title="Imprimir">
                    <i data-feather="printer"></i>
                </button>`;
        }

        $("#reclamo_tb").append(`
                <tr>
                    <td>${item.id_reclamo || ''}</td>
                    <td>${formatearFecha(item.fecha_reclamo) || ''}</td>
                    <td>${item.nombre_cliente || ''}</td>
                    <td>${item.descripcion_equipo || ''}</td>
                    <td>${item.descripcion || ''}</td>
                    <td><span class="badge bg-${estadoClass}">${item.estado || ''}</span></td>
                    <td>${botones}</td>
                </tr>
            `);
    });
    feather.replace();
}

function agregarDetalleReclamo(){
    if($("#detalle-descripcion").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes ingresar una descripción","ATENCION");
        return;
    }
    let descripcion = $("#detalle-descripcion").val().trim();
    let estado = $("#detalle-estado").val();
    $("#detalle_tb").append(`
        <tr>
            <td>${$("#detalle_tb tr").length + 1}</td>
            <td>${descripcion}</td>
            <td>
                <select class="form-select form-select-sm estado-detalle">
                    <option value="PENDIENTE" ${estado === 'PENDIENTE' ? 'selected' : ''}>PENDIENTE</option>
                    <option value="EN PROCESO" ${estado === 'EN PROCESO' ? 'selected' : ''}>EN PROCESO</option>
                    <option value="RESUELTO" ${estado === 'RESUELTO' ? 'selected' : ''}>RESUELTO</option>
                    <option value="CANCELADO" ${estado === 'CANCELADO' ? 'selected' : ''}>CANCELADO</option>
                    <option value="RECHAZADO" ${estado === 'RECHAZADO' ? 'selected' : ''}>RECHAZADO</option>
                </select>
            </td>
            <td class="text-center"><button class='btn btn-danger btn-sm remover-detalle'>Remover</button></td>
        </tr>
    `);
    // Resetear los campos
    $("#detalle-descripcion").val("");
    $("#detalle-estado").val("PENDIENTE");
}

$(document).on("click",".remover-detalle",function(){
    $(this).closest("tr").remove();
});

function guardarReclamo(){
    if($("#servicio_terminado").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un servicio terminado","ATENCION");
        return;
    }
    if($("#fecha").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes seleccionar una fecha","ATENCION");
        return;
    }
    if($("#descripcion").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes ingresar una descripción","ATENCION");
        return;
    }

    let cabecera = {
        'id_servicio_terminado': $("#servicio_terminado").val(),
        'fecha_reclamo': $("#fecha").val(),
        'descripcion': $("#descripcion").val().trim()
    };

    // Obtener detalles
    let detalles = [];
    $("#detalle_tb tr").each(function(){
        let descripcion = $(this).find("td:eq(1)").text();
        let estado = $(this).find("td:eq(2) select").val();
        detalles.push({
            'descripcion': descripcion,
            'estado': estado
        });
    });

    let data = "guardar=" + JSON.stringify(cabecera);
    if(detalles.length > 0){
        data += "&detalles=" + JSON.stringify(detalles);
    }

    let g = ejecutarAjax("controladores/reclamo.php", data);
    if(g !== '1'){
        mensaje_dialogo_info_ERROR("Error al guardar reclamo: " + g, "ERROR");
        return;
    }

    mensaje_dialogo_info("Guardado Correctamente");
    mostrarListaReclamo();
}

function actualizarReclamo(id_reclamo){
    if($("#servicio_terminado").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un servicio terminado","ATENCION");
        return;
    }
    if($("#fecha").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes seleccionar una fecha","ATENCION");
        return;
    }
    if($("#descripcion").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes ingresar una descripción","ATENCION");
        return;
    }

    let cabecera = {
        'fecha_reclamo': $("#fecha").val(),
        'descripcion': $("#descripcion").val().trim()
    };

    // Obtener detalles
    let detalles = [];
    $("#detalle_tb tr").each(function(){
        let descripcion = $(this).find("td:eq(1)").text();
        let estado = $(this).find("td:eq(2) select").val();
        detalles.push({
            'descripcion': descripcion,
            'estado': estado
        });
    });

    let data = "actualizar=" + JSON.stringify(cabecera) + "&id_reclamo=" + id_reclamo;
    if(detalles.length > 0){
        data += "&detalles=" + JSON.stringify(detalles);
    }

    let g = ejecutarAjax("controladores/reclamo.php", data);
    if(g !== '1'){
        mensaje_dialogo_info_ERROR("Error al actualizar reclamo: " + g, "ERROR");
        return;
    }

    mensaje_dialogo_info("Actualizado Correctamente");
    mostrarListaReclamo();
}

$(document).on("click",".anular-reclamo",function(){
    let id = $(this).closest("tr").find("td:eq(0)").text();
    Swal.fire({
        title: "Anulación",
        text: "Estas seguro de anular el reclamo?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si"
    }).then((result)=>{
        if(result.isConfirmed){
            ejecutarAjax("controladores/reclamo.php","anular="+id);
            cargarTablaReclamo();
        }
    });
});

function imprimirReclamo(id){
    window.open("paginas/movimientos/servicios/reclamo/imprimir.php?id="+id);
}

$(document).on("click",".imprimir-reclamo",function(){
    imprimirReclamo($(this).closest("tr").find("td:eq(0)").text());
});

$(document).on("click",".editar-reclamo",function(){
    let id = $(this).closest("tr").find("td:eq(0)").text();
    mostrarEditarReclamo(id);
});

function limpiarFiltrosReclamo() {
    $("#filtro-fecha-desde").val("");
    $("#filtro-fecha-hasta").val("");
    $("#filtro-cliente").val("");
    $("#filtro-equipo").val("");
    filtrarReclamo();
}

// Event listeners para filtros de reclamo
$(document).on("change", "#filtro-fecha-desde, #filtro-fecha-hasta", function() {
    filtrarReclamo();
});

$(document).on("input", "#filtro-cliente, #filtro-equipo", function() {
    filtrarReclamo();
});

// Event listener para cargar detalles de servicio terminado
$(document).on("change", "#servicio_terminado", function() {
    let id_servicio_terminado = $(this).val();
    if (id_servicio_terminado !== "0") {
        // Obtener detalles del servicio terminado
        let data = ejecutarAjax("controladores/reclamo.php", "leer_detalles_servicio_terminado=1&id_servicio_terminado=" + id_servicio_terminado);
        if (data !== "0") {
            let servicio = JSON.parse(data);
            $("#info-cliente").text(servicio.nombre + ' ' + servicio.apellido);
            $("#info-equipo").text(servicio.equipo_descripcion + ' - ' + servicio.marca + ' ' + servicio.modelo);
            $("#info-fecha").text(formatearFecha(servicio.fecha_terminado));
            $("#info-observaciones").text(servicio.observaciones || 'Sin observaciones');
            $("#info-diagnostico").text(servicio.descripcion_diagnostico || 'Sin diagnóstico');
            
            // Obtener servicios realizados
            let dataReparaciones = ejecutarAjax("controladores/reclamo.php", "leer_reparaciones_servicio=1&id_servicio_terminado=" + id_servicio_terminado);
            let serviciosHtml = '';
            if (dataReparaciones !== "0" && dataReparaciones.trim() !== "") {
                try {
                    let reparaciones = JSON.parse(dataReparaciones);
                    if (Array.isArray(reparaciones) && reparaciones.length > 0) {
                        reparaciones.forEach(function(rep) {
                            serviciosHtml += '<div>• ' + rep.descripcion + ' (Cant: ' + rep.cantidad + ', Precio: ' + rep.precio + ')</div>';
                        });
                    } else {
                        serviciosHtml = 'Sin servicios registrados';
                    }
                } catch (e) {
                    console.error('Error parsing reparaciones JSON:', e);
                    serviciosHtml = 'Error al cargar servicios';
                }
            } else {
                serviciosHtml = 'Sin servicios registrados';
            }
            $("#info-servicios").html(serviciosHtml);
            
            $("#panel-servicio").show();
        }
    } else {
        $("#panel-servicio").hide();
    }
});