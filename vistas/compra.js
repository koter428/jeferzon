let listaCompras = [];

function formatearFecha(fecha) {
    if (!fecha) return '';
    let partes = fecha.split('-');
    if (partes.length !== 3) return fecha;
    return partes[2] + '/' + partes[1] + '/' + partes[0];
}

function mostrarListaCompra() {
    let contenido = dameContenido("paginas/movimientos/compra/compra/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaCompra();
}

function mostrarAgregarCompra() {
    let contenido = dameContenido("paginas/movimientos/compra/compra/agregar.php");
    $("#contenido-principal").html(contenido);
    dameFechaActual("fecha");
    cargarListaDepositoUsuario("#deposito");
    cargarListaProductoCompra("#producto_lst");
    cargarListaProveedorCompra("#proveedor");
    cargarListaOrdenesActivas("#orden_base");
    // Reset credit panel
    $("#panelCredito").hide();
    $("#condicion").val("");

    // Cargar tipos de pago al final
    cargarListaTiposPago("#tipo_pago");
}

function cargarTablaCompra() {
    let data = ejecutarAjax("controladores/compra.php", "leer=1");
    $("#compra_tb").html("");
    if (data === "0") {
        $("#compra_tb").html("<tr><td colspan='7'>NO HAY REGISTRO</td></tr>");
    } else {
        listaCompras = JSON.parse(data);
        filtrarCompra();
    }
}

function filtrarCompra() {
    $("#compra_tb").html("");
    let datos = listaCompras;

    // Obtener valores de filtros
    let fechaDesde = $("#filtro-fecha-desde").val();
    let fechaHasta = $("#filtro-fecha-hasta").val();
    let proveedor = ($("#filtro-proveedor").val() || "").toLowerCase().trim();
    let estado = $("#filtro-estado").val();

    // Aplicar filtros
    if (fechaDesde) {
        datos = datos.filter(item => item.fecha && item.fecha >= fechaDesde);
    }
    if (fechaHasta) {
        datos = datos.filter(item => item.fecha && item.fecha <= fechaHasta);
    }
    if (proveedor) {
        datos = datos.filter(item => (item.nombre_proveedor || "").toLowerCase().includes(proveedor));
    }
    if (estado) {
        datos = datos.filter(item => item.estado && item.estado === estado);
    }

    if (datos.length === 0) {
        $("#compra_tb").html("<tr><td colspan='6'>SIN RESULTADOS</td></tr>");
        return;
    }
    datos.map(function(item) {
        let estado = item.estado || 'ACTIVO';
        let disabledAnular = estado === 'ANULADO' ? 'disabled' : '';
        // Feather icons does not include a "ban" glyph, use slash to show registro anulado
        let iconoAnular = estado === 'ANULADO' ? 'slash' : 'x-circle';
        $("#compra_tb").append(`
                <tr>
                    <td>${item.id_compra || ''}</td>
                    <td>${formatearFecha(item.fecha) || ''}</td>
                    <td>${item.nombre_proveedor || ''}</td>
                    <td>${formatearNumero(item.total_compra || 0)}</td>
                    <td>${estado}</td>
                    <td>${item.condicion || ''}</td>
                    <td>
                    <button class="btn btn-danger anular-compra" ${disabledAnular} title="Anular">
                          <i data-feather="${iconoAnular}"></i>
                        </button>
                        <button class="btn btn-primary imprimir-compra" title="Imprimir">
                            <i data-feather="printer"></i>
                        </button>
                        
                        
                    </td>
                </tr>
            `);
    });
    feather.replace();
}

function cargarListaOrdenesActivas(componente){
    let data = ejecutarAjax("controladores/compra.php","leer_ordenes_activas=1");
    if(data === "0"){
        $(componente).html("<option value='0'>No hay ordenes disponibles</option>");
    }else{
        let json_data = JSON.parse(data);
        $(componente).html("<option value='0'>Seleccionar orden (opcional)</option>");
        json_data.map(function(item){
            $(componente).append(`<option value="${item.id_orden}">Orden #${item.id_orden} - ${item.nombre_proveedor} - ${formatearFecha(item.fecha)}</option>`);
        });
    }
}

function cargarListaTiposPago(componente){
    // Pequeño delay para asegurar que el DOM esté listo
    setTimeout(function() {
        if ($(componente).length > 0) {
            let data = ejecutarAjax("controladores/compra.php","obtener_tipos_pago=1");
            if(data && data !== "0"){
                try {
                    let json_data = JSON.parse(data);
                    $(componente).html("<option value=''>-- Seleccione tipo de pago --</option>");
                    json_data.forEach(function(item){
                        $(componente).append(`<option value="${item.id_tipo_pago}">${item.descripcion}</option>`);
                    });
                } catch(e) {
                    console.error("Error cargando tipos de pago:", e);
                }
            }
        } else {
            // Si no se encuentra, intentar de nuevo
            cargarListaTiposPago(componente);
        }
    }, 200);
}

function cargarDesdeOrden() {
    let idOrden = $("#orden_base").val();
    if(idOrden == "0") {
        // Resetear campos
        $("#proveedor").val("0");
        $("#deposito").val("0");
        $("#nro_factura").val("");
        $("#timbrado").val("");
        $("#fecha_timbrado").val("");
        $("#detalle_tb").html("");
        cargarListaProductoCompra("#producto_lst");
        return;
    }
    
    let data = ejecutarAjax("controladores/compra.php", "cargar_desde_orden="+idOrden);
    if(data !== "0") {
        let resultado = JSON.parse(data);
        let cab = resultado.cabecera;
        let det = resultado.detalle;
        
        // Cargar datos de cabecera
        $("#proveedor").val(cab.id_proveedor);
        $("#deposito").val(cab.id_deposito);
        
        // Cargar productos del depÃ³sito
        cargarListaProductoCompra("#producto_lst", cab.id_deposito);
        
        // Cargar detalle
        $("#detalle_tb").html("");
        det.map(function(item) {
            $("#detalle_tb").append(`
                <tr>
                    <td>${item.id_producto}</td>
                    <td>${item.descripcion}</td>
                    <td>${item.cantidad}</td>
                    <td><input type="number" class="form-control precio-input" value="${item.precio || 0}" min="0" step="1"></td>
                    <td class="subtotal">0</td>
                    <td class="iva-porc">0%</td>
                    <td class="gravada">0</td>
                    <td class="iva-amount">0</td>
                    <td class="text-center"><button class='btn btn-danger btn-sm remover-compra'>Remover</button></td>
                </tr>
            `);
        });
        
        // Actualizar IVA despuÃ©s de cargar productos
        setTimeout(function(){
            $("#detalle_tb tr").each(function(){
                let id = $(this).find("td:eq(0)").text();
                let impuesto = $("#producto_lst option[value='" + id + "']").data("impuesto") || 0;
                $(this).find("td:eq(5)").text(impuesto + "%");
                // Trigger calculation
                $(this).find(".precio-input").trigger("input");
            });
        }, 500);
        calcularTotal();
    }
}

function agregarProductoCompra(){
    if($("#deposito").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un depÃ³sito","ATENCION");
        return;
    }
    if($("#producto_lst").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un artÃ­culo","ATENCION");
        return;
    }
    if($("#cantidad").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes ingresar una cantidad","ATENCION");
        return;
    }
    if(parseInt($("#cantidad").val()) <= 0){
        mensaje_dialogo_info_ERROR("La cantidad debe ser mayor a cero","ATENCION");
        return;
    }
    let repetido = false;
    $("#detalle_tb tr").each(function(){
        if($(this).find("td:eq(0)").text() === $("#producto_lst").val()){
            repetido = true;
        }
    });
    if(repetido){
        mensaje_dialogo_info_ERROR("El registro ya ha sido agregado","ATENCION");
        return;
    }
    let cantidad = parseInt($("#cantidad").val());
    let opcionSeleccionada = $("#producto_lst option:selected");
    let nombreProducto = opcionSeleccionada.data("nombre") || opcionSeleccionada.text();
    let impuesto = opcionSeleccionada.data("impuesto") || 0;
    $("#detalle_tb").append(`
        <tr>
            <td>${$("#producto_lst").val()}</td>
            <td>${nombreProducto}</td>
            <td>${cantidad}</td>
            <td><input type="number" class="form-control precio-input" value="${opcionSeleccionada.data("precio") || 0}" min="0" step="1"></td>
            <td class="subtotal">0</td>
            <td class="iva-porc">${impuesto}%</td>
            <td class="gravada">0</td>
            <td class="iva-amount">0</td>
            <td class="text-center"><button class='btn btn-danger btn-sm remover-compra'>Remover</button></td>
        </tr>
    `);
    // Resetear los campos despuÃ©s de agregar
    $("#producto_lst").val("0");
    $("#cantidad").val("");
}

$(document).on("click",".remover-compra",function(){
    $(this).closest("tr").remove();
    calcularTotal();
});

$(document).on("input",".precio-input",function(){
    let row = $(this).closest("tr");
    let precio = parseFloat($(this).val()) || 0;
    let cantidad = parseInt(row.find("td:eq(2)").text()) || 0;
    let subtotal = cantidad * precio;
    let ivaPorc = parseInt(row.find("td:eq(5)").text().replace('%', '')) || 0;
    let gravada = ivaPorc > 0 ? subtotal : 0;
    let ivaAmount = gravada * (ivaPorc / 100);
    row.find("td:eq(4)").text(formatearNumero(subtotal));
    row.find("td:eq(6)").text(formatearNumero(gravada));
    row.find("td:eq(7)").text(formatearNumero(ivaAmount));
    calcularTotal();
});

function calcularTotal() {
    let total = 0;
    $("#detalle_tb tr").each(function(){
        let cantidad = parseFloat($(this).find("td:eq(2)").text()) || 0;
        let precio = parseFloat($(this).find("td:eq(3) input").val()) || 0;
        total += cantidad * precio;
    });
    $("#total").data("raw", total);
    $("#total").val(Math.round(total).toLocaleString('es-ES'));
}

function guardarCompra(){
    if($("#detalle_tb tr").length === 0){
        mensaje_dialogo_info_ERROR("Debes agregar productos","ATENCION");
        return;
    }
    if($("#proveedor").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un proveedor","ATENCION");
        return;
    }
    if($("#deposito").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un depÃ³sito","ATENCION");
        return;
    }
    if($("#nro_factura").val().trim() === ""){
        mensaje_dialogo_info_ERROR("Debes ingresar el nÃºmero de factura","ATENCION");
        return;
    }
    // Validar formato del nÃºmero de factura: XXX-XXX-XXXXXXX (15 caracteres)
    let nroFactura = $("#nro_factura").val().trim();
    if (!/^\d{3}-\d{3}-\d{7}$/.test(nroFactura)) {
        mensaje_dialogo_info_ERROR("El nÃºmero de factura debe tener el formato 001-002-0000048 (15 caracteres)","ATENCION");
        return;
    }
    if($("#timbrado").val().trim() === ""){
        mensaje_dialogo_info_ERROR("Debes ingresar el timbrado","ATENCION");
        return;
    }
    // Validar que el timbrado tenga exactamente 8 caracteres
    let timbrado = $("#timbrado").val().trim();
    if (timbrado.length !== 8) {
        mensaje_dialogo_info_ERROR("El timbrado debe tener exactamente 8 caracteres","ATENCION");
        return;
    }
    if($("#fecha_timbrado").val().trim() === ""){
        mensaje_dialogo_info_ERROR("Debes ingresar la fecha de timbrado","ATENCION");
        return;
    }
    if($("#condicion").val() === ""){
        mensaje_dialogo_info_ERROR("Debes seleccionar la condiciÃ³n","ATENCION");
        return;
    }
    if($("#tipo_pago").val() === ""){
        mensaje_dialogo_info_ERROR("Debes seleccionar el tipo de pago","ATENCION");
        return;
    }
    
    // Verificar si el nÃºmero de factura ya existe para este proveedor
    let proveedorId = $("#proveedor").val();
    let dataCheck = ejecutarAjax("controladores/compra.php", "verificar_factura=1&nro_factura=" + encodeURIComponent(nroFactura) + "&id_proveedor=" + proveedorId);
    if (dataCheck === "1") {
        mensaje_dialogo_info_ERROR("El nÃºmero de factura ya estÃ¡ registrado para este proveedor","ATENCION");
        return;
    }
    
    // Verificar que todos los precios estÃ©n completos
    let preciosCompletos = true;
    $("#detalle_tb tr").each(function(){
        let precio = parseFloat($(this).find("td:eq(3) input").val()) || 0;
        if(precio <= 0) {
            preciosCompletos = false;
        }
    });
    
    if(!preciosCompletos){
        mensaje_dialogo_info_ERROR("Debes ingresar precios vÃ¡lidos para todos los productos","ATENCION");
        return;
    }
    
    if($("#condicion").val() === 'CREDITO'){
        // Validar plan de pago
        let totalCompra = $("#total").data("raw") || 0;
        let totalConfigurado = 0;
        $(".monto-cuota").each(function() {
            totalConfigurado += parseFloat($(this).val()) || 0;
        });
        if (totalConfigurado !== totalCompra) {
            mensaje_dialogo_info_ERROR("El total configurado debe ser igual al total de la compra", "ATENCION");
            return;
        }
        let cuotas = [];
        $("#cuerpoCuotas tr").each(function() {
            let fecha = $(this).find(".fecha-vencimiento").val();
            let monto = parseFloat($(this).find(".monto-cuota").val()) || 0;
            if (!fecha || monto <= 0) {
                mensaje_dialogo_info_ERROR("Todas las cuotas deben tener fecha y monto vÃ¡lido", "ATENCION");
                cuotas = [];
                return false;
            }
            cuotas.push({fecha_vencimiento: fecha, monto: monto});
        });
        if (cuotas.length === 0) {
            mensaje_dialogo_info_ERROR("Debe agregar al menos una cuota", "ATENCION");
            return;
        }
        // Save with plan
        guardarCompraConPlan(cuotas, $("#condicion").val());
    } else {
        guardarCompraDirecto($("#condicion").val());
    }
}

$(document).on("click",".anular-compra",function(){
    let id = $(this).closest("tr").find("td:eq(0)").text();
    Swal.fire({
        title: "AnulaciÃ³n",
        text: "Estas seguro de anular la compra?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si"
    }).then((result)=>{
        if(result.isConfirmed){
            let response = ejecutarAjax("controladores/compra.php","anular="+id);
            if(response.includes('1')){
                mensaje_dialogo_info("Compra anulada correctamente");
                cargarTablaCompra();
            } else {
                mensaje_dialogo_info_ERROR("Error al anular: " + response, "ERROR");
            }
        }
    });
});

function imprimirCompra(id){
    window.open("paginas/movimientos/compra/compra/imprimir.php?id="+id);
}

$(document).on("click",".imprimir-compra",function(){
    imprimirCompra($(this).closest("tr").find("td:eq(0)").text());
});

$(document).on("click",".ver-compra",function(){
    imprimirCompra($(this).closest("tr").find("td:eq(0)").text());
});

// Event listeners para filtros
// $(document).on("change", "#filtro-fecha-desde, #filtro-fecha-hasta, #filtro-estado", function() {
//     filtrarCompra();
// });

// $(document).on("keyup", "#filtro-proveedor", function() {
//     filtrarCompra();
// });

function limpiarFiltrosCompra() {
    $("#filtro-fecha-desde").val("");
    $("#filtro-fecha-hasta").val("");
    $("#filtro-proveedor").val("");
    $("#filtro-estado").val("");
    filtrarCompra();
}

$(document).on("change","#deposito",function(){
    let idDeposito = $(this).val();
    cargarListaProductoCompra("#producto_lst", idDeposito);
});

$(document).on("change","#orden_base",function(){
    cargarDesdeOrden();
});

function guardarCompraDirecto(condicion){
    let idOrdenBase = $("#orden_base").val() != "0" ? $("#orden_base").val() : 0;
    
    let detalles = [];
    $("#detalle_tb tr").each(function(){
        let precio = parseFloat($(this).find("td:eq(3) input").val()) || 0;
        detalles.push({
            'id_articulo': $(this).find("td:eq(0)").text(),
            'cantidad': $(this).find("td:eq(2)").text(),
            'precio_unitario': precio
        });
    });
    
    let cabecera = {
        'fecha': $("#fecha").val(),
        'nro_factura': $("#nro_factura").val(),
        'timbrado': $("#timbrado").val(),
        'fecha_timbrado': $("#fecha_timbrado").val(),
        'id_proveedor': $("#proveedor").val(),
        'id_deposito': $("#deposito").val(),
        'total_compra': $("#total").data("raw") || 0,
        'estado': 'ACTIVO',
        'id_orden_compra': idOrdenBase,
        'condicion': condicion,
        'id_tipo_pago': $("#tipo_pago").val()
    };
    console.log(cabecera);
    
    let g = ejecutarAjax("controladores/compra.php","guardar="+JSON.stringify(cabecera));
    console.log(g);
    if(g !== '1'){
        mensaje_dialogo_info_ERROR("Error al guardar compra: " + g, "ERROR");
        return;
    }
    
    let id = ejecutarAjax("controladores/compra.php","dameUltimoId=1");
    
    $("#detalle_tb tr").each(function(){
        let precio = parseFloat($(this).find("td:eq(3) input").val()) || 0;
        let detalle = {
            'id_compra': id,
            'id_articulo': $(this).find("td:eq(0)").text(),
            'cantidad': $(this).find("td:eq(2)").text(),
            'precio_unitario': precio
        };
        let dg = ejecutarAjax("controladores/compra.php","guardar_detalle="+JSON.stringify(detalle));
    
    console.log(dg);});
    
    // Calcular libro_compra
    let cl = ejecutarAjax("controladores/compra.php","calcular_libro="+id);
    if(cl !== '1'){
        mensaje_dialogo_info_ERROR("Error al calcular libro de compra: " + cl, "ERROR");
        return;
    }
    
    mensaje_dialogo_info("Guardado Correctamente");
    mostrarListaCompra();
}

function agregarCuota() {
    let row = `<tr>
        <td><input type="date" class="form-control fecha-vencimiento"></td>
        <td><input type="number" class="form-control monto-cuota" min="0" step="1"></td>
        <td><button class="btn btn-danger btn-sm" onclick="removerCuota(this);">Remover</button></td>
    </tr>`;
    $("#cuerpoCuotas").append(row);
    actualizarTotalConfigurado();
}

function removerCuota(btn) {
    $(btn).closest("tr").remove();
    actualizarTotalConfigurado();
}

function actualizarTotalConfigurado() {
    let total = 0;
    $(".monto-cuota").each(function() {
        total += parseFloat($(this).val()) || 0;
    });
    $("#totalConfigurado").text(total.toLocaleString('es-ES'));
}

$(document).on("change", "#condicion", function() {
    if ($(this).val() === 'CREDITO') {
        $("#panelCredito").show();
        $("#totalPagarCredito").text($("#total").val());
        $("#proveedorPagarCredito").text($("#proveedor option:selected").text());
        $("#cuerpoCuotas").html("");
        $("#totalConfigurado").text("0");
    } else {
        $("#panelCredito").hide();
    }
});

function guardarCompraConPlan(cuotas, condicion) {
    let idOrdenBase = $("#orden_base").val() != "0" ? $("#orden_base").val() : 0;
    
    let detalles = [];
    $("#detalle_tb tr").each(function(){
        let precio = parseFloat($(this).find("td:eq(3) input").val()) || 0;
        detalles.push({
            'id_producto': $(this).find("td:eq(0)").text(),
            'cantidad': $(this).find("td:eq(2)").text(),
            'precio_unitario': precio
        });
    });
    
    let cabecera = {
        'fecha': $("#fecha").val(),
        'nro_factura': $("#nro_factura").val(),
        'timbrado': $("#timbrado").val(),
        'fecha_timbrado': $("#fecha_timbrado").val(),
        'id_proveedor': $("#proveedor").val(),
        'id_deposito': $("#deposito").val(),
        'total_compra': $("#total").data("raw") || 0,
        'estado': 'ACTIVO',
        'id_orden_compra': idOrdenBase,
        'condicion': condicion,
        'cuotas': cuotas,
        'id_tipo_pago': $("#tipo_pago").val()
    };
    
    let g = ejecutarAjax("controladores/compra.php","guardar_con_plan="+JSON.stringify(cabecera));
    if(g !== '1'){
        mensaje_dialogo_info_ERROR("Error al guardar compra: " + g, "ERROR");
        return;
    }
    
    let id = ejecutarAjax("controladores/compra.php","dameUltimoId=1");
    
    $("#detalle_tb tr").each(function(){
        let precio = parseFloat($(this).find("td:eq(3) input").val()) || 0;
        let detalle = {
            'id_compra': id,
            'id_articulo': $(this).find("td:eq(0)").text(),
            'cantidad': $(this).find("td:eq(2)").text(),
            'precio_unitario': precio
        };
        let dg = ejecutarAjax("controladores/compra.php","guardar_detalle="+JSON.stringify(detalle));
    });
    
    // Calcular libro_compra
    let cl = ejecutarAjax("controladores/compra.php","calcular_libro="+id);
    if(cl !== '1'){
        mensaje_dialogo_info_ERROR("Error al calcular libro de compra: " + cl, "ERROR");
        return;
    }
    
    mensaje_dialogo_info("Guardado Correctamente");
    mostrarListaCompra();
}

function cargarListaProductoCompra(componente, deposito = null){
    if(!deposito || deposito === '0'){
        $(componente).html('<option value="0">Seleccione un depósito</option>');
        $(componente).prop('disabled', true);
        return;
    }
    let data = ejecutarAjax('controladores/producto.php','leer_por_deposito='+deposito);
    if(data === '0'){
        $(componente).html('<option value="0">Sin articulos disponibles</option>');
        $(componente).prop('disabled', true);
    }else{
        try {
            let json_data = JSON.parse(data);
            $(componente).html('<option value="0">Selecciona un articulo</option>');
            json_data.map(function(item){
                $(componente).append(`<option value="${item.id_articulo}" data-precio="${item.precio_compra}" data-impuesto="${item.id_impuesto}" data-nombre="${item.descripcion}" data-stock="${item.stock}">${item.descripcion} (Stock: ${item.stock})</option>`);
            });
            $(componente).prop('disabled', false);
        } catch (e) {
            console.error('Error parsing JSON:', e, data);
            $(componente).html('<option value="0">Error al cargar articulos</option>');
            $(componente).prop('disabled', true);
        }
    }
}
