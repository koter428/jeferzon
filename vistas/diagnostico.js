function cargarListaRecepciones(selector) {
    let data = ejecutarAjax("controladores/diagnostico.php", "leer_recepciones=1");
    $(selector).html('<option value="0">Seleccionar Recepción</option>');
    if (data !== "0") {
        let recepciones = JSON.parse(data);
        recepciones.forEach(function(recepcion) {
            $(selector).append(`<option value="${recepcion.id_recepcion}" data-cliente="${recepcion.id_cliente}" data-equipo="${recepcion.id_equipo}">${recepcion.id_recepcion} - ${recepcion.nombre_cliente} - ${recepcion.descripcion_equipo}</option>`);
        });
    }
}

function cargarListaEmpleados(selector) {
    let data = ejecutarAjax("controladores/diagnostico.php", "leer_empleados=1");
    console.log(data);
    $(selector).html('<option value="0">Seleccionar Encargado</option>');
    if (data !== "0") {
        let empleados = JSON.parse(data);
        empleados.forEach(function(empleado) {
            $(selector).append(`<option value="${empleado.id_usuario}">${empleado.usuario}</option>`);
        });
    }
}

let listaDiagnosticos = [];

function formatearFecha(fecha) {
    if (!fecha) return '';
    let partes = fecha.split('-');
    if (partes.length !== 3) return fecha;
    return partes[2] + '/' + partes[1] + '/' + partes[0];
}

