function cargarListaDiagnosticos(selector) {
    let data = ejecutarAjax("/jeferzon/controladores/presupuesto.php", "leer_diagnosticos=1");
    $(selector).html('<option value="0">Seleccionar Diagnóstico</option>');
    if (data !== "0") {
        let diagnosticos = JSON.parse(data);
        diagnosticos.forEach(function(diagnostico) {
            $(selector).append(`<option value="${diagnostico.id_diagnostico}" data-cliente="${diagnostico.nombre_cliente}" data-equipo="${diagnostico.descripcion_equipo}" data-descripcion="${diagnostico.descripcion}">${diagnostico.id_diagnostico} - ${diagnostico.nombre_cliente} - ${diagnostico.descripcion_equipo}</option>`);
        });
    }
}

function cargarListaReparaciones(selector) {
    let data = ejecutarAjax("/jeferzon/controladores/presupuesto.php", "leer_reparaciones=1");
    console.log(data);
    $(selector).html('<option value="0">Seleccionar Reparación</option>');
    if (data !== "0") {
        let reparaciones = JSON.parse(data);
        reparaciones.forEach(function(reparacion) {
            $(selector).append(`<option value="${reparacion.id_reparacion}" data-costo="${reparacion.costo}">${reparacion.descripcion}</option>`);
        });
    }
}

// Use a global-safe container to avoid redeclaration when the script is evaluated multiple times
window.listaPresupuestos = window.listaPresupuestos || [];

function formatearFecha(fecha) {
    if (!fecha || typeof fecha !== 'string') return '';
    let partes = fecha.split('-');
    if (partes.length !== 3) return fecha;
    return partes[2] + '/' + partes[1] + '/' + partes[0];
}

