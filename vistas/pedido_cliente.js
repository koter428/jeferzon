let listaPedidosCliente = [];

function formatearFecha(fecha) {
    if (!fecha) return '';
    let partes = fecha.split('-');
    if (partes.length !== 3) return fecha;
    return partes[2] + '/' + partes[1] + '/' + partes[0];
}

function mostrarListaPedidoCliente() {
    let contenido = dameContenido("paginas/movimientos/ventas/pedido_venta/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaPedidoCliente();
}

function mostrarAgregarPedidoCliente() {
    let contenido = dameContenido("paginas/movimientos/ventas/pedido_venta/agregar.php");
    $("#contenido-principal").html(contenido);
    dameFechaActual("fecha");
    cargarListaProductoVenta("#producto_lst");
    cargarListaClienteVenta("#cliente");
    $("#id_pedido_cabecera").val("0");
    $("#titulo-formulario").text("Nuevo Pedido de Cliente");
    $("#texto-boton").text("Confirmar pedido");
    $("#detalle_tb").html("");
    $('#observacion').val('');
}

function mostrarEditarPedidoCliente(id) {
    let contenido = dameContenido("paginas/movimientos/ventas/pedido_venta/agregar.php");
    $("#contenido-principal").html(contenido);
    // Cargar listas primero
    cargarListaClienteVenta("#cliente");
    // Cargar datos del pedido
    let dataCabecera = ejecutarAjax("controladores/pedido_cliente.php", "leer_uno=" + id);
    if (dataCabecera !== "0") {
        let cabecera = JSON.parse(dataCabecera);
        $("#fecha").val(cabecera.fecha);
        $("#cliente").val(cabecera.id_cliente);
        $('#observacion').val(cabecera.observacion);
    }
    // Cargar detalle
    let dataDetalle = ejecutarAjax("controladores/pedido_cliente.php", "leer_detalle=" + id);
    $("#detalle_tb").html(""); // Limpiar la tabla antes de cargar
    if (dataDetalle !== "0") {
        let detalles = JSON.parse(dataDetalle);
        detalles.forEach(function(item) {
            $("#detalle_tb").append(`
                <tr>
                    <td>${item.id_articulo}</td>
                    <td>${item.descripcion}</td>
                    <td>${item.cantidad}</td>
                    <td><button class='btn btn-danger remover-item-pedido'>Remover</button></td>
                </tr>
            `);
        });
    }
    // Establecer el ID del pedido
    $("#id_pedido_cabecera").val(id);
    $("#titulo-formulario").text("Editar Pedido de Cliente");
    $("#texto-boton").text("Actualizar pedido");
    // Cargar productos
    cargarListaProductoVenta("#producto_lst");
}

function cargarTablaPedidoCliente() {
    let data = ejecutarAjax("controladores/pedido_cliente.php", "leer=1");
    $("#pedido_cliente_tb").html("");
    if (data === "0") {
        $("#pedido_cliente_tb").html("<tr><td colspan='5'>NO HAY REGISTRO</td></tr>");
    } else {
        listaPedidosCliente = JSON.parse(data);
        filtrarPedidoCliente();
    }
}

function filtrarPedidoCliente() {
    $("#pedido_cliente_tb").html("");
    let datos = listaPedidosCliente;

    // Obtener valores de filtros
    let fechaDesde = $("#filtro-fecha-desde").val();
    let fechaHasta = $("#filtro-fecha-hasta").val();
    let cliente = ($("#filtro-cliente").val() || "").toLowerCase().trim();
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
    if (estado) {
        datos = datos.filter(item => item.estado && item.estado === estado);
    }

    if (datos.length === 0) {
        $("#pedido_cliente_tb").html("<tr><td colspan='5'>SIN RESULTADOS</td></tr>");
        return;
    }
    datos.map(function(item) {
        let estado = item.estado || 'PENDIENTE';
        let disabledAnular = estado === 'FACTURADO' || estado === 'CANCELADO' ? 'disabled' : '';
        $("#pedido_cliente_tb").append(`
                <tr>
                    <td>${item.id_pedido || ''}</td>
                    <td>${formatearFecha(item.fecha) || ''}</td>
                    <td>${item.nombre_cliente || ''}</td>
                    <td><span class="badge bg-${estado === 'PENDIENTE' ? 'warning' : estado === 'FACTURADO' ? 'success' : 'secondary'}">${estado}</span></td>
                    <td>
                        <button class="btn btn-danger anular-pedido-cliente" ${disabledAnular} title="Anular">
                            <i class="bi bi-x-circle"></i>
                        </button>
                        <button class="btn btn-warning editar-pedido-cliente" ${disabledAnular} title="Editar">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-primary imprimir-pedido-cliente" title="Imprimir">
                            <i class="bi bi-printer"></i>
                        </button>
                    </td>
                </tr>
            `);
    });
}

function cargarListaProductoPedidoCliente(componente){
    let data  = ejecutarAjax("controladores/producto.php","leer=1");
    if(data === "0"){
        $(componente).html("");
    }else{
        let json_data =  JSON.parse(data);
        $(componente).html("<option value='0'>Selecciona un Producto</option>");
        json_data.map(function (item) {
            $(componente).append(`<option value="${item.id_producto}">${item.nombre}</option>`);
        });
    }
}

function cargarListaClientePedidoCliente(componente){
    let data = ejecutarAjax("controladores/cliente.php","leer_activo=1");
    if(data === "0"){
        $(componente).html("");
    }else{
        let json_data = JSON.parse(data);
        $(componente).html("<option value='0'>Selecciona un cliente</option>");
        json_data.map(function(item){
            $(componente).append(`<option value="${item.id_cliente}">${item.nombre_cliente}</option>`);
        });
    }
}

function agregarProductoPedidoCliente(){
    if($("#producto_lst").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un artículo","ATENCION");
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
    $("#detalle_tb").append(`
        <tr>
            <td>${$("#producto_lst").val()}</td>
            <td>${nombreProducto}</td>
            <td>${cantidad}</td>
            <td><button class='btn btn-danger remover-item-pedido'>Remover</button></td>
        </tr>
    `);
    // Resetear los campos después de agregar
    $("#producto_lst").val("0");
    $("#cantidad").val("");
}

$(document).on("click",".remover-item-pedido",function(){
    $(this).closest("tr").remove();
});

function guardarPedidoCliente(){
    if($("#detalle_tb tr").length === 0){
        mensaje_dialogo_info_ERROR("Debes agregar productos","ATENCION");
        return;
    }
    if($("#cliente").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un cliente","ATENCION");
        return;
    }
    let idPedido = $("#id_pedido_cabecera").val();
    if(idPedido == "0"){
        // Nuevo pedido
        let textoDeposito = "Sin depósito";
        let cabecera = {
            'fecha': $("#fecha").val(),
            'observacion': $("#observacion").val(),
            'cliente': $("#cliente").val(),
            'estado':'PENDIENTE'
        };
        console.log(cabecera);
        let g = ejecutarAjax("controladores/pedido_cliente.php","guardar="+JSON.stringify(cabecera));
        console.log(g);
        if(g !== '1'){
            mensaje_dialogo_info_ERROR("Error al guardar pedido: " + g, "ERROR");
            return;
        }
        let id = ejecutarAjax("controladores/pedido_cliente.php","dameUltimoId=1");
        $("#detalle_tb tr").each(function(){
            let detalle = {
                'id_pedido': id,
                'id_articulo': $(this).find("td:eq(0)").text(),
                'cantidad': $(this).find("td:eq(2)").text()
            };
         let dg =   ejecutarAjax("controladores/pedido_cliente.php","guardar_detalle="+JSON.stringify(detalle));
        console.log(dg);
        });
        mensaje_dialogo_info("Guardado Correctamente");
    } else {
        // Actualizar pedido
        let textoDeposito = "Sin depósito";
        let cabecera = {
            'id': idPedido,
            'fecha': $("#fecha").val(),
            'observacion': $("#observacion").val(),
            'cliente': $("#cliente").val()
        };
        console.log(cabecera);
        let g = ejecutarAjax("controladores/pedido_cliente.php","actualizar="+JSON.stringify(cabecera));
        console.log(g);
        if(g !== '1'){
            mensaje_dialogo_info_ERROR("Error al actualizar pedido: " + g, "ERROR");
            return;
        }
        // Actualizar detalle
        let detalles = [];
        $("#detalle_tb tr").each(function(){
            detalles.push({
                'id_articulo': $(this).find("td:eq(0)").text(),
                'cantidad': $(this).find("td:eq(2)").text()
            });
        });
        let detalleData = {
            'id_pedido': idPedido,
            'detalles': detalles
        };
        let dg = ejecutarAjax("controladores/pedido_cliente.php","actualizar_detalle="+JSON.stringify(detalleData));
        console.log(dg);
        mensaje_dialogo_info("Actualizado Correctamente");
    }
    mostrarListaPedidoCliente();
}

$(document).on("click",".anular-pedido-cliente",function(){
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
            ejecutarAjax("controladores/pedido_cliente.php","anular="+id);
            cargarTablaPedidoCliente();
        }
    });
});

