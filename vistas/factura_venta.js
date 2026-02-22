let listaFacturaVenta = [];

function formatearFecha(fecha) {
    if (!fecha) return '';
    let partes = fecha.split('-');
    if (partes.length !== 3) return fecha;
    return partes[2] + '/' + partes[1] + '/' + partes[0];
}

function obtenerTipoIVA(idImpuesto) {
    switch(parseInt(idImpuesto)) {
        case 5: return 'IVA 5%';
        case 10: return 'IVA 10%';
        default: return 'Exento';
    }
}

function mostrarListaFacturaVenta() {
    let contenido = dameContenido("paginas/movimientos/ventas/factura/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaFacturaVenta();
}

function mostrarAgregarFacturaVenta() {
    let contenido = dameContenido("paginas/movimientos/ventas/factura/agregar.php");
    $("#contenido-principal").html(contenido);
    dameFechaActual("fecha");
    cargarListaProductoVenta("#producto_lst");
    cargarListaSucursal("#sucursal");
    cargarListaClienteVenta("#cliente");
    // No cargar depósitos inicialmente, se cargarán cuando se seleccione sucursal
    cargarListaDeposito("#deposito_Venta");
    cargarListaPedidoVenta("#pedido_base");
    cargarTimbradoActivoFactura();
    // Asegurar que la sección de agregar productos esté visible por defecto
    $(".pc-section-split").show();
    $("#id_factura_cabecera").val("0");
    $("#titulo-formulario").text("Nueva Factura de Venta");
    $("#texto-boton").text("Confirmar factura");
    $("#detalle_tb").html("");
    
    // Inicializar discriminaciones de IVA
    calcularDiscriminacionesIVA();
    
    // Evento para cargar precio automáticamente cuando se selecciona un producto
    $("#producto_lst").on("change", function(){
        let precio = $(this).find("option:selected").data("precio");
        if(precio !== undefined && precio !== null){
            $("#precio").val(parseInt(precio));
        } else {
            $("#precio").val("");
        }
    });
}

function mostrarEditarFacturaVenta(id) {
    let contenido = dameContenido("paginas/movimientos/ventas/factura/agregar.php");
    $("#contenido-principal").html(contenido);
    // Cargar listas primero
    cargarListaProductoVenta("#producto_lst");
    cargarListaSucursal("#sucursal");
    cargarListaClienteVenta("#cliente");
    cargarListaDeposito("#deposito_Venta");
    cargarListaPedidoVenta("#pedido_base");
    // Asegurar que la sección de agregar productos esté visible por defecto en edición
    $(".pc-section-split").show();
    // Cargar datos de la factura
    let dataCabecera = ejecutarAjax("controladores/factura_venta.php", "leer_uno=" + id);
    if (dataCabecera !== "0") {
        let cabecera = JSON.parse(dataCabecera);
        $("#fecha").val(cabecera.fecha);
        $("#cliente").val(cabecera.id_cliente);
        $("#nro_factura").val(cabecera.nro_factura);
        $("#condicion").val(cabecera.condicion);
        $("#tipo_pago").val(cabecera.tipo_pago);
        $("#timbrado").val(cabecera.timbrado);
        $("#pedido_base").val(cabecera.id_pedido || "0");
        $("#deposito_Venta").val(cabecera.id_deposito);
        $("#sucursal").val(cabecera.id_sucursal);
        // Recargar depósitos para la sucursal seleccionada
        cargarListaDeposito("#deposito_Venta");
    }
    // Cargar detalle
    let dataDetalle = ejecutarAjax("controladores/factura_venta.php", "leer_detalle=" + id);
    $("#detalle_tb").html(""); // Limpiar la tabla antes de cargar
    if (dataDetalle !== "0") {
        let detalles = JSON.parse(dataDetalle);
        detalles.forEach(function(item) {
            let subtotal = item.cantidad * item.precio;
            let idImpuesto = parseInt(item.id_impuesto) || 0;
            let exenta = idImpuesto === 0 ? formatearNumero(subtotal.toFixed(2)) : '';
            let iva5 = idImpuesto === 5 ? formatearNumero(subtotal.toFixed(2)) : '';
            let iva10 = idImpuesto === 10 ? formatearNumero(subtotal.toFixed(2)) : '';
            
            $("#detalle_tb").append(`
                <tr data-impuesto="${item.id_impuesto || 0}">
                    <td>${item.id_producto}</td>
                    <td>${item.descripcion}</td>
                    <td>${item.cantidad}</td>
                    <td><input type="number" class="form-control precio-input" value="${parseFloat(item.precio || 0).toFixed(2)}" min="0" step="0.01" style="width: 100px;"></td>
                    <td class="text-end">${exenta}</td>
                    <td class="text-end">${iva5}</td>
                    <td class="text-end">${iva10}</td>
                    <td><button class='btn btn-danger remover-item-factura'>Remover</button></td>
                </tr>
            `);
        });
        // Calcular discriminaciones de IVA después de cargar el detalle
        calcularDiscriminacionesIVA();
    }
    // Establecer el ID de la factura
    $("#id_factura_cabecera").val(id);
    $("#titulo-formulario").text("Editar Factura de Venta");
    $("#texto-boton").text("Actualizar factura");
    
    // Evento para cargar precio automáticamente cuando se selecciona un producto
    $("#producto_lst").on("change", function(){
        let precio = $(this).find("option:selected").data("precio");
        if(precio !== undefined && precio !== null){
            $("#precio").val(parseInt(precio));
        } else {
            $("#precio").val("");
        }
    });
}

function agregarProductoFacturaVenta(){
    if($("#producto_lst").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un producto","ATENCION");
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
    if($("#precio").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes ingresar un precio","ATENCION");
        return;
    }
    if(parseFloat($("#precio").val()) <= 0){
        mensaje_dialogo_info_ERROR("El precio debe ser mayor a cero","ATENCION");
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
    let precio = parseFloat($("#precio").val());
    let opcionSeleccionada = $("#producto_lst option:selected");
    let nombreProducto = opcionSeleccionada.data("nombre") || opcionSeleccionada.text();
    let idImpuesto = opcionSeleccionada.data("impuesto") || 0;
    
    let subtotal = cantidad * precio;
    let exenta = idImpuesto === 0 ? formatearNumero(subtotal.toFixed(2)) : '';
    let iva5 = idImpuesto === 5 ? formatearNumero(subtotal.toFixed(2)) : '';
    let iva10 = idImpuesto === 10 ? formatearNumero(subtotal.toFixed(2)) : '';
    
    $("#detalle_tb").append(`
        <tr data-impuesto="${idImpuesto}">
            <td>${$("#producto_lst").val()}</td>
            <td>${nombreProducto}</td>
            <td>${cantidad}</td>
            <td><input type="number" class="form-control precio-input" value="${precio.toFixed(2)}" min="0" step="0.01" style="width: 100px;"></td>
            <td class="text-end">${exenta}</td>
            <td class="text-end">${iva5}</td>
            <td class="text-end">${iva10}</td>
            <td><button class='btn btn-danger remover-item-factura'>Remover</button></td>
        </tr>
    `);
    // Resetear los campos después de agregar
    $("#producto_lst").val("0");
    $("#cantidad").val("");
    $("#precio").val("");
    
    // Calcular y mostrar discriminaciones de IVA
    calcularDiscriminacionesIVA();
}

$(document).on("click",".remover-item-factura",function(){
    $(this).closest("tr").remove();
    // Recalcular discriminaciones de IVA después de eliminar
    calcularDiscriminacionesIVA();
});

// Event listener para recalcular IVA cuando cambian precios
$(document).on("input change", ".precio-input", function(){
    calcularDiscriminacionesIVA();
});

function calcularDiscriminacionesIVA() {
    let exento = 0;
    let gravada5 = 0;
    let gravada10 = 0;
    let totalFactura = 0;
    
    $("#detalle_tb tr").each(function() {
        let cantidad = parseFloat($(this).find("td:eq(2)").text()) || 0;
        let precio = parseFloat($(this).find(".precio-input").val()) || 0;
        let idImpuesto = parseInt($(this).data("impuesto")) || 0;
        
        let subtotal = cantidad * precio;
        totalFactura += subtotal;
        
        switch(idImpuesto) {
            case 5: // IVA 5%
                gravada5 += subtotal;
                break;
            case 10: // IVA 10%
                gravada10 += subtotal;
                break;
            default: // Exento
                exento += subtotal;
                break;
        }
    });
    // Calcular IVA a partir de los totales gravados (precios sin IVA)
    // IVA 5% = gravada5 * 0.05
    // IVA 10% = gravada10 * 0.10
    let calcIva5 = gravada5 > 0 ? gravada5 * 0.05 : 0;
    let calcIva10 = gravada10 > 0 ? gravada10 * 0.10 : 0;
    let totalIVA = calcIva5 + calcIva10;

    // Actualizar la interfaz
    $("#iva-exento").text(formatearNumero(exento.toFixed(2)));
    $("#iva-gravada-5").text(formatearNumero(gravada5.toFixed(2)));
    $("#iva-5").text(formatearNumero(calcIva5.toFixed(2)));
    $("#iva-gravada-10").text(formatearNumero(gravada10.toFixed(2)));
    $("#iva-10").text(formatearNumero(calcIva10.toFixed(2)));
    $("#iva-total").text(formatearNumero(totalIVA.toFixed(2)));
    let totalFmt = formatearNumero(totalFactura.toFixed(2));
    $("#total-factura").text(totalFmt);
    // Mantener total en input oculto para envío
    if($("#total_factura_input").length){
        $("#total_factura_input").val(totalFactura.toFixed(2));
    }
    // Si está visible el panel de crédito, actualizar su total
    if($("#panelCredito").is(":visible")){
        $("#totalPagarCredito").text(totalFmt);
        // Si no hay cuotas configuradas, inicializar una con el total
        if($("#cuerpoCuotas tr").length === 0){
            agregarCuota(true);
        }
        updateTotalCuotas();
    }
}

function guardarFacturaVenta(){
    if($("#detalle_tb tr").length === 0){
        mensaje_dialogo_info_ERROR("Debes agregar productos","ATENCION");
        return;
    }
    if($("#sucursal").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar una sucursal","ATENCION");
        return;
    }
    if($("#cliente").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un cliente","ATENCION");
        return;
    }
    if($("#deposito_Venta").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un depósito","ATENCION");
        return;
    }
    if($("#condicion").val() === ""){
        mensaje_dialogo_info_ERROR("Debes seleccionar una condición","ATENCION");
        return;
    }
    if($("#tipo_pago").val() === ""){
        mensaje_dialogo_info_ERROR("Debes seleccionar un tipo de pago","ATENCION");
        return;
    }
    if($("#nro_factura").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes ingresar un número de factura","ATENCION");
        return;
    }
    let idFactura = $("#id_factura_cabecera").val();
    if(idFactura == "0"){
        // Nueva factura
        let cabecera = {
            'nro_factura': $("#nro_factura").val(),
            'fecha': $("#fecha").val(),
            'id_cliente': $("#cliente").val(),
            'condicion': $("#condicion").val(),
            'tipo_pago': $("#tipo_pago").val(),
            'timbrado': $("#timbrado").val(),
            'estado': 'PENDIENTE',
            'id_pedido': $("#pedido_base").val(),
            'id_deposito': $("#deposito_Venta").val()
        };
        // incluir total_factura si existe
        if($("#total_factura_input").length){
            cabecera.total_factura = parseFloat($("#total_factura_input").val()) || 0;
        }
        // si es credito, adjuntar plan de cuotas
        if(cabecera.condicion === 'CREDITO'){
            let cuotas = [];
            $("#cuerpoCuotas tr").each(function(){
                cuotas.push({
                    fecha_vencimiento: $(this).find('.cuota-fecha').val(),
                    monto: parseFloat($(this).find('.cuota-monto').val()) || 0
                });
            });
            cabecera.credito_cuotas = cuotas;
        }
        console.log(cabecera);
        let g = ejecutarAjax("controladores/factura_venta.php","guardar="+JSON.stringify(cabecera));
        console.log(g);
        if(g !== '1'){
            mensaje_dialogo_info_ERROR("Error al guardar factura: " + g, "ERROR");
            return;
        }

        // Incrementar el número actual del timbrado
        let incrementar = ejecutarAjax("controladores/timbrado.php","incrementar_nro_actual=" + $("#timbrado").val());
        if(incrementar !== '1'){
            console.warn("Advertencia: No se pudo incrementar el número del timbrado");
        }

        let id = ejecutarAjax("controladores/factura_venta.php","dameUltimoId=1");
        let productosParaRestar = [];
        $("#detalle_tb tr").each(function(){
            let precio = $(this).find(".precio-input").val();
            if(!precio || parseFloat(precio) <= 0){
                mensaje_dialogo_info_ERROR("Todos los precios deben ser mayores a cero","ATENCION");
                return false;
            }
            let detalle = {
                'id_factura_cabecera': id,
                'id_producto': $(this).find("td:eq(0)").text(),
                'cantidad': $(this).find("td:eq(2)").text(),
                'precio': precio
            };
            productosParaRestar.push({
                'id_articulo': detalle.id_producto,
                'cantidad': detalle.cantidad
            });
         let dg =   ejecutarAjax("controladores/factura_venta.php","guardar_detalle="+JSON.stringify(detalle));
        console.log(dg);
        });
        // Recalcular / insertar registro en libro_venta ahora que ya existen los detalles
        let recalc = ejecutarAjax("controladores/factura_venta.php","recalcular_libro=" + id);
        if(recalc !== '1'){
            console.warn('Advertencia: no se pudo recalcular/insertar libro_venta: ' + recalc);
        }
        
        // Restar stock del depósito seleccionado
        if(productosParaRestar.length > 0){
            let datosStock = {
                'id_deposito': $("#deposito_Venta").val(),
                'productos': productosParaRestar
            };
            let restarStock = ejecutarAjax("controladores/factura_venta.php","restar_stock="+JSON.stringify(datosStock));
            if(restarStock !== '1'){
                console.warn("Advertencia: No se pudo restar el stock");
            }
        }
        
        // Si se basó en un pedido, marcarlo como facturado
        let pedidoBase = $("#pedido_base").val();
        if(pedidoBase !== "0"){
            ejecutarAjax("controladores/pedido_cliente.php","cambiar_estado="+pedidoBase);
        }
        
        mensaje_dialogo_info("Guardado Correctamente");
    } else {
        // Actualizar factura
        let cabecera = {
            'id': idFactura,
            'nro_factura': $("#nro_factura").val(),
            'fecha': $("#fecha").val(),
            'id_cliente': $("#cliente").val(),
            'condicion': $("#condicion").val(),
            'tipo_pago': $("#tipo_pago").val(),
            'timbrado': $("#timbrado").val(),
            'id_pedido': $("#pedido_base").val(),
            'id_deposito': $("#deposito_Venta").val()
        };
        if($("#total_factura_input").length){
            cabecera.total_factura = parseFloat($("#total_factura_input").val()) || 0;
        }
        if(cabecera.condicion === 'CREDITO'){
            let cuotas = [];
            $("#cuerpoCuotas tr").each(function(){
                cuotas.push({
                    fecha_vencimiento: $(this).find('.cuota-fecha').val(),
                    monto: parseFloat($(this).find('.cuota-monto').val()) || 0
                });
            });
            cabecera.credito_cuotas = cuotas;
        }
        console.log(cabecera);
        let g = ejecutarAjax("controladores/factura_venta.php","actualizar="+JSON.stringify(cabecera));
        console.log(g);
        if(g !== '1'){
            mensaje_dialogo_info_ERROR("Error al actualizar factura: " + g, "ERROR");
            return;
        }
        // Actualizar detalle
        let detalles = [];
        $("#detalle_tb tr").each(function(){
            let precio = $(this).find(".precio-input").val();
            if(!precio || parseFloat(precio) <= 0){
                mensaje_dialogo_info_ERROR("Todos los precios deben ser mayores a cero","ATENCION");
                return false;
            }
            detalles.push({
                'id_producto': $(this).find("td:eq(0)").text(),
                'cantidad': $(this).find("td:eq(2)").text(),
                'precio': precio
            });
        });
        let detalleData = {
            'id_factura_cabecera': idFactura,
            'detalles': detalles
        };
        let dg = ejecutarAjax("controladores/factura_venta.php","actualizar_detalle="+JSON.stringify(detalleData));
        console.log(dg);
        mensaje_dialogo_info("Actualizado Correctamente");
    }
    mostrarListaFacturaVenta();
}

// Mostrar/ocultar panel de crédito según condición
$(document).on('change', '#condicion', function(){
    if($(this).val() === 'CREDITO'){
        $('#panelCredito').show();
        // actualizar total del panel
        let total = parseFloat($('#total_factura_input').val() || 0);
        $('#totalPagarCredito').text(formatearNumero(total.toFixed(2)));
        if($('#cuerpoCuotas tr').length === 0){
            agregarCuota(true);
        }
    } else {
        $('#panelCredito').hide();
    }
});

function agregarCuota(initial){
    // initial=true -> set monto igual al total por defecto
    let contador = $('#cuerpoCuotas tr').length + 1;
    let today = new Date();
    let venc = new Date(today.setDate(today.getDate() + (30 * contador)));
    let yyyy = venc.getFullYear();
    let mm = String(venc.getMonth()+1).padStart(2,'0');
    let dd = String(venc.getDate()).padStart(2,'0');
    let fechaVal = yyyy + '-' + mm + '-' + dd;
    let monto = 0;
    if(initial){
        monto = parseFloat($('#total_factura_input').val() || 0).toFixed(2);
    }
    let row = `
        <tr>
            <td><input type="date" class="cuota-fecha form-control" value="${fechaVal}"></td>
            <td><input type="number" step="0.01" class="cuota-monto form-control" value="${monto}"></td>
            <td><button type="button" class="btn btn-sm btn-danger remover-cuota">Remover</button></td>
        </tr>
    `;
    $('#cuerpoCuotas').append(row);
    updateTotalCuotas();
}

$(document).on('click', '.remover-cuota', function(){
    $(this).closest('tr').remove();
    updateTotalCuotas();
});

$(document).on('input change', '.cuota-monto', function(){
    updateTotalCuotas();
});

function updateTotalCuotas(){
    let total = 0;
    $('#cuerpoCuotas tr').each(function(){
        total += parseFloat($(this).find('.cuota-monto').val() || 0);
    });
    $('#totalConfigurado').text(formatearNumero(total.toFixed(2)));
}

$(document).on("click",".anular-factura-venta",function(){
    let id = $(this).closest("tr").find("td:eq(0)").text();
    Swal.fire({
        title: "Anulacion",
        text: "Estas seguro de anular el registro?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si"
    }).then((result)=>{
        if(result.isConfirmed){
            ejecutarAjax("controladores/factura_venta.php","anular="+id);
            cargarTablaFacturaVenta();
        }
    });
});

function imprimirFacturaVenta(id){
    window.open("paginas/movimientos/ventas/factura/imprimir.php?id="+id);
}

$(document).on("click",".nuevo-factura-venta",function(){
    mostrarAgregarFacturaVenta();
});

$(document).on("click",".editar-factura-venta",function(){
    let id = $(this).closest("tr").find("td:eq(0)").text();
    mostrarEditarFacturaVenta(id);
});

function cargarTablaFacturaVenta() {
    let data = ejecutarAjax("controladores/factura_venta.php", "leer=1");
    let tabla = document.getElementById("tabla-factura-venta");
    if (!tabla) return;
    tabla.innerHTML = "";
    
    if (data !== "0") {
        listaFacturaVenta = JSON.parse(data);
        listaFacturaVenta.forEach(function(item) {
            let fila = `
                <tr>
                    <td>${item.id_factura_cabecera}</td>
                    <td>${item.nro_factura}</td>
                    <td>${formatearFecha(item.fecha)}</td>
                    <td>${item.nombre_cliente}</td>
                    <td><span class='badge bg-info'>${item.estado}</span></td>
                    <td>
                        <button class='btn btn-sm btn-primary editar-factura-venta' title='Editar'>
                            <i class='bi bi-pencil'></i>
                        </button>
                        <button class='btn btn-sm btn-danger anular-factura-venta' title='Anular'>
                            <i class='bi bi-trash'></i>
                        </button>
                        <button class='btn btn-sm btn-success' onclick='imprimirFacturaVenta(${item.id_factura_cabecera})' title='Imprimir'>
                            <i class='bi bi-printer'></i>
                        </button>
                    </td>
                </tr>
            `;
            tabla.innerHTML += fila;
        });
    }
}

function cargarListaPedidoVenta(componente){
    let data = ejecutarAjax("controladores/pedido_cliente.php", "leer_activo=1");
    let select = $(componente);
    select.html('<option value="0">Seleccionar pedido (opcional)</option>');
    if (data !== "0") {
        let pedidos = JSON.parse(data);
        pedidos.forEach(function(item) {
            let nombreCliente = item.nombre_cliente || item.nombre_cliente;
            select.append(`<option value="${item.id_pedido}" data-cliente="${item.id_cliente}" data-observacion="${item.observacion}">${item.id_pedido} - ${nombreCliente} - ${formatearFecha(item.fecha)}</option>`);
        });
    }
}

function cargarListaSucursal(componente){
    let data = ejecutarAjax("controladores/sucursal.php", "leer=1");
    let select = $(componente);
    select.html('<option value="0">-- Seleccione sucursal --</option>');
    if (data !== "0") {
        let sucursales = JSON.parse(data);
        sucursales.forEach(function(item) {
            select.append(`<option value="${item.id_sucursal}">${item.nombre}</option>`);
        });
    }
}

function cargarListaProductoVenta(componente){
    let depositoId = $("#deposito_Venta").val();
    let url = "controladores/articulo.php";
    let params = "leer=1"; // Por defecto, cargar todos los productos

    // Si hay un depósito seleccionado, filtrar productos por stock disponible en ese depósito
    if(depositoId !== "0" && depositoId !== ""){
        params = "leer_por_deposito=" + depositoId;
        url = "controladores/producto.php"; // Cambiar al controlador correcto
    }

    let data = ejecutarAjax(url, params);
    let select = $(componente);
    select.html('<option value="0">-- Seleccione un producto --</option>');
    if (data !== "0") {
        let productos = JSON.parse(data);
        productos.forEach(function(item) {
            if(item.estado === 'ACTIVO'){
                // Mostrar stock disponible si se filtró por depósito
                let stockInfo = (depositoId !== "0" && depositoId !== "" && item.stock !== undefined) ? ` (Stock: ${item.stock})` : '';
                select.append(`<option value="${item.id_articulo}" data-precio="${item.precio_venta}" data-nombre="${item.descripcion}" data-impuesto="${item.id_impuesto}">${item.descripcion}${stockInfo}</option>`);
            }
        });
    }
}

function cargarListaDeposito(componente){
    let idSucursal = $("#sucursal").val();
    if(idSucursal === "0" || idSucursal === ""){
        $(componente).html('<option value="0">-- Seleccione un depósito --</option>');
        return;
    }
    
    let data = ejecutarAjax("controladores/deposito.php", "leer_deposito_por_sucursal=1&id_sucursal=" + idSucursal);
    let select = $(componente);
    select.html('<option value="0">-- Seleccione un depósito --</option>');
    if (data !== "0") {
        let depositos = JSON.parse(data);
        depositos.forEach(function(item) {
            select.append(`<option value="${item.id_deposito}">${item.descripcion}</option>`);
        });
    }
}

// Event listener para filtrar depósitos por sucursal
$(document).on('change', '#sucursal', function(){
    cargarListaDeposito('#deposito_Venta');
    // Limpiar selección de depósito cuando cambia sucursal
    // IMPORTANTE: No limpiar la tabla de detalles, solo la selección de depósito
    $('#deposito_Venta').val('0');
    // Recargar productos sin filtrar por depósito (todos los productos)
    cargarListaProductoVenta("#producto_lst");
});

// Event listener para actualizar productos disponibles cuando cambia depósito
// NOTA: No limpia la tabla de detalles, solo actualiza la lista de productos disponibles
$(document).on('change', '#deposito_Venta', function(){
    let depositoId = $(this).val();
    // Solo actualizar productos si hay un depósito válido seleccionado
    // NO limpiar la tabla de detalles bajo ninguna circunstancia
    if(depositoId !== "0" && depositoId !== "" && depositoId !== null && depositoId !== undefined){
        // Recargar lista de productos filtrada por stock en el depósito seleccionado
        cargarListaProductoVenta("#producto_lst");
        // La tabla de detalles se mantiene completamente intacta
        console.log('Productos actualizados para depósito:', depositoId, '- Tabla de detalles preservada');
    }
});


function limpiarFiltrosFacturaVenta() {
    document.getElementById("filtro-fecha-desde").value = "";
    document.getElementById("filtro-fecha-hasta").value = "";
    document.getElementById("filtro-cliente").value = "";
    document.getElementById("filtro-estado").value = "";
    cargarTablaFacturaVenta();
}

// Event listener para cargar datos del pedido seleccionado
$(document).on("change", "#pedido_base", function(){
    let pedidoId = $(this).val();
    if(pedidoId !== "0"){
        // Ocultar la sección de agregar productos cuando se selecciona un pedido
        $(".pc-section-split").hide();
        
        // Cargar datos del pedido
        let dataPedido = ejecutarAjax("controladores/pedido_cliente.php", "leer_uno=" + pedidoId);
        if (dataPedido !== "0") {
            let pedido = JSON.parse(dataPedido);
            $("#cliente").val(pedido.id_cliente);
        }
        
        // Cargar detalle del pedido
        let dataDetalle = ejecutarAjax("controladores/pedido_cliente.php", "leer_detalle=" + pedidoId);
        $("#detalle_tb").html(""); // Limpiar la tabla antes de cargar
        if (dataDetalle !== "0") {
            let detalles = JSON.parse(dataDetalle);
            detalles.forEach(function(item) {
                let subtotal = item.cantidad * item.precio;
                let idImpuesto = parseInt(item.id_impuesto) || 0;
                let exenta = idImpuesto === 0 ? formatearNumero(subtotal.toFixed(2)) : '';
                let iva5 = idImpuesto === 5 ? formatearNumero(subtotal.toFixed(2)) : '';
                let iva10 = idImpuesto === 10 ? formatearNumero(subtotal.toFixed(2)) : '';
                
                $("#detalle_tb").append(`
                    <tr data-impuesto="${item.id_impuesto || 0}">
                        <td>${item.id_articulo}</td>
                        <td>${item.descripcion}</td>
                        <td>${item.cantidad}</td>
                        <td><input type="number" class="form-control precio-input" value="${parseFloat(item.precio || 0).toFixed(2)}" min="0" step="0.01" style="width: 100px;"></td>
                        <td class="text-end">${exenta}</td>
                        <td class="text-end">${iva5}</td>
                        <td class="text-end">${iva10}</td>
                        <td><button class='btn btn-danger remover-item-factura'>Remover</button></td>
                    </tr>
                `);
            });
            // Calcular discriminaciones de IVA después de cargar el pedido
            calcularDiscriminacionesIVA();
        }
    } else {
        // Mostrar la sección de agregar productos cuando no hay pedido seleccionado
        $(".pc-section-split").show();
        
        // Limpiar campos si se deselecciona
        $("#cliente").val("0");
        $("#detalle_tb").html("");
        // Recalcular discriminaciones de IVA (serán 0)
        calcularDiscriminacionesIVA();
    }
});

function cargarTimbradoActivoFactura() {
    try {
        let data = ejecutarAjax("controladores/timbrado.php", "obtener_timbrado_activo_factura=1");

        if (data !== "0") {
            let timbradoData = JSON.parse(data);

            if (timbradoData.error) {
                mensaje_dialogo_info_ERROR("Error al cargar timbrado: " + timbradoData.error, "ATENCION");
                return;
            }

            // Autocompletar los campos
            $("#timbrado").val(timbradoData.timbrado);
            $("#nro_factura").val(timbradoData.nro_factura);

            console.log("Timbrado cargado automáticamente:", timbradoData);
        } else {
            mensaje_dialogo_info_ERROR("No se encontró timbrado activo del tipo FACTURA para este usuario", "ATENCION");
        }
    } catch (e) {
        console.error("Error al cargar timbrado:", e);
        mensaje_dialogo_info_ERROR("Error al cargar timbrado: " + e.message, "ERROR");
    }
}
