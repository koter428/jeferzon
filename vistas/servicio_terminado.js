function cargarListaOrdenesServicio(selector) {
    let data = ejecutarAjax("controladores/servicio_terminado.php", "leer_ordenes_servicio=1");
    $(selector).html('<option value="0">Seleccionar Orden de Servicio</option>');
    if (data !== "0") {
        let ordenes = JSON.parse(data);
        ordenes.forEach(function(orden) {
            $(selector).append(`<option value="${orden.id_orden_servicio}" data-cliente="${orden.nombre_cliente}" data-equipo="${orden.descripcion_equipo}">${orden.id_orden_servicio} - ${orden.nombre_cliente} - ${orden.descripcion_equipo}</option>`);
        });
    }
}

let listaServicioTerminado = [];

function formatearFecha(fecha) {
    if (!fecha) return '';
    let partes = fecha.split('-');
    if (partes.length !== 3) return fecha;
    return partes[2] + '/' + partes[1] + '/' + partes[0];
}

function mostrarListaServicioTerminado() {
    let contenido = dameContenido("paginas/movimientos/servicios/servicio_terminado/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaServicioTerminado();
}

function mostrarAgregarServicioTerminado() {
    let contenido = dameContenido("paginas/movimientos/servicios/servicio_terminado/agregar.php");
    $("#contenido-principal").html(contenido);
    dameFechaActual("fecha");
    cargarListaOrdenesServicio("#orden_servicio");
}

function cargarTablaServicioTerminado() {
    let data = ejecutarAjax("controladores/servicio_terminado.php", "leer=1");
    $("#servicio_terminado_tb").html("");
    if (data === "0") {
        $("#servicio_terminado_tb").html("<tr><td colspan='8'>NO HAY REGISTRO</td></tr>");
    } else {
        listaServicioTerminado = JSON.parse(data);
        filtrarServicioTerminado();
    }
}

function filtrarServicioTerminado() {
    $("#servicio_terminado_tb").html("");
    let datos = listaServicioTerminado;

    // Obtener valores de filtros
    let fechaDesde = $("#filtro-fecha-desde").val();
    let fechaHasta = $("#filtro-fecha-hasta").val();
    let cliente = ($("#filtro-cliente").val() || "").toLowerCase().trim();
    let equipo = ($("#filtro-equipo").val() || "").toLowerCase().trim();

    // Aplicar filtros
    if (fechaDesde) {
        datos = datos.filter(item => item.fecha_terminado && item.fecha_terminado >= fechaDesde);
    }
    if (fechaHasta) {
        datos = datos.filter(item => item.fecha_terminado && item.fecha_terminado <= fechaHasta);
    }
    if (cliente) {
        datos = datos.filter(item => (item.nombre_cliente || "").toLowerCase().includes(cliente));
    }
    if (equipo) {
        datos = datos.filter(item => (item.descripcion_equipo || "").toLowerCase().includes(equipo));
    }

    if (datos.length === 0) {
        $("#servicio_terminado_tb").html("<tr><td colspan='8'>SIN RESULTADOS</td></tr>");
        return;
    }
    datos.map(function(item) {
        let estadoClass = item.estado === 'ACTIVO' ? 'success' : item.estado === 'TERMINADO' ? 'warning' : 'danger';

        // Definir botones según el estado
        let botones = '';
        if (item.estado === 'TERMINADO') {
            // Para servicios terminados, mostrar botón de entregar e imprimir
            botones = `
                
                <button class="btn btn-primary imprimir-servicio-terminado" title="Imprimir">
                    <i data-feather="printer"></i>
                </button>
                <button class="btn btn-info entregado-servicio-terminados" title="Entregado">
                    <i data-feather="check-circle"></i>
                </button>`;
        } else if (item.estado === 'ENTREGADO') {
            // Solo imprimir está habilitado para servicios entregados
            botones = `
                <button class="btn btn-primary imprimir-servicio-terminado" title="Imprimir">
                    <i data-feather="printer"></i>
                </button>`;
        } else if (item.estado === 'ANULADO') {
            // Solo imprimir está habilitado para servicios anulados
            botones = `
                <button class="btn btn-primary imprimir-servicio-terminado" title="Imprimir">
                    <i data-feather="printer"></i>
                </button>`;
        } else {
            // Ambos botones para servicios activos
            botones = `
                <button class="btn btn-danger anular-servicio-terminado" title="Anular">
                    <i data-feather="x-circle"></i>
                </button>
                <button class="btn btn-primary imprimir-servicio-terminado" title="Imprimir">
                    <i data-feather="printer"></i>
                </button>
                <button class="btn btn-info entregado-servicio-terminados" title="Entregado">
                    <i data-feather="check-circle"></i>
                </button>`;
        }

        $("#servicio_terminado_tb").append(`
                <tr>
                    <td>${item.id_servicio_terminado || ''}</td>
                    <td>${formatearFecha(item.fecha_terminado) || ''}</td>
                    <td>${item.nombre_cliente || ''}</td>
                    <td>${item.descripcion_equipo || ''}</td>
                    <td>${item.observaciones || ''}</td>
                    <td>${(formatearNumero(item.total) || 0)}</td>
                    <td><span class="badge bg-${estadoClass}">${item.estado || ''}</span></td>
                    <td>${botones}</td>
                </tr>
            `);
    });
    feather.replace();
}

function guardarServicioTerminado(){
    if($("#orden_servicio").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar una orden de servicio","ATENCION");
        return;
    }
    if($("#fecha").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes seleccionar una fecha","ATENCION");
        return;
    }
    if($("#observaciones").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes ingresar observaciones","ATENCION");
        return;
    }

    // Obtener el total directamente del elemento #total_servicio que ya está calculado correctamente
    let totalText = $("#total_servicio").text().replace(/\./g, '').replace(',', '.');
    let total = parseFloat(totalText) || 0;

    let cabecera = {
        'id_orden_servicio': $("#orden_servicio").val(),
        'fecha_terminado': $("#fecha").val(),
        'observaciones': $("#observaciones").val().trim(),
        'total': total
    };

    let data = "guardar=" + JSON.stringify(cabecera);

    let g = ejecutarAjax("controladores/servicio_terminado.php", data);
    if(g !== '1'){
        mensaje_dialogo_info_ERROR("Error al guardar servicio terminado: " + g, "ERROR");
        return;
    }

    mensaje_dialogo_info("Servicio terminado guardado correctamente", "EXITO");
    mostrarListaServicioTerminado();
}

function anularServicioTerminado(id) {
    Swal.fire({
        title: "¿Estás seguro?",
        text: "Esta acción anulará el servicio terminado",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Sí, anular",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            ejecutarAjax("controladores/servicio_terminado.php", "anular=" + id);
            cargarTablaServicioTerminado();
        }
    });
}

