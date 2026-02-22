function cargarListaPresupuestosAprobados(selector) {
    let data = ejecutarAjax("controladores/orden_servicio.php", "leer_presupuestos_realizados=1");
    $(selector).html('<option value="0">Seleccionar Presupuesto</option>');
    if (data !== "0") {
        let presupuestos = JSON.parse(data);
        presupuestos.forEach(function(presupuesto) {
            $(selector).append(`<option value="${presupuesto.id_presupuesto_servicio}" data-cliente="${presupuesto.nombre_cliente}" data-equipo="${presupuesto.descripcion_equipo}" data-fecha="${presupuesto.fecha}" data-condicion="${presupuesto.condicion}" data-total="${presupuesto.total_estimado}">${presupuesto.id_presupuesto_servicio} - ${presupuesto.nombre_cliente} - ${presupuesto.descripcion_equipo}</option>`);
        });
    }
}

function cargarListaReparacionesPresupuesto(id_presupuesto) {
    let data = ejecutarAjax("controladores/orden_servicio.php", `leer_reparaciones_presupuesto=${id_presupuesto}`);
    // Mantener la lista global de reparaciones y agregar las específicas del presupuesto sin duplicados
    if (data === "0") return;
    let reparaciones = JSON.parse(data);
    // Crear un set con los valores actuales para evitar duplicados
    let existentes = new Set();
    $("#reparacion option").each(function() {
        existentes.add($(this).val());
    });

    reparaciones.forEach(function(reparacion) {
        let val = String(reparacion.id_detalle_presupuesto);
        if (!existentes.has(val)) {
            $("#reparacion").append(`<option value="${val}" data-id-reparacion="${reparacion.id_reparacion}" data-descripcion="${reparacion.descripcion}" data-costo="${reparacion.precio_unitario}">${reparacion.descripcion} - ${reparacion.precio_unitario}</option>`);
            existentes.add(val);
        }
    });
}

function cargarListaOrdenesServicio(selector) {
    let data = ejecutarAjax("controladores/orden_servicio.php", "leer_ordenes=1");
    $(selector).html('<option value="0">Seleccionar Orden de Servicio</option>');
    if (data !== "0") {
        let ordenes = JSON.parse(data);
        ordenes.forEach(function(orden) {
            $(selector).append(`<option value="${orden.id_orden_servicio}">${orden.id_orden_servicio} - ${orden.nombre_cliente} - ${orden.descripcion_equipo}</option>`);
        });
    }
}

let listaOrdenesServicio = [];
let detallesOrdenActual = [];

function formatearFecha(fecha) {
    if (!fecha) return '';
    let partes = fecha.split('-');
    if (partes.length !== 3) return fecha;
    return partes[2] + '/' + partes[1] + '/' + partes[0];
}

