function cargarListaCliente(selector) {
    let data = ejecutarAjax("controladores/recepcion.php", "leer_clientes=1");
    $(selector).html('<option value="0">Seleccionar Cliente</option>');
    if (data !== "0") {
        let clientes = JSON.parse(data);
        clientes.forEach(function(cliente) {
            $(selector).append(`<option value="${cliente.id_cliente}">${cliente.nombre_completo}</option>`);
        });
    }
}

function cargarListaEquipo(selector, id_cliente = null) {
    if (!id_cliente) {
        $(selector).html('<option value="0">Seleccionar Equipo</option>');
        return;
    }
    let data = ejecutarAjax("controladores/recepcion.php", "leer_equipos_por_cliente=1&id_cliente=" + id_cliente);
    $(selector).html('<option value="0">Seleccionar Equipo</option>');
    if (data !== "0") {
        let equipos = JSON.parse(data);
        equipos.forEach(function(equipo) {
            $(selector).append(`<option value="${equipo.id_equipo}">${equipo.descripcion_completa}</option>`);
        });
    }
}

function cargarListaSucursal(selector) {
    let data = ejecutarAjax("controladores/recepcion.php", "leer_sucursales=1");
    $(selector).html('<option value="0">Seleccionar Sucursal</option>');
    if (data !== "0") {
        let sucursales = JSON.parse(data);
        sucursales.forEach(function(sucursal) {
            $(selector).append(`<option value="${sucursal.id_sucursal}">${sucursal.nombre}</option>`);
        });
    }
}

function cargarSucursalUsuario() {
    let data = ejecutarAjax("controladores/recepcion.php", "obtener_sucursal_usuario=1");
    if (data !== "0") {
        let sucursal = JSON.parse(data);
        $("#sucursal").html(`<option value="${sucursal.id_sucursal}">${sucursal.nombre}</option>`);
        $("#sucursal").prop("disabled", true);
    } else {
        $("#sucursal").html('<option value="0">No se pudo cargar la sucursal</option>');
        $("#sucursal").prop("disabled", true);
    }
}

let listaRecepciones = [];

function formatearFecha(fecha) {
    if (!fecha) return '';
    let partes = fecha.split('-');
    if (partes.length !== 3) return fecha;
    return partes[2] + '/' + partes[1] + '/' + partes[0];
}