function mostrarListaPresupuesto() {
    let contenido = dameContenido("paginas/movimientos/servicios/presupuesto/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaPresupuesto();
}

function mostrarAgregarPresupuesto() {
    let contenido = dameContenido("paginas/movimientos/servicios/presupuesto/agregar.php");
    $("#contenido-principal").html(contenido);
    dameFechaActual("fecha");
    cargarListaDiagnosticos("#diagnostico");
    cargarListaReparaciones("#reparacion");
}

function cargarTablaPresupuesto() {
    let data = ejecutarAjax("/jeferzon/controladores/presupuesto.php", "leer=1");
    $("#presupuesto_tb").html("");
    if (data === "0") {
        console.log('No hay registros');
        $("#presupuesto_tb").html("<tr><td colspan='8'>NO HAY REGISTRO</td></tr>");
    } else {
        listaPresupuestos = JSON.parse(data);
        console.log('Datos parseados:', listaPresupuestos);
        filtrarPresupuesto();
    }
}

function filtrarPresupuesto() {
    $("#presupuesto_tb").html("");
    let datos = listaPresupuestos;

    // Obtener valores de filtros
    let fechaDesde = $("#filtro-fecha-desde").val();
    let fechaHasta = $("#filtro-fecha-hasta").val();
    let cliente = ($("#filtro-cliente").val() || "").toLowerCase().trim();
    let equipo = ($("#filtro-equipo").val() || "").toLowerCase().trim();
    let estado = $("#filtro-estado").val();

    // Aplicar filtros
    if (fechaDesde) {
        datos = datos.filter(item => item.fecha && item.fecha >= fechaDesde);
    }
    if (fechaHasta) {
        datos = datos.filter(item => item.fecha && item.fecha <= fechaHasta);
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
        $("#presupuesto_tb").html("<tr><td colspan='9'>SIN RESULTADOS</td></tr>");
        return;
    }

    // Obtener fecha actual
    let hoy = new Date();
    let hoyStr = hoy.getFullYear() + '-' + String(hoy.getMonth() + 1).padStart(2, '0') + '-' + String(hoy.getDate()).padStart(2, '0');

    // Verificar vencimiento
    datos.forEach(function(item) {
        if (item.fecha_venci && item.fecha_venci < hoyStr && ['ANULADO', 'REALIZADO', 'UTILIZADO'].indexOf(item.estado) === -1) {
            item.estado = 'VENCIDO';
        }
    });

    datos.map(function(item) {
        let estadoClass = item.estado === 'ACTIVO' ? 'success' : item.estado === 'ANULADO' ? 'danger' : item.estado === 'REALIZADO' ? 'info' : item.estado === 'UTILIZADO' ? 'secondary' : item.estado === 'VENCIDO' ? 'warning' : 'secondary';
        
        // Definir botones según el estado
        let botones = '';
        if (item.estado === 'ANULADO' || item.estado === 'UTILIZADO' || item.estado === 'VENCIDO') {
            // Solo imprimir está habilitado
            botones = `
                <button class="btn btn-primary imprimir-presupuesto" title="Imprimir">
                    <i data-feather="printer"></i>
                </button>`;
        } else {
            // Todos los botones para otros estados
            botones = `
                <button class="btn btn-success realizar-presupuesto" title="Realizar">
                    <i data-feather="check-circle"></i>
                </button>
                <button class="btn btn-danger anular-presupuesto" title="Anular">
                    <i data-feather="x-circle"></i>
                </button>
                <button class="btn btn-primary imprimir-presupuesto" title="Imprimir">
                    <i data-feather="printer"></i>
                </button>`;
        }
        
        $("#presupuesto_tb").append(`
                <tr>
                    <td>${item.id_presupuesto_servicio || ''}</td>
                    <td>${formatearFecha(item.fecha) || ''}</td>
                    <td>${formatearFecha(item.fecha_venci) || ''}</td>
                    <td>${item.nombre_cliente || ''}</td>
                    <td>${item.descripcion_equipo || ''}</td>
                    <td>${item.condicion || ''}</td>
                    <td>${(formatearNumero(item.total_estimado) || 0)}</td>
                    <td><span class="badge bg-${estadoClass}">${item.estado || ''}</span></td>
                    <td>${botones}</td>
                </tr>
            `);
    });
    feather.replace();
}

function agregarDetallePresupuesto(){
    if($("#reparacion").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar una reparación","ATENCION");
        return;
    }
    if($("#precio_unitario").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes ingresar un precio unitario","ATENCION");
        return;
    }

    let id_reparacion = $("#reparacion").val();
    let descripcion = $("#reparacion option:selected").text();
    let precio_unitario = parseInt($("#precio_unitario").val());
    let sub_total = precio_unitario; // Asumiendo cantidad 1 por simplicidad

    $("#detalle_tb").append(`
        <tr data-id="${id_reparacion}">
            <td>${$("#detalle_tb tr").length + 1}</td>
            <td>${descripcion}</td>
            <td>${precio_unitario.toFixed(0)}</td>
            <td>${sub_total.toFixed(0)}</td>
            <td class="text-center"><button class='btn btn-danger btn-sm remover-detalle'>Remover</button></td>
        </tr>
    `);

    // Calcular total
    calcularTotalPresupuesto();

    // Resetear campos
    $("#reparacion").val("0");
    $("#precio_unitario").val("");
}

function calcularTotalPresupuesto(){
    let total = 0;
    $("#detalle_tb tr").each(function(){
        let sub_total = parseFloat($(this).find("td:eq(3)").text().replace(/,/g, ''));
        total += sub_total;
    });
    $("#total_estimado").text(total.toFixed(0));
}

$(document).on("click",".remover-detalle",function(){
    $(this).closest("tr").remove();
    calcularTotalPresupuesto();
});

function guardarPresupuesto(){
    if($("#diagnostico").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un diagnóstico","ATENCION");
        return;
    }
    if($("#condicion").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes ingresar una condición","ATENCION");
        return;
    }
    if($("#fecha").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes seleccionar una fecha","ATENCION");
        return;
    }
    if($("#fecha_venci").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes seleccionar una fecha de vencimiento","ATENCION");
        return;
    }
    if($("#detalle_tb tr").length === 0){
        mensaje_dialogo_info_ERROR("Debes agregar al menos un detalle","ATENCION");
        return;
    }

    let cabecera = {
        'id_diagnostico': $("#diagnostico").val(),
        'condicion': $("#condicion").val().trim(),
        'fecha': $("#fecha").val(),
        'fecha_venci': $("#fecha_venci").val(),
        'total_estimado': parseFloat($("#total_estimado").text().replace(/,/g, ''))
    };

    // Obtener detalles
    let detalles = [];
    $("#detalle_tb tr").each(function(){
        let id_reparacion = $(this).data('id');
        let precio_unitario = parseFloat($(this).find("td:eq(2)").text().replace(/,/g, ''));
        let sub_total = parseFloat($(this).find("td:eq(3)").text().replace(/,/g, ''));
        detalles.push({
            'id_reparacion': id_reparacion,
            'precio_unitario': precio_unitario,
            'sub_total': sub_total
        });
    });

    let data = "guardar=" + JSON.stringify(cabecera);
    if(detalles.length > 0){
        data += "&detalles=" + JSON.stringify(detalles);
    }

    let g = ejecutarAjax("/jeferzon/controladores/presupuesto.php", data);
    if(g !== '1'){
        mensaje_dialogo_info_ERROR("Error al guardar presupuesto: " + g, "ERROR");
        return;
    }

    mensaje_dialogo_info("Guardado Correctamente");
    mostrarListaPresupuesto();
}

$(document).on("click",".anular-presupuesto",function(){
    let id = $(this).closest("tr").find("td:eq(0)").text();
    Swal.fire({
        title: "Anulación",
        text: "Estas seguro de anular el presupuesto?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si"
    }).then((result)=>{
        if(result.isConfirmed){
            ejecutarAjax("/jeferzon/controladores/presupuesto.php","anular="+id);
            cargarTablaPresupuesto();
        }
    });
});

$(document).on("click",".realizar-presupuesto",function(){
    let id = $(this).closest("tr").find("td:eq(0)").text();
    Swal.fire({
        title: "Realizar Presupuesto",
        text: "Estas seguro de marcar el presupuesto como realizado?",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#28a745",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Si, realizar"
    }).then((result)=>{
        if(result.isConfirmed){
            ejecutarAjax("controladores/presupuesto.php","realizar="+id);
            cargarTablaPresupuesto();
        }
    });
});

function imprimirPresupuesto(id){
    window.open("paginas/movimientos/servicios/presupuesto/imprimir.php?id="+id);
}

$(document).on("click",".imprimir-presupuesto",function(){
    imprimirPresupuesto($(this).closest("tr").find("td:eq(0)").text());
});

function limpiarFiltrosPresupuesto() {
    $("#filtro-fecha-desde").val("");
    $("#filtro-fecha-hasta").val("");
    $("#filtro-cliente").val("");
    $("#filtro-equipo").val("");
    $("#filtro-estado").val("");
    filtrarPresupuesto();
}

// Event listeners para filtros de presupuesto
$(document).on("change", "#filtro-fecha-desde, #filtro-fecha-hasta, #filtro-estado", function() {
    filtrarPresupuesto();
});

$(document).on("input", "#filtro-cliente, #filtro-equipo", function() {
    filtrarPresupuesto();
});

// Event listener para cargar detalles de diagnóstico
$(document).on("change", "#diagnostico", function() {
    let id_diagnostico = $(this).val();
    if (id_diagnostico !== "0") {
        let data = ejecutarAjax("controladores/presupuesto.php", "leer_detalles_diagnostico=1&id_diagnostico=" + id_diagnostico);
        if (data !== "0") {
            let diagnostico = JSON.parse(data);
            $("#info-cliente").text(diagnostico.nombre_cliente);
            $("#info-equipo").text(diagnostico.descripcion_equipo);
            $("#info-fecha").text(formatearFecha(diagnostico.fecha_diagnostico));
            $("#info-descripcion").text(diagnostico.descripcion || 'Sin descripción');
            $("#panel-diagnostico").show();
        }
    } else {
        $("#panel-diagnostico").hide();
    }
});

// Event listener para actualizar precio unitario basado en reparación seleccionada
$(document).on("change", "#reparacion", function() {
    let costo = $(this).find("option:selected").data('costo');
    if (costo) {
        $("#precio_unitario").val(parseInt(costo));
    }
});