function mostrarListaOrdenServicio() {
    let contenido = dameContenido("paginas/movimientos/servicios/orden_servicio/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaOrdenServicio();
}

function mostrarAgregarOrdenServicio() {
    let contenido = dameContenido("paginas/movimientos/servicios/orden_servicio/agregar.php");
    $("#contenido-principal").html(contenido);
    dameFechaActual("fecha_orden");
    cargarListaPresupuestosAprobados("#presupuesto");
    // Cargar todas las reparaciones activas en el select
    if (typeof cargarListaReparaciones === 'function') {
        cargarListaReparaciones("#reparacion");
    }
}

function mostrarImprimirOrdenServicio() {
    let contenido = dameContenido("paginas/movimientos/servicios/orden_servicio/imprimir.php");
    $("#contenido-principal").html(contenido);
    cargarListaOrdenesServicio("#orden_servicio_imprimir");
}

function mostrarAnularOrdenServicio() {
    let contenido = dameContenido("paginas/movimientos/servicios/orden_servicio/anular.php");
    $("#contenido-principal").html(contenido);
    cargarListaOrdenesServicio("#orden_servicio_anular");
}

function cargarTablaOrdenServicio() {
    let data = ejecutarAjax("controladores/orden_servicio.php", "leer=1");
    $("#orden_servicio_tb").html("");
    if (data === "0") {
        $("#orden_servicio_tb").html("<tr><td colspan='8'>NO HAY REGISTRO</td></tr>");
    } else {
        listaOrdenesServicio = JSON.parse(data);
        filtrarOrdenServicio();
    }
}

function filtrarOrdenServicio() {
    $("#orden_servicio_tb").html("");
    let datos = listaOrdenesServicio;

    // Obtener valores de filtros
    let fechaDesde = $("#filtro-fecha-desde").val();
    let fechaHasta = $("#filtro-fecha-hasta").val();
    let cliente = ($("#filtro-cliente").val() || "").toLowerCase().trim();
    let equipo = ($("#filtro-equipo").val() || "").toLowerCase().trim();
    let estado = $("#filtro-estado").val();

    // Aplicar filtros
    if (fechaDesde) {
        datos = datos.filter(item => item.fecha_orden && item.fecha_orden >= fechaDesde);
    }
    if (fechaHasta) {
        datos = datos.filter(item => item.fecha_orden && item.fecha_orden <= fechaHasta);
    }
    if (cliente) {
        datos = datos.filter(item => (item.nombre_cliente || "").toLowerCase().includes(cliente));
    }
    if (equipo) {
        datos = datos.filter(item => (item.descripcion_equipo || "").toLowerCase().includes(equipo));
    }
    if (estado) {
        datos = datos.filter(item => item.estado === estado);
    }

    if (datos.length === 0) {
        $("#orden_servicio_tb").html("<tr><td colspan='8'>SIN RESULTADOS</td></tr>");
        return;
    }

    datos.forEach(function(item) {
        let estadoClass = item.estado === 'ACTIVO' ? 'success' : item.estado === 'ANULADO' ? 'danger' : item.estado === 'COMPLETADO' ? 'info' : 'warning';

        // Definir botones según el estado
        let botones = '';
        if (item.estado === 'ACTIVO') {
            botones = `
                <button class="btn btn-info imprimir-orden" title="Imprimir" data-id="${item.id_orden_servicio}">
                    <i data-feather="printer"></i>
                </button>
                
                <button class="btn btn-danger anular-orden" title="Anular" data-id="${item.id_orden_servicio}">
                    <i data-feather="x-circle"></i>
                </button>`;
        } else if (item.estado === 'COMPLETADO') {
            botones = `
                <button class="btn btn-primary imprimir-orden" title="Imprimir" data-id="${item.id_orden_servicio}">
                    <i data-feather="printer"></i>
                </button>`;
        } else {
            // ANULADO - Solo imprimir
            botones = `
                <button class="btn btn-primary imprimir-orden" title="Imprimir" data-id="${item.id_orden_servicio}">
                    <i data-feather="printer"></i>
                </button>`;
        }

        $("#orden_servicio_tb").append(`
            <tr>
                <td>${item.id_orden_servicio}</td>
                <td>${formatearFecha(item.fecha_orden)}</td>
                <td>${item.nombre_cliente}</td>
                <td>${item.descripcion_equipo}</td>
                <td>${item.id_presupuesto_servicio}</td>
                <td>${formatearNumero(item.total_orden)}</td>
                <td><span class="badge badge-${estadoClass}">${item.estado}</span></td>
                <td>${botones}</td>
            </tr>
        `);
    });

    // Inicializar Feather icons
    feather.replace();
}

function limpiarFiltrosOrdenServicio() {
    $("#filtro-fecha-desde").val("");
    $("#filtro-fecha-hasta").val("");
    $("#filtro-cliente").val("");
    $("#filtro-equipo").val("");
    $("#filtro-estado").val("");
    filtrarOrdenServicio();
}

function cargarDetallesPresupuesto() {
    let id_presupuesto = $("#presupuesto").val();
    if (id_presupuesto === "0") {
        $("#panel-presupuesto").hide();
        $("#panel-historial").hide();
        $("#reparacion").html('<option value="0">Seleccionar Reparación</option>');
        $("#detalle_tb").html("");
        detallesOrdenActual = [];
        calcularTotalOrden();
        return;
    }

    // Cargar detalles del presupuesto
    let data = ejecutarAjax("controladores/orden_servicio.php", `leer_detalles_presupuesto=${id_presupuesto}`);
    if (data !== "0") {
        let presupuesto = JSON.parse(data);
        $("#info-cliente").text(presupuesto.nombre_cliente);
        $("#info-equipo").text(presupuesto.descripcion_equipo);
        $("#info-fecha").text(formatearFecha(presupuesto.fecha));
        $("#info-condicion").text(presupuesto.condicion);
        $("#info-total").text(formatearNumero(presupuesto.total_estimado));
        $("#info-descripcion-diagnostico").text(presupuesto.descripcion_diagnostico || "Sin descripción");
        $("#panel-presupuesto").show();

        // Cargar recepción
        let dataRecepcion = ejecutarAjax("controladores/orden_servicio.php", `leer_recepcion_presupuesto=${id_presupuesto}`);
        if (dataRecepcion !== "0") {
            let recepcion = JSON.parse(dataRecepcion);
            $("#info-fecha-recepcion").text(formatearFecha(recepcion.fecha_recepcion));
            $("#info-descripcion-recepcion").text(recepcion.descripcion_recepcion || "Sin descripción");
        } else {
            $("#info-fecha-recepcion").text("No disponible");
            $("#info-descripcion-recepcion").text("No disponible");
        }

        // Cargar diagnóstico
        let dataDiagnostico = ejecutarAjax("controladores/orden_servicio.php", `leer_diagnostico_presupuesto=${id_presupuesto}`);
        if (dataDiagnostico !== "0") {
            let diagnostico = JSON.parse(dataDiagnostico);
            $("#info-fecha-diagnostico").text(formatearFecha(diagnostico.fecha_diagnostico));
        } else {
            $("#info-fecha-diagnostico").text("No disponible");
        }

        $("#panel-historial").show();

        // Cargar reparaciones del presupuesto
        cargarListaReparacionesPresupuesto(id_presupuesto);

        // Cargar detalles del presupuesto en la tabla de la orden
        cargarDetallesDesdePresupuesto(id_presupuesto);
    }
}

function agregarDetalleOrdenServicio() {
    let id_detalle_presupuesto = $("#reparacion").val();
    let id_reparacion = $("#reparacion option:selected").data("id-reparacion");
    let cantidad = parseInt($("#cantidad").val()) || 1;
    let precio = parseFloat($("#precio").val()) || 0;

    if (id_detalle_presupuesto === "0" || precio <= 0) {
        Swal.fire("Error", "Selecciona una reparación y establece un precio válido", "error");
        return;
    }

    let reparacion_text = $("#reparacion option:selected").text();
    let subtotal = cantidad * precio;

    let existe = detallesOrdenActual.find(d => d.id_reparacion == id_reparacion);
    if (existe) {
        Swal.fire("Error", "Esta reparación ya fue agregada", "error");
        return;
    }

    detallesOrdenActual.push({
        id_detalle_presupuesto: id_detalle_presupuesto,
        id_reparacion: id_reparacion,
        descripcion: reparacion_text,
        cantidad: cantidad,
        precio_unitario: precio,
        subtotal: subtotal
    });

    actualizarTablaDetallesOrden();
    calcularTotalOrden();

    // Limpiar campos
    $("#reparacion").val("0");
    $("#cantidad").val("1");
    $("#precio").val("");
}

// Cuando se seleccione una reparación, cargar su precio y poner cantidad en 1
$(document).on('change', '#reparacion', function() {
    let costo = $(this).find('option:selected').data('costo');
    if (typeof costo !== 'undefined' && costo !== null) {
        $('#precio').val(parseFloat(costo));
    } else {
        $('#precio').val('');
    }
    // Poner cantidad por defecto en 1
    $('#cantidad').val(1);
});

function cargarDetallesDesdePresupuesto(id_presupuesto) {
    detallesOrdenActual = [];
    let dataReparaciones = ejecutarAjax("controladores/orden_servicio.php", `leer_reparaciones_presupuesto=${id_presupuesto}`);
    if (dataReparaciones !== "0") {
        let reparaciones = JSON.parse(dataReparaciones);
        reparaciones.forEach(rep => {
            let cantidad = Math.round(rep.sub_total / rep.precio_unitario);
            detallesOrdenActual.push({
                id_detalle_presupuesto: rep.id_detalle_presupuesto,
                id_reparacion: rep.id_reparacion,
                descripcion: rep.descripcion,
                cantidad: cantidad,
                precio_unitario: rep.precio_unitario,
                subtotal: rep.sub_total
            });
        });
        actualizarTablaDetallesOrden();
        calcularTotalOrden();
    }
}

function actualizarTablaDetallesOrden() {
    $("#detalle_tb").html("");
    detallesOrdenActual.forEach(function(item, index) {
        $("#detalle_tb").append(`
            <tr>
                <td>${index + 1}</td>
                <td>${item.descripcion}</td>
                <td>${item.cantidad}</td>
                <td>${item.precio_unitario}</td>
                <td>${item.subtotal}</td>
                <td>
                    <button class="btn btn-danger btn-sm" onclick="eliminarDetalleOrden(${index})">
                        <i data-feather="trash-2"></i>
                    </button>
                </td>
            </tr>
        `);
    });
    feather.replace();
}

function eliminarDetalleOrden(index) {
    detallesOrdenActual.splice(index, 1);
    actualizarTablaDetallesOrden();
    calcularTotalOrden();
}

function calcularTotalOrden() {
    let total = detallesOrdenActual.reduce((sum, item) => sum + item.subtotal, 0);
    $("#total_orden").text(total);
}

function guardarOrdenServicio() {
    let id_presupuesto = $("#presupuesto").val();
    let fecha_orden = $("#fecha_orden").val();

    if (id_presupuesto === "0") {
        Swal.fire("Error", "Selecciona un presupuesto", "error");
        return;
    }

    if (detallesOrdenActual.length === 0) {
        Swal.fire("Error", "Agrega al menos una reparación", "error");
        return;
    }

    let orden = {
        id_presupuesto_servicio: id_presupuesto,
        fecha_orden: fecha_orden,
        detalles: detallesOrdenActual
    };

    let data = ejecutarAjax("controladores/orden_servicio.php", "guardar=" + JSON.stringify(orden));
    if (data === "1") {
        Swal.fire("Éxito", "Orden de servicio guardada correctamente", "success");
        mostrarListaOrdenServicio();
    } else {
        Swal.fire("Error", "Error al guardar la orden de servicio", "error");
    }
}

function cargarOrdenServicioImprimir() {
    let id_orden = $("#orden_servicio_imprimir").val();
    if (id_orden === "0") {
        $("#vista-previa").hide();
        return;
    }

    let data = ejecutarAjax("controladores/orden_servicio.php", `leer_orden_completa=${id_orden}`);
    if (data !== "0") {
        let orden = JSON.parse(data);
        let contenido = generarContenidoImprimir(orden);
        $("#contenido-imprimir").html(contenido);
        $("#vista-previa").show();
    }
}

function generarContenidoImprimir(orden) {
    let html = `
        <div style="font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto;">
            <div style="text-align: center; border-bottom: 2px solid #2563eb; padding-bottom: 20px; margin-bottom: 30px;">
                <h1 style="color: #2563eb; margin: 0;">ORDEN DE SERVICIO</h1>
                <h2 style="margin: 5px 0;">N° ${orden.id_orden_servicio}</h2>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                <div>
                    <h3 style="color: #2563eb; border-bottom: 1px solid #e5e7eb; padding-bottom: 5px;">Información del Cliente</h3>
                    <p><strong>Cliente:</strong> ${orden.nombre_cliente}</p>
                    <p><strong>Equipo:</strong> ${orden.descripcion_equipo}</p>
                </div>
                <div>
                    <h3 style="color: #2563eb; border-bottom: 1px solid #e5e7eb; padding-bottom: 5px;">Detalles de la Orden</h3>
                    <p><strong>Fecha:</strong> ${formatearFecha(orden.fecha_orden)}</p>
                    <p><strong>Estado:</strong> ${orden.estado}</p>
                    <p><strong>Presupuesto Origen:</strong> ${orden.id_presupuesto_servicio}</p>
                </div>
            </div>

            <div style="margin-bottom: 30px;">
                <h3 style="color: #2563eb; border-bottom: 1px solid #e5e7eb; padding-bottom: 5px;">Reparaciones a Realizar</h3>
                <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                    <thead>
                        <tr style="background: #f9fafb;">
                            <th style="border: 1px solid #e5e7eb; padding: 8px; text-align: left;">#</th>
                            <th style="border: 1px solid #e5e7eb; padding: 8px; text-align: left;">Reparación</th>
                            <th style="border: 1px solid #e5e7eb; padding: 8px; text-align: center;">Cantidad</th>
                            <th style="border: 1px solid #e5e7eb; padding: 8px; text-align: right;">Precio Unit.</th>
                            <th style="border: 1px solid #e5e7eb; padding: 8px; text-align: right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>`;

    orden.detalles.forEach(function(detalle, index) {
        html += `
                        <tr>
                            <td style="border: 1px solid #e5e7eb; padding: 8px;">${index + 1}</td>
                            <td style="border: 1px solid #e5e7eb; padding: 8px;">${detalle.descripcion}</td>
                            <td style="border: 1px solid #e5e7eb; padding: 8px; text-align: center;">${detalle.cantidad}</td>
                            <td style="border: 1px solid #e5e7eb; padding: 8px; text-align: right;">$${parseFloat(detalle.precio_unitario).toFixed(2)}</td>
                            <td style="border: 1px solid #e5e7eb; padding: 8px; text-align: right;">$${parseFloat(detalle.subtotal).toFixed(2)}</td>
                        </tr>`;
    });

    html += `
                    </tbody>
                    <tfoot>
                        <tr style="background: #f9fafb; font-weight: bold;">
                            <td colspan="4" style="border: 1px solid #e5e7eb; padding: 8px; text-align: right;">TOTAL:</td>
                            <td style="border: 1px solid #e5e7eb; padding: 8px; text-align: right;">$${parseFloat(orden.total_orden).toFixed(2)}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div style="margin-top: 50px; padding-top: 20px; border-top: 1px solid #e5e7eb; text-align: center; color: #6b7280; font-size: 12px;">
                <p>Documento generado el ${new Date().toLocaleDateString()} a las ${new Date().toLocaleTimeString()}</p>
            </div>
        </div>
    `;
    return html;
}

function imprimirOrdenServicio() {
    window.print();
}

function exportarPDF() {
    // Esta función requeriría una librería adicional como jsPDF
    Swal.fire("Info", "Funcionalidad de exportación a PDF próximamente disponible", "info");
}

function cargarDetallesOrdenServicio() {
    let id_orden = $("#orden_servicio_anular").val();
    if (id_orden === "0") {
        $("#detalles-orden").hide();
        $("#motivo-anulacion").hide();
        $("#btn-anular").hide();
        return;
    }

    let data = ejecutarAjax("controladores/orden_servicio.php", `leer_orden_simple=${id_orden}`);
    if (data !== "0") {
        let orden = JSON.parse(data);
        $("#info-id-orden").text(orden.id_orden_servicio);
        $("#info-fecha-orden").text(formatearFecha(orden.fecha_orden));
        $("#info-cliente-orden").text(orden.nombre_cliente);
        $("#info-equipo-orden").text(orden.descripcion_equipo);
        $("#info-total-orden").text("$" + parseFloat(orden.total_orden).toFixed(2));
        $("#info-estado-orden").text(orden.estado);

        $("#detalles-orden").show();

        if (orden.estado === 'ACTIVO') {
            $("#motivo-anulacion").show();
            $("#btn-anular").show();
        } else {
            $("#motivo-anulacion").hide();
            $("#btn-anular").hide();
            Swal.fire("Error", "Solo se pueden anular órdenes en estado ACTIVO", "error");
        }
    }
}

function anularOrdenServicio() {
    let id_orden = $("#orden_servicio_anular").val();
    let motivo = $("#motivo").val().trim();

    if (!motivo) {
        Swal.fire("Error", "Debes ingresar un motivo para la anulación", "error");
        return;
    }

    if (!confirm("¿Estás seguro de que deseas anular esta orden de servicio?")) {
        return;
    }

    let data = ejecutarAjax("controladores/orden_servicio.php", `anular=${id_orden}&motivo=${encodeURIComponent(motivo)}`);
    if (data === "1") {
        Swal.fire("Éxito", "Orden de servicio anulada correctamente", "success");
        mostrarListaOrdenServicio();
    } else {
        Swal.fire("Error", "Error al anular la orden de servicio", "error");
    }
}

function completarOrdenServicio(id_orden) {
    if (!confirm("¿Marcar esta orden de servicio como completada?")) {
        return;
    }

    let data = ejecutarAjax("controladores/orden_servicio.php", `completar=${id_orden}`);
    if (data === "1") {
        Swal.fire("Éxito", "Orden de servicio marcada como completada", "success");
        cargarTablaOrdenServicio();
    } else {
        Swal.fire("Error", "Error al completar la orden de servicio", "error");
    }
}

function imprimirOrdenServicio(id){
    window.open("paginas/movimientos/servicios/orden_servicio/imprimir.php?id="+id, '_blank');
}

// Event listeners
$(document).on('click', '.imprimir-orden', function() {
    let id = $(this).data('id');
    imprimirOrdenServicio(id);
});

$(document).on('click', '.anular-orden', function() {
    let id = $(this).data('id');
    Swal.fire({
        title: '¿Desea anular este registro?',
        text: 'Esta acción cambiará el estado de la orden a ANULADO y el presupuesto volverá a REALIZADO',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, anular',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let data = ejecutarAjax("controladores/orden_servicio.php", `anular_orden_servicio=${id}`);
            if (data === "1") {
                Swal.fire('Anulado!', 'La orden de servicio ha sido anulada y el presupuesto vuelto a REALIZADO.', 'success');
                cargarTablaOrdenServicio();
            } else {
                Swal.fire('Error', 'No se pudo anular la orden.', 'error');
            }
        }
    });
});

// $(document).on('click', '.completar-orden', function() {
//     let id = $(this).data('id');
//     completarOrdenServicio(id);
// });

// Filtros
$(document).on('input', '#filtro-fecha-desde, #filtro-fecha-hasta, #filtro-cliente, #filtro-equipo', function() {
    filtrarOrdenServicio();
});

$(document).on('change', '#filtro-estado', function() {
    filtrarOrdenServicio();
});