function imprimirServicioTerminado(id){
    window.open("paginas/movimientos/servicios/servicio_terminado/imprimir.php?id="+id);
}

$(document).on("click",".imprimir-servicio-terminado",function(){
    imprimirServicioTerminado($(this).closest("tr").find("td:eq(0)").text().trim());
});

$(document).on("click",".anular-servicio-terminado",function(){
    anularServicioTerminado($(this).closest("tr").find("td:eq(0)").text().trim());
});

$(document).on("click",".entregar-equipo",function(){
    entregarEquipo($(this).closest("tr").find("td:eq(0)").text().trim());
});

$(document).on("click",".entregado-servicio-terminados",function(){
    let id = $(this).closest("tr").find("td:eq(0)").text().trim();
    Swal.fire({
        title: "¿Estás seguro?",
        text: "Esta acción marcará el servicio como entregado",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#28a745",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Sí, marcar como entregado",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            // Registrar la entrega (inserta en `entrega_equipo`) y luego actualizar el estado
            let respEntrega = ejecutarAjax("controladores/servicio_terminado.php", "entregar_equipo=" + id);
            if (respEntrega === '1') {
                let respActualizar = ejecutarAjax("controladores/servicio_terminado.php", "entregar_servicio_terminado=" + id);
                if (respActualizar === '1') {
                    mensaje_dialogo_info("Servicio marcado como entregado", "EXITO");
                } else {
                    mensaje_dialogo_info_ERROR("Error al actualizar estado: " + respActualizar, "ERROR");
                }
                // Abrir la impresión de entrega y recargar la tabla
                imprimirEntregaEquipo(id);
                cargarTablaServicioTerminado();
            } else {
                mensaje_dialogo_info_ERROR("Error al registrar entrega: " + respEntrega, "ERROR");
            }
        }
    });
});

function limpiarFiltrosServicioTerminado() {
    $("#filtro-fecha-desde").val("");
    $("#filtro-fecha-hasta").val("");
    $("#filtro-cliente").val("");
    $("#filtro-equipo").val("");
    filtrarServicioTerminado();
}

// Event listeners para filtros de servicio terminado
$(document).on("change", "#filtro-fecha-desde, #filtro-fecha-hasta", function() {
    filtrarServicioTerminado();
});

$(document).on("input", "#filtro-cliente, #filtro-equipo", function() {
    filtrarServicioTerminado();
});