function mostrarListaRecepcion() {
    let contenido = dameContenido("paginas/movimientos/servicios/recepcion/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaRecepcion();
}

function mostrarAgregarRecepcion() {
    let contenido = dameContenido("paginas/movimientos/servicios/recepcion/agregar.php");
    $("#contenido-principal").html(contenido);
    dameFechaActual("fecha");
    cargarListaCliente("#cliente");
    cargarSucursalUsuario();
    // No cargar equipos inicialmente, se cargarán al seleccionar cliente
    $("#equipo").html('<option value="0">Seleccionar Equipo</option>');
}

function cargarTablaRecepcion() {
    console.log("Iniciando carga de tabla de recepciones...");
    let data = ejecutarAjax("controladores/recepcion.php", "leer=1");
    console.log("Respuesta del servidor:", data);
    console.log("Tipo de respuesta:", typeof data);
    
    $("#recepcion_tb").html("");
    if (data === "0") {
        console.log("No hay registros");
        $("#recepcion_tb").html("<tr><td colspan='6'>NO HAY REGISTRO</td></tr>");
    } else {
        console.log("Parseando JSON...");
        try {
            listaRecepciones = JSON.parse(data);
            console.log("JSON parseado correctamente. Registros:", listaRecepciones.length);
            filtrarRecepcion();
        } catch (error) {
            console.error("Error al parsear JSON:", error);
            console.error("Datos recibidos:", data);
            $("#recepcion_tb").html("<tr><td colspan='6'>ERROR AL CARGAR DATOS</td></tr>");
        }
    }
}

function filtrarRecepcion() {
    $("#recepcion_tb").html("");
    let datos = listaRecepciones;

    // Obtener valores de filtros
    let fechaDesde = $("#filtro-fecha-desde").val();
    let fechaHasta = $("#filtro-fecha-hasta").val();
    let cliente = ($("#filtro-cliente").val() || "").toLowerCase().trim();
    let equipo = ($("#filtro-equipo").val() || "").toLowerCase().trim();

    // Aplicar filtros
    if (fechaDesde) {
        datos = datos.filter(item => item.fecha_recepcion && item.fecha_recepcion >= fechaDesde);
    }
    if (fechaHasta) {
        datos = datos.filter(item => item.fecha_recepcion && item.fecha_recepcion <= fechaHasta);
    }
    if (cliente) {
        datos = datos.filter(item => (item.nombre_cliente || "").toLowerCase().includes(cliente));
    }
    if (equipo) {
        datos = datos.filter(item => (item.descripcion_equipo || "").toLowerCase().includes(equipo));
    }

    if (datos.length === 0) {
        $("#recepcion_tb").html("<tr><td colspan='6'>SIN RESULTADOS</td></tr>");
        return;
    }
    datos.map(function(item) {
        let estadoClass = item.estado === 'ACTIVO' ? 'success' : item.estado === 'UTILIZADO' ? 'warning' : 'danger';
        
        // Definir botones según el estado
        let botones = '';
        if (item.estado === 'UTILIZADO') {
            // Solo imprimir está habilitado para recepciones utilizadas
            botones = `
                <button class="btn btn-primary imprimir-recepcion" title="Imprimir">
                    <i data-feather="printer"></i>
                </button>`;
        } else {
            // Ambos botones para recepciones activas o anuladas
            botones = `
                <button class="btn btn-danger anular-recepcion" title="Anular">
                    <i data-feather="x-circle"></i>
                </button>
                <button class="btn btn-primary imprimir-recepcion" title="Imprimir">
                    <i data-feather="printer"></i>
                </button>`;
        }
        
        $("#recepcion_tb").append(`
                <tr>
                    <td>${item.id_recepcion || ''}</td>
                    <td>${formatearFecha(item.fecha_recepcion) || ''}</td>
                    <td>${item.nombre_cliente || ''}</td>
                    <td>${item.descripcion_equipo || ''}</td>
                    <td><span class="badge bg-${estadoClass}">${item.estado || ''}</span></td>
                    <td>${botones}</td>
                </tr>
            `);
    });
    feather.replace();
}

function agregarDetalleRecepcion(){
    if($("#descripcion").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes ingresar una descripción","ATENCION");
        return;
    }
    if($("#estado_detalle").val() === ""){
        mensaje_dialogo_info_ERROR("Debes seleccionar un estado","ATENCION");
        return;
    }
    let descripcion = $("#descripcion").val().trim();
    let estado = $("#estado_detalle").val();
    $("#detalle_tb").append(`
        <tr>
            <td>${$("#detalle_tb tr").length + 1}</td>
            <td>${descripcion}</td>
            <td>${estado}</td>
            <td class="text-center"><button class='btn btn-danger btn-sm remover-detalle'>Remover</button></td>
        </tr>
    `);
    // Resetear los campos
    $("#descripcion").val("");
    $("#estado_detalle").val("");
}

$(document).on("click",".remover-detalle",function(){
    $(this).closest("tr").remove();
});

function guardarRecepcion(){
    if($("#cliente").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un cliente","ATENCION");
        return;
    }
    if($("#equipo").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un equipo","ATENCION");
        return;
    }
    if($("#sucursal").val() === "0" || $("#sucursal").val() === ""){
        mensaje_dialogo_info_ERROR("Sucursal no válida","ATENCION");
        return;
    }
    if($("#detalle_tb tr").length === 0){
        mensaje_dialogo_info_ERROR("Debes agregar al menos un detalle","ATENCION");
        return;
    }
    
    let cabecera = {
        'fecha_recepcion': $("#fecha").val(),
        'id_cliente': $("#cliente").val(),
        'id_equipo': $("#equipo").val(),
        'observacion': $("#observacion").val(),
        'id_sucursal': $("#sucursal").val()
    };
    console.log(cabecera);
    
    let g = ejecutarAjax("controladores/recepcion.php","guardar="+JSON.stringify(cabecera));
    console.log(g);
    if(g !== '1'){
        mensaje_dialogo_info_ERROR("Error al guardar recepción: " + g, "ERROR");
        return;
    }
    
    let id = ejecutarAjax("controladores/recepcion.php","dameUltimoId=1");
    
    $("#detalle_tb tr").each(function(){
        let descripcion = $(this).find("td:eq(1)").text();
        let estado = $(this).find("td:eq(2)").text();
        let detalle = {
            'id_recepcion': id,
            'descripcion': descripcion,
            'estado': estado
        };
        let dg = ejecutarAjax("controladores/recepcion.php","guardar_detalle="+JSON.stringify(detalle));
        console.log(dg);
    });
    
    mensaje_dialogo_info("Guardado Correctamente");
    mostrarListaRecepcion();
}

$(document).on("click",".anular-recepcion",function(){
    let id = $(this).closest("tr").find("td:eq(0)").text();
    Swal.fire({
        title: "Anulación",
        text: "Estas seguro de anular la recepción?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si"
    }).then((result)=>{
        if(result.isConfirmed){
            ejecutarAjax("controladores/recepcion.php","anular="+id);
            cargarTablaRecepcion();
        }
    });
});

function imprimirRecepcion(id){
    window.open("paginas/movimientos/servicios/recepcion/imprimir.php?id="+id);
}

$(document).on("click",".imprimir-recepcion",function(){
    imprimirRecepcion($(this).closest("tr").find("td:eq(0)").text());
});

function limpiarFiltrosRecepcion() {
    $("#filtro-fecha-desde").val("");
    $("#filtro-fecha-hasta").val("");
    $("#filtro-cliente").val("");
    $("#filtro-equipo").val("");
    filtrarRecepcion();
}

// Event listener para cargar equipos cuando se selecciona un cliente
$(document).on("change", "#cliente", function() {
    let id_cliente = $(this).val();
    if (id_cliente !== "0") {
        cargarListaEquipo("#equipo", id_cliente);
    } else {
        $("#equipo").html('<option value="0">Seleccionar Equipo</option>');
    }
});

// Event listeners para filtros de recepción
$(document).on("change", "#filtro-fecha-desde, #filtro-fecha-hasta", function() {
    filtrarRecepcion();
});

$(document).on("input", "#filtro-cliente, #filtro-equipo", function() {
    filtrarRecepcion();
});