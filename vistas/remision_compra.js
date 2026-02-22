let listaRemisionCompras = [];

function formatearFecha(fecha) {
    if (!fecha) return '';
    let partes = fecha.split('-');
    if (partes.length !== 3) return fecha;
    return partes[2] + '/' + partes[1] + '/' + partes[0];
}

function mostrarListaRemisionCompra() {
    let contenido = dameContenido("paginas/movimientos/compra/remision_compra/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaRemisionCompra();
}

function mostrarAgregarRemisionCompra() {
    let contenido = dameContenido("paginas/movimientos/compra/remision_compra/agregar.php");
    $("#contenido-principal").html(contenido);
    dameFechaActual("fecha_remision");
    cargarListaComprasActivas("#compra_base");
}

function cargarTablaRemisionCompra() {
    let data = ejecutarAjax("controladores/remision_compra.php", "leer=1");
    $("#remision_compra_tb").html("");
    if (data === "0") {
        $("#remision_compra_tb").html("<tr><td colspan='6'>NO HAY REGISTRO</td></tr>");
    } else {
        listaRemisionCompras = JSON.parse(data);
        filtrarRemisionCompra();
    }
}

function filtrarRemisionCompra() {
    $("#remision_compra_tb").html("");
    let datos = listaRemisionCompras;

    // Obtener valores de filtros
    let fechaDesde = $("#filtro-fecha-desde").val();
    let fechaHasta = $("#filtro-fecha-hasta").val();
    let proveedor = ($("#filtro-proveedor").val() || "").toLowerCase().trim();
    let estado = $("#filtro-estado").val();

    // Aplicar filtros
    if (fechaDesde) {
        datos = datos.filter(item => item.fecha_remision && item.fecha_remision >= fechaDesde);
    }
    if (fechaHasta) {
        datos = datos.filter(item => item.fecha_remision && item.fecha_remision <= fechaHasta);
    }
    if (proveedor) {
        datos = datos.filter(item => (item.nombre_proveedor || "").toLowerCase().includes(proveedor));
    }
    if (estado) {
        datos = datos.filter(item => item.estado && item.estado === estado);
    }

    if (datos.length === 0) {
        $("#remision_compra_tb").html("<tr><td colspan='6'>SIN RESULTADOS</td></tr>");
        return;
    }
    datos.map(function(item) {
        let estado = item.estado || 'ACTIVO';
        let disabledAnular = estado === 'ANULADO' ? 'disabled' : '';
        let iconoAnular = estado === 'ANULADO' ? 'slash' : 'x-circle';
        $("#remision_compra_tb").append(`
                <tr>
                    <td>${item.id_remision || ''}</td>
                    <td>${formatearFecha(item.fecha_remision) || ''}</td>
                    <td>${item.nro_factura || ''}</td>
                    <td>${item.nombre_proveedor || ''}</td>
                    <td>${estado}</td>
                    <td>
                    <button class="btn btn-danger anular-remision-compra" ${disabledAnular} title="Anular">
                          <i data-feather="${iconoAnular}"></i>
                        </button>
                        <button class="btn btn-primary imprimir-remision-compra" title="Imprimir">
                            <i data-feather="printer"></i>
                        </button>
                    </td>
                </tr>
            `);
    });
    feather.replace();
}

function cargarListaComprasActivas(componente) {
    let data = ejecutarAjax("controladores/remision_compra.php", "leer_compras_activas=1");
    if (data === "0") {
        $(componente).html("<option value='0'>No hay compras activas</option>");
    } else {
        let json_data = JSON.parse(data);
        $(componente).html("<option value='0'>Seleccionar factura (obligatorio)</option>");
        json_data.map(function(item) {
            $(componente).append(`<option value="${item.id_compra}">Factura #${item.id_compra} - ${item.nro_factura} - ${item.nombre_proveedor} - ${formatearFecha(item.fecha)}</option>`);
        });
    }
}

function cargarDesdeCompra() {
    let idCompra = $("#compra_base").val();
    if (idCompra == "0") {
        $("#detalle_remision_tb").html("");
        return;
    }

    let data = ejecutarAjax("controladores/remision_compra.php", "cargar_desde_compra=" + idCompra);
    if (data !== "0") {
        let resultado = JSON.parse(data);
        let det = resultado.detalle;

        $("#detalle_remision_tb").html("");
        det.map(function(item, index) {
            $("#detalle_remision_tb").append(`
                <tr data-id-producto="${item.id_producto}">
                    <td>${index + 1}</td>
                    <td>${item.nombre}</td>
                    <td>${item.cantidad}</td>
                    <td><input type="number" class="form-control cantidad-recibida-input" value="${item.cantidad}" min="0" max="${item.cantidad}"></td>
                </tr>
            `);
        });
    }
}

function guardarRemisionCompra() {
    if ($("#compra_base").val() === "0") {
        mensaje_dialogo_info_ERROR("Debes seleccionar una factura de compra", "ATENCION");
        return;
    }
    if ($("#nro_remision").val().trim() === "") {
        mensaje_dialogo_info_ERROR("Debes ingresar el número de remisión", "ATENCION");
        return;
    }

    // Verificar que todas las cantidades recibidas estén completas
    let cantidadesCompletas = true;
    $("#detalle_remision_tb tr").each(function() {
        let cantidadRecibida = parseInt($(this).find(".cantidad-recibida-input").val()) || 0;
        if (cantidadRecibida < 0) {
            cantidadesCompletas = false;
        }
    });

    if (!cantidadesCompletas) {
        mensaje_dialogo_info_ERROR("Debes ingresar cantidades válidas para todos los productos", "ATENCION");
        return;
    }

    let detalles = [];
    $("#detalle_remision_tb tr").each(function() {
        let cantidadRecibida = parseInt($(this).find(".cantidad-recibida-input").val()) || 0;
        detalles.push({
            'id_producto': $(this).data('id-producto'),
            'cantidad': $(this).find("td:eq(2)").text(),
            'cantidad_recibida': cantidadRecibida
        });
    });

    // Actually, need to get id_producto from the data
    // Let's adjust the table to include id_producto as data attribute

    let cabecera = {
        'id_compra': $("#compra_base").val(),
        'fecha_remision': $("#fecha_remision").val(),
        'nro_remision': $("#nro_remision").val()
    };

    let g = ejecutarAjax("controladores/remision_compra.php", "guardar=" + JSON.stringify(cabecera) + "&detalles=" + JSON.stringify(detalles));
    if (g === '0') {
        mensaje_dialogo_info_ERROR("Error al guardar remisión", "ERROR");
        return;
    }

    mensaje_dialogo_info("Guardado Correctamente");
    mostrarListaRemisionCompra();
}

$(document).on("click",".imprimir-remision-compra",function(){
    imprimirRemisionCompra($(this).closest("tr").find("td:eq(0)").text());
});

function imprimirRemisionCompra(id){
    window.open("paginas/movimientos/compra/remision_compra/imprimir.php?id="+id);
}

$(document).on("change", "#compra_base", function() {
    cargarDesdeCompra();
});