// Event listener para cargar detalles de orden de servicio
$(document).on("change", "#orden_servicio", function() {
    let id_orden_servicio = $(this).val();
    if (id_orden_servicio !== "0") {
        let data = ejecutarAjax("controladores/servicio_terminado.php", "leer_detalles_orden_servicio=1&id_orden_servicio=" + id_orden_servicio);
        if (data !== "0") {
            let orden = JSON.parse(data);
            $("#info-cliente").text(orden.nombre_cliente);
            $("#info-equipo").text(orden.descripcion_equipo);
            $("#info-fecha-orden").text(formatearFecha(orden.fecha_orden));
            $("#info-fecha-presupuesto").text(formatearFecha(orden.fecha_presupuesto));
            $("#info-condicion").text(orden.condicion);
            $("#info-total-estimado").text((formatearNumero(orden.total_estimado) || 0));
            $("#info-fecha-recepcion").text(formatearFecha(orden.fecha_recepcion));
            $("#info-observacion-recepcion").text(orden.observacion_recepcion || 'Sin observación');
            $("#info-fecha-diagnostico").text(formatearFecha(orden.fecha_diagnostico));
            $("#info-descripcion-diagnostico").text(orden.descripcion_diagnostico || 'Sin descripción');
            $("#panel-orden").show();
            $("#panel-recepcion").show();
            $("#panel-diagnostico").show();

            // Cargar reparaciones
            cargarReparacionesOrden(id_orden_servicio);
            // Cargar insumos
            cargarInsumosOrden(id_orden_servicio);
        }
    } else {
        $("#panel-orden").hide();
        $("#panel-recepcion").hide();
        $("#panel-diagnostico").hide();
        $("#reparaciones_tb").html("");
        $("#insumos_tb").html("");
    }
});

function cargarReparacionesOrden(id_orden_servicio) {
    let data = ejecutarAjax("controladores/servicio_terminado.php", "leer_reparaciones_orden=1&id_orden_servicio=" + id_orden_servicio);
    $("#reparaciones_tb").html("");
    let total = 0;
    if (data !== "0") {
        let reparaciones = JSON.parse(data);
        reparaciones.forEach(function(reparacion, index) {
            // Ahora los campos vienen desde detalle_orden_servicio: cantidad y precio
            let precio = parseFloat(reparacion.precio) || 0;
            let cantidad = parseInt(reparacion.cantidad) || 0;
            let subtotal = cantidad * precio;
            total += subtotal;
            $("#reparaciones_tb").append(`
                <tr>
                    <td>${index + 1}</td>
                    <td>${reparacion.descripcion}</td>
                    <td>${cantidad}</td>
                    <td>${formatearNumero(precio)}</td>
                    <td>${formatearNumero(subtotal)}</td>
                </tr>
            `);
        });
    } else {
        $("#reparaciones_tb").html("<tr><td colspan='5'>No hay reparaciones registradas</td></tr>");
    }
    // Mostrar el total calculado
    $("#total_servicio").text(formatearNumero(total));
}

function cargarInsumosOrden(id_orden_servicio) {
    let data = ejecutarAjax("controladores/servicio_terminado.php", "leer_insumos_orden=1&id_orden_servicio=" + id_orden_servicio);
    $("#insumos_tb").html("");
    if (data !== "0") {
        let insumos = JSON.parse(data);
        insumos.forEach(function(insumo, index) {
            $("#insumos_tb").append(`
                <tr>
                    <td>${index + 1}</td>
                    <td>${insumo.articulo}</td>
                    <td>${insumo.deposito}</td>
                    <td>${insumo.cantidad}</td>
                </tr>
            `);
        });
    } else {
        $("#insumos_tb").html("<tr><td colspan='4'>No hay insumos utilizados registrados</td></tr>");
    }
}

// Función para entregar equipo
function entregarEquipo(id_servicio_terminado) {
    Swal.fire({
        title: "¿Desea entregar el equipo?",
        text: "Esta acción registrará la entrega del equipo",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#28a745",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Sí, entregar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            let data = ejecutarAjax("controladores/servicio_terminado.php", "entregar_equipo=" + id_servicio_terminado);
            if (data === "1") {
                mensaje_dialogo_info("Equipo entregado correctamente", "EXITO");
                // Imprimir el documento de entrega
                imprimirEntregaEquipo(id_servicio_terminado);
                // Recargar la lista
                cargarTablaServicioTerminado();
            } else {
                mensaje_dialogo_info_ERROR("Error al entregar el equipo: " + data, "ERROR");
            }
        }
    });
}

// Función para imprimir el documento de entrega
function imprimirEntregaEquipo(id_servicio_terminado) {
    window.open("paginas/movimientos/servicios/servicio_terminado/entrega_equipo.php?id=" + id_servicio_terminado, "_blank");
}

// Función para imprimir el reporte de entrega de servicio terminado
function imprimirReporteEntrega(id_servicio_terminado) {
    window.open("paginas/movimientos/servicios/servicio_terminado/reporte_entrega.php?id=" + id_servicio_terminado, "_blank");
}