function mostrarListaDiagnostico() {
    let contenido = dameContenido("paginas/movimientos/servicios/diagnostico/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaDiagnostico();
}

function mostrarAgregarDiagnostico() {
    let contenido = dameContenido("paginas/movimientos/servicios/diagnostico/agregar.php");
    $("#contenido-principal").html(contenido);
    dameFechaActual("fecha");
    cargarListaRecepciones("#recepcion");
    cargarListaEmpleados("#empleado");
}

function cargarTablaDiagnostico() {
    let data = ejecutarAjax("controladores/diagnostico.php", "leer=1");
    $("#diagnostico_tb").html("");
    if (data === "0") {
        $("#diagnostico_tb").html("<tr><td colspan='7'>NO HAY REGISTRO</td></tr>");
    } else {
        listaDiagnosticos = JSON.parse(data);
        filtrarDiagnostico();
    }
}

function filtrarDiagnostico() {
    $("#diagnostico_tb").html("");
    let datos = listaDiagnosticos;

    // Obtener valores de filtros
    let fechaDesde = $("#filtro-fecha-desde").val();
    let fechaHasta = $("#filtro-fecha-hasta").val();
    let cliente = ($("#filtro-cliente").val() || "").toLowerCase().trim();
    let equipo = ($("#filtro-equipo").val() || "").toLowerCase().trim();

    // Aplicar filtros
    if (fechaDesde) {
        datos = datos.filter(item => item.fecha_diagnostico && item.fecha_diagnostico >= fechaDesde);
    }
    if (fechaHasta) {
        datos = datos.filter(item => item.fecha_diagnostico && item.fecha_diagnostico <= fechaHasta);
    }
    if (cliente) {
        datos = datos.filter(item => (item.nombre_cliente || "").toLowerCase().includes(cliente));
    }
    if (equipo) {
        datos = datos.filter(item => (item.descripcion_equipo || "").toLowerCase().includes(equipo));
    }

    if (datos.length === 0) {
        $("#diagnostico_tb").html("<tr><td colspan='7'>SIN RESULTADOS</td></tr>");
        return;
    }
    datos.map(function(item) {
        let estadoClass = item.estado === 'ACTIVO' ? 'success' : item.estado === 'UTILIZADO' ? 'warning' : 'danger';
        
        // Definir botones según el estado
        let botones = '';
        if (item.estado === 'UTILIZADO' || item.estado === 'ANULADO') {
            // Solo imprimir está habilitado para diagnósticos utilizados o anulados
            botones = `
                <button class="btn btn-primary imprimir-diagnostico" title="Imprimir">
                    <i data-feather="printer"></i>
                </button>`;
        } else {
            // Ambos botones para diagnósticos activos
            botones = `
                <button class="btn btn-danger anular-diagnostico" title="Anular">
                    <i data-feather="x-circle"></i>
                </button>
                <button class="btn btn-primary imprimir-diagnostico" title="Imprimir">
                    <i data-feather="printer"></i>
                </button>`;
        }
        
        $("#diagnostico_tb").append(`
                <tr>
                    <td>${item.id_diagnostico || ''}</td>
                    <td>${formatearFecha(item.fecha_diagnostico) || ''}</td>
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

function agregarDetalleDiagnostico(){
    if($("#detalle-descripcion").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes ingresar una descripción","ATENCION");
        return;
    }
    if($("#costo-estimado").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes ingresar un costo estimado","ATENCION");
        return;
    }
    let descripcion = $("#detalle-descripcion").val().trim();
    let costo = parseFloat($("#costo-estimado").val());
    $("#detalle_tb").append(`
        <tr>
            <td>${$("#detalle_tb tr").length + 1}</td>
            <td>${descripcion}</td>
            <td>${costo.toFixed(0)}</td>
            <td class="text-center"><button class='btn btn-danger btn-sm remover-detalle'>Remover</button></td>
        </tr>
    `);
    // Resetear los campos
    $("#detalle-descripcion").val("");
    $("#costo-estimado").val("");
}

$(document).on("click",".remover-detalle",function(){
    $(this).closest("tr").remove();
});

function guardarDiagnostico(){
    if($("#recepcion").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar una recepción","ATENCION");
        return;
    }
    if($("#fecha").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes seleccionar una fecha","ATENCION");
        return;
    }
    if($("#empleado").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un encargado","ATENCION");
        return;
    }
    if($("#descripcion").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes ingresar una descripción","ATENCION");
        return;
    }
    
    let cabecera = {
        'id_recepcion': $("#recepcion").val(),
        'fecha_diagnostico': $("#fecha").val(),
        'id_cliente': $("#recepcion option:selected").data('cliente'),
        'id_equipo': $("#recepcion option:selected").data('equipo'),
        'id_empleado': $("#empleado").val(),
        'descripcion': $("#descripcion").val().trim()
    };
    
    // Obtener detalles
    let detalles = [];
    $("#detalle_tb tr").each(function(){
        let descripcion = $(this).find("td:eq(1)").text();
        let costo = parseFloat($(this).find("td:eq(2)").text());
        detalles.push({
            'descripcion': descripcion,
            'costo_estimado': costo
        });
    });
    
    let data = "guardar=" + JSON.stringify(cabecera);
    if(detalles.length > 0){
        data += "&detalles=" + JSON.stringify(detalles);
    }
    
    let g = ejecutarAjax("controladores/diagnostico.php", data);
    if(g !== '1'){
        mensaje_dialogo_info_ERROR("Error al guardar diagnóstico: " + g, "ERROR");
        return;
    }
    
    mensaje_dialogo_info("Guardado Correctamente");
    mostrarListaDiagnostico();
}

$(document).on("click",".anular-diagnostico",function(){
    let id = $(this).closest("tr").find("td:eq(0)").text();
    Swal.fire({
        title: "Anulación",
        text: "Estas seguro de anular el diagnóstico?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si"
    }).then((result)=>{
        if(result.isConfirmed){
            ejecutarAjax("controladores/diagnostico.php","anular="+id);
            cargarTablaDiagnostico();
        }
    });
});

function imprimirDiagnostico(id){
    window.open("paginas/movimientos/servicios/diagnostico/imprimir.php?id="+id);
}

$(document).on("click",".imprimir-diagnostico",function(){
    imprimirDiagnostico($(this).closest("tr").find("td:eq(0)").text());
});

function limpiarFiltrosDiagnostico() {
    $("#filtro-fecha-desde").val("");
    $("#filtro-fecha-hasta").val("");
    $("#filtro-cliente").val("");
    $("#filtro-equipo").val("");
    filtrarDiagnostico();
}

// Event listeners para filtros de diagnóstico
$(document).on("change", "#filtro-fecha-desde, #filtro-fecha-hasta", function() {
    filtrarDiagnostico();
});

$(document).on("input", "#filtro-cliente, #filtro-equipo", function() {
    filtrarDiagnostico();
});

// Event listener para cargar detalles de recepción
$(document).on("change", "#recepcion", function() {
    let id_recepcion = $(this).val();
    if (id_recepcion !== "0") {
        let data = ejecutarAjax("controladores/diagnostico.php", "leer_detalles_recepcion=1&id_recepcion=" + id_recepcion);
        if (data !== "0") {
            let recepcion = JSON.parse(data);
            $("#info-cliente").text(recepcion.nombre_cliente);
            $("#info-equipo").text(recepcion.descripcion_equipo);
            $("#info-fecha").text(formatearFecha(recepcion.fecha_recepcion));
            $("#info-observacion").text(recepcion.observacion || 'Sin observación');
            $("#panel-recepcion").show();
            
            // Guardar ids para guardar
            $("#recepcion option:selected").data('cliente', recepcion.id_cliente);
            $("#recepcion option:selected").data('equipo', recepcion.id_equipo);
        }
    } else {
        $("#panel-recepcion").hide();
    }
});