function imprimirPedidoCliente(id){
    window.open("paginas/movimientos/ventas/pedido_venta/imprimir.php?id="+id);
}

$(document).on("click",".nuevo-pedido-cliente",function(){
    mostrarAgregarPedidoCliente();
});

$(document).on("click",".editar-pedido-cliente",function(){
    let id = $(this).closest("tr").find("td:eq(0)").text();
    mostrarEditarPedidoCliente(id);
});

$(document).on("click",".imprimir-pedido-cliente",function(){
    let id = $(this).closest("tr").find("td:eq(0)").text();
    imprimirPedidoCliente(id);
});

$(document).on("keyup","#buscar-pedido-cliente",function(){
    filtrarPedidoCliente($(this).val());
});

// Event listeners para filtros
$(document).on("change", "#filtro-fecha-desde, #filtro-fecha-hasta, #filtro-estado", function() {
    filtrarPedidoCliente();
});

$(document).on("keyup", "#filtro-cliente", function() {
    filtrarPedidoCliente();
});

function limpiarFiltrosPedidoCliente() {
    $("#filtro-fecha-desde").val("");
    $("#filtro-fecha-hasta").val("");
    $("#filtro-cliente").val("");
    $("#filtro-estado").val("");
    filtrarPedidoCliente();
}


function cargarListaProductoVenta(componente, deposito = null){
    let data  = ejecutarAjax("controladores/producto.php","leer=1");
    if(data === "0"){
        $(componente).html("<option value='0'>Sin productos disponibles</option>");
        $(componente).prop("disabled", true);
    }else{
        let json_data = JSON.parse(data);
        $(componente).html("<option value='0'>Selecciona un Producto</option>");
        json_data.map(function(item){
            $(componente).append(`<option value="${item.id_articulo}" data-precio="${item.precio_venta}" data-impuesto="${item.id_impuesto}" data-nombre="${item.descripcion}" data-stock="${item.stock}">${item.descripcion} (Stock: ${item.stock})</option>`);
        });
        $(componente).prop("disabled", false);
    }
}

function cargarListaClienteVenta(componente){
    let data = ejecutarAjax("controladores/cliente.php","leer=1");
    console.log(data);
    if(data === "0"){
        $(componente).html("<option value='0'>Selecciona un cliente</option>");
    }else{
        let json_data = JSON.parse(data);
        $(componente).html("<option value='0'>Selecciona un cliente</option>");
        json_data.map(function(item){
            let nombreCompleto = item.nombre + ' ' + item.apellido;
            $(componente).append(`<option value="${item.id_cliente}">${nombreCompleto}</option>`);
        });
    }
}

function cargarListaDeposito(componente){
    let data = ejecutarAjax("controladores/deposito.php","leer_deposito_usuario=1");
    if(data === "0"){
        $(componente).html("<option value='0'>Sin depósitos disponibles</option>");
    }else{
        let json_data = JSON.parse(data);
        $(componente).html("<option value='0'>-- Seleccione un depósito --</option>");
        json_data.map(function(item){
            $(componente).append(`<option value="${item.id_deposito}">${item.descripcion}</option>`);
        });
    }
}